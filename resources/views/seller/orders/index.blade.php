@extends('layouts.seller')
@section('page-title', 'Pesanan masuk')
@section('description', 'Lihat status pesanan masuk dan hubungi pembeli melalui WhatsApp.')
@section('seller-content')
<div class="overflow-x-auto rounded-2xl border border-border-subtle bg-surface-raised"><table class="w-full min-w-[850px] text-left text-sm"><thead class="bg-surface-muted text-xs uppercase text-ink-faint"><tr><th class="p-4">Pesanan</th><th class="p-4">Pembeli</th><th class="p-4">Total</th><th class="p-4">Status</th><th class="p-4">Aksi</th></tr></thead><tbody class="divide-y divide-border-subtle">
@forelse($orders as $order)
    @php
        $buyerMessage = match($order->status) {
            'processed' => "Halo ".($order->buyer?->name ?? $order->buyer_name).", pesanan {$order->order_code} sedang kami siapkan. Kami akan memberi kabar saat pesanan dikirim.",
            'shipped' => "Halo ".($order->buyer?->name ?? $order->buyer_name).", pesanan {$order->order_code} sudah dikirim. Nomor resi: {$order->tracking_number}. Terima kasih sudah berbelanja.",
            'completed' => "Halo ".($order->buyer?->name ?? $order->buyer_name).", pesanan {$order->order_code} telah selesai. Terima kasih telah mendukung karya pengrajin Aceh.",
            'payment_rejected' => "Halo ".($order->buyer?->name ?? $order->buyer_name).", bukti pembayaran untuk pesanan {$order->order_code} perlu diperbaiki. Silakan unggah bukti pembayaran baru.",
            'expired' => "Halo ".($order->buyer?->name ?? $order->buyer_name).", pesanan {$order->order_code} kedaluwarsa karena pembayaran belum diterima.",
            'cancelled' => "Halo ".($order->buyer?->name ?? $order->buyer_name).", pesanan {$order->order_code} telah dibatalkan.",
            default => "Halo ".($order->buyer?->name ?? $order->buyer_name).", kami menerima pesanan {$order->order_code}. Pembayaran sedang menunggu verifikasi admin.",
        };
    @endphp
    @php($buyerWhatsapp = $order->buyer?->phone ?? $order->buyer_whatsapp)
    <tr><td class="p-4 font-semibold">{{ $order->order_code }}</td><td class="p-4">{{ $order->buyer?->name ?? $order->buyer_name }}<span class="mt-1 block text-xs text-ink-muted">{{ config("kriya.shipping_methods.{$order->shipping_method}.label", '—') }} · @money($order->shipping_fee ?: $order->shipping_cost)</span></td><td class="p-4">@money($order->total)</td><td class="p-4">{{ $order->status_label }}</td><td class="p-4"><div class="flex gap-3"><a class="font-semibold text-brand" href="{{ route('seller.orders.show', $order) }}">Kelola</a>@if($buyerWhatsapp)<a class="font-semibold text-emerald-700" target="_blank" rel="noopener noreferrer" href="{{ \App\Support\WhatsApp::link($buyerWhatsapp, $buyerMessage) }}">Hubungi Pembeli</a>@endif</div></td></tr>
@empty<tr><td colspan="5" class="p-8 text-center text-ink-faint">Belum ada pesanan.</td></tr>@endforelse
</tbody></table></div><x-pagination :paginator="$orders" />
@endsection
