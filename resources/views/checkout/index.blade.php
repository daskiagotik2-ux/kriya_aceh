@extends('layouts.app')
@section('title', 'Selesaikan Pesananmu | Kriya Aceh')
@section('description', 'Lengkapi alamat, pilih pengiriman dan pembayaran untuk pesanan Kriya Aceh.')
@section('content')
@php
    $provinces = ['Aceh', 'Sumatera Utara', 'Sumatera Barat', 'Riau', 'Kepulauan Riau', 'Jambi', 'Sumatera Selatan', 'Kepulauan Bangka Belitung', 'Bengkulu', 'Lampung', 'DKI Jakarta', 'Jawa Barat', 'Jawa Tengah', 'DI Yogyakarta', 'Jawa Timur', 'Banten', 'Bali', 'Nusa Tenggara Barat', 'Nusa Tenggara Timur', 'Kalimantan Barat', 'Kalimantan Tengah', 'Kalimantan Selatan', 'Kalimantan Timur', 'Kalimantan Utara', 'Sulawesi Utara', 'Gorontalo', 'Sulawesi Tengah', 'Sulawesi Barat', 'Sulawesi Selatan', 'Sulawesi Tenggara', 'Maluku', 'Maluku Utara', 'Papua', 'Papua Barat', 'Papua Selatan', 'Papua Tengah', 'Papua Pegunungan', 'Papua Barat Daya'];
    $acehCities = ['Aceh Barat', 'Aceh Barat Daya', 'Aceh Besar', 'Aceh Jaya', 'Aceh Selatan', 'Aceh Singkil', 'Aceh Tamiang', 'Aceh Tengah', 'Aceh Tenggara', 'Aceh Timur', 'Aceh Utara', 'Bener Meriah', 'Bireuen', 'Gayo Lues', 'Nagan Raya', 'Pidie', 'Pidie Jaya', 'Simeulue', 'Banda Aceh', 'Langsa', 'Lhokseumawe', 'Sabang', 'Subulussalam'];
@endphp
<section class="bg-paper">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <nav class="text-sm text-ink-muted" aria-label="Breadcrumb"><a href="{{ route('home') }}" class="hover:text-brand">Beranda</a><span class="mx-2">/</span><span aria-current="page">Checkout</span></nav>
        <div class="mt-5">
            <p class="eyebrow">Checkout aman</p>
            <h1 class="mt-2 font-display text-3xl font-semibold text-ink-strong sm:text-4xl">Selesaikan Pesananmu</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-ink-muted sm:text-base">Pastikan alamat dan pilihan pesananmu sudah benar sebelum melanjutkan.</p>
        </div>
    </div>
</section>

<form id="checkout-form" method="POST" action="{{ route('checkout.store') }}"
    class="mx-auto grid max-w-7xl items-start gap-6 px-4 py-7 sm:px-6 lg:grid-cols-[minmax(0,1fr)_390px] lg:gap-8 lg:px-8 lg:py-10"
    data-checkout-form data-cart-subtotal="{{ $cartSubtotal }}" data-display-currency="{{ session('display_currency', 'IDR') }}"
    data-usd-idr="{{ config('currency.usd_idr') }}">
    @csrf
    <div class="space-y-6">
        <section class="card">
            <div class="mb-6 flex items-start gap-4">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-maroon-50 font-semibold text-brand">1</span>
                <div><h2 class="section-title">Informasi Pengiriman</h2><p class="mt-1 text-sm text-ink-muted">Isi alamat tujuan pengiriman pesananmu.</p></div>
            </div>
            @if($addresses->isNotEmpty())
                <div class="mb-5">
                    <label class="form-label" for="saved_address_id">Gunakan alamat tersimpan <span class="font-normal text-ink-faint">(opsional)</span></label>
                    <select id="saved_address_id" name="saved_address_id" class="field w-full" data-saved-address-select>
                        <option value="">Isi alamat secara manual</option>
                        @foreach($addresses as $address)
                            <option value="{{ $address->id }}"
                                data-recipient="{{ $address->recipient_name }}" data-phone="{{ $address->phone }}"
                                data-line="{{ $address->address_line }}" data-city="{{ $address->city }}"
                                data-province="{{ $address->province }}" data-postal="{{ $address->postal_code }}"
                                @selected((string) old('saved_address_id', $defaultAddress?->id) === (string) $address->id)>
                                {{ $address->label }} — {{ $address->city }}{{ $address->is_default ? ' (Utama)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="form-label" for="buyer_name">Nama penerima <span class="text-danger">*</span></label>
                    <input id="buyer_name" name="buyer_name" value="{{ old('buyer_name', $selectedAddress?->recipient_name ?? auth()->user()?->name) }}" autocomplete="name" required maxlength="255" class="field w-full @error('buyer_name') border-danger @enderror" aria-describedby="@error('buyer_name')buyer_name-error @enderror">
                    @error('buyer_name')<p id="buyer_name-error" class="mt-1 text-sm text-danger">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label" for="buyer_whatsapp">Nomor WhatsApp <span class="text-danger">*</span></label>
                    <input id="buyer_whatsapp" type="tel" name="buyer_whatsapp" value="{{ old('buyer_whatsapp', $selectedAddress?->phone ?? auth()->user()?->phone) }}" placeholder="08xxxxxxxxxx" inputmode="tel" autocomplete="tel" required maxlength="30" class="field w-full @error('buyer_whatsapp') border-danger @enderror" aria-describedby="@error('buyer_whatsapp')buyer_whatsapp-error @enderror">
                    @error('buyer_whatsapp')<p id="buyer_whatsapp-error" class="mt-1 text-sm text-danger">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label class="form-label" for="shipping_address">Alamat lengkap <span class="text-danger">*</span></label>
                    <textarea id="shipping_address" name="shipping_address" rows="3" maxlength="500" autocomplete="street-address" placeholder="Nama jalan, nomor rumah, patokan" required class="field w-full @error('shipping_address') border-danger @enderror" aria-describedby="@error('shipping_address')shipping_address-error @enderror">{{ old('shipping_address', $selectedAddress?->address_line ?? auth()->user()?->address) }}</textarea>
                    @error('shipping_address')<p id="shipping_address-error" class="mt-1 text-sm text-danger">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label" for="shipping_province">Provinsi <span class="text-danger">*</span></label>
                    <input id="shipping_province" name="shipping_province" list="province-list" value="{{ old('shipping_province', $selectedAddress?->province ?? 'Aceh') }}" maxlength="100" required class="field w-full @error('shipping_province') border-danger @enderror" aria-describedby="@error('shipping_province')shipping_province-error @enderror">
                    <datalist id="province-list">@foreach($provinces as $province)<option value="{{ $province }}">@endforeach</datalist>
                    @error('shipping_province')<p id="shipping_province-error" class="mt-1 text-sm text-danger">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label" for="shipping_city">Kota / Kabupaten <span class="text-danger">*</span></label>
                    <input id="shipping_city" name="shipping_city" list="aceh-cities" value="{{ old('shipping_city', $selectedAddress?->city) }}" maxlength="100" required class="field w-full @error('shipping_city') border-danger @enderror" aria-describedby="@error('shipping_city')shipping_city-error @enderror">
                    <datalist id="aceh-cities">@foreach($acehCities as $city)<option value="{{ $city }}">@endforeach</datalist>
                    @error('shipping_city')<p id="shipping_city-error" class="mt-1 text-sm text-danger">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label" for="shipping_district">Kecamatan <span class="text-danger">*</span></label>
                    <input id="shipping_district" name="shipping_district" value="{{ old('shipping_district') }}" maxlength="100" required class="field w-full @error('shipping_district') border-danger @enderror" aria-describedby="@error('shipping_district')shipping_district-error @enderror">
                    @error('shipping_district')<p id="shipping_district-error" class="mt-1 text-sm text-danger">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label" for="shipping_village">Desa / Gampong <span class="text-danger">*</span></label>
                    <input id="shipping_village" name="shipping_village" value="{{ old('shipping_village') }}" maxlength="100" required class="field w-full @error('shipping_village') border-danger @enderror" aria-describedby="@error('shipping_village')shipping_village-error @enderror">
                    @error('shipping_village')<p id="shipping_village-error" class="mt-1 text-sm text-danger">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label" for="shipping_postal_code">Kode Pos <span class="text-danger">*</span></label>
                    <input id="shipping_postal_code" name="shipping_postal_code" value="{{ old('shipping_postal_code', $selectedAddress?->postal_code) }}" inputmode="numeric" autocomplete="postal-code" maxlength="5" required class="field w-full @error('shipping_postal_code') border-danger @enderror" aria-describedby="@error('shipping_postal_code')shipping_postal_code-error @enderror">
                    @error('shipping_postal_code')<p id="shipping_postal_code-error" class="mt-1 text-sm text-danger">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label" for="buyer_email">Email <span class="font-normal text-ink-faint">(opsional)</span></label>
                    <input id="buyer_email" type="email" name="buyer_email" value="{{ old('buyer_email', auth()->user()?->email) }}" autocomplete="email" maxlength="255" class="field w-full @error('buyer_email') border-danger @enderror" aria-describedby="@error('buyer_email')buyer_email-error @enderror">
                    @error('buyer_email')<p id="buyer_email-error" class="mt-1 text-sm text-danger">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label class="form-label" for="seller_note">Catatan untuk penjual <span class="font-normal text-ink-faint">(opsional)</span></label>
                    <textarea id="seller_note" name="seller_note" rows="2" maxlength="500" placeholder="Contoh: Tolong hubungi saya sebelum pesanan dikirim." class="field w-full @error('seller_note') border-danger @enderror" aria-describedby="@error('seller_note')seller_note-error @enderror">{{ old('seller_note') }}</textarea>
                    @error('seller_note')<p id="seller_note-error" class="mt-1 text-sm text-danger">{{ $message }}</p>@enderror
                </div>
            </div>
        </section>

        <section class="card">
            <div class="mb-6 flex items-start gap-4">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-maroon-50 font-semibold text-brand">2</span>
                <div><h2 class="section-title">Metode Pengiriman</h2><p class="mt-1 text-sm text-ink-muted">Pilih metode untuk setiap toko. Pesanan dari beberapa toko dikirim terpisah.</p></div>
            </div>
            @error('shipping_method')<p class="mb-3 text-sm text-danger">{{ $message }}</p>@enderror
            <div class="space-y-5">
                @foreach($sellerGroups as $sellerId => $items)
                    @php
                        $seller = $items->first()->product->seller;
                    @endphp
                    <fieldset class="border-t border-border-subtle pt-4" data-seller-shipping="{{ $sellerId }}" data-free-shipping="{{ $shippingMethodsBySeller[$sellerId]['free_shipping'] ? 'true' : 'false' }}" @error("shipping_method.$sellerId") aria-describedby="shipping-method-{{ $sellerId }}-error" @enderror>
                        <legend class="mb-3 font-semibold text-ink-strong">{{ $seller->shop_name }}</legend>
                        <div class="space-y-2">
                            @foreach($shippingMethods as $methodKey => $method)
                                @php
                                    $radioId = "shipping-{$sellerId}-{$methodKey}";
                                @endphp
                                <label for="{{ $radioId }}" class="block cursor-pointer">
                                    <input id="{{ $radioId }}" class="peer sr-only" type="radio" name="shipping_method[{{ $sellerId }}]" value="{{ $methodKey }}" data-shipping-choice data-fee="{{ $method['fee'] }}" data-requires-courier="{{ $method['requires_courier'] ? 'true' : 'false' }}" @checked($shippingMethodsBySeller[$sellerId]['method'] === $methodKey)>
                                    <span class="flex items-center justify-between gap-3 rounded-xl border border-border-subtle bg-surface-raised p-4 transition peer-checked:border-gold-500 peer-checked:bg-brand-soft/20 peer-checked:[&_.radio-indicator]:border-gold-600 peer-checked:[&_.radio-dot]:scale-100 peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-ring">
                                        <span class="flex items-start gap-3">
                                            <span class="radio-indicator mt-1 grid h-5 w-5 shrink-0 place-items-center rounded-full border border-border-strong"><span class="radio-dot h-2.5 w-2.5 scale-0 rounded-full bg-gold transition"></span></span>
                                            <span><span class="block font-semibold text-ink-strong">{{ $method['label'] }}</span><span class="mt-1 block text-xs leading-5 text-ink-muted">{{ $method['description'] }}</span></span>
                                        </span>
                                        <strong class="shrink-0 text-sm text-ink-strong" data-method-price>@if($shippingMethodsBySeller[$sellerId]['free_shipping'] && $methodKey !== 'pickup')Gratis promo @else@money($method['fee'])@endif</strong>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        @error("shipping_method.$sellerId")<p id="shipping-method-{{ $sellerId }}-error" class="mt-1 text-sm text-danger">{{ $message }}</p>@enderror
                        <div class="mt-3" data-courier-wrap>
                            <label class="form-label" for="courier-{{ $sellerId }}">Kurir <span class="text-danger">*</span></label>
                            <select id="courier-{{ $sellerId }}" name="courier[{{ $sellerId }}]" class="field w-full sm:max-w-xs" data-courier-select @error("courier.$sellerId") aria-describedby="courier-{{ $sellerId }}-error" @enderror>
                                @foreach($couriers as $courier)
                                    <option value="{{ $courier }}" @selected($shippingMethodsBySeller[$sellerId]['courier'] === $courier)>{{ $courier }}</option>
                                @endforeach
                            </select>
                            @error("courier.$sellerId")<p id="courier-{{ $sellerId }}-error" class="mt-1 text-sm text-danger">{{ $message }}</p>@enderror
                        </div>
                        @if($shippingMethodsBySeller[$sellerId]['free_shipping'])
                            <p class="mt-2 text-sm font-medium text-olive-700">Promo gratis ongkir diterapkan untuk toko ini.</p>
                        @endif
                    </fieldset>
                @endforeach
            </div>
        </section>

        <section class="card">
            <div class="mb-6 flex items-start gap-4">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-maroon-50 font-semibold text-brand">3</span>
                <div><h2 class="section-title">Metode Pembayaran</h2><p class="mt-1 text-sm text-ink-muted">Satu metode pembayaran berlaku untuk semua toko.</p></div>
            </div>
            <fieldset>
                <legend class="sr-only">Pilih metode pembayaran</legend>
                @error('payment_method')<p id="payment_method-error" class="mb-3 text-sm text-danger">{{ $message }}</p>@enderror
                <div class="space-y-2">
                    @php
                        $paymentChoices = [
                            'cod' => ['Bayar di Tempat (COD)', 'Pembayaran saat pesanan diterima.'],
                            'transfer_bank' => ['Transfer Bank', 'Instruksi pembayaran ditampilkan setelah pesanan dibuat.'],
                            'qris' => ['QRIS', 'QR pembayaran ditampilkan setelah pesanan dibuat.'],
                        ];
                    @endphp
                    @foreach($paymentChoices as $method => [$label, $description])
                        @if(in_array($method, $availablePaymentMethods, true))
                            <label for="payment-{{ $method }}" class="block cursor-pointer">
                                <input id="payment-{{ $method }}" class="peer sr-only" type="radio" name="payment_method" value="{{ $method }}" @checked($paymentMethod === $method) aria-describedby="@error('payment_method')payment_method-error @enderror">
                                <span class="flex items-center gap-3 rounded-xl border border-border-subtle bg-surface-raised p-4 transition peer-checked:border-gold-500 peer-checked:bg-brand-soft/20 peer-checked:[&_.radio-indicator]:border-gold-600 peer-checked:[&_.radio-dot]:scale-100 peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-ring">
                                    <span class="radio-indicator grid h-5 w-5 shrink-0 place-items-center rounded-full border border-border-strong"><span class="radio-dot h-2.5 w-2.5 scale-0 rounded-full bg-gold transition"></span></span>
                                    <span><span class="block font-semibold text-ink-strong">{{ $label }}</span><span class="mt-1 block text-xs leading-5 text-ink-muted">{{ $description }}</span></span>
                                </span>
                            </label>
                        @endif
                    @endforeach
                </div>
            </fieldset>
        </section>
    </div>

    <aside class="lg:sticky lg:top-28" aria-labelledby="checkout-summary-title">
        <details open class="card p-0 lg:open:block">
            <summary class="flex cursor-pointer list-none items-center justify-between gap-3 p-5 [&::-webkit-details-marker]:hidden">
                <span><span class="block font-display text-xl font-semibold text-ink-strong" id="checkout-summary-title">Ringkasan Pesanan</span><span class="mt-1 block text-sm text-ink-muted">{{ $cart->items->sum('quantity') }} item dari {{ $sellerGroups->count() }} toko</span></span>
                <span class="text-right"><span class="block text-xs text-ink-muted">Total sementara</span><strong class="text-lg text-brand-strong" data-checkout-total>@money($cartTotal)</strong></span>
            </summary>
            <div class="border-t border-border-subtle px-5 pb-5">
                <div class="max-h-80 divide-y divide-border-subtle overflow-y-auto">
                    @foreach($sellerGroups as $sellerId => $items)
                        <div class="py-3">
                            <h3 class="mb-2 text-xs font-semibold uppercase tracking-wide text-ink-faint">{{ $items->first()->product->seller->shop_name }}</h3>
                            @foreach($items as $item)
                                @php
                                    $image = $item->product->images->firstWhere('is_primary', true) ?? $item->product->images->first();
                                    $imageUrl = \App\Support\ProductImageUrl::for($item->product, $image);
                                @endphp
                                <article class="flex items-center gap-3 py-2">
                                    <img src="{{ $imageUrl }}" alt="" class="h-14 w-14 rounded-lg bg-surface-muted object-cover" loading="lazy">
                                    <div class="min-w-0 flex-1"><h4 class="line-clamp-2 text-sm font-medium text-ink-strong">{{ $item->product->name }}</h4><p class="mt-1 text-xs text-ink-muted">Qty {{ $item->quantity }}</p></div>
                                    <strong class="shrink-0 text-sm">@money($item->promo_breakdown['total'])</strong>
                                </article>
                            @endforeach
                        </div>
                    @endforeach
                </div>
                <div class="mt-3 space-y-2 border-t border-border-subtle pt-4 text-sm">
                    <div class="flex justify-between gap-3"><span>Subtotal</span><strong>@money($cartSubtotal + $promoSavings)</strong></div>
                    @if($promoSavings > 0)<div class="flex justify-between gap-3 text-olive-700"><span>Diskon promo</span><strong>− @money($promoSavings)</strong></div>@endif
                    <div class="flex justify-between gap-3"><span>Ongkir</span><strong data-checkout-shipping-total>@money($shippingTotal)</strong></div>
                </div>
                @if($giftPackaging)<p class="mt-3 rounded-lg bg-cream-100 p-3 text-xs font-medium text-brand-strong">Bonus kemasan hadiah promo disertakan.</p>@endif
                <div class="mt-4 border-t border-border-subtle pt-4">
                    <div class="flex items-center justify-between gap-3"><span class="font-semibold">TOTAL</span><strong class="text-xl text-brand-strong" data-checkout-total>@money($cartTotal)</strong></div>
                    <button type="submit" class="btn-primary mt-5 flex w-full items-center justify-center gap-2 px-5 py-3.5" data-checkout-submit>
                        <span data-checkout-submit-label>Buat Pesanan</span>
                        <svg data-checkout-spinner class="hidden h-5 w-5 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4Z"/></svg>
                        <span aria-hidden="true">→</span>
                    </button>
                    <p class="mt-3 text-center text-xs leading-5 text-ink-muted">Data Anda hanya dipakai untuk memproses dan mengirim pesanan.</p>
                </div>
            </div>
        </details>
    </aside>
</form>
@endsection
