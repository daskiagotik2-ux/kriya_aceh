@extends('layouts.admin')
@section('page-title', 'Pengaturan situs')
@section('admin-content')
@php($paymentSettings = $siteSettings->paymentInstructions())
<form method="POST" action="{{ route('admin.settings.update') }}" class="card space-y-6">
    @csrf
    @method('PUT')
    <section>
        <h2 class="font-display text-xl font-semibold">Kontak resmi</h2>
        <p class="mt-1 text-sm text-ink-faint">Informasi ini dipakai pada halaman kontak dan footer.</p>
        <div class="mt-4 grid gap-4 sm:grid-cols-2">
            <div><label class="form-label" for="contact-email">Email kontak</label><input id="contact-email" class="field w-full" type="email" name="contact_email" value="{{ old('contact_email', $settings->contact_email ?? $siteSettings->contactEmail()) }}">@error('contact_email')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
            <div><label class="form-label" for="contact-whatsapp">WhatsApp admin</label><input id="contact-whatsapp" class="field w-full" name="contact_whatsapp" inputmode="tel" value="{{ old('contact_whatsapp', $settings->contact_whatsapp ?? $siteSettings->whatsappNumber()) }}" placeholder="08xx atau +62...">@error('contact_whatsapp')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
            <div class="sm:col-span-2"><label class="form-label" for="contact-address">Alamat kontak</label><input id="contact-address" class="field w-full" name="contact_address" maxlength="255" value="{{ old('contact_address', $settings->contact_address) }}">@error('contact_address')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
        </div>
    </section>
    <section class="border-t border-border-subtle pt-5">
        <h2 class="font-display text-xl font-semibold">Rekening transfer &amp; QRIS</h2>
        <p class="mt-1 text-sm text-ink-faint">Nomor rekening dan gambar QRIS ditampilkan pada instruksi pembayaran checkout.</p>
        <div class="mt-4 grid gap-4 sm:grid-cols-2">
            <div><label class="form-label" for="bank-name">Nama bank</label><input id="bank-name" class="field w-full" name="bank_name" value="{{ old('bank_name', $settings->bank_name ?? data_get($paymentSettings, 'bank.name')) }}">@error('bank_name')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
            <div><label class="form-label" for="bank-account-name">Nama pemilik rekening</label><input id="bank-account-name" class="field w-full" name="bank_account_name" value="{{ old('bank_account_name', $settings->bank_account_name ?? data_get($paymentSettings, 'bank.account_name')) }}">@error('bank_account_name')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
            <div><label class="form-label" for="bank-account-number">Nomor rekening</label><input id="bank-account-number" class="field w-full" name="bank_account_number" value="{{ old('bank_account_number', $settings->bank_account_number ?? data_get($paymentSettings, 'bank.account_number')) }}">@error('bank_account_number')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
            <div><label class="form-label" for="qris-image">URL/path gambar QRIS</label><input id="qris-image" class="field w-full" name="qris_image_url" value="{{ old('qris_image_url', $settings->qris_image_url ?? data_get($paymentSettings, 'qris_image_url')) }}" placeholder="/storage/qris.png atau https://...">@error('qris_image_url')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
        </div>
    </section>
    <section class="border-t border-border-subtle pt-5">
        <h2 class="font-display text-xl font-semibold">Tarif pengiriman</h2>
        <p class="mt-1 text-sm leading-6 text-ink-muted">{{ $shippingRateCount }} tarif tersimpan. Tarif kota/kurir dan ongkir dikelola terpisah agar perubahan tetap dapat diaudit per pesanan.</p>
        <a class="btn-outline mt-3 inline-flex px-4 py-2" href="{{ route('admin.shipping-rates.index') }}">Kelola tarif ongkir</a>
    </section>
    <div class="flex flex-wrap gap-3"><button class="btn-primary px-5 py-3">Simpan pengaturan</button><p class="self-center text-xs text-ink-faint">Kosongkan nilai untuk menghapus konfigurasi aktif.</p></div>
</form>
@endsection
