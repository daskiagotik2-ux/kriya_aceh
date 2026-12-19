<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @php
        $canonicalUrl = trim($__env->yieldContent('canonical_url')) ?: url()->current();
        $requestedLocale = request()->query('lang');
        if (in_array($requestedLocale, ['id', 'en'], true)) {
            $canonicalUrl .= '?lang='.$requestedLocale;
        }
    @endphp
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#F8E8CB">
    <title>@yield('title', __('ui.home_title'))</title>
    <meta name="description" content="@yield('description', __('ui.home_description'))">
    <meta property="og:title" content="@yield('title', __('ui.home_title'))">
    <meta property="og:description" content="@yield('description', __('ui.home_description'))">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="@yield('og_image', asset('images/kriya-aceh-hero.jpg'))">
    <meta property="og:site_name" content="Kriya Aceh">
    <meta property="og:locale" content="{{ app()->getLocale() === 'en' ? 'en_US' : 'id_ID' }}">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    @if(request()->routeIs('home', 'products.*', 'categories.*', 'sellers.*', 'stories.*', 'pages.*'))
        <link rel="alternate" hreflang="id" href="{{ url()->current() }}?lang=id">
        <link rel="alternate" hreflang="en" href="{{ url()->current() }}?lang=en">
        <link rel="alternate" hreflang="x-default" href="{{ url()->current() }}?lang=id">
    @endif
    @yield('structured-data')
    <link rel="icon" href="{{ asset('images/logo.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    data-is-home-page="{{ request()->routeIs('home') ? 'true' : 'false' }}"
    data-landing-url="{{ route('landing') }}"
    data-loading-text="{{ __('ui.loading') }}"
    data-password-show="{{ __('ui.password_show') }}"
    data-password-hide="{{ __('ui.password_hide') }}"
    data-no-product-suggestions="{{ __('ui.no_product_suggestions') }}"
    data-product-suggestions-count="{{ __('ui.product_suggestions_count', ['count' => ':count']) }}"
    data-product-suggestions-unavailable="{{ __('ui.product_suggestions_unavailable') }}"
    data-product-share-success="{{ __('ui.product_share_success') }}"
    data-product-share-copied="{{ __('ui.product_share_copied') }}"
    data-copy-product-link="{{ __('ui.copy_product_link', ['url' => ':url']) }}"
    data-add-to-favorites="{{ __('ui.add_to_favorites', ['product' => ':product']) }}"
    data-remove-from-favorites="{{ __('ui.remove_from_favorites', ['product' => ':product']) }}"
    data-promo-ended="{{ __('ui.promo_ended') }}"
    data-notify-me="{{ __('ui.notify_me') }}"
    data-marked-on-this-page="{{ __('ui.marked_on_this_page') }}"
    data-notification-not-sent-note="{{ __('ui.notification_not_sent_note') }}"
    data-selected-for-removal-count="{{ __('ui.selected_for_removal_count', ['count' => ':count']) }}"
    data-unavailable="{{ __('ui.unavailable') }}"
    data-shipping-city-unavailable="{{ __('ui.shipping_city_address_unavailable', ['city' => ':city']) }}"
    data-shipping-address-city-fallback="{{ __('ui.shipping_address_city_fallback') }}"
    data-processing-order="{{ __('ui.processing_order') }}"
    @class([
    'min-h-screen bg-surface-muted text-ink antialiased',
    'has-mobile-bottom-nav' => auth()->guest() || in_array(auth()->user()->role, ['buyer', 'seller'], true),
])>
    <div data-page-transition-overlay aria-hidden="true" class="pointer-events-none fixed inset-0 z-[100] bg-night/25 opacity-0 transition-opacity duration-200 ease-out"></div>
    <x-navbar />
    <main>
        <x-alert />
        <x-validation-summary />
        <x-breadcrumbs :current="trim($__env->yieldContent('page-title', $__env->yieldContent('title')))"/>
        @yield('content', $slot ?? '')
    </main>
    <x-footer />
    <x-whatsapp-float />
    <x-confirmation-dialog />
    <x-background-music />
</body>
</html>
