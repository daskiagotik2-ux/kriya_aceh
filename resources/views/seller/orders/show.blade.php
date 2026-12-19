@extends('layouts.seller')
@section('page-title', 'Pesanan '.$order->order_code)
@section('description', 'Kelola pesanan dan hubungi pembeli terkait pesanan '.$order->order_code.'.')
@section('seller-content')
@php
    $buyerName = $order->buyer?->name ?? $order->buyer_name;
    $buyerWhatsapp = $order->buyer?->phone ?? $order->buyer_whatsapp;
    $buyerMessage = match($order->status) {
        'processed' => "Halo {$buyerName}, pesanan {$order->order_code} sedang kami siapkan. Kami akan memberi kabar saat pesanan dikirim.",
        'shipped' => "Halo {$buyerName}, pesanan {$order->order_code} sudah dikirim. Nomor resi: {$order->tracking_number}. Terima kasih sudah berbelanja.",
        'completed' => "Halo {$buyerName}, pesanan {$order->order_code} telah selesai. Terima kasih telah mendukung karya pengrajin Aceh.",
        'payment_rejected' => "Halo {$buyerName}, bukti pembayaran untuk pesanan {$order->order_code} perlu diperbaiki. Silakan unggah bukti pembayaran baru.",
        'expired' => "Halo {$buyerName}, pesanan {$order->order_code} kedaluwarsa karena pembayaran belum diterima.",
        'cancelled' => "Halo {$buyerName}, pesanan {$order->order_code} telah dibatalkan.",
        default => $order->payment_method === 'cod'
            ? "Halo {$buyerName}, kami menerima pesanan COD {$order->order_code}. Pesanan sedang kami siapkan."
            : "Halo {$buyerName}, kami menerima pesanan {$order->order_code}. Pembayaran sedang menunggu verifikasi admin.",
    };
@endphp
<div class="grid gap-6 lg:grid-cols-2"><section class="card"><p class="text-sm text-ink-faint">Pembeli</p><h2 class="mt-1 text-lg font-semibold">{{ $buyerName }}</h2><p class="mt-1 text-sm">{{ $buyerWhatsapp }}</p><p class="mt-4 text-xs text-ink-faint">Alamat pengiriman</p><p class="mt-1 whitespace-pre-line text-sm">{{ $order->full_shipping_address }}</p><p class="mt-4 text-sm"><span class="text-ink-faint">Metode pengiriman:</span> {{ config("kriya.shipping_methods.{$order->shipping_method}.label", '—') }}</p><p class="mt-1 text-sm"><span class="text-ink-faint">Ongkir:</span> @money($order->shipping_fee)</p><p class="mt-1 text-sm"><span class="text-ink-faint">Kurir / resi:</span> {{ $order->courier ?: 'Ambil di toko' }} · {{ $order->tracking_number ?: 'Belum diisi' }}</p>@if($order->seller_note)<p class="mt-4 text-sm"><span class="text-ink-faint">Catatan pembeli:</span> {{ $order->seller_note }}</p>@endif</section>
<section class="card">
    <h2 class="font-display text-xl font-semibold">Rincian barang</h2>
    @foreach($order->items as $item)
        <div class="flex justify-between gap-3 border-b py-3 text-sm">
            <span>{{ $item->product_name }}@if($item->variant_label)<small class="block text-ink-faint">{{ $item->variant_label }}</small>@endif &times; {{ $item->quantity }}</span>
            <strong>@money($item->price * $item->quantity)</strong>
        </div>
    @endforeach
    @if($order->gift_packaging)
        <p class="mt-3 rounded-xl bg-cream-100 p-3 text-sm font-semibold text-brand-strong">Pesanan ini mendapat bonus kemasan hadiah.</p>
    @endif
    <p class="mt-4 flex justify-between font-bold"><span>Total</span><span>@money($order->total)</span></p>
</section></div>
@if($buyerWhatsapp)<a class="btn-outline mt-6 px-5 py-3" target="_blank" rel="noopener noreferrer" href="{{ \App\Support\WhatsApp::link($buyerWhatsapp, $buyerMessage) }}">Hubungi Pembeli via WhatsApp</a>@endif
@if(in_array($order->status, ['processed', 'shipped'], true))<a class="btn-outline mt-6 px-5 py-3" href="{{ route('seller.orders.label', $order) }}">Unduh label pengiriman PDF</a>@endif
<section class="card mt-6"><h2 class="font-display text-xl font-semibold">Perbarui status</h2><p class="mt-2 text-sm text-ink-faint">{{ $order->payment_method === 'cod' ? 'Pesanan COD dapat langsung disiapkan; pembayaran dilakukan saat pesanan diterima.' : 'Pembayaran perlu diverifikasi admin sebelum pesanan dapat diproses.' }}</p>
@if($order->status === 'paid' || ($order->status === 'pending' && $order->payment_method === 'cod') || $order->status === 'processed')<form method="POST" action="{{ route('seller.orders.update', $order) }}" class="mt-4 flex flex-wrap items-end gap-3">@csrf @method('PATCH')<div><label class="form-label">Status berikutnya</label><select name="status" class="field">@if($order->status === 'paid' || $order->status === 'pending')<option value="processed">Diproses</option>@else<option value="shipped">{{ $order->shipping_method === 'pickup' ? 'Siap diambil' : 'Dikirim' }}</option>@endif</select></div>@if($order->status === 'processed' && $order->shipping_method !== 'pickup')<div><label class="form-label">Nomor resi</label><input class="field" name="tracking_number" required value="{{ $order->tracking_number }}"></div>@endif<button class="btn-primary px-5 py-3">Simpan</button></form>@else<p class="mt-3 rounded-xl bg-cream-100 p-3 text-sm">Status saat ini: {{ $order->status_label }}{{ $order->tracking_number ? ' · Resi '.$order->tracking_number : '' }}</p>@endif
</section>
@endsection
