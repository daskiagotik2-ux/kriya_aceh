@extends('layouts.app')
@section('title', 'FAQ ” Pertanyaan Umum Kriya Aceh')
@section('description', 'Jawaban atas pertanyaan tentang pembayaran, pengiriman, retur, keaslian produk, WhatsApp, dan pendaftaran penjual.')
@section('content')
<div class="mx-auto max-w-4xl px-4 py-14 sm:px-6 lg:px-8"><p class="eyebrow">Bantuan pembeli dan penjual</p><h1 class="section-title">Pertanyaan yang sering diajukan</h1>
    <div class="mt-8 space-y-3">
        @foreach([
            ['Bagaimana cara membayar pesanan?', 'Saat ini alur demo menyediakan transfer bank dan QRIS manual. Ikuti petunjuk pembayaran dari penjual atau admin, lalu unggah bukti di halaman checkout. Pastikan nomor rekening atau QRIS sudah dikonfirmasi sebelum membayar.'],
            ['Berapa lama pesanan dikirim?', 'Waktu persiapan bergantung pada produk dan pengrajin. Setelah pembayaran diverifikasi, penjual akan memperbarui status serta menambahkan nomor resi saat pesanan dikirim.'],
            ['Bagaimana jika barang rusak atau tidak sesuai?', 'Hubungi penjual melalui WhatsApp segera setelah menerima barang dan sertakan foto kondisi paket serta produk. Kebijakan retur demo ini masih berupa rancangan; penyelesaian dilakukan melalui komunikasi dengan penjual dan admin.'],
            ['Bagaimana mengetahui produk benar dibuat pengrajin Aceh?', 'Periksa profil toko, kota, cerita pengrajin, foto, dan deskripsi bahan. Jika perlu, tanyakan langsung kepada penjual. Kami tidak menyatakan verifikasi asal produk di luar informasi yang diberikan dan ditinjau pada profil toko.'],
            ['Bagaimana cara chat penjual?', 'Buka detail produk atau profil pengrajin, lalu tekan Chat Penjual atau Hubungi Pengrajin. WhatsApp akan terbuka dengan pesan awal yang dapat Anda ubah sebelum dikirim.'],
            ['Bagaimana mendaftar menjadi penjual?', 'Buat akun, masuk sebagai pembeli, lalu pilih Daftarkan Toko. Lengkapi informasi usaha dan nomor WhatsApp. Toko mulai dapat mengelola produk setelah disetujui admin.'],
            ['Apakah ada biaya untuk berjualan?', 'Biaya platform dan potongan transaksi belum ditetapkan pada versi demo. Konfirmasikan skema biaya kepada pengelola sebelum menerima transaksi nyata.'],
            ['Bagaimana cara melacak pesanan?', 'Buka menu Pesanan untuk melihat status. Setelah penjual mengirim barang, nomor resi akan tampil pada detail pesanan. Gunakan nomor tersebut pada layanan pelacakan kurir.'],
            ['Bisakah alamat diubah setelah checkout?', 'Jika pesanan belum dikirim, segera hubungi penjual dan admin. Perubahan alamat belum tersedia langsung dari halaman pesanan, sehingga perubahan perlu disepakati sebelum pengiriman.'],
            ['Apakah produk dengan label ‹data contoh” benar tersedia?', 'Tidak selalu. Label tersebut menunjukkan data fiktif untuk demonstrasi sistem, bukan penawaran atau stok sungguhan. Periksa status demo dan konfirmasikan ketersediaan sebelum memesan.'],
        ] as [$question, $answer])
            <details class="group rounded-2xl border border-border-subtle bg-surface-raised p-5"><summary class="cursor-pointer list-none pr-6 font-semibold text-ink-strong marker:hidden">{{ $question }}<span class="float-right text-gold-700 group-open:rotate-45">+</span></summary><p class="mt-3 text-sm leading-6 text-ink-muted">{{ $answer }}</p></details>
        @endforeach
    </div>
</div>
@endsection
