@extends('layouts.inside')
@section('title', 'Daftarkan Toko ” Kriya Aceh')
@section('description', 'Daftarkan profil UMKM kerajinan Anda untuk ditinjau admin dan mulai berjualan di Kriya Aceh.')
@section('content')
<div class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:px-8"><p class="eyebrow">Jadi bagian dari Kriya Aceh</p><h1 class="section-title">Daftarkan toko Anda</h1><p class="mt-3 text-ink-muted">Profil toko ditinjau admin terlebih dahulu. Setelah disetujui, Anda dapat mulai mengunggah produk.</p>
    @if($seller?->status === 'rejected')
        <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-950">
            <h2 class="font-semibold">Pendaftaran sebelumnya perlu diperbaiki</h2>
            <p class="mt-1 whitespace-pre-line">{{ $seller->rejection_reason }}</p>
            <p class="mt-2">Perbarui informasi di bawah lalu kirim kembali untuk ditinjau.</p>
        </div>
    @endif
    <form method="POST" action="{{ route('seller.apply.store') }}" class="card mt-8 space-y-4">@csrf
        <div><label class="form-label" for="shop_name">Nama toko</label><input id="shop_name" class="field w-full" name="shop_name" required maxlength="120" value="{{ old('shop_name', $seller?->shop_name) }}">@error('shop_name')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
        <div><label class="form-label" for="city">Kota/Kabupaten</label><input id="city" class="field w-full" name="city" required maxlength="100" value="{{ old('city', $seller?->city) }}">@error('city')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
        <div><label class="form-label" for="seller-whatsapp">Nomor WhatsApp</label><input id="seller-whatsapp" class="field w-full" type="tel" name="whatsapp" value="{{ old('whatsapp', $seller?->whatsapp) }}" placeholder="6281234567890 atau 081234567890" required>@error('whatsapp')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror<p class="mt-1 text-xs text-ink-faint">Masukkan nomor Indonesia tanpa spasi, dengan awalan 08 atau +62.</p></div>
        <div><label class="form-label" for="description">Deskripsi singkat</label><textarea id="description" class="field w-full" name="description" rows="3" required maxlength="2000">{{ old('description', $seller?->description) }}</textarea>@error('description')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
        <div><label class="form-label" for="story">Cerita pengrajin (opsional)</label><textarea id="story" class="field w-full" name="story" rows="5" maxlength="5000">{{ old('story', $seller?->story) }}</textarea>@error('story')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror</div>
        <button class="btn-primary px-6 py-3">{{ $seller?->status === 'rejected' ? 'Kirim ulang pendaftaran toko' : 'Kirim pendaftaran toko' }}</button>
    </form>
</div>
@endsection
