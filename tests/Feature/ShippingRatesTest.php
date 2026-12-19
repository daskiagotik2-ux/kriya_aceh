<?php

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\SellerProfile;
use App\Models\ShippingRate;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    config([
        'payments.bank.name' => 'Bank Aceh',
        'payments.bank.account_name' => 'Kriya Aceh',
        'payments.bank.account_number' => '1234567890',
    ]);
    $this->buyer = User::factory()->create(['role' => 'buyer']);
    $this->seller = SellerProfile::factory()->create(['status' => 'approved']);
    $category = Category::create(['name' => 'Ukiran Kayu', 'slug' => 'ukiran-kayu', 'icon' => '✦']);
    $this->product = Product::create([
        'seller_profile_id' => $this->seller->id,
        'category_id' => $category->id,
        'name' => 'Kotak Ukir',
        'slug' => 'kotak-ukir',
        'description' => 'Kotak ukir untuk pengujian pengiriman.',
        'material' => 'Kayu',
        'dimension' => '20 x 10 cm',
        'price' => 90000,
        'stock' => 5,
        'weight' => 1500,
        'is_active' => true,
        'is_demo' => false,
    ]);
    $cart = Cart::create(['user_id' => $this->buyer->id]);
    CartItem::create(['cart_id' => $cart->id, 'product_id' => $this->product->id, 'quantity' => 1]);
    Storage::fake('private');
});

it('calculates the first kilogram and each additional kilogram', function () {
    $rate = ShippingRate::create([
        'destination_city' => 'Banda Aceh',
        'courier' => 'JNE',
        'first_kg_fee' => 15000,
        'additional_kg_fee' => 5000,
    ]);

    expect($rate->quote(1000))->toBe(15000)
        ->and($rate->quote(1001))->toBe(20000)
        ->and($rate->quote(3000))->toBe(25000);
});

it('lets only admins manage shipping rates', function () {
    $this->actingAs($this->buyer)
        ->get(route('admin.shipping-rates.index'))
        ->assertForbidden();

    $admin = User::factory()->create(['role' => 'admin']);
    $this->actingAs($admin)
        ->get(route('admin.shipping-rates.index'))
        ->assertOk()
        ->assertSee('Tarif pengiriman');
    $this->get(route('admin.shipping-rates.create'))->assertOk();

    $this->post(route('admin.shipping-rates.store'), [
        'destination_city' => 'Banda Aceh',
        'courier' => 'JNE',
        'first_kg_fee' => 15000,
        'additional_kg_fee' => 5000,
        'is_active' => '1',
    ])->assertRedirect(route('admin.shipping-rates.index'));

    $rate = ShippingRate::where('destination_city', 'Banda Aceh')->where('courier', 'JNE')->firstOrFail();
    $this->get(route('admin.shipping-rates.edit', $rate))->assertOk();
    $this->put(route('admin.shipping-rates.update', $rate), [
        'destination_city' => 'Banda Aceh',
        'courier' => 'JNE',
        'first_kg_fee' => 16000,
        'additional_kg_fee' => 6000,
        'is_active' => '1',
    ])->assertRedirect(route('admin.shipping-rates.index'));

    expect($rate->fresh()->first_kg_fee)->toBe(16000);
});

it('uses the configured shipping method fee and saves the destination snapshot', function () {
    $rate = ShippingRate::create([
        'destination_city' => 'Lhokseumawe',
        'courier' => 'JNE',
        'first_kg_fee' => 26000,
        'additional_kg_fee' => 7000,
    ]);

    $this->actingAs($this->buyer)->post(route('checkout.store'), [
        'shipping_address' => 'Jalan Uji, Lhokseumawe',
        'destination_city' => 'Lhokseumawe',
        'buyer_whatsapp' => '081234567890',
        'courier' => 'JNE',
        'payment_method' => 'transfer_bank',
        'payment_proof' => UploadedFile::fake()->image('proof.jpg'),
        ...checkoutAddressPayload($this->seller->id, 'Lhokseumawe'),
    ])->assertRedirect();

    $order = Order::firstOrFail();
    expect($order->shipping_cost)->toBe(15000)
        ->and($order->shipping_city)->toBe('Lhokseumawe')
        ->and($order->shipping_weight_grams)->toBe(1500)
        ->and($order->shipping_first_kg_fee)->toBe(15000)
        ->and($order->shipping_additional_kg_fee)->toBe(0)
        ->and($order->shipping_rate_id)->toBeNull();

    $this->get(route('orders.show', $order))->assertOk()->assertSee('Lhokseumawe');
});

it('rejects a shipping method that is not configured', function () {
    ShippingRate::create([
        'destination_city' => 'Lhokseumawe',
        'courier' => 'J&T',
        'first_kg_fee' => 26000,
        'additional_kg_fee' => 7000,
    ]);

    $this->actingAs($this->buyer)
        ->from(route('checkout.index'))
        ->post(route('checkout.store'), [
            'shipping_address' => 'Jalan Uji, Lhokseumawe',
            'destination_city' => 'Lhokseumawe',
            'buyer_whatsapp' => '081234567890',
            'courier' => 'JNE',
            'payment_method' => 'transfer_bank',
            'payment_proof' => UploadedFile::fake()->image('proof.jpg'),
            ...checkoutAddressPayload($this->seller->id, 'Lhokseumawe'),
            'shipping_method' => [$this->seller->id => 'overnight'],
        ])
        ->assertSessionHasErrors("shipping_method.{$this->seller->id}");

    expect(Order::count())->toBe(0);
});
