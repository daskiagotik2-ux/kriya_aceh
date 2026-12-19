<?php

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\SellerProfile;
use App\Models\ShippingRate;
use App\Models\SiteSetting;
use App\Models\User;
use App\Support\WhatsApp;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

test('home page shows seeded craft products', function () {
    $this->seed(DatabaseSeeder::class);
    $this->post(route('intro.enter'));

    $response = $this->get(route('home'));

    $response
        ->assertOk()
        ->assertSee('Tas Anyaman Pandan Pidie')
        ->assertSee('Jelajahi Kategori')
        ->assertSee('Temukan')
        ->assertSee('Seni')
        ->assertSee('Aceh.')
        ->assertSee('Jelajahi Koleksi')
        ->assertDontSee('Cerita Aceh')
        ->assertSee('Karya Unggulan')
        ->assertSee(asset('images/categories/tenun-songket.jpg'), false)
        ->assertSee(asset('images/categories/souvenir.svg'), false)
        ->assertSee('Kenali para pengrajinnya')
        ->assertSee(route('sellers.index'), false)
        ->assertSee('Cerita Kami')
        ->assertSee('Buatan Tangan')
        ->assertSee('Pengrajin Lokal')
        ->assertSee('Bergabung sebagai penjual')
        ->assertDontSee('â')
        ->assertDontSee('Karya terbaru')
        ->assertDontSee('Cara belanja di Kriya Aceh')
        ->assertDontSee('Join the Kriya Aceh Community');

    $response->assertSeeInOrder([
        'Anyaman & Rotan',
        'Tenun & Songket',
        'Bordir Aceh',
        'Souvenir Khas Aceh',
        'Ukiran Tradisional',
        'Gerabah & Dekorasi',
    ]);

    expect(substr_count($response->getContent(), 'data-category-card'))->toBe(6);
    $this->assertDatabaseCount('products', 16);
    $this->assertDatabaseCount('seller_profiles', 3);
    $this->assertDatabaseCount('categories', 8);
});

test('the root landing appears before the homepage on every visit', function () {
    SiteSetting::query()->findOrFail(1)->update([
        'background_music_path' => 'audio/ratoh-background.mp3',
    ]);

    $this->get(route('landing'))
        ->assertOk()
        ->assertSee('KRIYA ACEH')
        ->assertSee('THE ART OF ACEHNESE HERITAGE')
        ->assertSee('Setiap Karya')
        ->assertSee('Memiliki Cerita.')
        ->assertSee('MASUK KE WEBSITE')
        ->assertSee('Lewati Intro')
        ->assertSee(route('intro.enter'), false)
        ->assertSee('id="background-music-player" data-turbo-permanent', false)
        ->assertDontSee('Jelajahi Kategori');

    $this->post(route('intro.enter'))->assertRedirect(route('home'));

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Jelajahi Kategori')
        ->assertSee('data-is-home-page="true"', false)
        ->assertSee('data-landing-url="'.route('landing').'"', false)
        ->assertSee('id="background-music-player" data-turbo-permanent', false)
        ->assertDontSee('MASUK KE WEBSITE');

    $this->get(route('landing'))
        ->assertOk()
        ->assertSee('MASUK KE WEBSITE')
        ->assertDontSee('Jelajahi Kategori');
});

test('homepage background video uses the path saved in site settings and supports mobile playback', function () {
    SiteSetting::query()->findOrFail(1)->update([
        'hero_video_path' => 'videos/hero-background.mp4',
    ]);

    $this->post(route('intro.enter'));

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('<video', false)
        ->assertSee('data-hero-background-video', false)
        ->assertSee('playsinline', false)
        ->assertSee('muted', false)
        ->assertSee(asset('videos/hero-background.mp4'), false)
        ->assertDontSee('<img src="'.asset('images/kriya-aceh-hero.jpg').'" alt="" class="absolute inset-0', false)
        ->assertDontSee('poster="'.asset('images/kriya-aceh-hero.jpg').'"', false)
        ->assertSee('href="'.asset('videos/hero-background.mp4').'"', false)
        ->assertDontSee('youtube-nocookie.com/embed', false);

    expect(SiteSetting::query()->findOrFail(1)->hero_video_path)
        ->toBe('videos/hero-background.mp4');
});

test('background music uses the saved path across public and login pages', function () {
    SiteSetting::query()->findOrFail(1)->update([
        'background_music_path' => 'audio/ratoh-background.mp3',
    ]);

    $this->post(route('intro.enter'));

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('data-background-music-toggle', false)
        ->assertSee('<audio data-background-music preload="auto" aria-hidden="true"', false)
        ->assertSee('id="background-music-player" data-turbo-permanent', false)
        ->assertDontSee('<audio data-background-music preload="auto" loop', false)
        ->assertSee(route('media.background-music'), false);

    $this->get(route('login'))
        ->assertOk()
        ->assertSee('data-background-music-toggle', false)
        ->assertSee(route('media.background-music'), false);

    expect(SiteSetting::query()->findOrFail(1)->background_music_path)
        ->toBe('audio/ratoh-background.mp3');
});

test('background music stream supports byte ranges for seeking', function () {
    $fileSize = filesize(public_path('audio/ratoh-background.mp3'));

    $this->withHeader('Range', 'bytes=0-1023')
        ->get(route('media.background-music'))
        ->assertStatus(206)
        ->assertHeader('Content-Type', 'audio/mpeg')
        ->assertHeader('Content-Range', "bytes 0-1023/{$fileSize}");
});

test('seller directory lists shops and filters by name, location, and craft category', function () {
    $this->seed(DatabaseSeeder::class);
    $sellers = SellerProfile::with('user')->where('status', 'approved')->get();

    $directory = $this->get(route('sellers.index'))
        ->assertOk()
        ->assertSee('Jelajahi Pengrajin')
        ->assertSee('Temukan para pengrajin lokal dan karya terbaik dari berbagai daerah di Aceh.')
        ->assertSee('name="q"', false)
        ->assertSee('name="city"', false)
        ->assertSee('name="category"', false);

    foreach ($sellers as $seller) {
        $directory->assertSee($seller->shop_name)
            ->assertSee(route('sellers.show', $seller), false);
    }

    $seller = $sellers->first();
    $otherSeller = $sellers->firstWhere('id', '!=', $seller->id);

    $this->get(route('sellers.index', ['q' => $seller->user->name]))
        ->assertOk()
        ->assertSee($seller->shop_name)
        ->assertDontSee($otherSeller->shop_name);

    $this->get(route('sellers.index', ['city' => $seller->city]))
        ->assertOk()
        ->assertSee($seller->shop_name);

    $categorySeller = SellerProfile::where('status', 'approved')
        ->whereHas('products', fn ($products) => $products
            ->where('is_active', true)
            ->whereHas('category', fn ($category) => $category->where('slug', 'bordir')))
        ->firstOrFail();
    $nonCategorySeller = SellerProfile::where('status', 'approved')
        ->whereDoesntHave('products', fn ($products) => $products
            ->where('is_active', true)
            ->whereHas('category', fn ($category) => $category->where('slug', 'bordir')))
        ->firstOrFail();

    $this->get(route('sellers.index', ['category' => 'bordir']))
        ->assertOk()
        ->assertSee($categorySeller->shop_name)
        ->assertDontSee($nonCategorySeller->shop_name);
});

test('navbar renders the compact collection menu with catalogue filters', function () {
    $this->seed(DatabaseSeeder::class);
    $category = Category::where('slug', 'bordir')->firstOrFail();

    $this->get(route('categories.show', $category))
        ->assertOk()
        ->assertSee('aria-controls="nav-collections-desktop"', false)
        ->assertSee('aria-haspopup="menu"', false)
        ->assertSee('aria-current="page"', false)
        ->assertSee('role="menu"', false)
        ->assertSee('>Produk</a>', false)
        ->assertSee(route('products.index'), false)
        ->assertSee(route('products.index', ['category' => 'bordir']), false)
        ->assertSee('id="header-product-search-desktop"', false)
        ->assertSee('id="header-product-search-mobile"', false)
        ->assertSee(route('products.suggest'), false)
        ->assertSee('Semua Koleksi')
        ->assertSee('Aksesoris')
        ->assertDontSee('nav-category-toggle')
        ->assertSee('Bordir');

    $this->get(route('products.index'))
        ->assertOk()
        ->assertSee('>Produk</a>', false);
});

test('featured crafts carousel uses database products and working detail and cart routes', function () {
    $this->seed(DatabaseSeeder::class);
    $product = Product::withCount('reviews')->orderByDesc('reviews_count')->orderBy('id')->firstOrFail();
    $this->post(route('intro.enter'));

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Karya Unggulan')
        ->assertSee('data-featured-carousel', false)
        ->assertSee('data-carousel-slide', false)
        ->assertSee('data-carousel-prev', false)
        ->assertSee('data-carousel-next', false)
        ->assertSee(route('products.show', $product), false)
        ->assertSee(route('cart.store', $product), false)
        ->assertSee('data-carousel-dot="0"', false);
});

test('mobile bottom navigation links to available marketplace pages', function () {
    $this->post(route('intro.enter'));

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('aria-label="Navigasi bawah"', false)
        ->assertSee('data-route-index="0" data-active-index="0"', false)
        ->assertSee('Beranda')
        ->assertSee('Produk')
        ->assertSee('Cari')
        ->assertSee('Koleksi')
        ->assertSee('Keranjang')
        ->assertSee('Akun')
        ->assertSee('mobile-bottom-nav-label">Beranda</span>', false)
        ->assertSee('data-header-search-toggle', false)
        ->assertSee('aria-controls="header-search-mobile" aria-expanded="false"', false)
        ->assertSee('data-header-search-form', false)
        ->assertSee('id="header-product-search-mobile"', false)
        ->assertDontSee(route('products.index', ['focus' => 'search']).'#catalog-search', false)
        ->assertSee(route('products.index'), false)
        ->assertSee(route('cart.index'), false)
        ->assertDontSee('mobile-bottom-nav-badge', false);

    $this->get(route('products.index', ['focus' => 'search']))
        ->assertOk()
        ->assertSee('data-route-index="1" data-active-index="1"', false)
        ->assertSee('mobile-bottom-nav-label">Cari</span>', false);

    $this->get(route('products.index'))
        ->assertOk()
        ->assertSee('data-route-index="2" data-active-index="2"', false)
        ->assertSee('mobile-bottom-nav-label">Koleksi</span>', false);

    $this->get(route('cart.index'))
        ->assertOk()
        ->assertSee('data-route-index="3" data-active-index="3"', false);
});

test('buyer navbar displays the number of items in the cart', function () {
    $this->seed(DatabaseSeeder::class);
    $buyer = User::where('role', 'buyer')->firstOrFail();
    $product = Product::firstOrFail();

    $this->actingAs($buyer)
        ->post(route('cart.store', $product), ['quantity' => 2])
        ->assertRedirect(route('cart.index'));

    $this->post(route('intro.enter'));

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Keranjang, 2 produk')
        ->assertSee('mobile-bottom-nav-badge">2</span>', false);
});

test('account dropdown follows authentication and logout protects account pages', function () {
    $this->seed(DatabaseSeeder::class);
    $buyer = User::where('role', 'buyer')->firstOrFail();
    $this->post(route('intro.enter'));

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Selamat datang')
        ->assertSee('Masuk')
        ->assertSee('Daftar akun')
        ->assertDontSee('Pengaturan Akun');

    $this->actingAs($buyer)->get(route('home'))
        ->assertOk()
        ->assertSee('Selamat datang')
        ->assertSee($buyer->name)
        ->assertSee('Profil Saya')
        ->assertSee('Pesanan Saya')
        ->assertSee('Pengaturan Akun')
        ->assertSee('method="POST" action="'.route('logout').'"', false)
        ->assertSee('name="_token"', false);

    $this->get(route('profile.edit'))->assertOk();
    $this->post(route('logout'))->assertRedirect('/');
    $this->assertGuest();
    $this->get(route('orders.index'))->assertRedirect(route('login'));
    $this->get(route('profile.edit'))->assertRedirect(route('login'));
    $this->get(route('logout'))->assertMethodNotAllowed();
});

test('demo buyer can authenticate with seeded credentials', function () {
    $this->seed(DatabaseSeeder::class);

    $this->get(route('login'))->assertOk();
    $captchaAnswer = session('auth_captcha_answer');

    $this->post('/login', [
        'email' => 'pembeli1@kriyaaceh.test',
        'password' => 'Password123!',
        'captcha_answer' => $captchaAnswer,
    ])->assertRedirect(route('dashboard'));

    $this->assertAuthenticated();
});

test('login page renders the branded form and password visibility control', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('Preserving Heritage, Celebrating Craft')
        ->assertSee('Selamat datang')
        ->assertSee('Alamat Email')
        ->assertSee('Ingat Saya')
        ->assertSee('Lupa Kata Sandi?')
        ->assertSee('name="captcha_answer"', false)
        ->assertSee('placeholder="Masukkan jawaban di sini"', false)
        ->assertSee('Verifikasi keamanan')
        ->assertSee('Daftar Sekarang')
        ->assertSee('data-password-toggle', false)
        ->assertSee('images/kriya-aceh-hero.jpg');
});

test('registration page uses the branded auth layout and keeps all account fields', function () {
    $this->get(route('register'))
        ->assertOk()
        ->assertSee('<title>Buat Akun — Kriya Aceh</title>', false)
        ->assertSee('Preserving Heritage, Celebrating Craft')
        ->assertSee('Buat Akun')
        ->assertSee('name="name"', false)
        ->assertSee('name="email"', false)
        ->assertSee('name="phone"', false)
        ->assertSee('name="password"', false)
        ->assertSee('name="password_confirmation"', false)
        ->assertSee('name="captcha_answer"', false)
        ->assertSee('placeholder="Masukkan jawaban di sini"', false)
        ->assertSee('Daftar Sekarang')
        ->assertSee('data-password-toggle', false)
        ->assertSee(route('login'), false)
        ->assertSee('images/kriya-aceh-hero.jpg');
});

test('registration creates and signs in to a buyer account immediately', function () {
    $this->get(route('register'))->assertOk();
    $captchaAnswer = session('auth_captcha_answer');

    $this->post(route('register'), [
        'name' => 'Pembeli Baru',
        'email' => 'pembeli.baru@example.test',
        'phone' => '081234567890',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
        'captcha_answer' => $captchaAnswer,
    ])->assertRedirect(route('dashboard'));

    $user = User::where('email', 'pembeli.baru@example.test')->firstOrFail();

    expect($user->role)->toBe('buyer')
        ->and($user->phone)->toBe('081234567890');
    $this->assertAuthenticatedAs($user);
});

test('sellers can shop using the same cart as buyers', function () {
    $seller = User::factory()->create(['role' => 'seller']);

    $this->actingAs($seller)->get('/keranjang')->assertOk();
    $this->get('/checkout')->assertRedirect(route('cart.index'));
});

test('guests can open the cart without registering', function () {
    $this->get('/keranjang')->assertOk();
});

test('guests and buyers can reach order tracking from navigation', function () {
    $trackingUrl = route('orders.track');

    $this->get($trackingUrl)
        ->assertOk()
        ->assertSee($trackingUrl, false)
        ->assertSee('Lacak Pesanan');

    $buyer = User::factory()->create(['role' => 'buyer']);
    $this->actingAs($buyer)->get($trackingUrl)
        ->assertOk()
        ->assertSee($trackingUrl, false)
        ->assertSee('Lacak Pesanan');
});

test('cart page renders heritage styling and working quantity and checkout controls', function () {
    $this->seed(DatabaseSeeder::class);
    $buyer = User::where('role', 'buyer')->firstOrFail();
    $product = Product::firstOrFail();

    $this->actingAs($buyer)
        ->post(route('cart.store', $product), ['quantity' => 1])
        ->assertRedirect(route('cart.index'));

    $item = $buyer->cart->items()->firstOrFail();
    $this->patch(route('cart.update', $item), ['quantity' => 2])
        ->assertRedirect();
    expect($item->fresh()->quantity)->toBe(2);

    $this->get(route('cart.index'))
        ->assertOk()
        ->assertSee('Keranjang Belanja')
        ->assertSee('cart-page', false)
        ->assertSee('cart-house-art', false)
        ->assertSee('data-cart-select-all', false)
        ->assertSee('data-cart-item-checkbox', false)
        ->assertSee('data-quantity-step="-1"', false)
        ->assertSee('Ringkasan Belanja')
        ->assertSee('Ongkos Kirim')
        ->assertSee('Pilih semua untuk dihapus')
        ->assertSee('Semua produk di keranjang tetap akan masuk ke checkout.')
        ->assertSee('Subtotal setelah promo')
        ->assertSee('Total sementara')
        ->assertSee(route('checkout.index'), false);
});

test('buy now adds the selected product to the cart and opens checkout', function () {
    $this->seed(DatabaseSeeder::class);
    $buyer = User::where('role', 'buyer')->firstOrFail();
    $product = Product::firstOrFail();

    $this->get(route('products.show', $product))
        ->assertOk()
        ->assertSee('Beli Sekarang');

    $this->actingAs($buyer)
        ->post(route('cart.store', $product), [
            'quantity' => 1,
            'intent' => 'checkout',
        ])
        ->assertRedirect(route('checkout.index'));

    expect($buyer->cart->items()->where('product_id', $product->id)->value('quantity'))->toBe(1);
});

test('cart supports deleting selected products, clearing all, and protecting other carts', function () {
    $this->seed(DatabaseSeeder::class);
    $buyer = User::where('role', 'buyer')->firstOrFail();
    $products = Product::take(2)->get();

    foreach ($products as $product) {
        $this->actingAs($buyer)
            ->post(route('cart.store', $product), ['quantity' => 1])
            ->assertRedirect(route('cart.index'));
    }

    $selectedId = $buyer->cart->items()->orderBy('id')->value('id');
    $this->delete(route('cart.items.destroy'), ['item_ids' => [$selectedId]])
        ->assertRedirect();
    expect($buyer->cart->items()->count())->toBe(1);

    $foreignBuyer = User::factory()->create(['role' => 'buyer']);
    $foreignProduct = Product::skip(2)->firstOrFail();
    $this->actingAs($foreignBuyer)
        ->post(route('cart.store', $foreignProduct), ['quantity' => 1])
        ->assertRedirect(route('cart.index'));
    $foreignItemId = $foreignBuyer->cart->items()->value('id');

    $this->actingAs($buyer)
        ->delete(route('cart.items.destroy'), ['item_ids' => [$foreignItemId]])
        ->assertNotFound();
    expect($foreignBuyer->cart->items()->count())->toBe(1);

    $this->delete(route('cart.clear'))->assertRedirect();
    expect($buyer->cart->items()->count())->toBe(0);
});

test('contact form sends a message to the configured mailbox', function () {
    Mail::fake();
    config(['mail.contact_address' => 'contact@kriyaaceh.test']);

    $this->from('/kontak')->post('/kontak', [
        'name' => 'Dina',
        'email' => 'dina@example.test',
        'message' => 'Saya ingin mengetahui produk tenun.',
    ])->assertRedirect('/kontak')->assertSessionHas('success');
});

test('public catalog and detail pages render', function () {
    $this->seed(DatabaseSeeder::class);
    $product = Product::firstOrFail();
    $category = Category::firstOrFail();
    $seller = SellerProfile::firstOrFail();

    $this->get(route('products.index'))
        ->assertOk()
        ->assertSee('name="q"', false)
        ->assertSee('name="category"', false)
        ->assertSee('name="material"', false)
        ->assertSee('name="min_price"', false)
        ->assertSee('name="max_price"', false)
        ->assertSee('name="min_rating"', false)
        ->assertSee('name="city"', false)
        ->assertSee('name="sort"', false);
    $this->get(route('products.show', $product))
        ->assertOk()
        ->assertSee($product->name)
        ->assertSee(WhatsApp::link(
            $product->seller->whatsapp,
            "Halo {$product->seller->shop_name}, saya tertarik dengan produk *{$product->name}* (".route('products.show', $product).'). Apakah masih tersedia?'
        ));
    $this->get(route('categories.show', $category))->assertOk();
    $this->get(route('sellers.show', $seller))->assertOk()->assertSee($seller->shop_name);
});

test('seller all products link opens a catalog filtered to that seller', function () {
    $this->seed(DatabaseSeeder::class);
    $seller = SellerProfile::where('slug', 'pinto-craft')->firstOrFail();
    $sellerProduct = $seller->products()->firstOrFail();
    $otherProduct = Product::where('seller_profile_id', '!=', $seller->id)->firstOrFail();

    $this->get(route('sellers.show', $seller))
        ->assertOk()
        ->assertSee(route('products.index', ['seller' => $seller->slug]), false);

    $this->get(route('products.index', ['seller' => $seller->slug]))
        ->assertOk()
        ->assertSee($sellerProduct->name)
        ->assertDontSee($otherProduct->name)
        ->assertSee('name="seller" value="'.$seller->slug.'"', false)
        ->assertSee('Toko:')
        ->assertSee($seller->shop_name);
});

test('editorial pages render in Indonesian', function () {
    foreach (['/tentang', '/cara-belanja', '/cara-jualan', '/faq', '/kebijakan', '/kontak'] as $path) {
        $this->get($path)->assertOk();
    }

    $this->get('/faq')->assertSee('Pertanyaan yang sering diajukan')->assertSee('Bagaimana cara membayar pesanan?');
    $this->get('/kebijakan')
        ->assertSee('Syarat dan ketentuan')
        ->assertSee('Kebijakan privasi')
        ->assertDontSee('Draf untuk ditinjau');
});

test('about page presents the heritage story and links to the collection', function () {
    $this->get(route('pages.about'))
        ->assertOk()
        ->assertSee('TENTANG KRIYA ACEH')
        ->assertSee('Merawat warisan,')
        ->assertSee('Latar Belakang')
        ->assertSee('Keindahan Budaya')
        ->assertSee('Kualitas Terbaik')
        ->assertSee('Dukungan Pengrajin')
        ->assertSee('Keberlanjutan')
        ->assertSee('Inovasi')
        ->assertSee('Kepedulian')
        ->assertSee('Kerawang Gayo')
        ->assertSee(route('products.index'), false);
});

test('buyer and staff dashboards render for their roles', function () {
    $this->seed(DatabaseSeeder::class);
    $buyer = User::where('role', 'buyer')->firstOrFail();
    $this->actingAs($buyer)->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Buka Toko')
        ->assertSee(route('seller.apply'), false);
    $this->actingAs($buyer)->get('/keranjang')->assertOk();
    $this->get('/pesanan')->assertOk();

    $seller = User::where('role', 'seller')->firstOrFail();
    $this->actingAs($seller)->get('/seller')->assertOk();
    $this->get('/seller/products')->assertOk();
    $this->get('/seller/products/create')->assertOk();

    $admin = User::where('role', 'admin')->firstOrFail();
    $this->actingAs($admin)->get('/admin')->assertOk();
    $this->get('/admin/sellers')->assertOk();
    $this->get(route('admin.sellers.show', SellerProfile::firstOrFail()))->assertOk();
    $this->get('/admin/categories')->assertOk();
    $this->get('/admin/categories/create')->assertOk();
    $this->get('/admin/users')->assertOk();
    $this->get('/admin/orders')->assertOk();
    $this->get('/admin/reports')->assertOk();
});

test('checkout creates seller orders and reserves product stock', function () {
    $this->seed(DatabaseSeeder::class);
    config([
        'payments.bank.name' => 'Bank Aceh',
        'payments.bank.account_name' => 'Kriya Aceh',
        'payments.bank.account_number' => '1234567890',
    ]);
    ShippingRate::create([
        'destination_city' => 'Banda Aceh',
        'courier' => 'JNE',
        'first_kg_fee' => 15000,
        'additional_kg_fee' => 5000,
    ]);
    Storage::fake('public');
    Storage::fake('private');
    $buyer = User::where('email', 'pembeli1@kriyaaceh.test')->firstOrFail();
    $product = Product::firstOrFail();
    $originalStock = $product->stock;

    $this->actingAs($buyer)->post(route('cart.store', $product), ['quantity' => 2])->assertRedirect(route('cart.index'));
    $this->post(route('checkout.store'), [
        'shipping_address' => 'Jl. Teuku Umar, Banda Aceh',
        'destination_city' => 'Banda Aceh',
        'buyer_whatsapp' => '081234567890',
        'courier' => 'JNE',
        'payment_method' => 'transfer_bank',
        'payment_proof' => UploadedFile::fake()->image('bukti.jpg'),
        ...checkoutAddressPayload($product->seller_profile_id),
    ])->assertRedirect()->assertSessionHasNoErrors();

    $order = Order::firstOrFail();
    expect($order->status)->toBe('pending')
        ->and($order->items()->sum('quantity'))->toBe(2)
        ->and($product->fresh()->stock)->toBe($originalStock - 2)
        ->and($buyer->cart->items()->count())->toBe(0);
    $this->post(route('orders.payment.replace', $order), [
        'payment_proof' => UploadedFile::fake()->image('bukti.jpg'),
    ])->assertRedirect()->assertSessionHasNoErrors();
    $order->refresh();
    Storage::disk('private')->assertExists($order->payment_proof);
    Storage::disk('public')->assertMissing($order->payment_proof);

    config(['kriya.whatsapp_admin' => '6281234567890']);
    $this->get(route('checkout.success', $order))->assertOk()->assertSee('Konfirmasi via WhatsApp');
    $seller = User::findOrFail($order->seller->user_id);
    $this->actingAs($seller)->get(route('seller.orders.index'))->assertOk()->assertSee('Hubungi Pembeli');
    $this->get(route('seller.orders.show', $order))->assertOk()->assertSee('Hubungi Pembeli via WhatsApp');
});

test('guest can checkout and track an order with the checkout WhatsApp number', function () {
    config(['session.driver' => 'file']);
    $this->seed(DatabaseSeeder::class);
    config([
        'payments.bank.name' => 'Bank Aceh',
        'payments.bank.account_name' => 'Kriya Aceh',
        'payments.bank.account_number' => '1234567890',
    ]);
    ShippingRate::create([
        'destination_city' => 'Banda Aceh',
        'courier' => 'JNE',
        'first_kg_fee' => 15000,
        'additional_kg_fee' => 5000,
    ]);
    Storage::fake('public');
    Storage::fake('private');
    $product = Product::firstOrFail();

    $cartResponse = $this->post(route('cart.store', $product), ['quantity' => 1])->assertRedirect(route('cart.index'));
    $sessionCookieName = config('session.cookie');
    $sessionCookie = collect($cartResponse->headers->getCookies())
        ->first(fn ($cookie) => $cookie->getName() === $sessionCookieName)
        ->getValue();
    $checkoutResponse = $this->withUnencryptedCookie($sessionCookieName, $sessionCookie)
        ->get(route('checkout.index'))
        ->assertOk()
        ->assertSee('Informasi Pengiriman');

    $checkoutPost = $this->withUnencryptedCookie(
        $sessionCookieName,
        collect($checkoutResponse->headers->getCookies())
            ->first(fn ($cookie) => $cookie->getName() === $sessionCookieName)
            ->getValue(),
    )->post(route('checkout.store'), [
        ...checkoutAddressPayload($product->seller_profile_id),
        'buyer_name' => 'Nadia Putri',
        'buyer_email' => 'nadia@example.test',
        'buyer_whatsapp' => '081234567890',
        'shipping_address' => 'Jl. Teuku Umar, Banda Aceh',
        'payment_method' => 'transfer_bank',
        'shipping_method' => [$product->seller_profile_id => 'regular'],
        'courier' => [$product->seller_profile_id => 'JNE'],
    ])->assertRedirect()->assertSessionHasNoErrors();

    $order = Order::firstOrFail();
    expect($order->user_id)->toBeNull()
        ->and($order->buyer_name)->toBe('Nadia Putri')
        ->and($order->buyer_whatsapp)->toBe('6281234567890')
        ->and($order->payment_proof)->toBeNull();

    $checkoutSessionCookie = collect($checkoutPost->headers->getCookies())
        ->first(fn ($cookie) => $cookie->getName() === $sessionCookieName)
        ->getValue();
    $this->withUnencryptedCookie($sessionCookieName, $checkoutSessionCookie)
        ->get(route('checkout.success', $order))
        ->assertOk()
        ->assertSee('Lacak pesanan')
        ->assertSee('Unggah bukti pembayaran');

    $trackingResponse = $this->withUnencryptedCookie($sessionCookieName, $checkoutSessionCookie)->post(route('orders.track.search'), [
        'order_code' => $order->order_code,
        'whatsapp' => '+62 812-3456-7890',
    ])->assertOk()->assertSee($order->order_code)->assertSee('Resi: Belum tersedia');
    $trackedSessionCookie = collect($trackingResponse->headers->getCookies())
        ->first(fn ($cookie) => $cookie->getName() === $sessionCookieName)
        ->getValue();
    $this->withUnencryptedCookie($sessionCookieName, $trackedSessionCookie)
        ->patch(route('orders.cancel', $order))
        ->assertRedirect();
    expect($order->fresh()->status)->toBe('cancelled');

    $this->post(route('orders.track.search'), [
        'order_code' => $order->order_code,
        'whatsapp' => '081111111111',
    ])->assertOk()->assertSee('Pesanan tidak ditemukan');
});

test('seller registration requires a valid WhatsApp number and stores normalized digits', function () {
    $buyer = User::factory()->create(['role' => 'buyer']);
    $this->actingAs($buyer);

    $this->post(route('seller.apply.store'), [
        'shop_name' => 'Karya Uji',
        'city' => 'Banda Aceh',
        'whatsapp' => 'nomor-salah',
        'description' => 'Toko contoh untuk pengujian.',
    ])->assertSessionHasErrors('whatsapp');

    $this->post(route('seller.apply.store'), [
        'shop_name' => 'Karya Uji',
        'city' => 'Banda Aceh',
        'whatsapp' => '+62 812-3456-7890',
        'description' => 'Toko contoh untuk pengujian.',
    ])->assertRedirect(route('seller.dashboard'));

    $this->assertDatabaseHas('seller_profiles', ['whatsapp' => '6281234567890']);
});
