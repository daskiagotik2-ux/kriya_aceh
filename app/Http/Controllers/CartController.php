<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCartItemRequest;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Services\PromotionPricingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request, PromotionPricingService $pricing): View
    {
        $cart = $this->cartFor($request);
        $cart->load('items.product.images', 'items.product.seller', 'items.product.category', 'items.product.variants', 'items.productVariant');
        $cartPricing = $pricing->priceCart($cart->items);
        $cartSubtotal = $cartPricing['subtotal'];
        $promoSavings = $cartPricing['savings'];

        return view('cart.index', compact('cart', 'cartSubtotal', 'promoSavings'));
    }

    public function store(StoreCartItemRequest $request, Product $product): RedirectResponse
    {
        $this->authorizeBuyerOrGuest($request);
        abort_unless($product->is_active && $product->seller->status === 'approved', 404);
        $data = $request->validated();
        $quantity = (int) ($data['quantity'] ?? 1);
        abort_if($product->stock < 1, 422, 'Produk sedang habis.');

        $cart = $this->cartFor($request);
        $variantId = $data['product_variant_id'] ?? null;
        $itemQuery = $cart->items()->where('product_id', $product->id);
        $variantId === null
            ? $itemQuery->whereNull('product_variant_id')
            : $itemQuery->where('product_variant_id', $variantId);
        $item = $itemQuery->first() ?? new CartItem([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'product_variant_id' => $variantId,
        ]);
        $otherQuantity = $cart->items()->where('product_id', $product->id)
            ->whereKeyNot($item->id ?? 0)->sum('quantity');
        $available = max(0, $product->stock - $otherQuantity);
        $item->quantity = min($available, ($item->exists ? $item->quantity : 0) + $quantity);
        abort_if($item->quantity < 1, 422, 'Stok produk tidak mencukupi untuk jumlah yang dipilih.');
        $item->save();

        if (($data['intent'] ?? 'cart') === 'checkout') {
            return redirect()->route('checkout.index');
        }

        return redirect()->route('cart.index')->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, CartItem $item): RedirectResponse
    {
        $this->authorizeCartItem($request, $item);
        $otherQuantity = $item->cart->items()->where('product_id', $item->product_id)
            ->whereKeyNot($item->id)->sum('quantity');
        $maximumQuantity = $item->product->stock - $otherQuantity;
        abort_if($maximumQuantity < 1, 422, 'Stok produk tidak mencukupi untuk keranjang ini.');
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:'.$maximumQuantity]]);
        $item->update($data);

        return back()->with('success', 'Jumlah produk diperbarui.');
    }

    public function destroy(Request $request, CartItem $item): RedirectResponse
    {
        $this->authorizeCartItem($request, $item);
        $item->delete();

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    public function destroySelected(Request $request): RedirectResponse
    {
        $cart = $this->cartFor($request);
        $data = $request->validate([
            'item_ids' => ['required', 'array', 'min:1'],
            'item_ids.*' => ['required', 'integer', 'distinct', 'exists:cart_items,id'],
        ]);
        $items = $cart->items()->whereIn('id', $data['item_ids'])->get();

        abort_unless($items->count() === count($data['item_ids']), 404);
        $items->each->delete();

        return back()->with('success', 'Produk pilihan dihapus dari keranjang.');
    }

    public function clear(Request $request): RedirectResponse
    {
        $this->cartFor($request)->items()->delete();

        return back()->with('success', 'Semua produk dihapus dari keranjang.');
    }

    private function cartFor(Request $request): Cart
    {
        $this->authorizeBuyerOrGuest($request);

        return $request->user()
            ? Cart::firstOrCreate(['user_id' => $request->user()->id])
            : Cart::firstOrCreate(['session_id' => $request->session()->getId()]);
    }

    private function authorizeBuyerOrGuest(Request $request): void
    {
        abort_if(
            $request->user() && ! in_array($request->user()->role, ['buyer', 'seller'], true),
            403,
        );
    }

    private function authorizeCartItem(Request $request, CartItem $item): void
    {
        $this->authorizeBuyerOrGuest($request);
        $ownsCart = $request->user()
            ? $item->cart->user_id === $request->user()->id
            : $item->cart->session_id === $request->session()->getId();

        abort_unless($ownsCart, 404);
    }
}
