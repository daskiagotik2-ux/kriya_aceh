<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 7mm; }
        body { color: #201b18; font-family: DejaVu Sans, sans-serif; font-size: 10pt; }
        .brand { border-bottom: 2px solid #6f2632; padding-bottom: 8px; }
        .brand h1 { color: #6f2632; font-size: 17pt; margin: 0 0 4px; }
        .muted { color: #68615b; font-size: 8pt; }
        .code { border: 1px solid #b9a98e; font-size: 12pt; font-weight: bold; margin: 12px 0; padding: 8px; text-align: center; }
        .section { border-bottom: 1px solid #ded8ce; padding: 8px 0; }
        .label { color: #68615b; font-size: 8pt; font-weight: bold; margin-bottom: 4px; text-transform: uppercase; }
        .value { line-height: 1.5; overflow-wrap: break-word; }
        .items { font-size: 8pt; margin-top: 5px; }
        .footer { color: #68615b; font-size: 8pt; margin-top: 12px; text-align: center; }
    </style>
</head>
<body>
    <header class="brand">
        <h1>Kriya Aceh · {{ $order->seller->shop_name }}</h1>
        <div class="muted">{{ $order->seller->city ?: 'Aceh' }} · {{ config("kriya.shipping_methods.{$order->shipping_method}.label", $order->courier) }} · {{ $order->courier }}</div>
    </header>
    <div class="code">{{ $order->order_code }} · {{ $order->tracking_number ?: 'RESI BELUM DIISI' }}</div>
    <section class="section">
        <div class="label">Kepada</div>
        <div class="value"><strong>{{ $order->buyer?->name ?? $order->buyer_name }}</strong><br>{{ $order->buyer_whatsapp }}</div>
    </section>
    <section class="section">
        <div class="label">Alamat tujuan · {{ $order->shipping_city }}</div>
        <div class="value">{{ $order->full_shipping_address }}</div>
    </section>
    <section class="section">
        <div class="label">Isi paket</div>
        @foreach($order->items as $item)
            <div class="items">{{ $item->product_name }}@if($item->variant_label) ({{ $item->variant_label }})@endif × {{ $item->quantity }}</div>
        @endforeach
    </section>
    <footer class="footer">Terima kasih telah mendukung pengrajin lokal Aceh.</footer>
</body>
</html>
