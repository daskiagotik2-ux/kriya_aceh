<?php

use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Review;
use App\Models\SellerProfile;
use App\Models\ShippingRate;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

function createSellerFeatureCategory(string $suffix = 'general'): Category
{
    return Category::create([
        'name' => 'Kategori '.$suffix,
        'slug' => 'kategori-'.$suffix,
        'icon' => '✦',
    ]);
}

function createSellerFeatureOrder(SellerProfile $seller, User $buyer, Product $product, string $code, string $status = 'processed'): Order
{
    $order = Order::create([
        'order_code' => $code,
        'user_id' => $buyer->id,
        'seller_profile_id' => $seller->id,
        'total' => $product->price,
        'status' => $status,
        'payment_method' => 'transfer_bank',
        'shipping_address' => 'Jalan Uji, Banda Aceh',
        'courier' => 'JNE',
        'buyer_name' => $buyer->name,
        'buyer_whatsapp' => '081234567890',
    ]);
    $order->items()->create([
        'product_id' => $product->id,
        'product_name' => $product->name,
        'quantity' => 1,
        'price' => $product->price,
    ]);

    return $order;
}

it('guides buyers and pending sellers instead of showing an unauthorized product page', function () {
    $buyer = User::factory()->create(['role' => 'buyer']);

    $this->actingAs($buyer)
        ->get(route('seller.products.index'))
        ->assertRedirect(route('seller.apply'));

    $seller = SellerProfile::factory()->create(['status' => 'pending']);

    $this->actingAs($seller->user)
        ->get(route('seller.products.index'))
        ->assertOk()
        ->assertSee('Toko sedang ditinjau admin');

    $this->get(route('seller.products.create'))
        ->assertOk()
        ->assertSee('Setelah toko disetujui');

    $this->post(route('seller.products.store'), [])
        ->assertForbidden();
});

it('opens product creation automatically for an approved seller with no products', function () {
    $seller = SellerProfile::factory()->create(['status' => 'approved']);

    $this->actingAs($seller->user)
        ->get(route('seller.dashboard'))
        ->assertRedirect(route('seller.products.create'));

    $this->get(route('seller.products.create'))
        ->assertOk()
        ->assertSee('Tambah produk');
});

it('creates products with active seller discounts and distinct variants', function () {
    Storage::fake('public');
    $seller = SellerProfile::factory()->create(['status' => 'approved']);
    $category = createSellerFeatureCategory('product-form');

    $this->actingAs($seller->user)->post(route('seller.products.store'), [
        'category_id' => $category->id,
        'name' => 'Tas Anyaman Variasi',
        'description' => 'Tas hasil anyaman tangan.',
        'material' => 'Pandan',
        'dimension' => '20 x 15 cm',
        'price' => '200.000',
        'stock' => 8,
        'weight' => 500,
        'discount_percent' => 20,
        'variants' => [
            ['size' => 'Kecil', 'color' => 'Merah'],
            ['size' => 'Besar', 'color' => 'Merah'],
            ['size' => '', 'color' => ''],
        ],
        'images' => [UploadedFile::fake()->image('tas.jpg')],
    ])->assertRedirect(route('seller.products.index'));

    $product = Product::where('name', 'Tas Anyaman Variasi')->firstOrFail();
    $image = $product->images()->firstOrFail();
    $thumbnailInfo = getimagesizefromstring(Storage::disk('public')->get($image->thumbnail_path));
    expect($product->discount_percent)->toBe(20)
        ->and($product->discountedPrice())->toBe(160000)
        ->and($product->is_active)->toBeTrue()
        ->and($product->variants()->count())->toBe(2)
        ->and(Str::endsWith($image->path, '.webp'))->toBeTrue()
        ->and(Str::endsWith($image->thumbnail_path, '.webp'))->toBeTrue()
        ->and($thumbnailInfo['mime'])->toBe('image/webp')
        ->and($thumbnailInfo[0])->toBeLessThanOrEqual(640)
        ->and($thumbnailInfo[1])->toBeLessThanOrEqual(640);
});

it('accepts grouped product prices and rejects decimal amounts', function () {
    Storage::fake('public');
    $seller = SellerProfile::factory()->create(['status' => 'approved']);
    $category = createSellerFeatureCategory('grouped-price');

    $this->actingAs($seller->user)->post(route('seller.products.store'), [
        'category_id' => $category->id,
        'name' => 'Kerajinan Harga Format',
        'description' => 'Produk untuk menguji format harga.',
        'price' => '1,234,567',
        'stock' => 1,
        'weight' => 500,
        'images' => [UploadedFile::fake()->image('produk.jpg')],
    ])->assertRedirect(route('seller.products.index'));

    expect(Product::where('name', 'Kerajinan Harga Format')->value('price'))->toBe(1234567);

    $this->post(route('seller.products.store'), [
        'category_id' => $category->id,
        'name' => 'Kerajinan Harga Desimal',
        'description' => 'Produk dengan harga desimal tidak valid.',
        'price' => '1234.56',
        'stock' => 1,
        'weight' => 500,
        'images' => [UploadedFile::fake()->image('produk-desimal.jpg')],
    ])->assertSessionHasErrors('price');
});

it('makes the first newly uploaded product image the primary image', function () {
    Storage::fake('public');
    $seller = SellerProfile::factory()->create(['status' => 'approved']);
    $category = createSellerFeatureCategory('product-image-update');
    $product = Product::factory()->create([
        'seller_profile_id' => $seller->id,
        'category_id' => $category->id,
    ]);
    $oldImage = ProductImage::create([
        'product_id' => $product->id,
        'path' => 'products/old-image.webp',
        'thumbnail_path' => 'products/thumbnails/old-image.webp',
        'is_primary' => true,
    ]);

    $this->actingAs($seller->user)->put(route('seller.products.update', $product), [
        'category_id' => $category->id,
        'name' => $product->getRawOriginal('name'),
        'description' => $product->getRawOriginal('description'),
        'price' => $product->price,
        'stock' => $product->stock,
        'weight' => $product->weight,
        'existing_images' => [$oldImage->id],
        'images' => [UploadedFile::fake()->image('foto-baru.jpg')],
    ])->assertRedirect(route('seller.products.index'));

    $oldImage->refresh();
    $newImage = $product->images()->where('is_primary', true)->firstOrFail();
    expect($oldImage->is_primary)->toBeFalse()
        ->and($newImage->id)->not->toBe($oldImage->id)
        ->and(Str::endsWith($newImage->path, '.webp'))->toBeTrue();
    Storage::disk('public')->assertExists($newImage->path);
});

it('saves selected product photos immediately and returns their display URL', function () {
    Storage::fake('public');
    $seller = SellerProfile::factory()->create(['status' => 'approved']);
    $otherSeller = SellerProfile::factory()->create(['status' => 'approved']);
    $category = createSellerFeatureCategory('instant-product-image');
    $product = Product::factory()->create([
        'seller_profile_id' => $seller->id,
        'category_id' => $category->id,
    ]);

    $this->actingAs($otherSeller->user)
        ->postJson(route('seller.products.images.store', $product), [
            'image' => UploadedFile::fake()->image('tidak-berwenang.jpg'),
        ])
        ->assertForbidden();

    $response = $this->actingAs($seller->user)
        ->postJson(route('seller.products.images.store', $product), [
            'image' => UploadedFile::fake()->image('foto-produk.jpg'),
            'is_primary' => true,
        ])
        ->assertCreated()
        ->assertJsonPath('primary', true);

    $image = ProductImage::where('product_id', $product->id)->firstOrFail();
    expect($response->json('url'))->toBe(asset('storage/'.$image->thumbnail_path));
    Storage::disk('public')->assertExists($image->path);
    Storage::disk('public')->assertExists($image->thumbnail_path);
});

it('requires a selected variant and snapshots it into checkout order items', function () {
    Storage::fake('private');
    Notification::fake();
    $buyer = User::factory()->create(['role' => 'buyer']);
    $seller = SellerProfile::factory()->create(['status' => 'approved']);
    $product = Product::factory()->create([
        'seller_profile_id' => $seller->id,
        'category_id' => createSellerFeatureCategory('variant-checkout')->id,
        'price' => 100000,
        'stock' => 5,
    ]);
    $variant = $product->variants()->create(['size' => 'Sedang', 'color' => 'Biru']);
    $this->get(route('products.show', $product))
        ->assertOk()
        ->assertSee('Pilih variasi')
        ->assertSee('product_variant_id', false);
    $this->actingAs($buyer)
        ->post(route('cart.store', $product), ['quantity' => 1])
        ->assertSessionHasErrors('product_variant_id');

    $this->post(route('cart.store', $product), [
        'quantity' => 1,
        'product_variant_id' => $variant->id,
    ])->assertRedirect(route('cart.index'));
    $this->get(route('cart.index'))->assertOk()->assertSee($variant->label);

    ShippingRate::create([
        'destination_city' => 'Banda Aceh',
        'courier' => 'JNE',
        'first_kg_fee' => 15000,
        'additional_kg_fee' => 5000,
    ]);
    $this->post(route('checkout.store'), [
        'shipping_address' => 'Jalan Uji, Banda Aceh',
        'destination_city' => 'Banda Aceh',
        'buyer_whatsapp' => '081234567890',
        'courier' => 'JNE',
        'payment_method' => 'cod',
        ...checkoutAddressPayload($seller->id),
    ])->assertRedirect()->assertSessionHasNoErrors();

    expect(OrderItem::firstOrFail()->variant_label)->toBe('Ukuran: Sedang · Warna: Biru')
        ->and($product->fresh()->stock)->toBe(4)
        ->and(Cart::where('user_id', $buyer->id)->first()->items)->toBeEmpty();

    $cart = Cart::where('user_id', $buyer->id)->firstOrFail();
    $otherVariant = $product->variants()->create(['size' => 'Besar', 'color' => 'Biru']);
    $cart->items()->create(['product_id' => $product->id, 'product_variant_id' => $variant->id, 'quantity' => 3]);
    $cart->items()->create(['product_id' => $product->id, 'product_variant_id' => $otherVariant->id, 'quantity' => 2]);

    $this->post(route('checkout.store'), [
        'shipping_address' => 'Jalan Uji, Banda Aceh',
        'destination_city' => 'Banda Aceh',
        'buyer_whatsapp' => '081234567890',
        'courier' => 'JNE',
        'payment_method' => 'cod',
        ...checkoutAddressPayload($seller->id),
    ])->assertStatus(422);

    expect(Order::count())->toBe(1)
        ->and($product->fresh()->stock)->toBe(4);
});

it('updates multiple owned product stocks but rejects another seller product', function () {
    $seller = SellerProfile::factory()->create(['status' => 'approved']);
    $otherSeller = SellerProfile::factory()->create(['status' => 'approved']);
    $category = createSellerFeatureCategory('bulk-stock');
    $ownProduct = Product::factory()->create(['seller_profile_id' => $seller->id, 'category_id' => $category->id, 'stock' => 5]);
    $otherProduct = Product::factory()->create(['seller_profile_id' => $otherSeller->id, 'category_id' => $category->id, 'stock' => 9]);

    $this->actingAs($seller->user)
        ->get(route('seller.products.index'))
        ->assertOk()
        ->assertSee('Simpan semua stok');
    $this->actingAs($seller->user)
        ->patch(route('seller.products.bulk-stock'), ['stocks' => [$ownProduct->id => 12]])
        ->assertRedirect();

    expect($ownProduct->fresh()->stock)->toBe(12);

    $this->patch(route('seller.products.bulk-stock'), [
        'stocks' => [$ownProduct->id => 3, $otherProduct->id => 1],
    ])->assertNotFound();

    expect($ownProduct->fresh()->stock)->toBe(12)
        ->and($otherProduct->fresh()->stock)->toBe(9);
});

it('allows sellers to reply only to their own reviews and download their shipping labels', function () {
    $seller = SellerProfile::factory()->create(['status' => 'approved']);
    $otherSeller = SellerProfile::factory()->create(['status' => 'approved']);
    $buyer = User::factory()->create(['role' => 'buyer']);
    $category = createSellerFeatureCategory('review-reply');
    $product = Product::factory()->create(['seller_profile_id' => $seller->id, 'category_id' => $category->id]);
    $otherProduct = Product::factory()->create(['seller_profile_id' => $otherSeller->id, 'category_id' => $category->id]);
    $order = createSellerFeatureOrder($seller, $buyer, $product, 'KA-SELLER-LABEL-001');
    $otherOrder = createSellerFeatureOrder($otherSeller, $buyer, $otherProduct, 'KA-SELLER-LABEL-002');
    $review = Review::create([
        'user_id' => $buyer->id,
        'product_id' => $product->id,
        'order_id' => $order->id,
        'rating' => 5,
        'comment' => 'Karya sangat baik.',
    ]);
    $otherReview = Review::create([
        'user_id' => $buyer->id,
        'product_id' => $otherProduct->id,
        'order_id' => $otherOrder->id,
        'rating' => 4,
        'comment' => 'Rapi.',
    ]);

    $this->actingAs($seller->user)
        ->put(route('seller.reviews.reply', $review), ['seller_reply' => 'Terima kasih atas dukungannya.'])
        ->assertRedirect();

    $this->get(route('seller.reviews.index'))->assertOk()->assertSee($product->name);
    $this->get(route('seller.reports.index'))
        ->assertOk()
        ->assertSee('Penjualan enam bulan terakhir')
        ->assertSee('Produk terlaris');
    $this->put(route('seller.reviews.reply', $otherReview), ['seller_reply' => 'Balasan tidak berhak.'])
        ->assertForbidden();

    $this->get(route('seller.orders.label', $order))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');
    $this->get(route('seller.orders.label', $otherOrder))->assertForbidden();

    expect($review->fresh()->seller_reply)->toBe('Terima kasih atas dukungannya.')
        ->and($review->fresh()->seller_replied_at)->not->toBeNull();
});
