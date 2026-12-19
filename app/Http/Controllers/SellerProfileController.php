<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\SellerProfile;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SellerProfileController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'exists:categories,slug'],
        ]);
        $search = trim($filters['q'] ?? '');
        $city = $filters['city'] ?? null;
        $category = $filters['category'] ?? null;

        $sellers = SellerProfile::query()
            ->with('user')
            ->withCount(['products as active_products_count' => fn ($query) => $query->where('is_active', true)])
            ->where('status', 'approved')
            ->when($search !== '', fn ($query) => $query->where(function ($matching) use ($search) {
                $matching->where('shop_name', 'like', '%'.$search.'%')
                    ->orWhereHas('user', fn ($user) => $user->where('name', 'like', '%'.$search.'%'));
            }))
            ->when($city, fn ($query) => $query->where('city', $city))
            ->when($category, fn ($query) => $query->whereHas('products', fn ($products) => $products
                ->where('is_active', true)
                ->whereHas('category', fn ($productCategory) => $productCategory->where('slug', $category))))
            ->orderBy('shop_name')
            ->paginate(12)
            ->withQueryString();

        $sellerIds = $sellers->getCollection()->pluck('id');
        $categoriesBySeller = $sellerIds->isEmpty()
            ? collect()
            : Product::query()
                ->join('categories', 'products.category_id', '=', 'categories.id')
                ->whereIn('products.seller_profile_id', $sellerIds)
                ->where('products.is_active', true)
                ->select('products.seller_profile_id', 'categories.name', 'categories.slug')
                ->distinct()
                ->orderBy('categories.name')
                ->get()
                ->groupBy('seller_profile_id');

        $regions = SellerProfile::query()
            ->where('status', 'approved')
            ->select('city')
            ->distinct()
            ->orderBy('city')
            ->pluck('city');
        $categories = Category::query()
            ->whereHas('products', fn ($products) => $products
                ->where('is_active', true)
                ->whereHas('seller', fn ($seller) => $seller->where('status', 'approved')))
            ->orderBy('name')
            ->get();

        return view('sellers.index', compact('sellers', 'regions', 'categories', 'categoriesBySeller'));
    }

    public function show(SellerProfile $seller): View
    {
        abort_unless($seller->status === 'approved', 404);
        $seller->load('user');

        return view('sellers.show', [
            'seller' => $seller,
            'products' => $seller->products()->with(['category', 'images'])->where('is_active', true)->latest()->paginate(12),
        ]);
    }
}
