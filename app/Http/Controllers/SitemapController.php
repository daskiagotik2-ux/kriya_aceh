<?php

namespace App\Http\Controllers;

use App\Models\ArtisanStory;
use App\Models\Category;
use App\Models\Product;
use App\Models\SellerProfile;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $xml = Cache::remember('seo.sitemap.xml.v2', now()->addHour(), function (): string {
            $urls = collect([
                ['loc' => route('landing'), 'lastmod' => now()->toAtomString()],
                ['loc' => route('home'), 'lastmod' => now()->toAtomString()],
                ['loc' => route('products.index'), 'lastmod' => null],
                ['loc' => route('sellers.index'), 'lastmod' => null],
                ['loc' => route('stories.index'), 'lastmod' => null],
                ['loc' => route('pages.about'), 'lastmod' => null],
                ['loc' => route('pages.how-to-shop'), 'lastmod' => null],
                ['loc' => route('pages.how-to-sell'), 'lastmod' => null],
                ['loc' => route('pages.faq'), 'lastmod' => null],
                ['loc' => route('pages.policies'), 'lastmod' => null],
                ['loc' => route('pages.contact'), 'lastmod' => null],
            ]);

            Category::query()->select(['id', 'slug', 'updated_at'])
                ->whereHas('products', fn ($query) => $query->where('is_active', true)
                    ->whereHas('seller', fn ($seller) => $seller->where('status', 'approved')))
                ->chunkById(500, fn ($categories) => $categories->each(fn (Category $category) => $urls->push([
                    'loc' => route('categories.show', $category),
                    'lastmod' => $category->updated_at?->toAtomString(),
                ])));

            SellerProfile::query()->select(['id', 'slug', 'updated_at'])
                ->where('status', 'approved')->chunkById(500, fn ($sellers) => $sellers->each(fn (SellerProfile $seller) => $urls->push([
                    'loc' => route('sellers.show', $seller),
                    'lastmod' => $seller->updated_at?->toAtomString(),
                ])));

            Product::query()->select(['id', 'slug', 'updated_at'])->where('is_active', true)
                ->whereHas('seller', fn ($seller) => $seller->where('status', 'approved'))
                ->chunkById(500, fn ($products) => $products->each(fn (Product $product) => $urls->push([
                    'loc' => route('products.show', $product),
                    'lastmod' => $product->updated_at?->toAtomString(),
                ])));

            ArtisanStory::query()->select(['id', 'slug', 'updated_at'])
                ->where('is_published', true)->whereNotNull('published_at')
                ->chunkById(500, fn ($stories) => $stories->each(fn (ArtisanStory $story) => $urls->push([
                    'loc' => route('stories.show', $story),
                    'lastmod' => $story->updated_at?->toAtomString(),
                ])));

            return view('sitemap', compact('urls'))->render();
        });

        return response($xml)->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
