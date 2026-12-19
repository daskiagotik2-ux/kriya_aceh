<?php

use App\Models\ArtisanStory;
use App\Models\Category;
use App\Models\Product;
use App\Models\SellerProfile;
use Illuminate\Support\Facades\Cache;

it('renders canonical metadata and Product JSON-LD', function () {
    $seller = SellerProfile::factory()->create(['status' => 'approved']);
    $category = Category::create([
        'name' => 'Tenun SEO',
        'slug' => 'tenun-seo',
        'icon' => '✦',
    ]);
    $product = Product::factory()->create([
        'seller_profile_id' => $seller->id,
        'category_id' => $category->id,
        'name' => 'Selendang Tenun SEO',
    ]);

    $this->get(route('products.show', $product))
        ->assertOk()
        ->assertSee('property="og:type" content="product"', false)
        ->assertSee('rel="canonical"', false)
        ->assertSee('"@type":"Product"', false)
        ->assertSee('"priceCurrency":"IDR"', false);
});

it('publishes a sitemap for visible pages and a robots policy', function () {
    Cache::forget('seo.sitemap.xml.v2');
    $seller = SellerProfile::factory()->create(['status' => 'approved']);
    $category = Category::create([
        'name' => 'Kerajinan SEO',
        'slug' => 'kerajinan-seo',
        'icon' => '✦',
    ]);
    $product = Product::factory()->create([
        'seller_profile_id' => $seller->id,
        'category_id' => $category->id,
    ]);
    $story = ArtisanStory::create([
        'seller_profile_id' => $seller->id,
        'title' => 'Cerita SEO',
        'slug' => 'cerita-seo',
        'excerpt' => 'Ringkasan cerita.',
        'body' => 'Isi cerita.',
        'is_published' => true,
        'published_at' => now(),
    ]);
    $inactiveProduct = Product::factory()->create([
        'seller_profile_id' => $seller->id,
        'category_id' => $category->id,
        'is_active' => false,
    ]);

    $this->get(route('seo.sitemap'))
        ->assertOk()
        ->assertHeader('content-type', 'application/xml; charset=UTF-8')
        ->assertSee(route('landing'), false)
        ->assertSee(route('home'), false)
        ->assertSee(route('products.show', $product), false)
        ->assertSee(route('categories.show', $category), false)
        ->assertSee(route('sellers.show', $seller), false)
        ->assertSee(route('stories.show', $story), false)
        ->assertDontSee(route('products.show', $inactiveProduct), false);

    $this->get(route('seo.robots'))
        ->assertOk()
        ->assertSee('Disallow: /admin/')
        ->assertSee(route('seo.sitemap'));
});
