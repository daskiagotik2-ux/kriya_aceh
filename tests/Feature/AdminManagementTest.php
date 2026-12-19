<?php

use App\Models\Category;
use App\Models\HomepageBanner;
use App\Models\Order;
use App\Models\Product;
use App\Models\PromoCampaign;
use App\Models\Review;
use App\Models\SellerProfile;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\PromotionPricingService;
use App\Services\SiteSettingsService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    $this->admin = User::factory()->create(['role' => 'admin']);
    $this->seller = SellerProfile::factory()->create(['status' => 'approved']);
    $this->buyer = User::factory()->create(['role' => 'buyer']);
    $this->category = Category::create([
        'name' => 'Anyaman Uji',
        'slug' => 'anyaman-uji',
        'icon' => '✦',
    ]);
    $this->product = Product::factory()->create([
        'seller_profile_id' => $this->seller->id,
        'category_id' => $this->category->id,
        'price' => 100000,
        'stock' => 10,
    ]);
});

it('manages database-backed campaigns and preserves used quotas', function () {
    $this->actingAs($this->admin)->post(route('admin.promotions.store'), [
        'key' => 'anyaman-uji',
        'name' => 'Promo Anyaman Baru',
        'category' => 'Anyaman',
        'category_slugs' => [$this->category->slug],
        'badge' => 'Diskon 25%',
        'description' => 'Promo khusus pengrajin anyaman.',
        'limit_label' => 'Sepuluh unit pertama',
        'type' => 'percent',
        'value' => 25,
        'quota_mode' => 'units',
        'quota_total' => 10,
        'minimum_quantity' => '',
        'ends_at' => '',
        'image' => 'images/categories/anyaman.jpg',
        'theme' => 'cream',
        'is_active' => 1,
    ])->assertRedirect(route('admin.promotions.index'));

    $campaign = PromoCampaign::where('key', 'anyaman-uji')->firstOrFail();
    $pricing = app(PromotionPricingService::class);
    $breakdown = $pricing->breakdown($this->product, 1);
    expect($campaign->quota_remaining)->toBe(10)
        ->and($pricing->campaignFor($this->product)['key'])->toBe('anyaman-uji')
        ->and($breakdown['promo_price'])->toBe(75000);

    $campaign->update(['quota_remaining' => 8]);
    $this->put(route('admin.promotions.update', $campaign), [
        'key' => $campaign->key,
        'name' => $campaign->name,
        'category' => $campaign->category,
        'category_slugs' => [$this->category->slug],
        'badge' => $campaign->badge,
        'description' => $campaign->description,
        'limit_label' => $campaign->limit_label,
        'type' => $campaign->type,
        'value' => $campaign->value,
        'quota_mode' => $campaign->quota_mode,
        'quota_total' => 1,
        'ends_at' => '',
        'image' => $campaign->image,
        'theme' => $campaign->theme,
        'is_active' => 1,
    ])->assertStatus(422);

    $this->actingAs($this->buyer)
        ->get(route('admin.promotions.index'))
        ->assertForbidden();
});

it('replaces active homepage banners and renders the selected banner', function () {
    $this->actingAs($this->admin)->post(route('admin.banners.store'), [
        'title' => 'Cerita dari Aceh',
        'subtitle' => 'Karya tangan pengrajin lokal.',
        'image' => UploadedFile::fake()->image('banner-a.jpg'),
        'button_text' => 'Jelajahi',
        'button_url' => '/produk',
        'is_active' => 1,
        'sort_order' => 1,
    ])->assertRedirect(route('admin.banners.index'));

    $firstBanner = HomepageBanner::firstOrFail();
    Storage::disk('public')->assertExists($firstBanner->image_path);

    $this->post(route('admin.banners.store'), [
        'title' => 'Warisan yang Hidup',
        'subtitle' => 'Temukan cerita di balik karya.',
        'image' => UploadedFile::fake()->image('banner-b.jpg'),
        'button_text' => 'Lihat karya',
        'button_url' => 'https://example.test/produk',
        'is_active' => 1,
        'sort_order' => 0,
    ])->assertRedirect(route('admin.banners.index'));

    expect($firstBanner->fresh()->is_active)->toBeFalse()
        ->and(HomepageBanner::where('is_active', true)->count())->toBe(1);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Warisan yang Hidup')
        ->assertDontSee('Cerita dari Aceh');
});

it('saves site contact and payment settings and applies them to public views', function () {
    $this->actingAs($this->admin)->put(route('admin.settings.update'), [
        'contact_email' => 'layanan@kriyaaceh.test',
        'contact_whatsapp' => '+6281234567890',
        'contact_address' => 'Banda Aceh, Aceh',
        'bank_name' => 'Bank Aceh',
        'bank_account_name' => 'Kriya Aceh',
        'bank_account_number' => '00123456789',
        'qris_image_url' => '/storage/qris-kriya.png',
    ])->assertRedirect();

    $this->get(route('pages.contact'))
        ->assertOk()
        ->assertSee('layanan@kriyaaceh.test')
        ->assertSee('Banda Aceh, Aceh')
        ->assertSee('WhatsApp Admin');

    $settings = SiteSetting::findOrFail(1);
    expect($settings->contact_whatsapp)->toBe('6281234567890')
        ->and(app(SiteSettingsService::class)->paymentInstructions()['bank']['account_number'])->toBe('00123456789')
        ->and($settings->qris_image_url)->toBe('/storage/qris-kriya.png');

    $this->actingAs($this->admin)->get(route('admin.activity-logs.index'))
        ->assertOk()
        ->assertSee('site_setting.updated')
        ->assertSee('bank_account_number')
        ->assertDontSee('00123456789');
});

it('moderates products and reviews and exports formula-safe order CSV', function () {
    $order = Order::create([
        'order_code' => 'KA-CSV-001',
        'user_id' => $this->buyer->id,
        'buyer_name' => '=HYPERLINK("https://example.test")',
        'buyer_email' => 'buyer@example.test',
        'seller_profile_id' => $this->seller->id,
        'total' => 115000,
        'status' => 'completed',
        'payment_method' => 'transfer_bank',
        'shipping_address' => 'Banda Aceh',
        'shipping_city' => 'Banda Aceh',
        'courier' => 'JNE',
    ]);
    $review = Review::create([
        'user_id' => $this->buyer->id,
        'product_id' => $this->product->id,
        'order_id' => $order->id,
        'rating' => 5,
        'comment' => 'Ulasan tampil sebelum moderasi.',
    ]);

    $this->get(route('products.show', $this->product))->assertOk()->assertSee($review->comment);
    $this->actingAs($this->admin)
        ->patch(route('admin.reviews.moderation', $review), [
            'is_visible' => 0,
            'moderation_note' => 'Perlu ditinjau.',
        ])->assertRedirect();
    $this->get(route('products.show', $this->product))->assertOk()->assertDontSee($review->comment);

    $this->patch(route('admin.products.moderation', $this->product), [
        'is_active' => 0,
        'moderation_note' => 'Foto produk perlu diperbaiki.',
    ])->assertRedirect();
    $this->get(route('products.show', $this->product))->assertNotFound();

    $this->actingAs($this->buyer)
        ->patch(route('admin.reviews.moderation', $review), ['is_visible' => 1])
        ->assertForbidden();

    $export = $this->actingAs($this->admin)->get(route('admin.reports.orders.export'))->assertOk();
    $csvContent = $export->streamedContent();
    expect($export->headers->get('content-type'))->toContain('text/csv')
        ->and($csvContent)->toContain("'=HYPERLINK")
        ->and($csvContent)->toContain('KA-CSV-001');
});
