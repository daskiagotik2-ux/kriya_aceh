<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#F8E8CB">
    <meta name="description" content="{{ __('ui.home_page_description') }}">
    <link rel="icon" href="{{ asset('images/logo.svg') }}" type="image/svg+xml">
    <title>{{ __('ui.home_page_title') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="heritage-intro-body">
    <main class="heritage-intro" data-heritage-intro>
        <div class="intro-grain" aria-hidden="true"></div>
        <div class="intro-particles" aria-hidden="true">
            <span></span><span></span><span></span><span></span><span></span><span></span>
        </div>
        <img src="{{ asset('images/motif-aceh.svg') }}" alt="" class="intro-background-motif intro-background-motif-left" aria-hidden="true">
        <img src="{{ asset('images/motif-aceh.svg') }}" alt="" class="intro-background-motif intro-background-motif-right" aria-hidden="true">

        <header class="intro-topbar">
            <p class="intro-location"><span></span> ACEH · INDONESIA</p>
            <nav class="flex items-center gap-2 text-xs font-semibold text-white" aria-label="{{ __('ui.language') }}">
                <a href="{{ request()->fullUrlWithQuery(['lang' => 'id']) }}" lang="id" @class(['rounded-full px-3 py-2', 'bg-paper/20' => app()->getLocale() === 'id']) aria-current="{{ app()->getLocale() === 'id' ? 'page' : 'false' }}">ID</a>
                <a href="{{ request()->fullUrlWithQuery(['lang' => 'en']) }}" lang="en" @class(['rounded-full px-3 py-2', 'bg-paper/20' => app()->getLocale() === 'en']) aria-current="{{ app()->getLocale() === 'en' ? 'page' : 'false' }}">EN</a>
            </nav>
            <form method="POST" action="{{ route('intro.enter') }}" data-intro-exit>
                @csrf
                <button type="submit" class="intro-skip-button" data-intro-skip>{{ __('ui.intro_skip') }} <span aria-hidden="true">&rarr;</span></button>
            </form>
        </header>

        <div class="intro-main">
            <section class="intro-copy">
                <div class="intro-brand" aria-label="Kriya Aceh ” The Art of Acehnese Heritage">
                    <span class="intro-emblem-wrap">
                        <span class="intro-emblem-line" aria-hidden="true"></span>
                        <img src="{{ asset('images/kriya-aceh-emblem.svg') }}" alt="" class="intro-emblem">
                    </span>
                    <h1 class="intro-brand-name">KRIYA ACEH</h1>
                    <p class="intro-brand-tagline">THE ART OF ACEHNESE HERITAGE</p>
                </div>

                <div class="intro-copy-rule" aria-hidden="true"><span></span></div>
                <p class="intro-eyebrow">{{ __('ui.intro_eyebrow') }}</p>
                <h2 class="intro-headline">{{ __('ui.intro_headline_first') }}<br><span>{{ __('ui.intro_headline_second') }}</span></h2>
                <p class="intro-description">{{ __('ui.intro_description') }}</p>

                <form method="POST" action="{{ route('intro.enter') }}" data-intro-exit class="intro-entry-form">
                    @csrf
                    <button type="submit" class="intro-enter-button">
                        <span>{{ __('ui.enter_website') }}</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h15m-6-6 6 6-6 6"/></svg>
                    </button>
                </form>
                <p class="intro-footnote"><span></span> {{ __('ui.intro_footnote') }} <span></span></p>
            </section>

            <section class="intro-artwork" aria-label="{{ __('ui.intro_artwork_gallery') }}">
                <div class="intro-artwork-orbit" aria-hidden="true"></div>
                <figure class="intro-art-card intro-art-card-songket">
                    <img src="{{ asset('images/categories/tenun-songket.jpg') }}" alt="Kain tenun dan songket Aceh" fetchpriority="high">
                    <figcaption><span>01</span> {{ __('ui.tenun_songket') }}</figcaption>
                </figure>
                <figure class="intro-art-card intro-art-card-anyaman">
                    <img src="{{ asset('images/anyaman-pengrajin.jpg') }}" alt="Pengrajin mengerjakan anyaman tradisional" loading="eager">
                    <figcaption><span>02</span> {{ __('ui.anyaman_rotan') }}</figcaption>
                </figure>
                <figure class="intro-art-card intro-art-card-ukiran">
                    <img src="{{ asset('images/categories/ukiran-kayu.jpg') }}" alt="Ukiran kayu khas Aceh" loading="lazy">
                    <figcaption><span>03</span> {{ __('ui.traditional_carving') }}</figcaption>
                </figure>
                <figure class="intro-art-card intro-art-card-gerabah">
                    <img src="{{ asset('images/categories/gerabah.jpg') }}" alt="Gerabah kerajinan tangan" loading="lazy">
                    <figcaption><span>04</span> {{ __('ui.pottery_decor') }}</figcaption>
                </figure>
                <span class="intro-artwork-caption">{{ __('ui.intro_artwork_caption') }}</span>
            </section>
        </div>

        <footer class="intro-footer">
            <span>{{ __('ui.intro_footer_slogan') }}</span>
            <img src="{{ asset('images/kriya-aceh-emblem.svg') }}" alt="" aria-hidden="true">
            <span>© {{ date('Y') }} KRIYA ACEH</span>
        </footer>
    </main>
    <x-background-music />
</body>
</html>
