<?php

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\SellerProfile;
use App\Models\User;

function assertThemeUiRemoved($response): void
{
    $response->assertDontSee('data-theme-scope', false)
        ->assertDontSee('data-theme-choice', false)
        ->assertDontSee('name="theme-update-url"', false)
        ->assertDontSee('/assets/theme-', false)
        ->assertDontSee('localStorage.getItem', false);

    $html = $response->getContent();
    preg_match('/<html\b[^>]*>/', $html, $matches);

    expect($matches[0] ?? '')->not->toContain('dark');
}

it('keeps admin, seller, and buyer account pages consistent without theme controls', function () {
    $admin = User::factory()->create(['role' => 'admin', 'theme' => 'dark']);
    $adminResponse = $this->actingAs($admin)->get(route('admin.dashboard'));
    $adminResponse->assertOk();
    $adminResponse->assertSee('Ruang pengelola')
        ->assertSee('workspace-navigation', false);
    assertThemeUiRemoved($adminResponse);

    $seller = SellerProfile::factory()->create(['status' => 'approved']);
    $seller->user->update(['theme' => 'dark']);
    Product::factory()->create(['seller_profile_id' => $seller->id]);
    $sellerResponse = $this->actingAs($seller->user)->get(route('seller.dashboard'));
    $sellerResponse->assertOk();
    $sellerResponse->assertSee('Ruang pengrajin')
        ->assertSee('workspace-navigation', false);
    assertThemeUiRemoved($sellerResponse);

    $buyer = User::factory()->create(['role' => 'buyer', 'theme' => 'dark']);
    $sellerProfile = SellerProfile::factory()->create(['status' => 'approved']);
    $order = Order::create([
        'order_code' => 'THEME-ORDER-001',
        'user_id' => $buyer->id,
        'seller_profile_id' => $sellerProfile->id,
        'total' => 100000,
        'status' => 'pending',
        'payment_method' => 'transfer_bank',
        'shipping_address' => 'Banda Aceh',
        'courier' => 'JNE',
    ]);
    OrderItem::create([
        'order_id' => $order->id,
        'product_name' => 'Anyaman Uji',
        'quantity' => 1,
        'price' => 100000,
    ]);

    foreach (['dashboard', 'profile.edit', 'orders.index', 'orders.show', 'seller.apply'] as $route) {
        $parameters = $route === 'orders.show' ? [$order] : [];
        $response = $this->actingAs($buyer)->get(route($route, $parameters));
        $response->assertOk();
        assertThemeUiRemoved($response);
    }
});

it('keeps public pages light and excludes theme controls even for a signed-in dark user', function () {
    $admin = User::factory()->create(['role' => 'admin', 'theme' => 'dark']);
    $this->actingAs($admin);

    foreach ([
        route('home'),
        route('products.index'),
        route('orders.track'),
        route('pages.about'),
    ] as $url) {
        $response = $this->get($url);
        $response->assertOk();
        assertThemeUiRemoved($response);
    }
});

it('keeps guest and authentication layouts free of theme scripts and controls', function () {
    foreach ([route('login'), route('register'), route('password.request')] as $url) {
        $response = $this->get($url);
        $response->assertOk();
        assertThemeUiRemoved($response);
    }
});

it('does not show theme controls for light or system-preference accounts', function () {
    $user = User::factory()->create(['role' => 'buyer']);
    $user->refresh();

    expect($user->theme)->toBe('light');

    $lightResponse = $this->actingAs($user)->get(route('dashboard'));
    $lightResponse->assertOk();
    assertThemeUiRemoved($lightResponse);

    $user->update(['theme' => 'system']);
    $systemResponse = $this->get(route('dashboard'));
    $systemResponse->assertOk();
    assertThemeUiRemoved($systemResponse);
});

it('requires authentication and only changes the signed-in user theme', function () {
    $this->patchJson(route('theme.update'), ['theme' => 'dark'])
        ->assertUnauthorized();

    $user = User::factory()->create(['theme' => 'light']);
    $otherUser = User::factory()->create(['theme' => 'system']);

    $this->actingAs($user)
        ->patchJson(route('theme.update'), ['theme' => 'dark', 'user_id' => $otherUser->id])
        ->assertOk()
        ->assertExactJson(['theme' => 'dark']);

    expect($user->fresh()->theme)->toBe('dark')
        ->and($otherUser->fresh()->theme)->toBe('system')
        ->and($user->can('updateTheme', $user))->toBeTrue()
        ->and($user->can('updateTheme', $otherUser))->toBeFalse();
});

it('rejects invalid theme preferences and applies the configured throttle', function () {
    $user = User::factory()->create(['theme' => 'light']);

    $this->actingAs($user)
        ->patchJson(route('theme.update'), ['theme' => 'sepia'])
        ->assertUnprocessable();

    expect($user->fresh()->theme)->toBe('light');

    for ($request = 0; $request < 19; $request++) {
        $this->patchJson(route('theme.update'), ['theme' => 'system'])->assertOk();
    }

    $this->patchJson(route('theme.update'), ['theme' => 'dark'])->assertTooManyRequests();
});
