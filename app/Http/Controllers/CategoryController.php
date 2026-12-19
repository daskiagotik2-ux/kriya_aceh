<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductSearchRequest;
use App\Models\Category;
use App\Services\ProductCatalogService;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function show(ProductSearchRequest $request, Category $category, ProductCatalogService $catalog): View
    {
        $filters = $request->validated();
        $products = $request->user()
            ? $catalog->search($filters, $category)
            : Cache::remember(
                'category.catalog.'.$category->id.'.'.sha1(serialize([$filters, $request->query('page', 1)])),
                now()->addMinutes(5),
                fn () => $catalog->search($filters, $category),
            );

        return view('products.index', [
            'categories' => Category::orderBy('name')->get(),
            'products' => $products,
            'sellerFilter' => null,
            'catalogCategory' => $category,
            'filterOptions' => $catalog->filterOptions(),
        ]);
    }
}
