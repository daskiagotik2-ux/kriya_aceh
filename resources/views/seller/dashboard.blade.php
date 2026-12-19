@extends('layouts.seller')
@section('page-title', 'Ringkasan toko')
@section('seller-content')
@if(!$seller)
    <div class="workspace-action-panel"><div><p class="eyebrow">Mulai berjualan</p><h2 class="account-section-title">Toko belum terdaftar</h2><p class="mt-2 text-ink-muted">Daftarkan toko untuk mulai menjual kerajinan Anda.</p></div><a class="btn-primary mt-5 inline-flex px-5 py-3" href="{{ route('seller.apply') }}">Daftarkan toko</a></div>
@elseif($seller->status !== 'approved')
    <div class="workspace-action-panel"><div><span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold capitalize text-amber-800">Status {{ $seller->status }}</span>
        @if($seller->status === 'rejected')
            <h2 class="mt-4 font-display text-2xl">Pendaftaran toko perlu diperbaiki</h2>
            <p class="mt-2 whitespace-pre-line text-ink-muted">{{ $seller->rejection_reason }}</p>
            <a class="btn-primary mt-5 inline-flex px-5 py-3" href="{{ route('seller.apply') }}">Perbaiki dan daftar ulang</a>
        @else
            <h2 class="mt-4 font-display text-2xl">Pendaftaran toko sedang ditinjau</h2>
            <p class="mt-2 text-ink-muted">Admin akan memeriksa informasi toko Anda. Fitur pengelolaan produk aktif setelah toko disetujui.</p>
            <a class="btn-outline mt-5 inline-flex px-5 py-3" href="{{ route('seller.products.index') }}">Lihat status produk</a>
        @endif
    </div></div>
@else
    <section class="workspace-shop-banner"><div><p class="workspace-shop-kicker">Toko Anda</p><h2>{{ $seller->shop_name }}</h2></div><a href="{{ route('sellers.show', $seller) }}" class="workspace-shop-link">Lihat profil publik</a></section>
    <div class="workspace-stat-grid seller-stat-grid grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <article class="workspace-stat-card"><p>Produk aktif</p><strong>{{ $productCount }}</strong><span>Produk siap dibeli</span></article>
        <article class="workspace-stat-card"><p>Total pesanan</p><strong>{{ $orderCount }}</strong><span>Pesanan dari pembeli</span></article>
        <article class="workspace-stat-card workspace-stat-card-wide sm:col-span-2 lg:col-span-2"><p>Nilai penjualan terverifikasi</p><strong>@money($salesTotal)</strong><span>Penjualan toko Anda</span></article>
    </div>
    <section class="mt-8 card"><div class="mb-4 flex flex-wrap items-center justify-between gap-3"><h2 class="font-display text-xl font-semibold">Pesanan terbaru</h2><a href="{{ route('seller.orders.index') }}" class="text-sm font-semibold text-brand">Semua pesanan</a></div>
        @forelse($recentOrders as $order)<a href="{{ route('seller.orders.show', $order) }}" class="workspace-order-row"><span><strong>{{ $order->order_code }}</strong><span class="ml-3 text-ink-faint">{{ $order->buyer?->name ?? $order->buyer_name }}</span></span><span class="workspace-order-meta">{{ $order->status_label }} · @money($order->total)</span></a>@empty<p class="text-sm text-ink-faint">Belum ada pesanan masuk.</p>@endforelse
    </section>
@endif
@endsection
