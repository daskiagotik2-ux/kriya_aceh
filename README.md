# Kriya Aceh

Marketplace UMKM kerajinan tangan Aceh berbasis Laravel 12, PHP 8.2, MySQL, Blade, Tailwind CSS 3, dan Laravel Breeze. Laravel 12 dipakai karena rilis Laravel 11 yang tersedia ditolak oleh pemeriksaan advisori keamanan Composer; jangan menonaktifkan pemeriksaan advisori untuk memasang versi rentan.

## Fitur

- Katalog publik dengan pencarian cepat, filter kategori, bahan, harga, rating rata-rata, lokasi pengrajin, dan pengurutan; pembeli dapat menyimpan favorit, alamat, serta riwayat produk dilihat.
- Autentikasi Breeze untuk pembeli; pembeli dapat mengajukan pendaftaran toko.
- Keranjang, checkout multi-toko dengan pengiriman per toko, COD/transfer/QRIS, unggah bukti setelah checkout, status pesanan, resi, dan ulasan setelah pesanan selesai.
- Keranjang dan checkout untuk tamu tanpa akun; kode pesanan dapat dilacak memakai nomor WhatsApp yang diberikan saat checkout.
- Wishlist dan banyak alamat pengiriman tersimpan untuk akun pembeli/penjual; alamat utama dapat dipilih otomatis saat checkout.
- Halaman cara belanja, cara jualan, FAQ, kebijakan layanan, serta kontak dengan email dan WhatsApp admin.
- Blog/cerita pengrajin yang dikelola admin, profil pengrajin terverifikasi, dan halaman kesalahan 404/500 bermerek.
- WhatsApp penjual/pengrajin, konfirmasi order, serta template kontak penjual-pembeli; API otomatis belum diaktifkan.
- Dashboard penjual untuk mengelola produk, variasi ukuran/warna, diskon terjadwal, stok massal, pesanan, ulasan, dan laporan penjualan.
- Dashboard admin untuk verifikasi toko/pembayaran, kategori, pengguna, moderasi produk/ulasan, promo, banner homepage, pengaturan situs, ekspor laporan CSV, dan log aktivitas.
- Metode pengiriman Reguler/Express/Ambil di Toko; ongkir Reguler dan Express dikonfigurasi melalui `SHIPPING_REGULAR_FEE` dan `SHIPPING_EXPRESS_FEE`.
- Unggah gambar produk ke disk `public`; bukti pembayaran disimpan privat melalui Laravel Filesystem.

## Instalasi

Pastikan PHP 8.2+ dengan ekstensi GD berdukungan WebP, Composer, Node.js/npm, dan MySQL tersedia. Jalankan perintah berikut dari direktori proyek:

```bash
composer install
copy .env.example .env
php artisan key:generate
```

Buat database MySQL `kriya_aceh`, lalu sesuaikan `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`.

```bash
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Alamat utama `/` menampilkan landing intro setiap kali dibuka; tombol masuk menuju beranda di `/beranda`, sementara tautan navigasi Beranda tetap menuju `/beranda`. Video latar hero beranda disimpan sebagai aset di `public/videos/hero-background.mp4`. Saat video aktif, banner gambar dari panel admin menjadi poster dan fallback jika video gagal dimuat; tanpa banner admin, foto default lama tidak ditampilkan di belakang video dan latar menjadi gelap jika video gagal. Musik latar disimpan di `public/audio/ratoh-background.mp3`. Migrasi mencatat path video dan musik di `site_settings`. Sertakan kedua file tersebut saat deploy agar media tersedia di hosting. Musik dicoba putar saat halaman dibuka dan tetap berjalan tanpa mengulang saat berpindah antarhalaman internal; pemutar dipertahankan oleh Turbo Drive dan lagu berhenti setelah selesai. Endpoint musik mendukung byte-range. Browser yang memblokir autoplay bersuara memerlukan interaksi melalui tombol musik. Memuat ulang tab atau keluar dari situs dapat menghentikan pemutaran.

Untuk pengembangan frontend gunakan terminal terpisah dengan `npm run dev`. Data produk dan path fotonya disimpan di database; file foto WebP dan thumbnail berada di disk publik (`storage/app/public` secara default). Bukti pembayaran tersimpan terpisah di `storage/app/private`.

Di hosting cPanel/VPS, pastikan `storage/app/public` tetap ada dan dapat ditulis setelah deployment, lalu jalankan `php artisan storage:link`. Untuk hosting dengan persistent volume, setel `PUBLIC_STORAGE_PATH` ke direktori mount yang persisten, pastikan direktori dapat ditulis, lalu jalankan ulang `php artisan storage:link`. Salin media lama ke volume sebelum mengganti path. Filesystem sementara tanpa volume persisten dapat menghapus foto saat aplikasi di-restart atau di-deploy; koneksi S3 yang ada belum digunakan oleh alur upload media.

## Akun demo

Semua akun demo memakai kata sandi `Password123!`.

| Peran | Email |
|---|---|
| Admin | `admin@kriyaaceh.test` |
| Penjual 1 | `penjual1@kriyaaceh.test` |
| Penjual 2 | `penjual2@kriyaaceh.test` |
| Penjual 3 | `penjual3@kriyaaceh.test` |
| Pembeli 1 | `pembeli1@kriyaaceh.test` |
| Pembeli 2 | `pembeli2@kriyaaceh.test` |

Seeder membuat 16 produk contoh dan 3 profil pengrajin fiktif di 8 kategori: Anyaman, Tenun/Songket, Bordir, Ukiran Kayu, Rencong & Logam, Gerabah, Aksesoris, dan Souvenir. Data seeder ditandai sebagai contoh pada tampilan.

## Alur pembayaran

Pembayaran dapat dilakukan dengan COD, transfer bank, atau QRIS. Atur `PAYMENT_BANK_NAME`, `PAYMENT_BANK_ACCOUNT_NAME`, `PAYMENT_BANK_ACCOUNT_NUMBER`, dan `PAYMENT_QRIS_IMAGE_URL` di `.env` atau menu **Pengaturan situs** untuk menampilkan opsi transfer/QRIS. Nilai QRIS dapat berupa URL lengkap atau path relatif dari direktori `public`. Pesanan dibuat terlebih dahulu; setelah itu pembeli membayar dan mengunggah bukti melalui detail pesanan atau pelacakan pesanan tamu. Admin hanya memverifikasi transfer/QRIS yang memiliki bukti; COD tidak memerlukan verifikasi dan ditandai lunas saat pesanan selesai. `PAYMENT_DEADLINE_MINUTES` mengatur tenggat pembayaran (default 1.440 menit), `PAYMENT_DEADLINE_HOURS` mengatur teks petunjuk tenggat (default 24 jam), dan `PAYMENT_REPLACEMENT_DEADLINE_MINUTES` mengatur tenggat baru setelah bukti ditolak.

Bukti transfer/QRIS diunggah setelah pesanan dibuat dan disimpan pada disk privat. Pembeli dapat membatalkan pesanan sebelum diverifikasi atau mengunggah ulang bukti yang ditolak. Pesanan transfer/QRIS yang melewati tenggat akan kedaluwarsa otomatis; jalankan `php artisan schedule:work` saat pengembangan atau siapkan cron Laravel Scheduler di produksi.

Setelah memperbarui aplikasi yang sebelumnya menyimpan bukti pada disk publik, jalankan `php artisan orders:secure-payment-proofs` untuk memindahkan file lama sebelum mengaktifkan kembali situs. Admin meninjau dan memverifikasi bukti tersebut. Setelah status menjadi `paid`, penjual dapat memproses dan mengirim pesanan, lalu pembeli menandai pesanan selesai dan memberi ulasan.

> Konfigurasi rekening/QRIS, ongkos kirim, dan kredensial database produksi harus disesuaikan sebelum peluncuran. Akun demo dan kata sandi di atas hanya untuk lingkungan lokal.

Formulir kontak mengirim email ke `MAIL_CONTACT_ADDRESS`; atur SMTP dan alamat penerima tersebut untuk lingkungan produksi.

Tautan WhatsApp admin memakai `WA_ADMIN_NUMBER`. Helper menormalkan nomor Indonesia dan mengodekan pesan sebelum membuat tautan `wa.me`. Notifikasi WhatsApp status memakai Fonnte saat `WA_API_PROVIDER=fonnte` dan `WA_API_TOKEN` diatur; `WA_API_URL` dan `WA_API_TIMEOUT` dapat disesuaikan melalui `.env`.

## Akun dan pendaftaran toko

Akun baru menerima tautan verifikasi email. Verifikasi diperlukan sebelum mendaftar atau mengelola toko; bila alamat email profil diubah, tautan verifikasi perlu dikirim ulang. Formulir masuk dan daftar memakai CAPTCHA aritmetika sederhana serta pembatasan percobaan untuk mengurangi spam dan tebakan kredensial.

Penjual tetap dapat memakai keranjang dan checkout sebagai pembeli. Saat masuk, item keranjang tamu digabung dengan keranjang akun; item yang tidak aktif atau melebihi stok disesuaikan. Jika pendaftaran toko ditolak, alasan tampil pada dashboard dan pemilik dapat memperbaiki lalu mengirim ulang pendaftaran.

## Notifikasi status

Perubahan status pesanan dikirim ke pembeli dan toko melalui email; status pendaftaran toko dikirim ke pemilik toko. Jika gateway Fonnte dikonfigurasi, notifikasi WhatsApp juga dikirim. Pesan diantrikan setelah transaksi database berhasil commit. Atur SMTP untuk pengiriman email nyata (nilai bawaan pengembangan `MAIL_MAILER=log` hanya menulis ke log), lalu jalankan worker secara terus-menerus dengan `php artisan queue:work`. Tabel `jobs` dan `failed_jobs` sudah disediakan migrasi Laravel.

## Tarif pengiriman

Checkout menawarkan metode Reguler (default Rp 15.000), Express (default Rp 25.000), dan Ambil di Toko (gratis). Biaya dua metode pengiriman berbayar dapat disesuaikan melalui `SHIPPING_REGULAR_FEE` dan `SHIPPING_EXPRESS_FEE`. Kurir JNE, J&T, SiCepat, atau Pos Indonesia dipilih sebagai sub-pilihan Reguler/Express. Checkout multi-toko membuat satu pesanan per toko dan pembeli dapat memilih metode berbeda untuk setiap toko. Promo gratis ongkir yang memenuhi syarat tetap membebaskan ongkir toko terkait. Menu **Tarif ongkir** lama tetap tersedia untuk data/fitur tarif, tetapi bukan sumber biaya checkout metode tetap.

Adapter tarif database aktif secara default. Kerangka `RajaOngkirAdapter` dan `BiteshipAdapter` mengikuti kontrak provider, tetapi belum melakukan panggilan API. Integrasi perlu dilengkapi dengan pemetaan origin, area tujuan, detail paket, endpoint, dan kredensial sesuai akun layanan; tarif admin tetap menjadi sumber harga checkout saat ini.

## Fitur penjual

Penjual yang tokonya telah disetujui dapat mengatur variasi ukuran/warna, diskon produk 1–90% dengan jadwal opsional, serta memperbarui stok beberapa produk dari satu halaman. Stok adalah jumlah bersama untuk seluruh variasi. Diskon toko diterapkan sebelum promo kampanye.

Menu **Ulasan** menampilkan ulasan produk toko dan mengizinkan penjual membalasnya. Menu **Laporan** menampilkan penjualan terverifikasi (status `paid`, `processed`, `shipped`, atau `completed`), tren enam bulan, dan produk terlaris. Label pengiriman PDF tersedia untuk pesanan berstatus diproses atau dikirim dan hanya dapat diunduh oleh pemilik toko.

## Fitur admin

Admin dapat menyembunyikan ulasan dan menonaktifkan produk yang perlu ditinjau. Promo dapat dibuat dan dikelola dari menu **Promo**; isi awal kampanye disalin dari `config/promotions.php` saat migrasi Modul G, sedangkan perubahan setelahnya disimpan di database. Jangan mengubah file konfigurasi itu untuk mengelola promo aktif.

Menu **Banner homepage** mengelola banner yang tampil di halaman utama (maksimal satu banner aktif). Menu **Pengaturan situs** menyimpan kontak dan instruksi rekening/QRIS di database; nilai yang belum diatur menggunakan konfigurasi `.env` seperti sebelumnya. Ongkir tetap dikelola dari menu **Tarif ongkir**. Laporan pesanan dapat diekspor sebagai CSV dan teks yang berpotensi menjadi formula spreadsheet dinetralkan. Menu **Log aktivitas** mencatat tindakan admin dan nama field yang berubah tanpa menyimpan nilai sensitif.

## Cerita pengrajin dan kebijakan

Admin dapat membuat, mengubah, menerbitkan, atau menghapus cerita melalui menu **Cerita**. Cerita publik dapat dikaitkan dengan toko yang sudah disetujui dan tampil pada beranda serta halaman **Kisah Pengrajin**. Toko yang disetujui admin mendapat badge **Terverifikasi**. Halaman kebijakan menjelaskan syarat layanan, privasi, pembayaran, pengiriman, dan penanganan keluhan; 404 dan 500 memakai halaman bermerek tanpa menampilkan detail exception.

## SEO dan optimasi

Halaman publik menyediakan canonical URL, Open Graph, dan JSON-LD produk. `sitemap.xml` dan `robots.txt` tersedia di root situs. Produk yang diunggah diubah menjadi WebP beserta thumbnail; PHP GD dengan dukungan WebP wajib aktif (`ext-gd`). Inter dan Playfair Display dilayani lokal dari aset npm. Beranda, opsi filter katalog, sitemap, dan hasil kategori publik memakai cache singkat; perubahan data akan terlihat setelah masa cache berakhir.

## Deployment dan pemeriksaan produksi

Atur `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, `APP_KEY`, koneksi database, SMTP, rekening/QRIS, dan kredensial gateway melalui environment server. Default aplikasi memakai `APP_LOCALE=id` serta `APP_TIMEZONE=Asia/Jakarta`. Pastikan ekstensi GD WebP dan binary `mysqldump` tersedia untuk backup MySQL.

Sesudah rilis, jalankan `php artisan migrate --force`, `php artisan storage:link`, `npm ci`, dan `npm run build`. Jalankan `php artisan kriya:install-check` untuk memeriksa konfigurasi sebelum membuka trafik. Pertahankan queue worker melalui Supervisor/systemd, misalnya `php artisan queue:work --tries=3`.

Jalankan Laravel Scheduler setiap menit dengan cron: `* * * * * cd /path/to/kriya-aceh && php artisan schedule:run >> /dev/null 2>&1`. Scheduler memeriksa pesanan kedaluwarsa setiap menit dan membuat backup database harian pukul 02.00. Backup disimpan di disk/path pada `DB_BACKUP_DISK` dan `DB_BACKUP_PATH`; `DB_BACKUP_RETENTION_DAYS` mengatur retensi (default 14 hari). Untuk MySQL, sesuaikan `DB_DUMP_BINARY` bila `mysqldump` tidak berada di PATH. Pastikan disk backup privat dan berada di luar document root atau memakai storage privat terenkripsi.

GitHub Actions menjalankan Pint, Pest dengan ambang coverage 70%, dan build frontend pada setiap push/pull request. Jalankan alur lokal yang sama dengan `vendor/bin/pint --test`, `php artisan test --coverage --min=70`, dan `npm run build`.

## Kredit foto homepage

Foto hero dan kategori yang dipakai sebagai ilustrasi visual berasal dari Unsplash dan bukan foto produk dari toko tertentu. Untuk produksi, ganti dengan foto produk milik penjual yang telah mendapat izin:

- Anyaman: [Fajar Raihan](https://unsplash.com/photos/2Zb8jox1B6U)
- Tenun: [Farida Tania](https://unsplash.com/photos/lz0lIdeONFM)
- Ukiran kayu: [Galih Jelih](https://unsplash.com/photos/vwxynYFo-CM)
- Gerabah: [Yana Hurska](https://unsplash.com/photos/zeGT9j4ltRA)
- Aksesori: [Tamara Malaniy](https://unsplash.com/photos/nBpJsP2WUhU)
