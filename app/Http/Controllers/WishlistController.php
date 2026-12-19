<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWishlistRequest;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', Wishlist::class);
        $wishlists = auth()->user()->wishlists()
            ->with(['product.seller', 'product.category', 'product.images'])
            ->latest()
            ->paginate(12);

        return view('wishlists.index', compact('wishlists'));
    }

    public function store(StoreWishlistRequest $request, Product $product): RedirectResponse
    {
        auth()->user()->wishlists()->firstOrCreate(['product_id' => $product->id]);

        return back()->with('success', 'Produk ditambahkan ke favorit Anda.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $wishlist = auth()->user()->wishlists()->where('product_id', $product->id)->firstOrFail();
        Gate::authorize('delete', $wishlist);
        $wishlist->delete();

        return back()->with('success', 'Produk dihapus dari favorit Anda.');
    }
}
