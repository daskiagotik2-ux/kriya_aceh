<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <title>{{ __('ui.invoice') }} {{ $order->order_code }} · Kriya Aceh</title>
    <style>
        @page { margin: 18mm; }
        body { color: #29231f; font-family: DejaVu Sans, sans-serif; font-size: 10pt; line-height: 1.5; }
        .toolbar { display: flex; gap: 10px; margin: 0 auto 20px; max-width: 760px; }
        .toolbar a, .toolbar button { background: #6f2632; border: 0; border-radius: 6px; color: #fff; cursor: pointer; font: inherit; padding: 9px 14px; text-decoration: none; }
        .invoice { margin: 0 auto; max-width: 760px; }
        .header { border-bottom: 2px solid #6f2632; display: flex; justify-content: space-between; padding-bottom: 14px; }
        h1 { color: #6f2632; font-size: 22pt; margin: 0; }
        h2 { font-size: 11pt; margin: 0 0 8px; }
        .muted { color: #6b625b; font-size: 9pt; }
        .code { color: #6f2632; font-size: 12pt; font-weight: bold; margin-top: 6px; }
        .details { display: grid; gap: 20px; grid-template-columns: 1fr 1fr; margin: 24px 0; }
        .panel { border: 1px solid #e4ddd4; border-radius: 6px; padding: 12px; }
        table { border-collapse: collapse; margin-top: 18px; width: 100%; }
        th, td { border-bottom: 1px solid #e4ddd4; padding: 9px 6px; text-align: left; }
        th { background: #f7f3ed; color: #534943; font-size: 8pt; text-transform: uppercase; }
        .number { text-align: right; white-space: nowrap; }
        .totals { margin: 16px 0 0 auto; max-width: 320px; }
        .total-row { display: flex; justify-content: space-between; padding: 5px 0; }
        .grand-total { border-top: 2px solid #6f2632; color: #6f2632; font-size: 13pt; font-weight: bold; margin-top: 6px; padding-top: 10px; }
        .footer { border-top: 1px solid #e4ddd4; color: #6b625b; margin-top: 36px; padding-top: 12px; text-align: center; }
        @media print { .toolbar { display: none; } body { print-color-adjust: exact; -webkit-print-color-adjust: exact; } }
    </style>
</head>
<body>
    <nav class="toolbar" aria-label="{{ __('ui.invoice_actions') }}">
        <a href="{{ $order->user_id ? route('orders.show', $order) : route('orders.track') }}">{{ __('ui.return_to_order') }}</a>
        <a href="{{ route('orders.invoice.pdf', $order) }}">{{ __('ui.download_pdf') }}</a>
        <button type="button" onclick="window.print()">{{ __('ui.print_invoice') }}</button>
    </nav>
    <article class="invoice">
        <header class="header">
            <div>
                <h1>Kriya Aceh</h1>
                <div class="muted">{{ $order->seller->shop_name }}</div>
            </div>
            <div class="number">
                <strong>{{ __('ui.invoice_receipt') }}</strong>
                <div class="code">{{ $order->order_code }}</div>
                <div class="muted">{{ __('ui.issued_at') }}: {{ $order->created_at->format('d M Y, H:i') }}</div>
            </div>
        </header>

        <section class="details">
            <div class="panel">
                <h2>{{ __('ui.billed_to') }}</h2>
                <strong>{{ $order->buyer?->name ?? $order->buyer_name }}</strong><br>
                {{ $order->buyer_email }}<br>
                {{ $order->buyer_whatsapp }}<br>
                {{ $order->full_shipping_address }}
            </div>
            <div class="panel">
                <h2>{{ __('ui.order_information') }}</h2>
                {{ __('ui.seller') }}: {{ $order->seller->shop_name }}<br>
                {{ __('ui.payment_method') }}: {{ ['cod' => 'Bayar di Tempat (COD)', 'qris' => 'QRIS', 'transfer_bank' => __('ui.bank_transfer')][$order->payment_method] ?? $order->payment_method }}<br>
                Metode pengiriman: {{ config("kriya.shipping_methods.{$order->shipping_method}.label", 'Belum tersedia') }}<br>
                {{ __('ui.order_status') }}: {{ $order->status_label }}<br>
                Ongkir: @money($order->shipping_fee ?: $order->shipping_cost)<br>
                {{ __('ui.courier') }}: {{ $order->courier ?: 'Ambil di toko' }}<br>
                {{ __('ui.tracking_number') }}: {{ $order->tracking_number ?: __('ui.not_available') }}
                @if($order->seller_note)<br>Catatan: {{ $order->seller_note }}@endif
            </div>
        </section>

        <table>
            <thead>
                <tr>
                    <th>{{ __('ui.product') }}</th>
                    <th class="number">{{ __('ui.quantity') }}</th>
                    <th class="number">{{ __('ui.unit_price') }}</th>
                    <th class="number">{{ __('ui.subtotal') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}@if($item->variant_label) <span class="muted">({{ $item->variant_label }})</span>@endif</td>
                        <td class="number">{{ $item->quantity }}</td>
                        <td class="number">@money($item->price)</td>
                        <td class="number">@money($item->price * $item->quantity)</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="totals">
            <div class="total-row"><span>{{ __('ui.shipping_fee') }}</span><span>@money($order->shipping_fee ?: $order->shipping_cost)</span></div>
            <div class="total-row grand-total"><span>{{ __('ui.total') }}</span><span>@money($order->total)</span></div>
        </div>
        <footer class="footer">{{ __('ui.invoice_note') }}</footer>
    </article>
</body>
</html>
