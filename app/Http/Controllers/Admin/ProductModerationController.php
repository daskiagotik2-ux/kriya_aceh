<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductModerationRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProductModerationController extends Controller
{
    public function index(): View
    {
        $products = Product::query()->with(['seller', 'category'])->latest()->paginate(20);

        return view('admin.moderation.products', compact('products'));
    }

    public function update(ProductModerationRequest $request, Product $product): RedirectResponse
    {
        Gate::authorize('moderate', $product);
        $data = $request->validated();
        $isActive = (bool) $data['is_active'];
        $product->update([
            'is_active' => $isActive,
            'moderation_note' => $isActive ? null : $data['moderation_note'],
        ]);

        return back()->with('success', $isActive ? 'Produk diaktifkan kembali.' : 'Produk disembunyikan dari katalog.');
    }
}
