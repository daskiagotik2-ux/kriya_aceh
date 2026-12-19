@extends('layouts.app')
@section('title', 'Lacak Pesanan ” Kriya Aceh')
@section('description', 'Lacak status pesanan kerajinan Anda menggunakan kode pesanan dan nomor WhatsApp.')
@section('content')
<div class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:px-8">
    <p class="eyebrow">Perjalanan karya Anda</p>
    <h1 class="section-title">Lacak pesanan</h1>
    <p class="mt-3 max-w-xl text-sm leading-6 text-ink-muted">Masukkan kode pesanan dan nomor WhatsApp yang digunakan saat checkout untuk melihat status pembayaran dan pengiriman.</p>
    <form method="POST" action="{{ route('orders.track.search') }}" class="card mt-7 grid gap-5 sm:grid-cols-2">
        @csrf
        <div><label class="form-label" for="order_code">Kode pesanan</label><input id="order_code" name="order_code" value="{{ old('order_code') }}" required class="field w-full" placeholder="KA-261208-ABC123"></div>
        <div><label class="form-label" for="whatsapp">Nomor WhatsApp</label><input id="whatsapp" name="whatsapp" value="{{ old('whatsapp') }}" required class="field w-full" inputmode="tel" autocomplete="tel" placeholder="08xx atau +628xx">@error('whatsapp')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
        <button class="btn-primary px-5 py-3 sm:col-span-2">Cari pesanan</button>
    </form>

    @if($searched && ! $order)
        <p role="status" class="mt-6 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">Pesanan tidak ditemukan. Periksa kembali kode pesanan dan nomor WhatsApp Anda.</p>
    @elseif($order)
        <section class="card mt-7" aria-live="polite">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div><p class="text-xs text-ink-faint">{{ $order->created_at->format('d M Y, H:i') }}</p><h2 class="mt-1 font-display text-2xl font-semibold">{{ $order->order_code }}</h2><p class="mt-1 text-sm text-ink-muted">{{ $order->seller->shop_name }}</p><a class="mt-3 inline-flex rounded-lg border border-maroon-800 px-4 py-2 text-sm font-semibold text-brand hover:bg-maroon-50" href="{{ route('orders.invoice', $order) }}">{{ __('ui.open_invoice') }}</a></div>
                <span class="rounded-full bg-cream-100 px-3 py-1 text-sm font-semibold text-navy-800">{{ $order->status_label }}</span>
            </div>
            <div class="mt-5 grid gap-4 border-t border-border-subtle pt-5 text-sm sm:grid-cols-2">
                <p><span class="block text-xs text-ink-faint">Alamat lengkap</span><strong class="mt-1 block">{{ $order->full_shipping_address }}</strong></p>
                <p><span class="block text-xs text-ink-faint">Pengiriman</span><strong class="mt-1 block">{{ config("kriya.shipping_methods.{$order->shipping_method}.label", 'Belum tersedia') }} · {{ $order->courier ?: 'Ambil di toko' }}</strong><span class="mt-1 block">Ongkir: @money($order->shipping_fee ?: $order->shipping_cost) · Resi: {{ $order->tracking_number ?: 'Belum tersedia' }}</span></p>
                <p><span class="block text-xs text-ink-faint">Total pesanan</span><strong class="mt-1 block">@money($order->total)</strong></p>
            </div>
            <ul class="mt-4 divide-y divide-border-subtle border-t border-border-subtle">
                @foreach($order->items as $item)
                    <li class="flex justify-between gap-3 py-3 text-sm"><span>{{ $item->product_name }} &times; {{ $item->quantity }}</span><strong>@money($item->price * $item->quantity)</strong></li>
                @endforeach
            </ul>
        </section>
        @include('orders._payment-actions', ['order' => $order])
    @endif
</div>
@endsection
