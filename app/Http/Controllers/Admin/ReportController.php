<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(): View
    {
        $orders = Order::whereIn('status', ['paid', 'processed', 'shipped', 'completed'])
            ->where('created_at', '>=', now()->startOfMonth()->subMonths(5))
            ->get(['total', 'created_at']);
        $monthly = collect(range(5, 0))->map(function (int $offset) use ($orders) {
            $month = now()->startOfMonth()->subMonths($offset);
            $monthOrders = $orders->filter(fn ($order) => $order->created_at->format('Y-m') === $month->format('Y-m'));

            return (object) [
                'month' => $month->format('M Y'),
                'revenue' => $monthOrders->sum('total'),
                'orders' => $monthOrders->count(),
            ];
        });

        return view('admin.reports.index', [
            'monthly' => $monthly,
            'salesTotal' => Order::whereIn('status', ['paid', 'processed', 'shipped', 'completed'])->sum('total'),
            'orderCount' => Order::count(),
            'topProducts' => OrderItem::query()->selectRaw('product_name, SUM(quantity) as quantity')
                ->groupBy('product_name')->orderByDesc('quantity')->limit(5)->get(),
        ]);
    }

    public function exportOrders(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            $stream = fopen('php://output', 'wb');
            if ($stream === false) {
                throw new \RuntimeException('Tidak dapat membuka aliran ekspor CSV.');
            }

            fwrite($stream, "\xEF\xBB\xBF");
            fputcsv($stream, ['Kode pesanan', 'Tanggal', 'Status', 'Toko', 'Pembeli', 'Email pembeli', 'Kota tujuan', 'Kurir', 'Resi', 'Total (Rp)'], ',', '"', '\\');
            Order::query()->with(['buyer', 'seller'])->orderBy('id')->chunkById(500, function ($orders) use ($stream): void {
                foreach ($orders as $order) {
                    fputcsv($stream, [
                        $this->safeCsvText($order->order_code),
                        $order->created_at?->format('Y-m-d H:i:s') ?? '',
                        $this->safeCsvText($order->status_label),
                        $this->safeCsvText($order->seller?->shop_name),
                        $this->safeCsvText($order->buyer_name),
                        $this->safeCsvText($order->buyer_email),
                        $this->safeCsvText($order->shipping_city),
                        $this->safeCsvText($order->courier),
                        $this->safeCsvText($order->tracking_number),
                        (int) $order->total,
                    ], ',', '"', '\\');
                }
            });
            fclose($stream);
        }, 'kriya-aceh-pesanan-'.now()->format('Ymd-His').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    private function safeCsvText(?string $value): string
    {
        $value ??= '';

        return preg_match('/^[\s]*[=+\-@]/u', $value) === 1 ? "'".$value : $value;
    }
}
