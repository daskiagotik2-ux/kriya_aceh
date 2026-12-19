@extends('layouts.app')
@section('title', 'Kebijakan Kriya Aceh')
@section('description', 'Syarat penggunaan, privasi, pembayaran, pengiriman, dan penanganan keluhan Kriya Aceh.')
@section('content')
<div class="mx-auto max-w-4xl px-4 py-14 sm:px-6 lg:px-8">
    <p class="eyebrow">Informasi layanan</p>
    <h1 class="section-title">Kebijakan Kriya Aceh</h1>
    <p class="mt-3 leading-7 text-ink-muted">Kebijakan ini menjelaskan aturan penggunaan marketplace, pemakaian data, pembayaran, dan penanganan kendala pesanan.</p>
    <div class="mt-9 space-y-10">
        <section id="syarat">
            <h2 class="font-display text-2xl font-semibold text-ink-strong">Syarat dan ketentuan</h2>
            <div class="mt-3 space-y-3 text-sm leading-7 text-ink-muted">
                <p>Pengguna wajib memberikan informasi akun, kontak, dan alamat yang benar serta menjaga keamanan akun. Pembeli bertanggung jawab memeriksa deskripsi, bahan, ukuran, harga, variasi, dan ongkos kirim sebelum mengonfirmasi pesanan.</p>
                <p>Produk kerajinan dibuat dengan keterampilan tangan. Perbedaan kecil pada warna, motif, atau ukuran dapat terjadi dan tidak selalu berarti produk cacat. Penjual wajib menyampaikan keterangan, stok, harga, dan foto produk secara jujur serta mengirim pesanan sesuai detail yang disepakati.</p>
                <p>Pesanan dianggap dibuat setelah pembeli menyelesaikan checkout. Pembayaran dilakukan melalui metode yang ditampilkan pada halaman pesanan dalam batas waktu yang tercantum. Pesanan yang tidak dibayar sampai batas waktu dapat dibatalkan otomatis. Pembayaran manual baru dianggap sah setelah diverifikasi admin.</p>
                <p>Data produk contoh ditandai pada halaman dan tidak mewakili stok atau penawaran nyata. Pengelola dapat menonaktifkan konten yang melanggar aturan atau menyesatkan.</p>
            </div>
        </section>
        <section id="privasi">
            <h2 class="font-display text-2xl font-semibold text-ink-strong">Kebijakan privasi</h2>
            <div class="mt-3 space-y-3 text-sm leading-7 text-ink-muted">
                <p>Kriya Aceh menggunakan data akun, kontak, alamat, pesanan, ulasan, dan bukti pembayaran untuk menyediakan layanan, memproses transaksi, membantu pengiriman, serta menangani pertanyaan dan keluhan.</p>
                <p>Informasi pesanan dibagikan kepada toko yang menerima pesanan sebatas kebutuhan penyiapan dan pengiriman. Bukti pembayaran dibatasi untuk pemeriksaan admin. Data dijaga dengan kontrol akses aplikasi dan disimpan selama diperlukan untuk layanan, transaksi, dan kewajiban yang berlaku.</p>
                <p>Pengguna dapat menghubungi admin melalui halaman <a class="font-semibold text-brand underline" href="{{ route('pages.contact') }}">Kontak</a> untuk pertanyaan terkait data akun. Tautan WhatsApp membuka layanan pihak ketiga dan tunduk pada kebijakan privasi layanan tersebut.</p>
            </div>
        </section>
        <section id="pengiriman">
            <h2 class="font-display text-2xl font-semibold text-ink-strong">Pembayaran, pengiriman, dan keluhan</h2>
            <div class="mt-3 space-y-3 text-sm leading-7 text-ink-muted">
                <p>Ongkos kirim ditampilkan saat checkout berdasarkan kota tujuan, berat pesanan, dan tarif aktif yang dikelola admin. Setiap toko pada checkout multi-toko dapat memiliki biaya kirim tersendiri. Penjual memperbarui status pengiriman dan nomor resi setelah menyerahkan barang kepada kurir.</p>
                <p>Jika barang rusak saat diterima atau berbeda secara material dari pesanan, pembeli diminta segera menghubungi penjual melalui detail pesanan dengan menyertakan foto kondisi barang dan kemasan. Penjual dan pembeli membahas penggantian atau pengembalian dana; admin dapat membantu memfasilitasi penyelesaian.</p>
                <p>Pengembalian dana dilakukan setelah kesepakatan penyelesaian tercapai dan melalui metode yang disepakati pembeli, penjual, serta admin. Biaya pengiriman balik ditanggung pihak yang bertanggung jawab atas masalah tersebut, sesuai hasil penyelesaian.</p>
            </div>
        </section>
    </div>
</div>
@endsection
