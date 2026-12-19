@extends('layouts.admin')
@section('page-title', 'Ringkasan platform')
@section('admin-content')
<section class="workspace-stat-grid grid gap-4 sm:grid-cols-2 lg:grid-cols-3" aria-label="Ringkasan statistik">
    <article class="workspace-stat-card"><p>Total pengguna</p><strong>{{ $userCount }}</strong><span>Semua akun terdaftar</span></article>
    <article class="workspace-stat-card"><p>Toko terdaftar</p><strong>{{ $sellerCount }}</strong><span>Profil pengrajin</span></article>
    <article class="workspace-stat-card"><p>Menunggu verifikasi</p><strong>{{ $pendingSellers }}</strong><span>Toko perlu ditinjau</span></article>
    <article class="workspace-stat-card"><p>Total produk</p><strong>{{ $productCount }}</strong><span>Produk di katalog</span></article>
    <article class="workspace-stat-card"><p>Total pesanan</p><strong>{{ $orderCount }}</strong><span>Pesanan marketplace</span></article>
    <article class="workspace-stat-card workspace-stat-card-wide"><p>Nilai pembayaran terverifikasi</p><strong>@money($salesTotal)</strong><span>Total transaksi terverifikasi</span></article>
</section>
<section class="workspace-action-panel">
    <div>
        <p class="eyebrow">Pusat pengelolaan</p>
        <h2 class="account-section-title">Kelola platform</h2>
        <p class="mt-2 max-w-2xl text-sm leading-6 text-ink-muted">Moderasi produk dan ulasan, atur promo dan banner, serta pantau aktivitas marketplace.</p>
    </div>
    <div class="mt-5 flex flex-wrap gap-3">
        <a class="btn-primary px-4 py-2.5" href="{{ route('admin.sellers.index') }}">Tinjau toko</a>
        <a class="btn-outline px-4 py-2.5" href="{{ route('admin.orders.index') }}">Verifikasi pembayaran</a>
        <a class="btn-outline px-4 py-2.5" href="{{ route('admin.promotions.index') }}">Kelola promo</a>
        <a class="btn-outline px-4 py-2.5" href="{{ route('admin.reports.index') }}">Buka laporan</a>
    </div>
</section>
@endsection
