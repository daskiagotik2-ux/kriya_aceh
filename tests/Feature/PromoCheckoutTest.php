<?php

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\PromoCampaign;
use App\Models\PromoRedemption;
use App\Models\SellerProfile;
use App\Models\ShippingRate;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    Storage::fake('private');
    config([
        'payments.bank.name' => 'Bank Aceh',
        'payments.bank.account_name' => 'Kriya Aceh',
        'payments.bank.account_number' => '1234567890',
        'payments.qris_image_url' => 'https://example.test/qris.png',
        'payments.deadline_minutes' => 1440,
    ]);
    $this->buyer = User::factory()->create(['role' => 'buyer']);
    $this->seller = SellerProfile::factory()->create(['status' => 'approved']);
    ShippingRate::create([
        'destination_city' => 'Banda Aceh',
        'courier' => 'JNE',
        'first_kg_fee' => 15000,
        'additional_kg_fee' => 5000,
    ]);
});

function createPromoCartItem(User $buyer, SellerProfile $seller, string $categorySlug, int $price, int $quantity): Product
{
    $category = Category::create([
        'name' => ucfirst($categorySlug),
        'slug' => $categorySlug,
        'icon' => '✦',
    ]);
    $product = Product::create([
        'seller_profile_id' => $seller->id,
        'category_id' => $category->id,
        'name' => 'Produk Promo '.$categorySlug,
        'slug' => 'produk-promo-'.$categorySlug,
        'description' => 'Produk kerajinan untuk pengujian promo.',
        'material' => 'Pandan',
        'dimension' => '20 x 10 cm',
        'price' => $price,
        'stock' => 10,
        'weight' => 200,
        'is_active' => true,
        'is_demo' => false,
    ]);
    $cart = Cart::create(['user_id' => $buyer->id]);
    CartItem::create([
        'cart_id' => $cart->id,
        'product_id' => $product->id,
        'quantity' => $quantity,
    ]);

    return $product;
}

it('renders checkout details and defers payment instructions until the order is placed', function () {
    $product = createPromoCartItem($this->buyer, $this->seller, 'tenun-songket', 100000, 2);

    $this->actingAs($this->buyer)
        ->get(route('checkout.index'))
        ->assertOk()
        ->assertSee('Selesaikan Pesananmu')
        ->assertSee('Checkout aman')
        ->assertSee('Informasi Pengiriman')
        ->assertSee('Nomor WhatsApp')
        ->assertSee('Alamat lengkap')
        ->assertSee('Transfer Bank')
        ->assertDontSee('name="payment_proof"', false)
        ->assertSee('Ringkasan Pesanan')
        ->assertSee($product->name)
        ->assertSee($this->seller->shop_name)
        ->assertSee('Qty 2')
        ->assertSee('Ongkir')
        ->assertSee('TOTAL')
        ->assertSee('data-checkout-submit', false);
});

it('allows a buyer to place an order before uploading proof of payment', function () {
    createPromoCartItem($this->buyer, $this->seller, 'tenun-songket', 100000, 1);

    $this->actingAs($this->buyer)
        ->post(route('checkout.store'), [
            'shipping_address' => 'Jalan Uji 1, Banda Aceh',
            'destination_city' => 'Banda Aceh',
            'buyer_whatsapp' => '081234567890',
            'courier' => 'JNE',
            'payment_method' => 'transfer_bank',
            ...checkoutAddressPayload($this->seller->id),
        ])
        ->assertRedirect(route('checkout.success', Order::firstOrFail()));

    $order = Order::firstOrFail();
    expect($order->payment_proof)->toBeNull();

    $this->get(route('orders.show', $order))
        ->assertOk()
        ->assertSee('Instruksi pembayaran')
        ->assertSee('Unggah bukti pembayaran');

    $admin = User::factory()->create(['role' => 'admin']);
    $this->actingAs($admin)
        ->patch(route('admin.orders.verify-payment', $order))
        ->assertForbidden();

    $this->actingAs($this->buyer)->get(route('checkout.success', $order))
        ->assertOk()
        ->assertSee('Bank Aceh')
        ->assertSee('1234567890')
        ->assertSee('Rp 85.000');

    $this->actingAs($this->buyer)
        ->post(route('orders.payment.replace', $order), [
            'payment_proof' => UploadedFile::fake()->image('proof.jpg'),
        ])
        ->assertRedirect();

    expect($order->fresh()->payment_proof)->not->toBeNull()
        ->and($order->fresh()->status)->toBe('pending');
});

it('allows configured shipping methods when no city shipping rates are configured', function () {
    ShippingRate::query()->delete();
    createPromoCartItem($this->buyer, $this->seller, 'tenun-songket', 100000, 1);

    $this->actingAs($this->buyer)
        ->get(route('checkout.index'))
        ->assertOk()
        ->assertSee('Metode Pengiriman')
        ->assertSee('Reguler')
        ->assertDontSee('name="destination_city"', false);
});

it('keeps COD available when deferred payment instructions are not configured', function () {
    config([
        'payments.bank.name' => '',
        'payments.bank.account_name' => '',
        'payments.bank.account_number' => '',
        'payments.qris_image_url' => '',
    ]);
    createPromoCartItem($this->buyer, $this->seller, 'tenun-songket', 100000, 1);

    $this->actingAs($this->buyer)
        ->get(route('checkout.index'))
        ->assertOk()
        ->assertSee('Bayar di Tempat (COD)')
        ->assertDontSee('value="transfer_bank"', false)
        ->assertDontSee('value="qris"', false);

    $this->post(route('checkout.store'), [
        'shipping_address' => 'Jalan Uji 1, Banda Aceh',
        'destination_city' => 'Banda Aceh',
        'buyer_whatsapp' => '081234567890',
        'courier' => 'JNE',
        'payment_method' => 'transfer_bank',
        ...checkoutAddressPayload($this->seller->id),
    ])->assertSessionHasErrors('payment_method');

    expect(Order::count())->toBe(0);
});

it('shows clear localized validation errors for checkout data', function () {
    createPromoCartItem($this->buyer, $this->seller, 'tenun-songket', 100000, 1);

    $this->actingAs($this->buyer)
        ->from(route('checkout.index'))
        ->post(route('checkout.store'), [
            'buyer_whatsapp' => 'not-a-phone-number',
            'shipping_address' => '',
            'courier' => 'JNE',
            'payment_method' => 'transfer_bank',
            ...checkoutAddressPayload($this->seller->id),
            'shipping_province' => '',
            'shipping_postal_code' => '12',
        ])
        ->assertSessionHasErrors(['buyer_whatsapp', 'shipping_address', 'shipping_province', 'shipping_postal_code']);

    $this->get(route('checkout.index'))
        ->assertSee('Masukkan nomor WhatsApp yang valid, misalnya 08xx atau +62.')
        ->assertSee('Alamat lengkap wajib diisi.')
        ->assertSee('Provinsi wajib diisi.')
        ->assertSee('Kode pos harus terdiri dari 5 angka.');
});

it('rejects invalid shipping choices and recalculates shipping fees on the server', function () {
    config([
        'kriya.shipping_methods.regular.fee' => 15000,
        'kriya.shipping_methods.express.fee' => 25000,
    ]);
    $product = createPromoCartItem($this->buyer, $this->seller, 'not-in-promo', 100000, 1);
    $payload = [
        'shipping_address' => 'Jalan Uji 20',
        'buyer_whatsapp' => '081234567890',
        'payment_method' => 'cod',
        'shipping_fee' => 1,
        'total' => 2,
        ...checkoutAddressPayload($this->seller->id),
        'shipping_method' => [$this->seller->id => 'invalid'],
    ];

    $this->actingAs($this->buyer)
        ->from(route('checkout.index'))
        ->post(route('checkout.store'), $payload)
        ->assertSessionHasErrors("shipping_method.{$this->seller->id}");

    $payload['shipping_method'] = [$this->seller->id => 'express'];
    $this->post(route('checkout.store'), $payload)->assertRedirect();

    $order = Order::firstOrFail();
    expect($order->shipping_fee)->toBe(25000)
        ->and($order->total)->toBe($product->price + 25000)
        ->and($order->payment_proof)->toBeNull();
});

it('allows pickup without a courier and marks COD paid when completed', function () {
    createPromoCartItem($this->buyer, $this->seller, 'not-in-promo', 100000, 1);
    $payload = [
        'shipping_address' => 'Jalan Uji 21',
        'buyer_whatsapp' => '081234567890',
        'payment_method' => 'cod',
        ...checkoutAddressPayload($this->seller->id),
        'shipping_method' => [$this->seller->id => 'pickup'],
    ];
    unset($payload['courier']);

    $this->actingAs($this->buyer)->post(route('checkout.store'), $payload)->assertRedirect();

    $order = Order::firstOrFail();
    expect($order->shipping_fee)->toBe(0)
        ->and($order->courier)->toBeNull()
        ->and($order->payment_proof)->toBeNull()
        ->and($order->payment_paid_at)->toBeNull();

    $sellerUser = $this->seller->user;
    $this->actingAs($sellerUser)
        ->patch(route('seller.orders.update', $order), ['status' => 'processed'])
        ->assertRedirect();
    $this->patch(route('seller.orders.update', $order), ['status' => 'shipped'])
        ->assertRedirect();
    expect($order->fresh()->status_label)->toBe('Siap diambil');
    $this->actingAs($this->buyer);
    $this->patch(route('orders.complete', $order))->assertRedirect();
    expect($order->fresh()->status)->toBe('completed')
        ->and($order->fresh()->payment_paid_at)->not->toBeNull();
});

it('stores structured shipping fields and combines them in the full address accessor', function () {
    createPromoCartItem($this->buyer, $this->seller, 'not-in-promo', 100000, 1);
    $payload = [
        'shipping_address' => 'Jalan Uji 22',
        'buyer_whatsapp' => '081234567890',
        'payment_method' => 'cod',
        ...checkoutAddressPayload($this->seller->id, 'Banda Aceh'),
    ];

    $this->actingAs($this->buyer)->post(route('checkout.store'), $payload)->assertRedirect();

    $order = Order::firstOrFail();
    expect($order->shipping_province)->toBe('Aceh')
        ->and($order->shipping_city)->toBe('Banda Aceh')
        ->and($order->shipping_district)->toBe('Baiturrahman')
        ->and($order->shipping_village)->toBe('Peunayong')
        ->and($order->shipping_postal_code)->toBe('23116')
        ->and($order->full_shipping_address)->toBe('Jalan Uji 22, Peunayong, Baiturrahman, Banda Aceh, Aceh, 23116');
});

it('creates separate orders with a different shipping choice for each seller', function () {
    createPromoCartItem($this->buyer, $this->seller, 'not-in-promo', 100000, 1);
    $secondSeller = SellerProfile::factory()->create(['status' => 'approved']);
    $category = Category::create(['name' => 'Souvenir', 'slug' => 'seller-two-checkout', 'icon' => '✦']);
    $secondProduct = Product::create([
        'seller_profile_id' => $secondSeller->id,
        'category_id' => $category->id,
        'name' => 'Produk Toko Kedua',
        'slug' => 'produk-toko-kedua',
        'description' => 'Produk untuk menguji checkout multi-toko.',
        'material' => 'Pandan',
        'dimension' => '10 x 10 cm',
        'price' => 50000,
        'stock' => 5,
        'weight' => 100,
        'is_active' => true,
        'is_demo' => false,
    ]);
    $cart = $this->buyer->cart;
    CartItem::create(['cart_id' => $cart->id, 'product_id' => $secondProduct->id, 'quantity' => 1]);
    $payload = [
        'shipping_address' => 'Jalan Uji 23',
        'buyer_whatsapp' => '081234567890',
        'payment_method' => 'cod',
        ...checkoutAddressPayload($this->seller->id),
        'shipping_method' => [
            $this->seller->id => 'regular',
            $secondSeller->id => 'pickup',
        ],
        'courier' => [$this->seller->id => 'SiCepat'],
    ];

    $this->actingAs($this->buyer)->post(route('checkout.store'), $payload)->assertRedirect();

    $orders = Order::all()->keyBy('seller_profile_id');
    expect($orders)->toHaveCount(2)
        ->and($orders[$this->seller->id]->shipping_fee)->toBe(15000)
        ->and($orders[$this->seller->id]->courier)->toBe('SiCepat')
        ->and($orders[$secondSeller->id]->shipping_fee)->toBe(0)
        ->and($orders[$secondSeller->id]->courier)->toBeNull();
    $this->get(route('checkout.success', $orders[$this->seller->id]))
        ->assertOk()
        ->assertSee($this->seller->shop_name)
        ->assertSee($secondSeller->shop_name)
        ->assertSee($orders[$secondSeller->id]->order_code);
});

it('charges the promotional price and reserves the limited discount quota', function () {
    $product = createPromoCartItem($this->buyer, $this->seller, 'tenun-songket', 100000, 1);

    $response = $this->actingAs($this->buyer)->post(route('checkout.store'), [
        'shipping_address' => 'Jalan Uji 1, Banda Aceh',
        'destination_city' => 'Banda Aceh',
        'buyer_whatsapp' => '081234567890',
        'courier' => 'JNE',
        'payment_method' => 'transfer_bank',
        ...checkoutAddressPayload($this->seller->id),
    ]);

    $order = Order::firstOrFail();
    $response->assertRedirect(route('checkout.success', $order));
    expect($order->total)->toBe(85000)
        ->and($order->shipping_cost)->toBe(15000)
        ->and($order->items()->first()->price)->toBe(70000)
        ->and($order->payment_deadline_at)->not->toBeNull()
        ->and($order->items()->first()->promo_quota_units)->toBe(1)
        ->and($product->fresh()->stock)->toBe(9)
        ->and(PromoCampaign::where('key', 'songket')->value('quota_remaining'))->toBe(11);
    $this->post(route('orders.payment.replace', $order), [
        'payment_proof' => UploadedFile::fake()->image('proof.jpg'),
    ])->assertRedirect();
    $order->refresh();
    Storage::disk('private')->assertExists($order->payment_proof);
    Storage::disk('public')->assertMissing($order->payment_proof);
});

it('does not create another order when the checkout form is submitted again', function () {
    $product = createPromoCartItem($this->buyer, $this->seller, 'tenun-songket', 100000, 1);
    $checkoutData = fn () => [
        'shipping_address' => 'Jalan Uji 1, Banda Aceh',
        'destination_city' => 'Banda Aceh',
        'buyer_whatsapp' => '081234567890',
        'courier' => 'JNE',
        'payment_method' => 'transfer_bank',
        'payment_proof' => UploadedFile::fake()->image('proof.jpg'),
        ...checkoutAddressPayload($this->seller->id),
    ];

    $this->actingAs($this->buyer)
        ->post(route('checkout.store'), $checkoutData())
        ->assertRedirect(route('checkout.success', Order::firstOrFail()));

    $this->post(route('checkout.store'), $checkoutData())
        ->assertRedirect(route('cart.index'));

    expect(Order::count())->toBe(1)
        ->and($product->fresh()->stock)->toBe(9)
        ->and($this->buyer->cart->items()->count())->toBe(0);
});

it('rechecks stock before reserving items that became unavailable in the cart', function () {
    $product = createPromoCartItem($this->buyer, $this->seller, 'not-in-promo', 100000, 2);
    $product->update(['stock' => 1]);

    $this->actingAs($this->buyer)
        ->post(route('checkout.store'), [
            'shipping_address' => 'Jalan Uji 1, Banda Aceh',
            'destination_city' => 'Banda Aceh',
            'buyer_whatsapp' => '081234567890',
            'courier' => 'JNE',
            'payment_method' => 'transfer_bank',
            'payment_proof' => UploadedFile::fake()->image('proof.jpg'),
            ...checkoutAddressPayload($this->seller->id),
        ])
        ->assertStatus(422);

    expect(Order::count())->toBe(0)
        ->and($product->fresh()->stock)->toBe(1)
        ->and($this->buyer->cart->items()->count())->toBe(1);
    expect(Storage::disk('private')->allFiles('payment-proofs'))->toBeEmpty();
});

it('grants the bordir free shipping offer once when a buyer purchases two eligible items', function () {
    createPromoCartItem($this->buyer, $this->seller, 'bordir', 100000, 2);

    $this->actingAs($this->buyer)->post(route('checkout.store'), [
        'shipping_address' => 'Jalan Uji 2, Banda Aceh',
        'destination_city' => 'Banda Aceh',
        'buyer_whatsapp' => '081234567890',
        'courier' => 'JNE',
        'payment_method' => 'transfer_bank',
        'payment_proof' => UploadedFile::fake()->image('proof.jpg'),
        ...checkoutAddressPayload($this->seller->id),
    ])->assertRedirect();

    $order = Order::firstOrFail();
    expect($order->total)->toBe(200000)
        ->and($order->shipping_cost)->toBe(0)
        ->and(PromoCampaign::where('key', 'bordir')->value('quota_remaining'))->toBe(99)
        ->and(PromoRedemption::where('campaign_key', 'bordir')->where('user_id', $this->buyer->id)->exists())->toBeTrue();
});

it('applies the souvenir discount and records the gift packaging for the seller', function () {
    createPromoCartItem($this->buyer, $this->seller, 'gerabah', 100000, 1);

    $this->actingAs($this->buyer)->get(route('checkout.index'))
        ->assertOk()
        ->assertSee('Bonus kemasan hadiah promo disertakan.');

    $this->actingAs($this->buyer)->post(route('checkout.store'), [
        'shipping_address' => 'Jalan Uji 3, Banda Aceh',
        'destination_city' => 'Banda Aceh',
        'buyer_whatsapp' => '081234567890',
        'courier' => 'JNE',
        'payment_method' => 'transfer_bank',
        'payment_proof' => UploadedFile::fake()->image('proof.jpg'),
        ...checkoutAddressPayload($this->seller->id),
    ])->assertRedirect();

    $order = Order::firstOrFail();
    expect($order->total)->toBe(95000)
        ->and($order->gift_packaging)->toBeTrue()
        ->and(PromoCampaign::where('key', 'souvenir')->value('quota_remaining'))->toBe(49);
});

it('lets an admin reject payment and the buyer replace the proof before the renewed deadline', function () {
    createPromoCartItem($this->buyer, $this->seller, 'tenun-songket', 100000, 1);
    $this->actingAs($this->buyer)->post(route('checkout.store'), [
        'shipping_address' => 'Jalan Uji 4, Banda Aceh',
        'destination_city' => 'Banda Aceh',
        'buyer_whatsapp' => '081234567890',
        'courier' => 'JNE',
        'payment_method' => 'transfer_bank',
        'payment_proof' => UploadedFile::fake()->image('proof-lama.jpg'),
        ...checkoutAddressPayload($this->seller->id),
    ])->assertRedirect();
    $order = Order::firstOrFail();
    $this->post(route('orders.payment.replace', $order), [
        'payment_proof' => UploadedFile::fake()->image('proof-lama.jpg'),
    ])->assertRedirect();
    $order->refresh();
    $oldProof = $order->payment_proof;
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)->patch(route('admin.orders.reject-payment', $order), [
        'payment_rejection_reason' => 'Nominal pada bukti tidak terbaca.',
    ])->assertRedirect();

    $order->refresh();
    expect($order->status)->toBe('payment_rejected')
        ->and($order->payment_rejection_reason)->toBe('Nominal pada bukti tidak terbaca.')
        ->and($order->payment_deadline_at->isFuture())->toBeTrue();

    $this->actingAs($this->buyer)->get(route('orders.show', $order))
        ->assertOk()
        ->assertSee('Nominal pada bukti tidak terbaca.')
        ->assertSee('Unggah bukti baru');

    $this->post(route('orders.payment.replace', $order), [
        'payment_proof' => UploadedFile::fake()->image('proof-baru.jpg'),
    ])->assertRedirect();

    $order->refresh();
    expect($order->status)->toBe('pending')
        ->and($order->payment_rejection_reason)->toBeNull()
        ->and($order->payment_proof)->not->toBe($oldProof);
    Storage::disk('private')->assertMissing($oldProof);
    Storage::disk('private')->assertExists($order->payment_proof);
});

it('shows configured payment instructions on an active order detail', function () {
    createPromoCartItem($this->buyer, $this->seller, 'tenun-songket', 100000, 1);
    $this->actingAs($this->buyer)->post(route('checkout.store'), [
        'shipping_address' => 'Jalan Uji 11, Banda Aceh',
        'destination_city' => 'Banda Aceh',
        'buyer_whatsapp' => '081234567890',
        'courier' => 'JNE',
        'payment_method' => 'transfer_bank',
        'payment_proof' => UploadedFile::fake()->image('proof.jpg'),
        ...checkoutAddressPayload($this->seller->id),
    ])->assertRedirect();
    $order = Order::firstOrFail();

    $this->get(route('orders.show', $order))
        ->assertOk()
        ->assertSee('Instruksi pembayaran')
        ->assertSee('Bank Aceh')
        ->assertSee('1234567890')
        ->assertDontSee('<h4 class="font-semibold text-ink">QRIS</h4>', false)
        ->assertSee('Batalkan pesanan');
});

it('keeps payment proofs private and serves them only to admins and the order owner', function () {
    createPromoCartItem($this->buyer, $this->seller, 'tenun-songket', 100000, 1);
    $this->actingAs($this->buyer)->post(route('checkout.store'), [
        'shipping_address' => 'Jalan Uji 5, Banda Aceh',
        'destination_city' => 'Banda Aceh',
        'buyer_whatsapp' => '081234567890',
        'courier' => 'JNE',
        'payment_method' => 'transfer_bank',
        'payment_proof' => UploadedFile::fake()->image('proof.jpg'),
        ...checkoutAddressPayload($this->seller->id),
    ])->assertRedirect();
    $order = Order::firstOrFail();
    $this->post(route('orders.payment.replace', $order), [
        'payment_proof' => UploadedFile::fake()->image('proof.jpg'),
    ])->assertRedirect();
    $order->refresh();

    $this->actingAs($this->buyer)
        ->get(route('orders.payment-proof', $order))
        ->assertOk();

    $otherBuyer = User::factory()->create(['role' => 'buyer']);
    $this->actingAs($otherBuyer)
        ->get(route('orders.payment-proof', $order))
        ->assertForbidden();
    $this->actingAs($this->buyer)
        ->get(route('admin.orders.payment-proof', $order))
        ->assertForbidden();

    $admin = User::factory()->create(['role' => 'admin']);
    $this->actingAs($admin)
        ->get(route('admin.orders.payment-proof', $order))
        ->assertOk();
});

it('migrates existing payment proofs from public storage to private storage', function () {
    createPromoCartItem($this->buyer, $this->seller, 'tenun-songket', 100000, 1);
    $this->actingAs($this->buyer)->post(route('checkout.store'), [
        'shipping_address' => 'Jalan Uji 10, Banda Aceh',
        'destination_city' => 'Banda Aceh',
        'buyer_whatsapp' => '081234567890',
        'courier' => 'JNE',
        'payment_method' => 'transfer_bank',
        'payment_proof' => UploadedFile::fake()->image('proof.jpg'),
        ...checkoutAddressPayload($this->seller->id),
    ])->assertRedirect();
    $order = Order::firstOrFail();
    $this->post(route('orders.payment.replace', $order), [
        'payment_proof' => UploadedFile::fake()->image('proof.jpg'),
    ])->assertRedirect();
    $order->refresh();
    $path = $order->payment_proof;
    $contents = Storage::disk('private')->get($path);
    Storage::disk('private')->delete($path);
    Storage::disk('public')->put($path, $contents);

    $this->artisan('orders:secure-payment-proofs')->assertExitCode(0);

    Storage::disk('private')->assertExists($path);
    Storage::disk('public')->assertMissing($path);
});

it('restores stock and limited promo quota when the buyer cancels an unpaid order', function () {
    $product = createPromoCartItem($this->buyer, $this->seller, 'tenun-songket', 100000, 2);
    $this->actingAs($this->buyer)->post(route('checkout.store'), [
        'shipping_address' => 'Jalan Uji 6, Banda Aceh',
        'destination_city' => 'Banda Aceh',
        'buyer_whatsapp' => '081234567890',
        'courier' => 'JNE',
        'payment_method' => 'transfer_bank',
        'payment_proof' => UploadedFile::fake()->image('proof.jpg'),
        ...checkoutAddressPayload($this->seller->id),
    ])->assertRedirect();
    $order = Order::firstOrFail();

    $this->patch(route('orders.cancel', $order))->assertRedirect();

    expect($order->fresh()->status)->toBe('cancelled')
        ->and($product->fresh()->stock)->toBe(10)
        ->and(PromoCampaign::where('key', 'songket')->value('quota_remaining'))->toBe(12);

    $admin = User::factory()->create(['role' => 'admin']);
    $this->actingAs($admin)
        ->get(route('admin.orders.payment-proof', $order))
        ->assertForbidden();
});

it('does not allow another buyer to cancel an unpaid order', function () {
    $product = createPromoCartItem($this->buyer, $this->seller, 'tenun-songket', 100000, 1);
    $this->actingAs($this->buyer)->post(route('checkout.store'), [
        'shipping_address' => 'Jalan Uji 9, Banda Aceh',
        'destination_city' => 'Banda Aceh',
        'buyer_whatsapp' => '081234567890',
        'courier' => 'JNE',
        'payment_method' => 'transfer_bank',
        'payment_proof' => UploadedFile::fake()->image('proof.jpg'),
        ...checkoutAddressPayload($this->seller->id),
    ])->assertRedirect();
    $order = Order::firstOrFail();
    $otherBuyer = User::factory()->create(['role' => 'buyer']);

    $this->actingAs($otherBuyer)
        ->patch(route('orders.cancel', $order))
        ->assertForbidden();

    expect($order->fresh()->status)->toBe('pending')
        ->and($product->fresh()->stock)->toBe(9);
});

it('restores free-shipping quota when its unpaid order is cancelled', function () {
    createPromoCartItem($this->buyer, $this->seller, 'bordir', 100000, 2);
    $this->actingAs($this->buyer)->post(route('checkout.store'), [
        'shipping_address' => 'Jalan Uji 7, Banda Aceh',
        'destination_city' => 'Banda Aceh',
        'buyer_whatsapp' => '081234567890',
        'courier' => 'JNE',
        'payment_method' => 'transfer_bank',
        'payment_proof' => UploadedFile::fake()->image('proof.jpg'),
        ...checkoutAddressPayload($this->seller->id),
    ])->assertRedirect();
    $order = Order::firstOrFail();

    expect(PromoRedemption::where('order_id', $order->id)->exists())->toBeTrue();

    $this->patch(route('orders.cancel', $order))->assertRedirect();

    expect(PromoCampaign::where('key', 'bordir')->value('quota_remaining'))->toBe(100)
        ->and(PromoRedemption::where('order_id', $order->id)->exists())->toBeFalse();
});

it('expires unpaid orders and releases stock and promo reservations', function () {
    $product = createPromoCartItem($this->buyer, $this->seller, 'tenun-songket', 100000, 1);
    $this->actingAs($this->buyer)->post(route('checkout.store'), [
        'shipping_address' => 'Jalan Uji 8, Banda Aceh',
        'destination_city' => 'Banda Aceh',
        'buyer_whatsapp' => '081234567890',
        'courier' => 'JNE',
        'payment_method' => 'transfer_bank',
        'payment_proof' => UploadedFile::fake()->image('proof.jpg'),
        ...checkoutAddressPayload($this->seller->id),
    ])->assertRedirect();
    $order = Order::firstOrFail();
    $proofPath = $order->payment_proof;

    $this->travel(2)->days();
    $this->artisan('orders:expire-unpaid')->assertExitCode(0);

    expect($order->fresh()->status)->toBe('expired')
        ->and($product->fresh()->stock)->toBe(10)
        ->and(PromoCampaign::where('key', 'songket')->value('quota_remaining'))->toBe(12);
    expect($proofPath)->toBeNull();
});
