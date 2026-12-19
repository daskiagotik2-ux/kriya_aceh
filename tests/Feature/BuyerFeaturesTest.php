<?php

use App\Models\Address;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\SellerProfile;
use App\Models\ShippingRate;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    config([
        'payments.bank.name' => 'Bank Aceh',
        'payments.bank.account_name' => 'Kriya Aceh',
        'payments.bank.account_number' => '1234567890',
    ]);
    $this->buyer = User::factory()->create(['role' => 'buyer']);
    $this->seller = SellerProfile::factory()->create(['status' => 'approved', 'city' => 'Banda Aceh']);
    $this->product = Product::factory()->create([
        'seller_profile_id' => $this->seller->id,
        'name' => 'Anyaman Rotan Pidie',
        'slug' => 'anyaman-rotan-pidie',
        'material' => 'Rotan',
    ]);
});

function createBuyerFeatureReview(User $buyer, SellerProfile $seller, Product $product, int $rating, string $code): void
{
    $order = Order::create([
        'order_code' => $code,
        'user_id' => $buyer->id,
        'seller_profile_id' => $seller->id,
        'total' => $product->price,
        'status' => 'completed',
        'payment_method' => 'transfer_bank',
        'shipping_address' => 'Banda Aceh',
        'courier' => 'JNE',
    ]);

    Review::create([
        'user_id' => $buyer->id,
        'product_id' => $product->id,
        'order_id' => $order->id,
        'rating' => $rating,
        'comment' => 'Karya yang bagus.',
    ]);
}

it('saves wishlist items and prevents another shopper from removing them', function () {
    $this->actingAs($this->buyer)
        ->post(route('wishlists.store', $this->product))
        ->assertRedirect();

    $this->actingAs($this->buyer)
        ->post(route('wishlists.store', $this->product))
        ->assertRedirect();

    $this->assertDatabaseCount('wishlists', 1);
    $this->actingAs($this->buyer)->get(route('wishlists.index'))
        ->assertOk()
        ->assertSee($this->product->name);

    $otherBuyer = User::factory()->create(['role' => 'buyer']);
    $this->actingAs($otherBuyer)
        ->delete(route('wishlists.destroy', $this->product))
        ->assertNotFound();

    $this->assertDatabaseCount('wishlists', 1);
});

it('manages owned addresses and rejects cross-account edits', function () {
    $payload = [
        'label' => 'Rumah',
        'recipient_name' => 'Aisyah',
        'phone' => '081234567890',
        'address_line' => 'Jl. Teuku Umar No. 10',
        'city' => 'Banda Aceh',
        'province' => 'Aceh',
        'postal_code' => '23111',
        'is_default' => true,
    ];

    $this->actingAs($this->buyer)
        ->post(route('addresses.store'), $payload)
        ->assertRedirect();

    $address = Address::firstOrFail();
    expect($address->is_default)->toBeTrue();
    expect($address->full_address)->toBe('Jl. Teuku Umar No. 10, Banda Aceh, Aceh, 23111');

    $otherBuyer = User::factory()->create(['role' => 'buyer']);
    $this->actingAs($otherBuyer)
        ->patch(route('addresses.update', $address), $payload)
        ->assertForbidden();

    $this->actingAs($this->buyer)
        ->get(route('addresses.index'))
        ->assertOk()
        ->assertSee('Rumah');
});

it('records and updates the signed-in shopper product view history', function () {
    $this->actingAs($this->buyer)->get(route('products.show', $this->product))->assertOk();
    $this->travel(2)->minutes();
    $this->actingAs($this->buyer)->get(route('products.show', $this->product))->assertOk();

    $this->assertDatabaseCount('product_views', 1);
    $this->actingAs($this->buyer)
        ->get(route('products.history'))
        ->assertOk()
        ->assertSee($this->product->name);
});

it('filters by material, seller location, and the average review rating', function () {
    Notification::fake();
    createBuyerFeatureReview($this->buyer, $this->seller, $this->product, 5, 'KA-RATING-001');

    $otherSeller = SellerProfile::factory()->create(['status' => 'approved', 'city' => 'Pidie']);
    $otherProduct = Product::factory()->create([
        'seller_profile_id' => $otherSeller->id,
        'name' => 'Anyaman Perak',
        'slug' => 'anyaman-perak',
        'material' => 'Perak',
    ]);
    createBuyerFeatureReview($this->buyer, $otherSeller, $otherProduct, 3, 'KA-RATING-002');

    $this->get(route('products.index', [
        'material' => 'Rotan',
        'city' => 'Banda Aceh',
        'min_rating' => 4.5,
    ]))
        ->assertOk()
        ->assertSee($this->product->name)
        ->assertDontSee($otherProduct->name);
});

it('returns safe product suggestions and renders a product share control', function () {
    $this->get(route('products.suggest', ['q' => 'Anyaman']))
        ->assertOk()
        ->assertJsonPath('0.name', $this->product->name);

    $this->get(route('products.show', $this->product))
        ->assertOk()
        ->assertSee('data-share-product', false)
        ->assertSee('Bagikan produk');
});

it('uses an owned saved address when creating checkout orders', function () {
    Storage::fake('private');
    Notification::fake();
    ShippingRate::create([
        'destination_city' => 'Banda Aceh',
        'courier' => 'JNE',
        'first_kg_fee' => 15000,
        'additional_kg_fee' => 5000,
    ]);
    $address = $this->buyer->addresses()->create([
        'label' => 'Rumah',
        'recipient_name' => 'Aisyah',
        'phone' => '081234567890',
        'address_line' => 'Jl. Teuku Umar No. 10',
        'city' => 'Banda Aceh',
        'province' => 'Aceh',
        'postal_code' => '23111',
        'is_default' => true,
    ]);
    $cart = Cart::create(['user_id' => $this->buyer->id]);
    CartItem::create(['cart_id' => $cart->id, 'product_id' => $this->product->id, 'quantity' => 1]);

    $this->actingAs($this->buyer)
        ->post(route('checkout.store'), [
            'buyer_whatsapp' => $address->phone,
            'saved_address_id' => $address->id,
            'destination_city' => 'Banda Aceh',
            'courier' => 'JNE',
            'payment_method' => 'transfer_bank',
            'payment_proof' => UploadedFile::fake()->image('proof.jpg'),
            'shipping_address' => $address->address_line,
            ...checkoutAddressPayload($this->seller->id),
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('orders', [
        'user_id' => $this->buyer->id,
        'shipping_address' => 'Jl. Teuku Umar No. 10',
        'shipping_province' => 'Aceh',
        'shipping_city' => 'Banda Aceh',
    ]);
});
