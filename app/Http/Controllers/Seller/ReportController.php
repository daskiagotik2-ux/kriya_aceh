<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $seller = $request->user()->sellerProfile;
        $eligibleOrders = $seller->orders()
            ->whereIn('status', ['paid', 'processed', 'shipped', 'completed']);
        $recentOrders = (clone $eligibleOrders)
            ->where('created_at', '>=', now()->startOfMonth()->subMonths(5))
            ->get(['total', 'created_at']);
        $monthly = collect(range(5, 0))->map(function (int $offset) use ($recentOrders) {
            $month = now()->startOfMonth()->subMonths($offset);
            $monthOrders = $recentOrders->filter(
                fn (Order $order) => $order->created_at->format('Y-m') === $month->format('Y-m')
            );

            return (object) [
                'month' => $month->format('M Y'),
                'revenue' => $monthOrders->sum('total'),
                'orders' => $monthOrders->count(),
            ];
        });

        $topProducts = OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.seller_profile_id', $seller->id)
            ->whereIn('orders.status', ['paid', 'processed', 'shipped', 'completed'])
            ->selectRaw('order_items.product_id, order_items.product_name, SUM(order_items.quantity) as quantity')
            ->groupBy('order_items.product_id', 'order_items.product_name')
            ->orderByDesc('quantity')
            ->limit(5)
            ->get();

        return view('seller.reports.index', [
            'monthly' => $monthly,
            'salesTotal' => $eligibleOrders->sum('total'),
            'orderCount' => $seller->orders()->count(),
            'topProducts' => $topProducts,
        ]);
    }
}
