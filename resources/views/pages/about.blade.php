@extends('layouts.app')
@section('title', 'Tentang Kriya Aceh')
@section('description', 'Kenali latar belakang, misi, nilai, dan keragaman kerajinan tangan dari Aceh bersama Kriya Aceh.')
@section('content')
<div class="about-page">
    <section class="about-hero" data-reveal-skip>
        <div class="about-hero-copy">
            <img class="about-hero-ornament" src="{{ asset('images/motif-aceh.svg') }}" alt="" aria-hidden="true">
            <div class="about-hero-copy-inner">
                <p class="about-kicker"><span></span>TENTANG KRIYA ACEH</p>
                <h1>Merawat warisan,<br><em>menghidupkan karya.</em></h1>
                <p class="about-hero-description">Kriya Aceh hadir untuk menjaga dan melestarikan kerajinan tradisional Aceh agar tetap hidup di tengah zaman.</p>
                <a class="about-hero-link" href="#latar-belakang">
                    Kenali cerita kami
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4.5 12h14m-5.5-5.5L18.5 12 13 17.5"/></svg>
                </a>
                <div class="about-hero-signoff"><span></span><span>Karya tangan · Cerita yang hidup</span></div>
            </div>
        </div>
        <figure class="about-hero-visual">
            <img src="{{ asset('images/anyaman-pengrajin.jpg') }}" alt="Pengrajin sedang mengerjakan anyaman tradisional" fetchpriority="high">
            <div class="about-hero-visual-shade"></div>
            <figcaption>
                <span>PROSES KREATIF</span>
                <strong>Tekun. Terampil. Penuh cerita.</strong>
            </figcaption>
            <span class="about-hero-visual-index" aria-hidden="true">01 / KRIYA ACEH</span>
        </figure>
    </section>

    <section class="about-story" id="latar-belakang">
        <div class="about-story-grid">
            <article class="about-background-copy">
                <p class="about-section-kicker"><span>01</span> CERITA KAMI</p>
                <h2>Latar Belakang</h2>
                <p class="about-story-description">Banyak kerajinan Aceh lahir dari keterampilan yang dipelajari di rumah dan tumbuh bersama kehidupan sehari-hari. Kriya Aceh dibangun untuk membantu UMKM memperkenalkan karya, bahan, dan prosesnya kepada lebih banyak orang. Kami ingin pembeli dapat mengenal pembuatnya, bertanya langsung, lalu memilih dengan informasi yang jelas.</p>
                <div class="about-mission-vision">
                    <article>
                        <span>MISI</span>
                        <p>Membuka ruang pemasaran digital yang mudah digunakan oleh UMKM kerajinan Aceh dan menghadirkan cerita produk secara jujur.</p>
                    </article>
                    <article>
                        <span>VISI</span>
                        <p>Menjadi jembatan yang dekat antara pengrajin Aceh dan pembeli, sekaligus ikut merawat pengetahuan serta tradisi kerajinan.</p>
                    </article>
                </div>
            </article>

            <figure class="about-story-visual">
                <img src="{{ asset('images/kriya-aceh-hero.jpg') }}" alt="Ragam kain tenun dan anyaman kerajinan tangan">
                <figcaption><span>WARISAN DALAM KARYA</span><span>Detail bahan, motif, dan keterampilan</span></figcaption>
            </figure>

            <aside class="about-principles">
                <p class="about-section-kicker"><span>02</span> YANG KAMI PERCAYA</p>
                <h2>Nilai</h2>
                <p class="about-principles-intro">Kami ingin menjadi jembatan yang dekat antara pengrajin dan pembeli, dengan menghargai proses serta cerita di balik setiap karya.</p>
                <ul class="about-principles-list">
                    <li>
                        <span class="about-principle-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M12 3.5c1.2 2.8 2.5 4.1 5.3 5.3-2.8 1.2-4.1 2.5-5.3 5.3-1.2-2.8-2.5-4.1-5.3-5.3 2.8-1.2 4.1-2.5 5.3-5.3Z"/><path d="M18.5 14.5c.6 1.3 1.2 1.9 2.5 2.5-1.3.6-1.9 1.2-2.5 2.5-.6-1.3-1.2-1.9-2.5-2.5 1.3-.6 1.9-1.2 2.5-2.5Z"/></svg>
                        </span>
                        <span><strong>Keindahan Budaya</strong><small>Menghargai ciri dan cerita dalam setiap karya.</small></span>
                    </li>
                    <li>
                        <span class="about-principle-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><circle cx="9" cy="8" r="3"/><path d="M3.5 19v-1.3a5.5 5.5 0 0 1 11 0V19h-11Z"/><path d="M16 5.5a3 3 0 0 1 0 5.8m2.5 2a4.5 4.5 0 0 1 2 3.8V19h-3"/></svg>
                        </span>
                        <span><strong>Pemberdayaan Pengrajin</strong><small>Membuka ruang bagi UMKM memperkenalkan karya.</small></span>
                    </li>
                    <li>
                        <span class="about-principle-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z"/><path d="m4.5 7.7 7.5 4.4 7.5-4.4M12 12.1V21M8 5.3l8 4.5M16 5.3l-8 4.5"/></svg>
                        </span>
                        <span><strong>Pelestarian Tradisi</strong><small>Ikut merawat pengetahuan dan tradisi kerajinan.</small></span>
                    </li>
                    <li>
                        <span class="about-principle-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M4 19.5V14m5.3 5.5V10m5.4 9.5V6m5.3 13.5V3.5"/><path d="m3.5 9 5-4 5 2 6.8-5"/></svg>
                        </span>
                        <span><strong>Dampak Ekonomi</strong><small>Mendekatkan karya pengrajin kepada pembeli.</small></span>
                    </li>
                </ul>
            </aside>
        </div>
    </section>

    <section class="about-values">
        <div class="about-values-inner">
            <header class="about-values-heading">
                <p class="about-section-kicker"><span>03</span> PRINSIP KAMI</p>
                <h2>Nilai yang Kami Jaga</h2>
                <p>Hal-hal sederhana yang menjadi pegangan kami dalam merawat cerita dan mempertemukan karya dengan pembelinya.</p>
            </header>
            <div class="about-values-grid" data-reveal-stagger>
                <article class="about-value-card">
                    <span class="about-value-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3 14.4 8l5.5.8-4 3.9.9 5.5-4.8-2.6-4.9 2.6 1-5.5-4-3.9 5.5-.8L12 3Z"/><circle cx="12" cy="12" r="9.5"/></svg></span>
                    <span class="about-value-number">01</span>
                    <h3>Kearifan Lokal</h3>
                    <p>Menjaga budaya Aceh lewat karya dan cerita para pembuatnya.</p>
                </article>
                <article class="about-value-card">
                    <span class="about-value-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="m12 3 7 3v5.5c0 4.5-3 7.5-7 9.5-4-2-7-5-7-9.5V6l7-3Z"/><path d="m8.5 12 2.3 2.3 4.8-5"/></svg></span>
                    <span class="about-value-number">02</span>
                    <h3>Kualitas Terbaik</h3>
                    <p>Kejujuran dalam menyampaikan bahan, ukuran, stok, dan status produk.</p>
                </article>
                <article class="about-value-card">
                    <span class="about-value-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><circle cx="8" cy="8" r="3"/><circle cx="17" cy="9" r="2.5"/><path d="M2.5 19v-1a5.5 5.5 0 0 1 11 0v1h-11Zm12.2-4a4.5 4.5 0 0 1 6.8 3.8v.2h-5"/></svg></span>
                    <span class="about-value-number">03</span>
                    <h3>Dukungan Pengrajin</h3>
                    <p>Menghormati keterampilan dan waktu; tumbuh bersama UMKM dengan semangat gotong royong.</p>
                </article>
                <article class="about-value-card">
                    <span class="about-value-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M12 20.5c-4-2.6-7-5.4-7-9.6a4.2 4.2 0 0 1 7-3.1 4.2 4.2 0 0 1 7 3.1c0 4.2-3 7-7 9.6Z"/><path d="M12 7.8c-1.8-2.2-3.4-3.3-5.6-3.3m5.6 3.3c1.8-2.2 3.4-3.3 5.6-3.3"/></svg></span>
                    <span class="about-value-number">04</span>
                    <h3>Keberlanjutan</h3>
                    <p>Ikut merawat pengetahuan serta tradisi kerajinan untuk masa depan.</p>
                </article>
                <article class="about-value-card">
                    <span class="about-value-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3v3m0 12v3M3 12h3m12 0h3M5.6 5.6l2.1 2.1m8.6 8.6 2.1 2.1m0-12.8-2.1 2.1m-8.6 8.6-2.1 2.1"/><circle cx="12" cy="12" r="4"/></svg></span>
                    <span class="about-value-number">05</span>
                    <h3>Inovasi</h3>
                    <p>Membuka ruang pemasaran digital yang mudah digunakan oleh UMKM kerajinan.</p>
                </article>
                <article class="about-value-card">
                    <span class="about-value-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M20.5 8.8c0 5.1-8.5 10.2-8.5 10.2S3.5 13.9 3.5 8.8A4.3 4.3 0 0 1 12 7.5a4.3 4.3 0 0 1 8.5 1.3Z"/><path d="M8 12h2l1.2-2.2 1.6 4.4 1.1-2.2h2.1"/></svg></span>
                    <span class="about-value-number">06</span>
                    <h3>Kepedulian</h3>
                    <p>Menghubungkan pembeli dan penjual agar dapat bertanya sebelum memilih.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="about-gallery">
        <img class="about-gallery-ornament" src="{{ asset('images/motif-aceh.svg') }}" alt="" aria-hidden="true">
        <div class="about-gallery-inner">
            <div class="about-gallery-copy">
                <p class="about-section-kicker"><span>04</span> CERITA DALAM KARYA</p>
                <h2>Cerita dari Ragam Kerajinan Aceh</h2>
                <p>Dari tenunan, bordir, hingga ukiran kayu, setiap karya Kriya Aceh menyimpan cerita tentang ketekunan, keindahan, dan semangat masyarakatnya.</p>
                <a class="about-gallery-link" href="{{ route('products.index') }}">
                    Jelajahi Koleksi <span aria-hidden="true">→</span>
                </a>
                <details class="about-craft-details">
                    <summary>Kenali ragam kerajinan lainnya</summary>
                    <div>
                        <p><strong>Anyaman.</strong> Pandan dan rotan dirangkai menjadi tikar, wadah, tas, dan benda pakai. Pola dan kerapian anyaman tumbuh dari latihan serta kesabaran.</p>
                        <p><strong>Songket dan tenun.</strong> Benang disusun dan ditenun menjadi kain dengan pilihan warna serta motif yang berbeda dari satu daerah ke daerah lain.</p>
                        <p><strong>Kerawang Gayo dan bordir.</strong> Sulaman mempertemukan keterampilan menjahit dengan pola yang memiliki ciri lokal. Prosesnya dikerjakan bertahap agar setiap garis tampak jelas.</p>
                        <p><strong>Rencong dan logam.</strong> Rencong dikenal sebagai bagian dari sejarah dan identitas Aceh. Di marketplace ini, produk terkait ditampilkan sebagai karya budaya, miniatur, atau hiasan sesuai keterangan penjual.</p>
                        <p><strong>Ukiran dan gerabah.</strong> Kayu dipahat, tanah liat dibentuk, lalu masing-masing diolah menjadi benda pakai atau pajangan. Bentuk akhir mencerminkan keterampilan tangan dan bahan setempat.</p>
                    </div>
                </details>
            </div>
            <div class="about-gallery-grid">
                @foreach([
                    ['title' => 'Kerawang Gayo', 'type' => 'BORDIR & SULAMAN', 'image' => 'images/categories/bordir.svg', 'alt' => 'Ilustrasi pola bordir dan sulaman'],
                    ['title' => 'Anyaman Tradisional', 'type' => 'ANYAMAN', 'image' => 'images/anyaman-pengrajin.jpg', 'alt' => 'Pengrajin sedang mengerjakan anyaman'],
                    ['title' => 'Ukiran Kayu Aceh', 'type' => 'UKIRAN KAYU', 'image' => 'images/categories/ukiran-kayu.jpg', 'alt' => 'Detail ukiran kayu dan karya kerajinan'],
                    ['title' => 'Kerajinan Logam', 'type' => 'RENCONG & LOGAM', 'image' => 'images/categories/rencong-logam.svg', 'alt' => 'Ilustrasi kerajinan logam tradisional'],
                ] as $craft)
                    <figure class="about-gallery-card">
                        <img src="{{ asset($craft['image']) }}" alt="{{ $craft['alt'] }}" loading="lazy">
                        <figcaption>
                            <span>{{ $craft['type'] }}</span>
                            <h3>{{ $craft['title'] }}</h3>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
        <div class="about-gallery-wave" aria-hidden="true"></div>
    </section>
</div>
@endsection
