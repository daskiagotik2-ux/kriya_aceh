@php
    $ownsOrder = $order->user_id === null
        ? in_array($order->order_code, session('guest_order_codes', []), true)
        : auth()->check() && in_array(auth()->user()->role, ['buyer', 'seller'], true) && $order->user_id === auth()->id();
    $canManagePayment = $ownsOrder
        && in_array($order->status, ['pending', 'payment_rejected'], true)
        && ($order->payment_method === 'cod'
            ? $order->status === 'pending'
            : $order->payment_deadline_at?->isFuture());
@endphp

@if($ownsOrder && $order->payment_method === 'cod' && $order->status === 'pending')
    <section class="card mt-5">
        <h2 class="font-display text-xl font-semibold">Pembayaran di tempat</h2>
        <p class="mt-2 text-sm leading-6 text-ink-muted">Siapkan pembayaran saat pesanan diterima.</p>
    </section>
@elseif($ownsOrder && $order->payment_deadline_at && in_array($order->payment_method, ['transfer_bank', 'qris'], true))
    <section class="card mt-5" aria-label="Informasi pembayaran">
        <p class="text-sm text-ink-muted">Batas pembayaran</p>
        <p class="mt-1 font-semibold text-ink-strong">{{ $order->payment_deadline_at->format('d M Y, H:i') }}</p>
        @if($order->status === 'payment_rejected' && $order->payment_rejection_reason)
            <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-4">
                <h2 class="font-semibold text-amber-950">Bukti pembayaran perlu diperbaiki</h2>
                <p class="mt-1 whitespace-pre-line text-sm leading-6 text-amber-900">{{ $order->payment_rejection_reason }}</p>
            </div>
        @endif
    </section>
@endif

@if($canManagePayment)
    @if(in_array($order->payment_method, ['transfer_bank', 'qris'], true))
        <section class="card mt-5 grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <x-payment-instructions :instructions="$siteSettings->paymentInstructions()" :method="$order->payment_method" :deadline-label="config('payments.deadline_hours', 24).' jam'" />
                <div class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-xl bg-surface-muted p-4">
                    <span><span class="block text-xs text-ink-muted">Total yang harus dibayar</span><strong class="text-lg text-brand-strong">@money($order->total)</strong></span>
                    <button type="button" class="btn-outline px-4 py-2" data-copy-value="{{ $order->total }}">Salin total</button>
                </div>
                @if($ownsOrder && $order->payment_proof)
                    <a class="inline-flex items-center font-semibold text-brand" href="{{ route('orders.payment-proof', $order) }}">Lihat bukti pembayaran yang diunggah</a>
                @endif
            </div>
            @if($order->status === 'payment_rejected' || ($order->status === 'pending' && ! $order->payment_proof))
                <form method="POST" action="{{ route('orders.payment.replace', $order) }}" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <h2 class="font-display text-lg font-semibold text-ink-strong">{{ $order->status === 'payment_rejected' ? 'Unggah bukti baru' : 'Unggah bukti pembayaran' }}</h2>
                <label class="form-label" for="replacement-payment-proof">Bukti transfer atau QRIS</label>
                <input id="replacement-payment-proof" type="file" name="payment_proof" accept="image/jpeg,image/png,image/webp" required class="field w-full">
                <p class="text-sm leading-6 text-ink-muted">{{ __('ui.payment_proof_help') }}</p>
                @error('payment_proof')<p class="text-sm text-red-700">{{ $message }}</p>@enderror
                <button class="btn-primary px-4 py-2">{{ $order->status === 'payment_rejected' ? 'Kirim bukti baru' : 'Kirim bukti pembayaran' }}</button>
                </form>
            @endif

            <form method="POST" action="{{ route('orders.cancel', $order) }}" class="space-y-3" data-confirm="{{ __('ui.confirm_cancel_order') }}">
                @csrf
                @method('PATCH')
                <h2 class="font-display text-lg font-semibold text-ink-strong">Batalkan pesanan</h2>
                <p class="text-sm leading-6 text-ink-muted">Pembatalan hanya tersedia sebelum pembayaran diverifikasi.</p>
                <button class="btn-outline px-4 py-2">Batalkan pesanan</button>
            </form>
        </section>
    @else
        <section class="card mt-5">
            <h2 class="font-display text-xl font-semibold">Batalkan pesanan</h2>
            <form method="POST" action="{{ route('orders.cancel', $order) }}" class="mt-3" data-confirm="{{ __('ui.confirm_cancel_order') }}">
                @csrf
                @method('PATCH')
                <button class="btn-outline px-4 py-2">Batalkan pesanan</button>
            </form>
        </section>
    @endif
@endif
