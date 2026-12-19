@extends('layouts.app')
@section('title', 'Pesanan Berhasil | Kriya Aceh')
@section('description', 'Pesanan Anda berhasil dibuat. Periksa instruksi pembayaran dan status pesanan.')
@section('content')
@php
    $itemSummary = $order->items->map(fn ($item) => "• {$item->product_name} × {$item->quantity} — ".\App\Support\Money::format($item->price * $item->quantity))->implode("\n");
    $confirmationMessage = "Halo {$order->seller->shop_name}, saya ingin mengonfirmasi pesanan.\n\nKode pesanan: {$order->order_code}\nDaftar item:\n{$itemSummary}\nTotal: ".\App\Support\Money::format($order->total)."\nAlamat: {$order->full_shipping_address}\n\nMohon kabari jika pesanan sudah diterima.";
@endphp
<div class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:px-8">
    <section class="card text-center">
        <span class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-olive-100 text-3xl font-semibold text-olive-700" aria-hidden="true">✓</span>
        <p class="eyebrow mt-6">Terima kasih telah mendukung perajin Aceh</p>
        <h1 class="mt-2 font-display text-3xl font-semibold text-ink-strong">Pesanan berhasil dibuat</h1>
        <p class="mt-3 text-sm leading-6 text-ink-muted">Kode pesanan{{ $orders->count() > 1 ? ' Anda' : '' }} <strong class="text-ink-strong">{{ $orders->pluck('order_code')->implode(', ') }}</strong></p>
        <p class="mt-1 text-sm text-ink-muted">Total seluruh pesanan <strong class="text-brand-strong">@money($orders->sum('total'))</strong></p>
        <div class="mt-6 flex flex-wrap justify-center gap-3">
            @auth
                <a href="{{ route('orders.show', $order) }}" class="btn-primary px-6 py-3">Lihat detail pesanan</a>
            @else
                <a href="{{ route('orders.track') }}" class="btn-primary px-6 py-3">Lacak pesanan</a>
            @endauth
            @if($order->seller->whatsapp)
                <a href="{{ \App\Support\WhatsApp::link($order->seller->whatsapp, $confirmationMessage) }}" target="_blank" rel="noopener noreferrer" class="btn-outline px-6 py-3">Konfirmasi via WhatsApp</a>
            @endif
        </div>
    </section>
    @foreach($orders as $paymentOrder)
        <div class="mt-5 border-t border-sand pt-5">
            <h2 class="font-display text-xl font-semibold">{{ $paymentOrder->seller->shop_name }} · {{ $paymentOrder->order_code }}</h2>
            <p class="mt-1 text-sm text-ink-muted">Total pesanan <strong>@money($paymentOrder->total)</strong></p>
            @include('orders._payment-actions', ['order' => $paymentOrder])
            @if($paymentOrder->shipping_method === 'pickup')
                <div class="mt-4 rounded-xl border border-sand p-4">
                    <h3 class="font-semibold">Pengambilan di toko</h3>
                    <p class="mt-2 text-sm text-ink-muted">{{ $paymentOrder->seller->shop_name }} · {{ $paymentOrder->seller->city ?: 'Aceh' }}</p>
                    <p class="mt-2 text-sm leading-6">Hubungi penjual untuk menyepakati waktu pengambilan pesanan.</p>
                    @if($paymentOrder->seller_note)<p class="mt-3 text-sm"><strong>Catatan untuk penjual:</strong> {{ $paymentOrder->seller_note }}</p>@endif
                </div>
            @endif
        </div>
    @endforeach
</div>
@endsection
