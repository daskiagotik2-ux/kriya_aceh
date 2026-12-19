<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use App\Models\SellerProfile;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ProductCatalogService
{
    public function search(array $filters, ?Category $category = null): LengthAwarePaginator
    {
        $query = Product::query()
            ->with(['seller', 'category', 'images'])
            ->withCount('reviews')
            ->withCount('variants')
            ->withAvg('reviews', 'rating')
            ->where('is_active', true)
            ->whereHas('seller', fn (Builder $seller) => $seller->where('status', 'approved'))
            ->when(auth()->check() && in_array(auth()->user()->role, ['buyer', 'seller'], true), fn (Builder $products) => $products
                ->withExists(['wishlists as is_wishlisted' => fn (Builder $wishlists) => $wishlists->where('user_id', auth()->id())]))
            ->when($category, fn (Builder $products) => $products->where('category_id', $category->id))
            ->when(! $category && filled($filters['category'] ?? null), fn (Builder $products) => $products->whereHas(
                'category',
                fn (Builder $categoryQuery) => $categoryQuery->where('slug', $filters['category'])
            ))
            ->when(filled($filters['seller'] ?? null), fn (Builder $products) => $products->whereHas(
                'seller',
                fn (Builder $seller) => $seller->where('slug', $filters['seller'])->where('status', 'approved')
            ))
            ->when(filled($filters['q'] ?? null), fn (Builder $products) => $products->where(function (Builder $search) use ($filters) {
                $term = '%'.$filters['q'].'%';
                $locale = app()->getLocale();
                if (DB::connection()->getDriverName() === 'mysql' && mb_strlen(trim($filters['q'])) >= 3) {
                    $search->whereFullText(['name', 'description'], $filters['q'])
                        ->orWhere('name', 'like', $term)
                        ->orWhere('description', 'like', $term)
                        ->orWhere("name_translations->{$locale}", 'like', $term)
                        ->orWhere("description_translations->{$locale}", 'like', $term);
                } else {
                    $search->where('name', 'like', $term)
                        ->orWhere('description', 'like', $term)
                        ->orWhere("name_translations->{$locale}", 'like', $term)
                        ->orWhere("description_translations->{$locale}", 'like', $term);
                }
            }))
            ->when(filled($filters['min_price'] ?? null), fn (Builder $products) => $products->where('price', '>=', $filters['min_price']))
            ->when(filled($filters['max_price'] ?? null), fn (Builder $products) => $products->where('price', '<=', $filters['max_price']))
            ->when(filled($filters['material'] ?? null), fn (Builder $products) => $products->where('material', 'like', '%'.$filters['material'].'%'))
            ->when(filled($filters['city'] ?? null), fn (Builder $products) => $products->whereHas(
                'seller',
                fn (Builder $seller) => $seller->where('city', $filters['city'])
            ))
            ->when(filled($filters['min_rating'] ?? null), fn (Builder $products) => $products->whereIn(
                'products.id',
                Review::query()->select('product_id')->groupBy('product_id')
                    ->havingRaw('AVG(rating) >= CAST(? AS DECIMAL(5, 2))', [$filters['min_rating']])
            ))
            ->when(filled($filters['max_rating'] ?? null), fn (Builder $products) => $products->whereIn(
                'products.id',
                Review::query()->select('product_id')->groupBy('product_id')
                    ->havingRaw('AVG(rating) <= CAST(? AS DECIMAL(5, 2))', [$filters['max_rating']])
            ));

        match ($filters['sort'] ?? 'latest') {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'rating_desc' => $query->orderByDesc('reviews_avg_rating'),
            default => $query->latest(),
        };

        return $query->paginate(12)->withQueryString();
    }

    public function filterOptions(): array
    {
        return Cache::remember('catalog.filter-options.v1', now()->addMinutes(10), fn (): array => [
            'materials' => Product::query()
                ->where('is_active', true)
                ->whereNotNull('material')
                ->where('material', '!=', '')
                ->whereHas('seller', fn (Builder $seller) => $seller->where('status', 'approved'))
                ->distinct()->orderBy('material')->pluck('material'),
            'cities' => SellerProfile::query()
                ->where('status', 'approved')
                ->whereNotNull('city')
                ->whereHas('products', fn (Builder $products) => $products->where('is_active', true))
                ->distinct()->orderBy('city')->pluck('city'),
        ]);
    }
}
