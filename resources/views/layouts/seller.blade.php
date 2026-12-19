@extends('layouts.app')
@section('content')
@php
    $sellerNavigation = [
        ['label' => 'Ringkasan', 'route' => 'seller.dashboard', 'active' => request()->routeIs('seller.dashboard')],
        ['label' => 'Produk', 'route' => 'seller.products.index', 'active' => request()->routeIs('seller.products.*')],
        ['label' => 'Pesanan', 'route' => 'seller.orders.index', 'active' => request()->routeIs('seller.orders.*')],
        ['label' => 'Ulasan', 'route' => 'seller.reviews.index', 'active' => request()->routeIs('seller.reviews.*')],
        ['label' => 'Laporan', 'route' => 'seller.reports.index', 'active' => request()->routeIs('seller.reports.*')],
    ];
@endphp
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <header class="workspace-header">
        <div>
            <p class="workspace-eyebrow">Ruang pengrajin</p>
            <h1 class="workspace-title">@yield('page-title', 'Dashboard Toko')</h1>
            <p class="workspace-description">Kelola produk, pesanan, dan perkembangan toko Anda.</p>
        </div>
        <span class="workspace-user">{{ auth()->user()->name }}</span>
    </header>
    <nav class="workspace-navigation" aria-label="Navigasi toko">
        @foreach($sellerNavigation as $item)
            <a href="{{ route($item['route']) }}" @class(['workspace-navigation-link', 'is-active' => $item['active']]) @if($item['active']) aria-current="page" @endif>{{ $item['label'] }}</a>
        @endforeach
    </nav>
    @yield('seller-content')
</div>
@endsection
