@extends('layouts.inside')
@section('title', 'Akun Saya — Kriya Aceh')
@section('content')
@php
    $accountRoleLabel = match (auth()->user()->role) {
        'admin' => 'Administrator',
        'seller' => 'Pengrajin',
        default => 'Pembeli',
    };
@endphp
<div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
    <section class="account-welcome-panel">
        <div>
            <p class="account-welcome-eyebrow">Ruang pribadi Kriya Aceh</p>
            <h1 class="account-welcome-title">Halo, {{ auth()->user()->name }}</h1>
            <p class="account-welcome-copy">Kelola aktivitas dan informasi akun Anda dengan mudah.</p>
        </div>
        <span class="account-role-badge">{{ $accountRoleLabel }}</span>
    </section>

    @if(auth()->user()->role === 'admin')
        <section class="account-role-panel">
            <div>
                <p class="eyebrow">Area administrator</p>
                <h2 class="account-section-title">Kelola marketplace</h2>
                <p class="mt-2 text-sm leading-6 text-ink-muted">Tinjau toko, moderasi produk, dan pantau pesanan dalam satu tempat.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="btn-primary px-5 py-3">Buka dashboard admin</a>
        </section>
    @elseif(auth()->user()->role === 'seller')
        <section class="account-role-panel">
            <div>
                <p class="eyebrow">Area pengrajin</p>
                <h2 class="account-section-title">Kelola toko Anda</h2>
                <p class="mt-2 text-sm leading-6 text-ink-muted">Perbarui produk, proses pesanan, dan lihat perkembangan toko.</p>
            </div>
            <a href="{{ route('seller.dashboard') }}" class="btn-primary px-5 py-3">Buka dashboard toko</a>
        </section>
    @else
        <section class="mt-9">
            <div class="mb-5">
                <p class="eyebrow">Aktivitas akun</p>
                <h2 class="account-section-title">Akses cepat</h2>
            </div>
            <div class="account-quick-grid grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <a href="{{ route('orders.index') }}" class="account-quick-card">
                    <span class="account-quick-kicker">Belanja</span>
                    <h3>Pesanan saya</h3>
                    <p>Lihat status dan riwayat pesanan Anda.</p>
                </a>
                <a href="{{ route('cart.index') }}" class="account-quick-card">
                    <span class="account-quick-kicker">Belanja</span>
                    <h3>Keranjang</h3>
                    <p>Lanjutkan memilih kerajinan favorit.</p>
                </a>
                <a href="{{ route('wishlists.index') }}" class="account-quick-card">
                    <span class="account-quick-kicker">Koleksi pribadi</span>
                    <h3>Favorit saya</h3>
                    <p>Temukan kembali produk yang Anda simpan.</p>
                </a>
                <a href="{{ route('addresses.index') }}" class="account-quick-card">
                    <span class="account-quick-kicker">Pengaturan</span>
                    <h3>Alamat tersimpan</h3>
                    <p>Atur alamat untuk checkout lebih praktis.</p>
                </a>
            </div>
            <section class="account-role-panel">
                <div>
                    <p class="eyebrow">Jadi penjual</p>
                    <h2 class="account-section-title">Punya karya untuk dijual?</h2>
                    <p class="mt-2 text-sm leading-6 text-ink-muted">Daftarkan toko menggunakan akun pembeli Anda. Setelah disetujui admin, Anda dapat mengelola produk dan pesanan.</p>
                </div>
                <a href="{{ route('seller.apply') }}" class="btn-primary px-5 py-3">Buka Toko</a>
            </section>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('products.index') }}" class="btn-primary px-5 py-3">Jelajahi produk</a>
                <a href="{{ route('profile.edit') }}" class="btn-outline px-5 py-3">Pengaturan akun</a>
            </div>
        </section>
    @endif
</div>
@endsection
