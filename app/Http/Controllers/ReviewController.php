<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Order $order, Product $product): RedirectResponse
    {
        abort_unless(
            $order->user_id === $request->user()->id
                && $order->status === 'completed'
                && $order->items()->where('product_id', $product->id)->exists(),
            403
        );

        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);
        $order->reviews()->updateOrCreate(
            ['user_id' => $request->user()->id, 'product_id' => $product->id],
            $data
        );

        return back()->with('success', 'Terima kasih atas ulasan Anda.');
    }
}
