@extends('layouts.inside')
@section('title', 'Pesanan Saya ” Kriya Aceh')
@section('description', 'Lihat riwayat pesanan, status pembayaran, dan pengiriman kerajinan Anda.')
@section('content')
<div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8"><p class="eyebrow">Belanja Anda</p><h1 class="section-title">Riwayat pesanan</h1>
    <div class="mt-7 space-y-4">@forelse($orders as $order)
        <a href="{{ route('orders.show', $order) }}" class="block rounded-2xl border border-border-subtle bg-surface-raised p-5 transition hover:border-gold-400">
            <div class="flex flex-wrap items-center justify-between gap-3"><div><p class="text-xs text-ink-faint">{{ $order->created_at->format('d M Y') }} · {{ $order->order_code }}</p><h2 class="mt-1 font-semibold">{{ $order->seller->shop_name }}</h2></div><span class="rounded-full bg-cream-100 px-3 py-1 text-xs font-semibold text-brand">{{ $order->status_label }}</span></div>
            <div class="mt-4 flex justify-between text-sm text-ink-muted"><span>{{ $order->items->sum('quantity') }} barang · {{ config("kriya.shipping_methods.{$order->shipping_method}.label", 'Pengiriman') }}</span><strong class="text-brand-strong">@money($order->total)</strong></div>
        </a>
    @empty<div class="rounded-2xl bg-surface-raised p-10 text-center text-ink-faint">Belum ada pesanan. <a class="font-semibold text-brand" href="{{ route('products.index') }}">Mulai jelajahi karya &rarr;</a></div>@endforelse</div>
    <x-pagination :paginator="$orders" />
</div>
@endsection
