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
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;

function accountLifecycleProduct(SellerProfile $seller, int $stock = 5): Product
{
    $category = Category::create([
        'name' => 'Anyaman Uji',
        'slug' => 'anyaman-uji',
        'icon' => '✦',
    ]);

    return Product::create([
        'seller_profile_id' => $seller->id,
        'category_id' => $category->id,
        'name' => 'Tas Anyaman Uji',
        'slug' => 'tas-anyaman-uji-'.$seller->id,
        'description' => 'Produk untuk pengujian akun.',
        'material' => 'Pandan',
        'dimension' => '20 x 10 cm',
        'price' => 100000,
        'stock' => $stock,
        'weight' => 500,
        'is_active' => true,
        'is_demo' => false,
    ]);
}

it('requires the login arithmetic captcha and immediately authenticates new registrations', function () {
    Notification::fake();
    $user = User::factory()->create([
        'email' => 'akun-baru@example.test',
        'password' => 'Password123!',
    ]);

    $this->get(route('login'))->assertOk();
    $loginAnswer = session('auth_captcha_answer');
    $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'Password123!',
        'captcha_answer' => $loginAnswer + 1,
    ])->assertSessionHasErrors('captcha_answer');
    $this->assertGuest();

    $this->get(route('register'))->assertOk();
    $registerAnswer = session('auth_captcha_answer');
    $this->post(route('register'), [
        'name' => 'Akun Baru',
        'email' => 'akun-terverifikasi@example.test',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
        'captcha_answer' => $registerAnswer,
    ])->assertRedirect(route('dashboard'));

    $registeredUser = User::where('email', 'akun-terverifikasi@example.test')->firstOrFail();
    $this->assertAuthenticatedAs($registeredUser);
    Notification::assertNothingSent();
    $this->get(route('seller.apply'))->assertOk();
    $this->get('/verify-email')->assertNotFound();
});

it('merges a guest cart into the account cart on successful login', function () {
    config(['session.driver' => 'file']);
    $seller = SellerProfile::factory()->create(['status' => 'approved']);
    $product = accountLifecycleProduct($seller, stock: 5);
    $user = User::factory()->create([
        'email' => 'cart-owner@example.test',
        'password' => 'Password123!',
        'role' => 'buyer',
    ]);
    $userCart = Cart::create(['user_id' => $user->id]);
    CartItem::create(['cart_id' => $userCart->id, 'product_id' => $product->id, 'quantity' => 1]);

    $cartResponse = $this->post(route('cart.store', $product), ['quantity' => 2])->assertRedirect(route('cart.index'));
    $guestCart = Cart::whereNotNull('session_id')->firstOrFail();
    $sessionCookieName = config('session.cookie');
    $sessionCookie = collect($cartResponse->headers->getCookies())
        ->first(fn ($cookie) => $cookie->getName() === $sessionCookieName)
        ->getValue();

    $loginPage = $this->withUnencryptedCookie($sessionCookieName, $sessionCookie)
        ->get(route('login'))
        ->assertOk();
    $loginCookie = collect($loginPage->headers->getCookies())
        ->first(fn ($cookie) => $cookie->getName() === $sessionCookieName)
        ->getValue();
    $loginResponse = $this->withUnencryptedCookie($sessionCookieName, $loginCookie)->post(route('login'), [
        'email' => $user->email,
        'password' => 'Password123!',
        'captcha_answer' => session('auth_captcha_answer'),
    ]);
    $loginResponse->assertRedirect(route('dashboard'))
        ->assertSessionHas('success', 'Keranjang tamu berhasil digabung dengan keranjang akun.');

    expect($userCart->items()->where('product_id', $product->id)->value('quantity'))->toBe(3)
        ->and(Cart::find($guestCart->id))->toBeNull();
});

it('caps merged cart quantities at available stock', function () {
    config(['session.driver' => 'file']);
    $seller = SellerProfile::factory()->create(['status' => 'approved']);
    $product = accountLifecycleProduct($seller, stock: 3);
    $user = User::factory()->create([
        'email' => 'cart-stock-owner@example.test',
        'password' => 'Password123!',
    ]);
    $userCart = Cart::create(['user_id' => $user->id]);
    CartItem::create(['cart_id' => $userCart->id, 'product_id' => $product->id, 'quantity' => 2]);

    $cartResponse = $this->post(route('cart.store', $product), ['quantity' => 3])->assertRedirect();
    $sessionCookieName = config('session.cookie');
    $sessionCookie = collect($cartResponse->headers->getCookies())
        ->first(fn ($cookie) => $cookie->getName() === $sessionCookieName)
        ->getValue();
    $loginPage = $this->withUnencryptedCookie($sessionCookieName, $sessionCookie)->get(route('login'));
    $loginCookie = collect($loginPage->headers->getCookies())
        ->first(fn ($cookie) => $cookie->getName() === $sessionCookieName)
        ->getValue();

    $this->withUnencryptedCookie($sessionCookieName, $loginCookie)->post(route('login'), [
        'email' => $user->email,
        'password' => 'Password123!',
        'captcha_answer' => session('auth_captcha_answer'),
    ])->assertRedirect(route('dashboard'))
        ->assertSessionHas('warning');

    expect($userCart->items()->where('product_id', $product->id)->value('quantity'))->toBe(3);
});

it('allows sellers to checkout and view their purchases as buyers', function () {
    Storage::fake('private');
    config([
        'payments.bank.name' => 'Bank Aceh',
        'payments.bank.account_name' => 'Kriya Aceh',
        'payments.bank.account_number' => '1234567890',
    ]);
    $sellerUser = User::factory()->create(['role' => 'seller']);
    $seller = SellerProfile::factory()->create([
        'user_id' => $sellerUser->id,
        'status' => 'approved',
    ]);
    $product = accountLifecycleProduct($seller);
    $cart = Cart::create(['user_id' => $sellerUser->id]);
    CartItem::create(['cart_id' => $cart->id, 'product_id' => $product->id, 'quantity' => 1]);
    ShippingRate::create([
        'destination_city' => 'Banda Aceh',
        'courier' => 'JNE',
        'first_kg_fee' => 15000,
        'additional_kg_fee' => 5000,
    ]);

    $this->actingAs($sellerUser)->get(route('checkout.index'))->assertOk();
    $this->post(route('checkout.store'), [
        'shipping_address' => 'Jalan Uji 1, Banda Aceh',
        'destination_city' => 'Banda Aceh',
        'buyer_whatsapp' => '081234567890',
        'courier' => 'JNE',
        'payment_method' => 'transfer_bank',
        'payment_proof' => UploadedFile::fake()->image('proof.jpg'),
        ...checkoutAddressPayload($seller->id),
    ])->assertRedirect();

    $order = Order::firstOrFail();
    expect($order->user_id)->toBe($sellerUser->id);
    $this->get(route('orders.index'))->assertOk();
    $this->get(route('orders.show', $order))->assertOk();
});

it('lets a rejected seller correct the application and resubmit it', function () {
    $user = User::factory()->create(['role' => 'seller']);
    $seller = SellerProfile::factory()->create([
        'user_id' => $user->id,
        'status' => 'rejected',
        'rejection_reason' => 'Mohon lengkapi deskripsi toko.',
    ]);

    $this->actingAs($user)->get(route('seller.apply'))
        ->assertOk()
        ->assertSee('Mohon lengkapi deskripsi toko.')
        ->assertSee('Kirim ulang pendaftaran toko');

    $this->post(route('seller.apply.store'), [
        'shop_name' => 'Karya Uji Diperbarui',
        'city' => 'Banda Aceh',
        'whatsapp' => '+62 812-3456-7890',
        'description' => 'Deskripsi yang sudah dilengkapi.',
        'story' => 'Cerita pengrajin.',
    ])->assertRedirect(route('seller.dashboard'));

    expect($seller->fresh()->status)->toBe('pending')
        ->and($seller->fresh()->rejection_reason)->toBeNull()
        ->and($seller->fresh()->shop_name)->toBe('Karya Uji Diperbarui')
        ->and(SellerProfile::where('user_id', $user->id)->count())->toBe(1);
});

it('requires an admin rejection reason and stores it for the seller', function () {
    Notification::fake();
    $admin = User::factory()->create(['role' => 'admin']);
    $seller = SellerProfile::factory()->create(['status' => 'pending']);

    $this->actingAs($admin)
        ->from(route('admin.sellers.show', $seller))
        ->patch(route('admin.sellers.update', $seller), ['status' => 'rejected'])
        ->assertSessionHasErrors('rejection_reason');

    $this->patch(route('admin.sellers.update', $seller), [
        'status' => 'rejected',
        'rejection_reason' => 'Mohon unggah dokumen usaha yang jelas.',
    ])->assertRedirect(route('admin.sellers.index'));

    expect($seller->fresh()->status)->toBe('rejected')
        ->and($seller->fresh()->rejection_reason)->toBe('Mohon unggah dokumen usaha yang jelas.');
});

it('throttles repeated registration attempts', function () {
    for ($attempt = 0; $attempt < 5; $attempt++) {
        $this->post(route('register'), [])->assertSessionHasErrors();
    }

    $this->post(route('register'), [])->assertTooManyRequests();
});
