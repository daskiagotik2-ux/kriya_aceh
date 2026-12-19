<?php

namespace App\Http\Controllers;

use App\Models\ArtisanStory;
use App\Models\Category;
use App\Models\HomepageBanner;
use App\Models\Product;
use App\Models\PromoCampaign;
use App\Models\SellerProfile;
use App\Services\SiteSettingsService;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(SiteSettingsService $siteSettings): View
    {
        $homepage = Cache::remember('homepage.catalog.v1', now()->addMinutes(5), function (): array {
            $campaigns = PromoCampaign::query()->where('is_active', true)->get();
            $promoCategorySlugs = $campaigns
                ->flatMap(fn (PromoCampaign $campaign) => $campaign->category_slugs ?? [])
                ->unique()
                ->all();

            return [
                'homepageBanner' => HomepageBanner::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->first(),
                'categories' => Category::withCount('products')->orderBy('name')->get(),
                'promoProducts' => Product::with(['category', 'images'])->withCount('variants')
                    ->where('is_active', true)
                    ->whereHas('seller', fn ($query) => $query->where('status', 'approved'))
                    ->whereHas('category', fn ($query) => $query->whereIn('slug', $promoCategorySlugs))
                    ->orderBy('id')
                    ->get(),
                'featured' => Product::with(['seller', 'category', 'images'])
                    ->withCount('reviews')
                    ->withAvg('reviews', 'rating')
                    ->where('is_active', true)->whereHas('seller', fn ($query) => $query->where('status', 'approved'))
                    ->orderByDesc('reviews_count')->orderBy('id')->take(8)->get(),
                'sellers' => SellerProfile::with('user')->withCount('products')
                    ->where('status', 'approved')->latest()->take(3)->get(),
                'stories' => ArtisanStory::query()->where('is_published', true)->whereNotNull('published_at')
                    ->with('seller')->orderByDesc('published_at')->take(3)->get(),
            ];
        });

        return view('home', [
            ...$homepage,
            'heroVideoUrl' => $siteSettings->heroVideoUrl(),
        ]);
    }
}
