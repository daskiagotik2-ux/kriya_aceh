<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductSearchRequest;
use App\Http\Requests\QuickProductSearchRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\SellerProfile;
use App\Services\ProductCatalogService;
use App\Services\PromotionPricingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(ProductSearchRequest $request, ProductCatalogService $catalog): View
    {
        $filters = $request->validated();
        $sellerFilter = filled($filters['seller'] ?? null)
            ? SellerProfile::query()
                ->where('slug', $filters['seller'])
                ->where('status', 'approved')
                ->first()
            : null;

        return view('products.index', [
            'products' => $catalog->search($filters),
            'categories' => Category::orderBy('name')->get(),
            'sellerFilter' => $sellerFilter,
            'catalogCategory' => null,
            'filterOptions' => $catalog->filterOptions(),
        ]);
    }

    public function suggest(QuickProductSearchRequest $request): JsonResponse
    {
        $term = $request->validated('q');
        $products = Product::query()
            ->select(['id', 'name', 'slug', 'name_translations'])
            ->where('is_active', true)
            ->whereHas('seller', fn ($seller) => $seller->where('status', 'approved'))
            ->where(function ($query) use ($term) {
                $query->where('name', 'like', '%'.$term.'%')
                    ->orWhere('name_translations->'.app()->getLocale(), 'like', '%'.$term.'%')
                    ->orWhereHas('seller', fn ($seller) => $seller->where('shop_name', 'like', '%'.$term.'%'));
            })
            ->orderBy('name')
            ->limit(6)
            ->get()
            ->map(fn (Product $product) => [
                'name' => $product->name,
                'url' => route('products.show', $product),
            ]);

        return response()->json($products);
    }

    public function show(Product $product, PromotionPricingService $pricing): View
    {
        abort_unless($product->is_active && $product->seller->status === 'approved', 404);
        $product->load(['seller.user', 'category', 'images', 'reviews.user', 'variants']);
        $wishlist = null;
        if (auth()->check() && in_array(auth()->user()->role, ['buyer', 'seller'], true)) {
            auth()->user()->productViews()->updateOrCreate(
                ['product_id' => $product->id],
                ['viewed_at' => now()]
            );
            $wishlist = auth()->user()->wishlists()->where('product_id', $product->id)->first();
        }

        $priceBreakdown = $pricing->breakdown($product, 1);
        $productSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $product->name,
            'description' => Str::limit(strip_tags($product->description), 500),
            'image' => $product->images->map(fn ($image) => Str::startsWith($image->path, ['http://', 'https://'])
                ? $image->path
                : asset('storage/'.$image->path))->all(),
            'sku' => $product->slug,
            'brand' => ['@type' => 'Brand', 'name' => $product->seller->shop_name],
            'offers' => [
                '@type' => 'Offer',
                'url' => route('products.show', $product),
                'priceCurrency' => 'IDR',
                'price' => (string) $priceBreakdown['base_price'],
                'availability' => 'https://schema.org/'.($product->stock > 0 ? 'InStock' : 'OutOfStock'),
                'itemCondition' => 'https://schema.org/NewCondition',
            ],
        ];
        if ($product->reviews->isNotEmpty()) {
            $productSchema['aggregateRating'] = [
                '@type' => 'AggregateRating',
                'ratingValue' => round((float) $product->reviews->avg('rating'), 1),
                'reviewCount' => $product->reviews->count(),
            ];
        }

        return view('products.show', [
            'product' => $product,
            'averageRating' => $product->reviews()->avg('rating'),
            'priceBreakdown' => $priceBreakdown,
            'productSchema' => $productSchema,
            'wishlist' => $wishlist,
            'related' => Product::with(['seller', 'category', 'images'])->where('category_id', $product->category_id)
                ->whereKeyNot($product->id)->where('is_active', true)->take(4)->get(),
        ]);
    }
}
