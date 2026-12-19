<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#F8E8CB">
    <title>@yield('title', __('ui.login_page_title'))</title>
    <meta name="description" content="{{ __('ui.login_intro') }}">
    <link rel="icon" href="{{ asset('images/logo.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="login-page" data-loading-text="{{ __('ui.loading') }}">
    <div class="fixed right-4 top-4 z-20 flex items-center gap-2">
        <nav class="flex items-center gap-2 rounded-full bg-surface-raised/90 p-1 text-xs font-semibold shadow" aria-label="{{ __('ui.language') }}">
            <a href="{{ request()->fullUrlWithQuery(['lang' => 'id']) }}" lang="id" @class(['rounded-full px-3 py-2', 'bg-maroon-900 text-white' => app()->getLocale() === 'id']) aria-current="{{ app()->getLocale() === 'id' ? 'page' : 'false' }}">ID</a>
            <a href="{{ request()->fullUrlWithQuery(['lang' => 'en']) }}" lang="en" @class(['rounded-full px-3 py-2', 'bg-maroon-900 text-white' => app()->getLocale() === 'en']) aria-current="{{ app()->getLocale() === 'en' ? 'page' : 'false' }}">EN</a>
        </nav>
    </div>
    <div class="login-backdrop" style="--login-background-image: url('{{ asset('images/kriya-aceh-hero.jpg') }}')" aria-hidden="true"></div>
    <div class="login-warmth" aria-hidden="true"></div>

    <a href="{{ route('home') }}" class="login-brand" aria-label="Kriya Aceh, beranda">
        <img src="{{ asset('images/logo.svg') }}" alt="" class="login-brand-mark">
        <span class="login-brand-copy">
            <span class="login-brand-name">Kriya Aceh</span>
            <span class="login-brand-tagline">{{ __('ui.auth_brand_tagline') }}</span>
        </span>
    </a>

    <main class="login-stage @yield('stage_class')">
        <section class="login-card @yield('card_class')" aria-labelledby="login-title">
            @yield('content')
        </section>
    </main>
    <x-background-music />
</body>
</html>
