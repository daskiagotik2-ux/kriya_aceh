@extends('layouts.admin')
@section('page-title', 'Verifikasi pesanan')
@section('admin-content')
<div class="overflow-x-auto rounded-2xl border border-border-subtle bg-surface-raised">
    <table class="w-full min-w-[1000px] text-left text-sm">
        <thead class="bg-surface-muted text-xs uppercase text-ink-faint">
            <tr><th class="p-4">Kode</th><th class="p-4">Pembeli</th><th class="p-4">Toko</th><th class="p-4">Pengiriman</th><th class="p-4">Alamat / catatan</th><th class="p-4">Total</th><th class="p-4">Status</th><th class="p-4">Batas bayar</th><th class="p-4">Pembayaran</th></tr>
        </thead>
        <tbody class="divide-y divide-border-subtle">
            @foreach($orders as $order)
                <tr>
                    <td class="p-4 font-semibold">{{ $order->order_code }}</td>
                    <td class="p-4">{{ $order->buyer?->name ?? $order->buyer_name }}</td>
                    <td class="p-4">{{ $order->seller->shop_name }}</td>
                    <td class="p-4">{{ config("kriya.shipping_methods.{$order->shipping_method}.label", '—') }}<br><span class="text-xs text-ink-muted">{{ $order->courier ?: 'Tanpa kurir' }} · @money($order->shipping_fee ?: $order->shipping_cost)</span></td>
                    <td class="max-w-xs p-4"><span class="block">{{ $order->full_shipping_address }}</span>@if($order->seller_note)<span class="mt-1 block text-xs text-ink-muted">Catatan: {{ $order->seller_note }}</span>@endif</td>
                    <td class="p-4">@money($order->total)</td>
                    <td class="p-4">{{ $order->status_label }}</td>
                    <td class="p-4">{{ $order->payment_deadline_at?->format('d M Y, H:i') ?? '—' }}</td>
                    <td class="space-y-2 p-4">
                        @if($order->payment_proof && in_array($order->status, ['pending', 'payment_rejected'], true))
                            <a class="font-semibold text-brand" target="_blank" rel="noopener noreferrer" href="{{ route('admin.orders.payment-proof', $order) }}">Lihat bukti</a>
                        @endif
                        @if($order->status === 'pending' && $order->payment_proof && (! $order->payment_deadline_at || $order->payment_deadline_at->isFuture()))
                            <form method="POST" action="{{ route('admin.orders.verify-payment', $order) }}" data-confirm="{{ __('ui.confirm_verify_payment') }}">
                                @csrf
                                @method('PATCH')
                                <button class="font-semibold text-emerald-700">Verifikasi pembayaran</button>
                            </form>
                            <details>
                                <summary class="cursor-pointer font-semibold text-red-700">Tolak bukti</summary>
                                <form method="POST" action="{{ route('admin.orders.reject-payment', $order) }}" class="mt-2 space-y-2">
                                    @csrf
                                    @method('PATCH')
                                    <label class="sr-only" for="rejection-reason-{{ $order->id }}">Alasan penolakan</label>
                                    <textarea id="rejection-reason-{{ $order->id }}" name="payment_rejection_reason" rows="3" maxlength="1000" required class="field w-full" placeholder="Jelaskan alasan bukti ditolak"></textarea>
                                    @error('payment_rejection_reason')<p class="text-xs text-red-700">{{ $message }}</p>@enderror
                                    <button class="rounded-lg bg-red-700 px-3 py-2 text-xs font-semibold text-white">Tolak dan minta unggah ulang</button>
                                </form>
                            </details>
                        @elseif($order->status === 'pending' && ! $order->payment_proof)
                            <p class="text-xs text-ink-muted">@if($order->payment_method === 'cod')Pesanan COD, tidak memerlukan verifikasi bukti.@elseMenunggu pembeli membayar dan mengunggah bukti.@endif</p>
                        @elseif($order->status === 'payment_rejected')
                            <p class="text-xs text-ink-muted">Menunggu bukti baru dari pembeli.</p>
                        @else
                            <span class="text-ink-faint">”</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<x-pagination :paginator="$orders" />
@endsection
