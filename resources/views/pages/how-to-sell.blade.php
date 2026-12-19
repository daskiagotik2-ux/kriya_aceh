@extends('layouts.app')
@section('title', 'Cara Jualan untuk UMKM ” Kriya Aceh')
@section('description', 'Panduan UMKM mendaftar toko, melengkapi cerita, mengunggah produk, dan mengelola pesanan di Kriya Aceh.')
@section('content')
<div class="mx-auto max-w-5xl px-4 py-14 sm:px-6 lg:px-8"><p class="eyebrow">Panduan UMKM</p><h1 class="section-title">Cara jualan di Kriya Aceh</h1><p class="mt-3 max-w-2xl leading-7 text-ink-muted">Kenalkan karya dan proses pembuatannya. Pendaftaran toko ditinjau admin sebelum fitur jualan dibuka.</p>
    <ol class="mt-9 space-y-5">
        @foreach([
            ['Buat akun pembeli', 'Daftar dengan nama, email, dan kata sandi. Setelah masuk, pilih Daftarkan Toko pada akun Anda.'],
            ['Lengkapi profil pengrajin', 'Isi nama toko, kota, deskripsi, cerita usaha, serta nomor WhatsApp aktif dengan kode Indonesia, misalnya 62812... atau 0812....'],
            ['Tunggu verifikasi admin', 'Admin akan meninjau kelengkapan profil. Status toko dapat dilihat pada dashboard. Anda belum dapat menerbitkan produk sebelum disetujui.'],
            ['Tambahkan produk', 'Unggah foto milik sendiri, tulis bahan, ukuran, harga, stok, berat, dan deskripsi yang jelas. Pastikan informasi sesuai dengan barang.'],
            ['Kelola pesanan', 'Setelah pembayaran diperiksa admin, pesanan muncul untuk diproses. Perbarui status saat menyiapkan barang dan masukkan nomor resi saat mengirim.'],
            ['Jaga komunikasi', 'Gunakan tombol Hubungi Pembeli untuk memberi kabar sesuai status pesanan. Jawab pertanyaan produk dengan ramah dan jelas.'],
        ] as $index => [$title, $description])
            <li class="card flex gap-4"><span class="font-display text-3xl text-gold-700">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span><div><h2 class="font-semibold">{{ $title }}</h2><p class="mt-2 text-sm leading-6 text-ink-muted">{{ $description }}</p></div></li>
        @endforeach
    </ol>
    <a href="{{ route('register') }}" class="btn-primary mt-8 px-6 py-3">Mulai mendaftar</a>
</div>
@endsection
