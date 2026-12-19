<?php

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\SellerProfile;
use App\Models\User;
use App\Support\Money;

it('stores language and price display preferences in the session', function () {
    $this->from(route('home'))
        ->post(route('preferences.update'), [
            'locale' => 'en',
            'display_currency' => 'USD',
            'return_to' => route('home').'?lang=id&category=craft',
        ])
        ->assertRedirect(route('home').'?lang=en&category=craft')
        ->assertSessionHas('locale', 'en')
        ->assertSessionHas('display_currency', 'USD');

    $this->get(route('products.index'))
        ->assertOk()
        ->assertSee('<html lang="en">', false)
        ->assertSee('Collections')
        ->assertSee('hreflang="id"', false)
        ->assertSee('hreflang="en"', false);
});

it('rejects preference redirects to another host', function () {
    $this->post(route('preferences.update'), [
        'locale' => 'en',
        'display_currency' => 'IDR',
        'return_to' => 'https://attacker.example/path',
    ])->assertUnprocessable();
});

it('renders public and authentication UI in English when requested', function () {
    $this->get(route('landing', ['lang' => 'en']))
        ->assertOk()
        ->assertSee('<html lang="en">', false)
        ->assertSee('A living heritage, made by hand')
        ->assertSee('ENTER WEBSITE');

    $this->post(route('intro.enter'))->assertRedirect(route('home'));
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('The Heritage Experience')
        ->assertSee('Discover the');

    $this->get(route('login', ['lang' => 'en']))
        ->assertOk()
        ->assertSee('<html lang="en">', false)
        ->assertSee('Welcome back')
        ->assertSee('Email address')
        ->assertSee('Show password');

    $this->get(route('register'))
        ->assertOk()
        ->assertSee('Sign up to discover authentic crafts');
});

it('uses localized product and category JSON translations with Indonesian fallback', function () {
    $category = Category::create([
        'name' => 'Anyaman',
        'name_translations' => ['id' => 'Anyaman', 'en' => 'Woven Crafts'],
        'slug' => 'anyaman-i18n',
    ]);
    $seller = SellerProfile::factory()->create(['status' => 'approved']);
    $product = Product::create([
        'seller_profile_id' => $seller->id,
        'category_id' => $category->id,
        'name' => 'Tas Rotan',
        'name_translations' => ['id' => 'Tas Rotan', 'en' => 'Rattan Bag'],
        'slug' => 'tas-rotan-i18n',
        'description' => 'Tas buatan tangan.',
        'description_translations' => ['id' => 'Tas buatan tangan.', 'en' => 'Handcrafted bag.'],
        'price' => 100000,
        'stock' => 2,
        'weight' => 250,
        'is_active' => true,
        'is_demo' => false,
    ]);

    app()->setLocale('en');
    expect($product->name)->toBe('Rattan Bag')
        ->and($product->description)->toBe('Handcrafted bag.')
        ->and($category->name)->toBe('Woven Crafts');

    app()->setLocale('id');
    expect($product->name)->toBe('Tas Rotan')
        ->and($category->name)->toBe('Anyaman');
});

it('keeps rupiah as the transaction currency while optionally showing an estimated usd amount', function () {
    config(['currency.usd_idr' => 16000]);
    session(['display_currency' => 'USD']);

    expect(Money::format(16000))->toBe('Rp 16.000 (~$1.00)');

    session(['display_currency' => 'IDR']);
    expect(Money::format(16000))->toBe('Rp 16.000');
});

it('renders a printable order invoice and provides a PDF only to the order owner', function () {
    $buyer = User::factory()->create(['role' => 'buyer']);
    $seller = SellerProfile::factory()->create(['status' => 'approved']);
    $order = Order::create([
        'order_code' => 'INV-LOCAL-001',
        'user_id' => $buyer->id,
        'buyer_name' => $buyer->name,
        'buyer_email' => $buyer->email,
        'buyer_whatsapp' => '628123456789',
        'seller_profile_id' => $seller->id,
        'total' => 25000,
        'shipping_cost' => 5000,
        'status' => 'paid',
        'payment_method' => 'transfer_bank',
        'shipping_address' => 'Jalan Uji 1',
        'shipping_city' => 'Banda Aceh',
        'courier' => 'JNE',
    ]);
    OrderItem::create([
        'order_id' => $order->id,
        'product_name' => 'Tas Anyaman',
        'quantity' => 1,
        'price' => 20000,
    ]);

    $this->actingAs($buyer)
        ->get(route('orders.invoice', $order))
        ->assertOk()
        ->assertSee('INVOICE / KWITANSI')
        ->assertSee('Tas Anyaman')
        ->assertSee('Rp 20.000')
        ->assertSee('window.print()', false);

    $pdf = $this->actingAs($buyer)->get(route('orders.invoice.pdf', $order));
    $pdf->assertOk()->assertHeader('content-type', 'application/pdf');
    expect($pdf->getContent())->toStartWith('%PDF');

    $otherBuyer = User::factory()->create(['role' => 'buyer']);
    $this->actingAs($otherBuyer)->get(route('orders.invoice', $order))->assertForbidden();
});
