@extends('layouts.seller')
@section('page-title', 'Produk Toko')
@section('seller-content')
<section class="workspace-action-panel">
    @if(!$seller)
        <div>
            <p class="eyebrow">Mulai berjualan</p>
            <h2 class="account-section-title">Daftarkan toko Anda</h2>
            <p class="mt-2 text-ink-muted">Lengkapi profil toko terlebih dahulu untuk menambahkan produk.</p>
            <a class="btn-primary mt-5 inline-flex px-5 py-3" href="{{ route('seller.apply') }}">Daftarkan toko</a>
        </div>
    @elseif($seller->status === 'pending')
        <div>
            <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">Menunggu persetujuan</span>
            <h2 class="mt-4 font-display text-2xl">Toko sedang ditinjau admin</h2>
            <p class="mt-2 text-ink-muted">Setelah toko disetujui, halaman tambah produk akan terbuka dan produk dapat langsung ditampilkan.</p>
            <a class="btn-outline mt-5 inline-flex px-5 py-3" href="{{ route('seller.dashboard') }}">Kembali ke ringkasan toko</a>
        </div>
    @else
        <div>
            <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">Perlu diperbaiki</span>
            <h2 class="mt-4 font-display text-2xl">Pendaftaran toko belum disetujui</h2>
            <p class="mt-2 whitespace-pre-line text-ink-muted">{{ $seller->rejection_reason }}</p>
            <a class="btn-primary mt-5 inline-flex px-5 py-3" href="{{ route('seller.apply') }}">Perbaiki pendaftaran toko</a>
        </div>
    @endif
</section>
@endsection
