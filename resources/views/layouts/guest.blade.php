<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#F8E8CB">
    <title>{{ $title ?? __('ui.login_page_title') }}</title>
    <meta name="description" content="{{ __('ui.login_intro') }}">
    <link rel="icon" href="{{ asset('images/logo.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface-soft" data-loading-text="{{ __('ui.loading') }}">
    <div class="fixed right-4 top-4 z-20 flex items-center gap-2">
        <nav class="flex items-center gap-2 rounded-full bg-surface-raised/90 p-1 text-xs font-semibold shadow" aria-label="{{ __('ui.language') }}">
        <a href="{{ request()->fullUrlWithQuery(['lang' => 'id']) }}" lang="id" @class(['rounded-full px-3 py-2', 'bg-maroon-900 text-white' => app()->getLocale() === 'id']) aria-current="{{ app()->getLocale() === 'id' ? 'page' : 'false' }}">ID</a>
        <a href="{{ request()->fullUrlWithQuery(['lang' => 'en']) }}" lang="en" @class(['rounded-full px-3 py-2', 'bg-maroon-900 text-white' => app()->getLocale() === 'en']) aria-current="{{ app()->getLocale() === 'en' ? 'page' : 'false' }}">EN</a>
        </nav>
    </div>
    <div class="grid min-h-screen lg:grid-cols-2">
        <div class="hidden bg-maroon-900 p-12 text-white lg:flex lg:flex-col lg:justify-between" data-reveal="left">
            <a href="{{ route('home') }}" class="font-display text-3xl font-semibold">Kriya Aceh<span class="text-gold-400">.</span></a>
            <div class="max-w-lg"><p class="mb-4 text-sm uppercase tracking-[.25em] text-gold-300">{{ __('ui.auth_heritage_line') }}</p><h1 class="font-display text-5xl leading-tight">{{ __('ui.auth_story_heading') }}</h1><p class="mt-6 text-maroon-100">{{ __('ui.auth_story_description') }}</p></div>
            <p class="text-sm text-maroon-200">© {{ date('Y') }} Kriya Aceh</p>
        </div>
        <div class="flex items-center justify-center p-6 sm:p-12" data-reveal="right"><div class="w-full max-w-md"><a href="{{ route('home') }}" class="mb-8 inline-block font-display text-2xl font-semibold text-brand-strong lg:hidden">Kriya Aceh<span class="text-gold-700">.</span></a>{{ $slot }}</div></div>
    </div>
    <x-whatsapp-float />
    <x-background-music />
</body>
</html>
