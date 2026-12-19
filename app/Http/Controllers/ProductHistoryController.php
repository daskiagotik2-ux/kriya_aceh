<?php

namespace App\Http\Controllers;

use App\Models\ProductView;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProductHistoryController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', ProductView::class);
        $productViews = auth()->user()->productViews()
            ->whereHas('product', fn ($products) => $products->where('is_active', true)
                ->whereHas('seller', fn ($sellers) => $sellers->where('status', 'approved')))
            ->with(['product.seller', 'product.category', 'product.images'])
            ->orderByDesc('viewed_at')
            ->paginate(12);

        return view('products.history', compact('productViews'));
    }
}
