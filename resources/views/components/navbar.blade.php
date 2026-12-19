@php
    $isShopper = auth()->check() && in_array(auth()->user()->role, ['buyer', 'seller'], true);
    $cartCount = $isShopper
        ? (auth()->user()->cart?->items()->sum('quantity') ?? 0)
        : (auth()->guest()
            ? (\App\Models\Cart::with('items')->where('session_id', session()->getId())->first()?->items->sum('quantity') ?? 0)
            : 0);
    $navCategories = \App\Models\Category::query()->get()->keyBy('slug');
    $collectionCategorySlugs = ['aksesoris', 'anyaman', 'bordir', 'gerabah', 'rencong-logam', 'souvenir'];
    $collectionCategories = collect($collectionCategorySlugs)
        ->map(fn ($slug) => $navCategories->get($slug))
        ->filter();
    $isCatalogActive = request()->routeIs('products.*', 'categories.*');
    $isCollectionActive = request()->routeIs('categories.*');
    $isProductsNavActive = request()->routeIs('products.index', 'products.show');
    $isSearchActive = request()->routeIs('products.index')
        && (request()->filled('q') || request()->query('focus') === 'search');
    $isBottomCartActive = request()->routeIs('cart.*', 'checkout.*');
    $isBottomAccountActive = request()->routeIs('login', 'register', 'orders.*', 'dashboard', 'profile.*', 'wishlists.*', 'addresses.*', 'products.history', 'seller.*');
    $isBottomCollectionActive = ($isCatalogActive || request()->routeIs('sellers.*', 'stories.*'))
        && ! $isSearchActive
        && ! $isBottomAccountActive;
    $mobileSearchOpen = request()->filled('q');
    $mobileNavActiveIndex = $isBottomAccountActive
        ? '4'
        : ($isBottomCartActive
            ? '3'
            : ($isSearchActive ? '1' : ($isBottomCollectionActive ? '2' : (request()->routeIs('home') ? '0' : 'none'))));
    $accountOrdersRoute = auth()->guest()
        ? route('login')
        : (auth()->user()->role === 'seller'
            ? route('seller.orders.index')
            : (auth()->user()->role === 'admin' ? route('admin.orders.index') : route('orders.index')));
    $accountOrdersLabel = auth()->guest()
        ? __('ui.my_orders')
        : (auth()->user()->role === 'seller'
            ? __('ui.shop_orders')
            : (auth()->user()->role === 'admin' ? __('ui.manage_orders') : __('ui.my_orders')));
@endphp
<header @class([
    'site-header sticky top-0 z-30 border-b border-border-subtle/80 bg-cream-100/95 shadow-sm backdrop-blur-md',
    'home-header' => request()->routeIs('home'),
    'motion-safe:animate-slide-down' => request()->routeIs('home'),
]) data-site-header>
    <div class="mx-auto max-w-[1680px] px-4 sm:px-8 lg:px-10">
        <div class="flex min-h-[5rem] items-center justify-between gap-5">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2 font-display text-2xl font-semibold tracking-tight text-navy-900 sm:text-[1.7rem]" aria-label="Kriya Aceh, {{ __('ui.home') }}">
                <img src="{{ asset('images/logo.svg') }}" class="h-10 w-10" alt="">
                <span>Kriya Aceh<span class="text-gold-700">.</span></span>
            </a>

            <nav class="hidden items-center gap-1 xl:flex 2xl:gap-2" aria-label="{{ __('ui.navigation') }}">
                <a href="{{ route('home') }}" @class([
                    'nav-primary-link',
                    'is-active' => request()->routeIs('home'),
                ]) @if(request()->routeIs('home')) aria-current="page" @endif>{{ __('ui.home') }}</a>

                <a href="{{ route('products.index') }}" @class([
                    'nav-primary-link',
                    'is-active' => $isProductsNavActive,
                ]) @if($isProductsNavActive) aria-current="page" @endif>{{ __('ui.products') }}</a>

                <div class="collection-menu relative" data-collection-menu>
                    <button type="button" class="nav-primary-link collection-toggle {{ $isCollectionActive ? 'is-active' : '' }}" aria-haspopup="menu" aria-expanded="false" aria-controls="nav-collections-desktop" @if($isCollectionActive) aria-current="page" @endif>
                        {{ __('ui.collections') }}
                        <svg class="collection-chevron h-3.5 w-3.5 transition-transform duration-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <div id="nav-collections-desktop" class="desktop-collection-panel" role="menu" aria-label="{{ __('ui.craft_collection_menu') }}" hidden>
                        <a href="{{ route('products.index') }}" role="menuitem" class="collection-menu-link collection-menu-all">
                            <span>{{ __('ui.all_collections') }}</span><span aria-hidden="true">&rarr;</span>
                        </a>
                        @foreach($collectionCategories as $category)
                            <a href="{{ route('products.index', ['category' => $category->slug]) }}" role="menuitem" class="collection-menu-link">
                                {{ $category->name }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <a href="{{ route('pages.about') }}" @class([
                    'nav-primary-link',
                    'is-active' => request()->routeIs('pages.about'),
                ]) @if(request()->routeIs('pages.about')) aria-current="page" @endif>{{ __('ui.our_story') }}</a>
                <a href="{{ route('stories.index') }}" @class([
                    'nav-primary-link',
                    'is-active' => request()->routeIs('stories.*'),
                ]) @if(request()->routeIs('stories.*')) aria-current="page" @endif>{{ __('ui.artisan_stories') }}</a>
            </nav>

            <div class="flex shrink-0 items-center gap-1 sm:gap-2">
                <form method="GET" action="{{ route('products.index') }}" class="header-search-desktop hidden xl:flex" role="search">
                    <div class="catalog-search-autocomplete">
                        <div class="header-search-field header-search-field-desktop">
                            <label class="sr-only" for="header-product-search-desktop">{{ __('ui.search_products_label') }}</label>
                            <input id="header-product-search-desktop" type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('ui.search_products_placeholder') }}" autocomplete="off" data-product-suggest-input data-suggest-url="{{ route('products.suggest') }}" aria-autocomplete="list" aria-controls="header-product-search-suggestions-desktop" aria-expanded="false">
                            <button type="submit" aria-label="{{ __('ui.search_products') }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.5 4.5"/></svg>
                            </button>
                        </div>
                        <div id="header-product-search-suggestions-desktop" class="catalog-search-suggestions" role="listbox" hidden data-product-suggestions></div>
                        <span class="sr-only" aria-live="polite" data-product-suggest-status></span>
                    </div>
                </form>
                <button type="button" class="nav-icon-trigger grid h-11 w-11 place-items-center rounded-full text-navy-900 transition hover:bg-surface-raised focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold-600 xl:hidden" aria-label="{{ __('ui.search_products') }}" aria-controls="header-search-mobile" aria-expanded="{{ $mobileSearchOpen ? 'true' : 'false' }}" data-header-search-toggle>
                    <svg class="h-[1.3rem] w-[1.3rem]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.5 4.5"/></svg>
                </button>
                <a href="{{ route('orders.track') }}" @class([
                    'nav-track-order hidden items-center gap-2 rounded-full border px-4 py-2 text-sm font-semibold transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold-600 lg:inline-flex',
                    'border-gold-500 text-ink-strong' => request()->routeIs('orders.track'),
                ]) @if(request()->routeIs('orders.track')) aria-current="page" @endif aria-label="{{ __('ui.track_order') }}">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z"/><path d="m12 12 8-4.5M12 12 4 7.5M12 12v9M8 5.2l8 4.5"/></svg>
                    <span>{{ __('ui.track_order') }}</span>
                </a>
                @if(auth()->guest() || $isShopper)
                    <a href="{{ route('cart.index') }}" class="nav-cart-link relative grid h-11 w-11 place-items-center rounded-full text-navy-900 transition" aria-label="{{ __('ui.cart_count', ['count' => $cartCount]) }}">
                        <svg class="h-[1.35rem] w-[1.35rem]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 4h2l2.2 11.2a2 2 0 0 0 2 1.6h8.5a2 2 0 0 0 1.9-1.4L21 9H6"/><circle cx="10" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>
                        <span class="absolute right-0 top-0 grid h-[1.05rem] min-w-[1.05rem] place-items-center rounded-full bg-gold-500 px-1 text-[9px] font-bold leading-none text-navy-950">{{ $cartCount > 99 ? '99+' : $cartCount }}</span>
                    </a>
                @endif

                <details class="relative">
                    <summary class="nav-preference-trigger cursor-pointer rounded-full px-3 py-2 text-xs font-semibold text-navy-900 transition hover:bg-surface-raised" aria-label="{{ __('ui.language_and_currency') }}">
                        {{ strtoupper(app()->getLocale()) }} · {{ session('display_currency', 'IDR') }}
                    </summary>
                    <div class="absolute right-0 z-50 mt-2 w-64 rounded-2xl border border-border-subtle bg-surface-raised p-4 shadow-xl">
                        <form method="POST" action="{{ route('preferences.update') }}" class="space-y-3">
                            @csrf
                            <input type="hidden" name="return_to" value="{{ request()->fullUrl() }}">
                            <label class="block text-xs font-semibold text-ink-secondary" for="site-locale">{{ __('ui.language') }}
                                <select id="site-locale" name="locale" class="field mt-1 w-full">
                                    <option value="id" @selected(app()->getLocale() === 'id')>{{ __('ui.indonesian') }}</option>
                                    <option value="en" @selected(app()->getLocale() === 'en')>{{ __('ui.english') }}</option>
                                </select>
                            </label>
                            <label class="block text-xs font-semibold text-ink-secondary" for="display-currency">{{ __('ui.display_currency') }}
                                <select id="display-currency" name="display_currency" class="field mt-1 w-full">
                                    <option value="IDR" @selected(session('display_currency', 'IDR') === 'IDR')>{{ __('ui.rupiah_only') }}</option>
                                    <option value="USD" @selected(session('display_currency') === 'USD')>{{ __('ui.rupiah_and_usd') }}</option>
                                </select>
                            </label>
                            <button type="submit" class="btn-primary w-full px-4 py-2 text-sm">{{ __('ui.save_preferences') }}</button>
                        </form>
                    </div>
                </details>

                <details class="account-menu relative" data-account-menu>
                    <summary class="nav-icon-trigger grid h-11 w-11 cursor-pointer list-none place-items-center rounded-full text-navy-900 transition" aria-label="{{ __('ui.user_account') }}">
                        <svg class="h-[1.3rem] w-[1.3rem]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M5 21v-2a7 7 0 0 1 14 0v2"/></svg>
                    </summary>
                    <div class="account-menu-panel">
                        <a href="{{ route('orders.track') }}" class="account-menu-link">{{ __('ui.track_order') }}</a>
                        @guest
                            <p class="account-menu-label">{{ __('ui.welcome') }}</p>
                            <a href="{{ route('login') }}" class="account-menu-link">{{ __('ui.sign_in') }}</a>
                            <a href="{{ route('register') }}" class="account-menu-link">{{ __('ui.register') }}</a>
                        @endguest
                        @auth
                            <p class="account-menu-label">{{ __('ui.welcome') }}</p>
                            <p class="account-menu-user-name">{{ auth()->user()->name }}</p>
                            <a href="{{ route('dashboard') }}" class="account-menu-link">{{ __('ui.my_profile') }}</a>
                            <a href="{{ $accountOrdersRoute }}" class="account-menu-link">{{ $accountOrdersLabel }}</a>
                            @if(auth()->user()->role === 'buyer' || auth()->user()->sellerProfile?->status === 'rejected')
                                <a href="{{ route('seller.apply') }}" class="account-menu-link">{{ __('ui.seller_application') }}</a>
                            @elseif(auth()->user()->role === 'seller')
                                <a href="{{ route('seller.dashboard') }}" class="account-menu-link">{{ __('ui.seller_dashboard') }}</a>
                            @endif
                            @if(in_array(auth()->user()->role, ['buyer', 'seller'], true))
                                <a href="{{ route('wishlists.index') }}" class="account-menu-link">{{ __('ui.my_favorites') }}</a>
                                <a href="{{ route('addresses.index') }}" class="account-menu-link">{{ __('ui.saved_addresses') }}</a>
                                <a href="{{ route('products.history') }}" class="account-menu-link">{{ __('ui.view_history') }}</a>
                            @endif
                            <a href="{{ route('profile.edit') }}" class="account-menu-link">{{ __('ui.account_settings') }}</a>
                            <form method="POST" action="{{ route('logout') }}" class="account-menu-form">
                                @csrf
                                <button type="submit" class="account-menu-logout">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 17l5-5-5-5"/><path d="M15 12H3"/><path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg>
                                    <span>{{ __('ui.logout') }}</span>
                                </button>
                            </form>
                        @endauth
                    </div>
                </details>

                <details class="mobile-navigation relative hidden">
                    <summary class="nav-icon-trigger grid h-11 w-11 cursor-pointer list-none place-items-center rounded-full text-navy-900 transition" aria-label="{{ __('ui.open_navigation') }}">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </summary>
                    <nav class="mobile-navigation-panel" aria-label="{{ __('ui.mobile_menu') }}">
                        <a href="{{ route('home') }}" class="mobile-navigation-link">{{ __('ui.home') }}</a>
                        <a href="{{ route('products.index') }}" class="mobile-navigation-link">{{ __('ui.products') }}</a>
                        <details class="mobile-collection-menu">
                            <summary class="mobile-navigation-link flex cursor-pointer list-none items-center justify-between">
                                {{ __('ui.collections') }}
                                <svg class="h-3.5 w-3.5 transition-transform duration-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                            </summary>
                            <div class="mobile-collection-panel">
                                <a href="{{ route('products.index') }}" class="mobile-collection-link">{{ __('ui.all_collections') }}</a>
                                @foreach($collectionCategories as $category)
                                    <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="mobile-collection-link">{{ $category->name }}</a>
                                @endforeach
                            </div>
                        </details>
                        <a href="{{ route('pages.about') }}" class="mobile-navigation-link">{{ __('ui.our_story') }}</a>
                        <a href="{{ route('stories.index') }}" class="mobile-navigation-link">{{ __('ui.artisan_stories') }}</a>
                    </nav>
                </details>
            </div>
        </div>
        <form id="header-search-mobile" method="GET" action="{{ route('products.index') }}" class="header-search-mobile xl:hidden" role="search" data-header-search-form @unless($mobileSearchOpen) hidden @endunless>
            <div class="catalog-search-autocomplete">
                <div class="header-search-field">
                    <label class="sr-only" for="header-product-search-mobile">{{ __('ui.search_products_label') }}</label>
                    <input id="header-product-search-mobile" type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('ui.search_products_placeholder') }}" autocomplete="off" data-product-suggest-input data-suggest-url="{{ route('products.suggest') }}" aria-autocomplete="list" aria-controls="header-product-search-suggestions-mobile" aria-expanded="false">
                    <button type="submit" aria-label="{{ __('ui.search_products') }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.5 4.5"/></svg>
                    </button>
                </div>
                <div id="header-product-search-suggestions-mobile" class="catalog-search-suggestions" role="listbox" hidden data-product-suggestions></div>
                <span class="sr-only" aria-live="polite" data-product-suggest-status></span>
            </div>
        </form>
    </div>
</header>

@if(auth()->guest() || $isShopper)
    <nav class="mobile-bottom-nav" aria-label="{{ __('ui.bottom_navigation') }}" data-mobile-bottom-nav data-route-index="{{ $mobileNavActiveIndex }}" data-active-index="{{ $mobileNavActiveIndex }}">
        <a href="{{ route('home') }}" @class(['mobile-bottom-nav-link', 'is-active' => request()->routeIs('home')]) @if(request()->routeIs('home')) aria-current="page" @endif data-page-transition data-mobile-nav-index="0">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 10 9-7 9 7"/><path d="M5.5 9v11h13V9"/><path d="M9.5 20v-6h5v6"/></svg>
            <span class="mobile-bottom-nav-label">{{ __('ui.home') }}</span>
        </a>
        <a href="{{ route('products.index') }}" @class(['mobile-bottom-nav-link', 'is-active' => $isSearchActive]) @if($isSearchActive) aria-current="page" @endif data-page-transition data-mobile-nav-index="1">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m15.3 15.3 5.2 5.2"/></svg>
            <span class="mobile-bottom-nav-label">{{ __('ui.search') }}</span>
        </a>
        <a href="{{ route('products.index') }}" @class(['mobile-bottom-nav-link', 'is-active' => $isBottomCollectionActive]) @if($isBottomCollectionActive) aria-current="page" @endif data-page-transition data-mobile-nav-index="2">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="4" width="16" height="7" rx="1.5"/><path d="M4 14h16v6H4z"/><path d="M8 7.5h8M8 17h8"/></svg>
            <span class="mobile-bottom-nav-label">{{ __('ui.collections') }}</span>
        </a>
        <a href="{{ route('cart.index') }}" @class(['mobile-bottom-nav-link', 'is-active' => $isBottomCartActive]) @if($isBottomCartActive) aria-current="page" @endif aria-label="{{ __('ui.cart_count', ['count' => $cartCount]) }}" data-page-transition data-mobile-nav-index="3">
            <span class="mobile-bottom-nav-icon-wrap">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 4h2l2.1 11.2a2 2 0 0 0 2 1.8h8.3a2 2 0 0 0 1.9-1.5L21 8H6"/><path d="M8 12h11"/><circle cx="10" cy="20" r="1.2"/><circle cx="18" cy="20" r="1.2"/></svg>
                @if($cartCount > 0)
                    <span class="mobile-bottom-nav-badge">{{ $cartCount > 99 ? '99+' : $cartCount }}</span>
                @endif
            </span>
            <span class="mobile-bottom-nav-label">{{ __('ui.cart') }}</span>
        </a>
        <details class="account-menu mobile-bottom-account-menu" data-mobile-nav-account data-account-menu data-mobile-nav-index="4">
            <summary @class(['mobile-bottom-nav-link', 'is-active' => $isBottomAccountActive]) aria-label="{{ __('ui.user_account') }}" @if($isBottomAccountActive) aria-current="page" @endif data-mobile-nav-index="4">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="9" r="3"/><path d="M6.5 18.5c1.2-2.3 3-3.5 5.5-3.5s4.3 1.2 5.5 3.5"/></svg>
                <span class="mobile-bottom-nav-label">{{ __('ui.account') }}</span>
            </summary>
            <div class="account-menu-panel">
                <a href="{{ route('orders.track') }}" class="account-menu-link">{{ __('ui.track_order') }}</a>
                @guest
                    <p class="account-menu-label">{{ __('ui.welcome') }}</p>
                    <a href="{{ route('login') }}" class="account-menu-link">{{ __('ui.sign_in') }}</a>
                    <a href="{{ route('register') }}" class="account-menu-link">{{ __('ui.register') }}</a>
                @endguest
                @auth
                    <p class="account-menu-label">{{ __('ui.welcome') }}</p>
                    <p class="account-menu-user-name">{{ auth()->user()->name }}</p>
                    <a href="{{ route('dashboard') }}" class="account-menu-link">{{ __('ui.my_profile') }}</a>
                    <a href="{{ $accountOrdersRoute }}" class="account-menu-link">{{ $accountOrdersLabel }}</a>
                    @if(auth()->user()->role === 'buyer' || auth()->user()->sellerProfile?->status === 'rejected')
                        <a href="{{ route('seller.apply') }}" class="account-menu-link">{{ __('ui.seller_application') }}</a>
                    @elseif(auth()->user()->role === 'seller')
                        <a href="{{ route('seller.dashboard') }}" class="account-menu-link">{{ __('ui.seller_dashboard') }}</a>
                    @endif
                    @if(in_array(auth()->user()->role, ['buyer', 'seller'], true))
                        <a href="{{ route('wishlists.index') }}" class="account-menu-link">{{ __('ui.my_favorites') }}</a>
                        <a href="{{ route('addresses.index') }}" class="account-menu-link">{{ __('ui.saved_addresses') }}</a>
                        <a href="{{ route('products.history') }}" class="account-menu-link">{{ __('ui.view_history') }}</a>
                    @endif
                    <a href="{{ route('profile.edit') }}" class="account-menu-link">{{ __('ui.account_settings') }}</a>
                    <form method="POST" action="{{ route('logout') }}" class="account-menu-form">
                        @csrf
                        <button type="submit" class="account-menu-logout">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 17l5-5-5-5"/><path d="M15 12H3"/><path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg>
                            <span>{{ __('ui.logout') }}</span>
                        </button>
                    </form>
                @endauth
            </div>
        </details>
    </nav>
@endif
