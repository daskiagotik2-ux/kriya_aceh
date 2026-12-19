@extends('layouts.app')
@section('title', 'Cara Belanja di Kriya Aceh')
@section('description', 'Panduan memilih kerajinan, membuat pesanan, membayar manual, dan memantau pengiriman di Kriya Aceh.')
@section('content')
<div class="mx-auto max-w-5xl px-4 py-14 sm:px-6 lg:px-8"><p class="eyebrow">Panduan pembeli</p><h1 class="section-title">Cara belanja</h1><p class="mt-3 max-w-2xl leading-7 text-ink-muted">Belanja kerajinan dengan tenang. Baca informasi produk dan tanyakan detail kepada pengrajin bila diperlukan.</p>
    <ol class="mt-9 space-y-5">
        @foreach([
            ['Jelajahi karya', 'Cari produk berdasarkan nama atau kategori. Baca keterangan bahan, dimensi, harga, stok, dan profil pengrajin.'],
            ['Tanyakan sebelum membeli', 'Gunakan tombol Chat Penjual untuk bertanya tentang detail atau ketersediaan. Pastikan kesepakatan pesanan tercatat dengan jelas.'],
            ['Masukkan ke keranjang', 'Pilih jumlah produk lalu periksa kembali keranjang. Stok diperiksa lagi saat pesanan dibuat.'],
            ['Isi alamat dan pengiriman', 'Tuliskan alamat penerima selengkap mungkin dan pilih kurir yang tersedia. Ongkos kirim pada demo dihitung dengan tarif tetap per toko.'],
            ['Bayar dan unggah bukti', 'Pilih transfer bank atau QRIS manual, lakukan pembayaran sesuai petunjuk resmi penjual, lalu unggah bukti. Jangan mengirim pembayaran ke rekening yang belum dikonfirmasi.'],
            ['Pantau pesanan', 'Admin memeriksa bukti pembayaran. Setelah diverifikasi, penjual memproses dan mengirim pesanan serta menambahkan nomor resi.'],
            ['Terima dan beri ulasan', 'Periksa barang setelah tiba. Tandai pesanan selesai jika sudah diterima, lalu bagikan ulasan yang jujur.'],
        ] as $index => [$title, $description])
            <li class="card flex gap-4"><span class="font-display text-3xl text-gold-700">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span><div><h2 class="font-semibold">{{ $title }}</h2><p class="mt-2 text-sm leading-6 text-ink-muted">{{ $description }}</p></div></li>
        @endforeach
    </ol>
    <p class="mt-6 rounded-xl bg-amber-50 p-4 text-sm leading-6 text-amber-900">Catatan: halaman pembayaran, biaya kirim, dan rekening di lingkungan demo perlu disesuaikan serta dikonfirmasi sebelum transaksi nyata dibuka.</p>
</div>
@endsection
