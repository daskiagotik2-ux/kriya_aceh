@extends('layouts.app')
@section('content')
@php
    $adminNavigation = [
        ['label' => 'Ringkasan', 'route' => 'admin.dashboard', 'active' => request()->routeIs('admin.dashboard')],
        ['label' => 'Toko', 'route' => 'admin.sellers.index', 'active' => request()->routeIs('admin.sellers.*')],
        ['label' => 'Produk', 'route' => 'admin.products.index', 'active' => request()->routeIs('admin.products.*')],
        ['label' => 'Ulasan', 'route' => 'admin.reviews.index', 'active' => request()->routeIs('admin.reviews.*')],
        ['label' => 'Pesanan', 'route' => 'admin.orders.index', 'active' => request()->routeIs('admin.orders.*')],
        ['label' => 'Kategori', 'route' => 'admin.categories.index', 'active' => request()->routeIs('admin.categories.*')],
        ['label' => 'Tarif ongkir', 'route' => 'admin.shipping-rates.index', 'active' => request()->routeIs('admin.shipping-rates.*')],
        ['label' => 'Promo', 'route' => 'admin.promotions.index', 'active' => request()->routeIs('admin.promotions.*')],
        ['label' => 'Banner', 'route' => 'admin.banners.index', 'active' => request()->routeIs('admin.banners.*')],
        ['label' => 'Cerita', 'route' => 'admin.stories.index', 'active' => request()->routeIs('admin.stories.*')],
        ['label' => 'Pengaturan', 'route' => 'admin.settings.edit', 'active' => request()->routeIs('admin.settings.*')],
        ['label' => 'Log aktivitas', 'route' => 'admin.activity-logs.index', 'active' => request()->routeIs('admin.activity-logs.*')],
        ['label' => 'Pengguna', 'route' => 'admin.users.index', 'active' => request()->routeIs('admin.users.*')],
        ['label' => 'Laporan', 'route' => 'admin.reports.index', 'active' => request()->routeIs('admin.reports.*')],
    ];
@endphp
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <header class="workspace-header">
        <div>
            <p class="workspace-eyebrow">Ruang pengelola</p>
            <h1 class="workspace-title">@yield('page-title', 'Dashboard Admin')</h1>
            <p class="workspace-description">Kelola toko, produk, pesanan, dan aktivitas marketplace Kriya Aceh.</p>
        </div>
        <span class="workspace-user">{{ auth()->user()->name }}</span>
    </header>
    <nav class="workspace-navigation" aria-label="Navigasi admin">
        @foreach($adminNavigation as $item)
            <a href="{{ route($item['route']) }}" @class(['workspace-navigation-link', 'is-active' => $item['active']]) @if($item['active']) aria-current="page" @endif>{{ $item['label'] }}</a>
        @endforeach
    </nav>
    @yield('admin-content')
</div>
@endsection
