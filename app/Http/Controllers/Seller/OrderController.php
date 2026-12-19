<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        return view('seller.orders.index', [
            'orders' => $request->user()->sellerProfile->orders()->with('buyer', 'items')->latest()->paginate(15),
        ]);
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless($order->seller_profile_id === $request->user()->sellerProfile->id, 404);
        $order->load('buyer', 'items');

        return view('seller.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->seller_profile_id === $request->user()->sellerProfile->id, 404);
        $data = $request->validate([
            'status' => ['required', 'in:processed,shipped'],
            'tracking_number' => [
                $order->shipping_method === 'pickup' ? 'nullable' : 'required_if:status,shipped',
                'nullable',
                'string',
                'max:100',
            ],
        ]);
        abort_unless(
            (($order->status === 'paid' || ($order->status === 'pending' && $order->payment_method === 'cod'))
                && $data['status'] === 'processed')
                || ($order->status === 'processed' && $data['status'] === 'shipped'),
            422,
            'Perubahan status pesanan tidak valid.'
        );
        $order->update($data);

        return back()->with('success', 'Status pesanan diperbarui.');
    }
}
