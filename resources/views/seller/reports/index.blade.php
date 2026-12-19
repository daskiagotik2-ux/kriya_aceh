@extends('layouts.seller')
@section('page-title', 'Laporan penjualan')
@section('seller-content')
@php($maxRevenue = max(1, $monthly->max('revenue')))
<div class="grid gap-4 sm:grid-cols-2">
    <div class="stat-card"><p>Penjualan terverifikasi</p><strong>@money($salesTotal)</strong></div>
    <div class="stat-card"><p>Total pesanan toko</p><strong>{{ $orderCount }}</strong></div>
</div>
<section class="card mt-6">
    <h2 class="font-display text-xl font-semibold">Penjualan enam bulan terakhir</h2>
    <div class="mt-6 grid h-64 grid-cols-6 items-end gap-2 border-b border-border-subtle pb-2 sm:gap-4" role="img" aria-label="Grafik penjualan enam bulan terakhir">
        @foreach($monthly as $item)
            <div class="flex h-full min-w-0 flex-col items-center justify-end gap-2">
                <span class="text-center text-[9px] text-ink-faint sm:text-xs">Rp{{ number_format($item->revenue / 1000000, 1, ',', '.') }}jt</span>
                <div class="w-full max-w-16 rounded-t-lg bg-maroon-800" style="height: {{ max(4, (int) (($item->revenue / $maxRevenue) * 70)) }}%"></div>
                <span class="text-center text-[9px] text-ink-faint sm:text-xs">{{ $item->month }}</span>
            </div>
        @endforeach
    </div>
    <div class="sr-only">
        @foreach($monthly as $item)<p>{{ $item->month }}: @money($item->revenue) dari {{ $item->orders }} pesanan.</p>@endforeach
    </div>
</section>
<section class="card mt-6">
    <h2 class="font-display text-xl font-semibold">Produk terlaris</h2>
    <div class="mt-4 divide-y divide-border-subtle">
        @forelse($topProducts as $product)
            <div class="flex justify-between gap-3 py-3 text-sm"><span>{{ $product->product_name }}</span><strong>{{ $product->quantity }} terjual</strong></div>
        @empty
            <p class="py-4 text-sm text-ink-faint">Belum ada transaksi terverifikasi.</p>
        @endforelse
    </div>
</section>
@endsection
