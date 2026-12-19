@extends('layouts.app')
@section('title', __('ui.home_page_title'))
@section('description', __('ui.home_page_description'))
@section('content')
@php
    $categoryBySlug = $categories->keyBy('slug');
    $heroTitle = $homepageBanner?->title ?? 'Discover the Art of Aceh.';
    $heroSubtitle = $homepageBanner?->subtitle ?? __('ui.hero_default_subtitle');
    $heroImage = $homepageBanner
        ? asset('storage/'.$homepageBanner->image_path)
        : asset('images/kriya-aceh-hero.jpg');
    $heroLink = $homepageBanner?->button_url ?? route('products.index');
    $heroButtonText = $homepageBanner?->button_text ?? __('ui.explore_collection');
    $homeCategories = [
        ['slug' => 'anyaman', 'label' => __('ui.anyaman_rotan'), 'image' => 'anyaman.jpg'],
        ['slug' => 'tenun-songket', 'label' => __('ui.tenun_songket'), 'image' => 'tenun-songket.jpg'],
        ['slug' => 'bordir', 'label' => __('ui.aceh_embroidery'), 'image' => 'bordir.svg'],
        ['slug' => 'souvenir', 'label' => __('ui.aceh_souvenirs'), 'image' => 'souvenir.svg'],
        ['slug' => 'ukiran-kayu', 'label' => __('ui.traditional_carving'), 'image' => 'ukiran-kayu.jpg'],
        ['slug' => 'gerabah', 'label' => __('ui.pottery_decor'), 'image' => 'gerabah.jpg'],
    ];
@endphp

<section class="heritage-hero relative isolate flex min-h-[calc(100svh-4.5rem)] items-end overflow-hidden bg-night text-white sm:min-h-[740px] lg:min-h-[min(900px,100svh)]" data-reveal-skip>
    <div class="absolute inset-0 z-0 overflow-hidden">
        <div data-hero-parallax class="absolute -inset-[4%] transition-transform duration-300 ease-out will-change-transform">
            @if(!$heroVideoUrl || $homepageBanner)
                <img src="{{ $heroImage }}" alt="" class="absolute inset-0 h-full w-full object-cover object-center motion-safe:animate-kenburns" fetchpriority="high">
            @endif
            @if($heroVideoUrl)
                <video
                    class="heritage-hero-video"
                    data-hero-background-video
                    autoplay
                    muted
                    loop
                    playsinline
                    preload="metadata"
                    @if($homepageBanner) poster="{{ $heroImage }}" @endif
                    aria-hidden="true"
                    tabindex="-1"
                >
                    <source src="{{ $heroVideoUrl }}" type="video/mp4">
                </video>
            @endif
        </div>
    </div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0 bg-gradient-to-r from-night/55 via-maroon-900/35 to-night/20 bg-[length:200%_100%] motion-safe:animate-gradient-shift"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0 bg-gradient-to-t from-maroon-900/15 via-transparent to-night/10"></div>
    <div aria-hidden="true" class="pointer-events-none absolute -right-20 top-[18%] z-0 h-64 w-64 rounded-full bg-gold/10 blur-3xl motion-safe:animate-glow-pulse sm:h-80 sm:w-80"></div>
    <div aria-hidden="true" class="pointer-events-none absolute right-[18%] top-[42%] z-0 h-48 w-48 rounded-full bg-gold/10 blur-3xl motion-safe:animate-glow-pulse"></div>
    <img src="{{ asset('images/motif-aceh.svg') }}" alt="" class="pointer-events-none absolute -right-20 top-28 z-0 hidden h-[34rem] w-[34rem] opacity-[.14] lg:block" data-parallax>
    <div aria-hidden="true" data-hero-particles class="pointer-events-none absolute inset-0 z-0 overflow-hidden"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0 overflow-hidden">
        <span class="absolute -inset-y-1/2 left-0 h-[200%] w-1/3 bg-gradient-to-r from-transparent via-gold/10 to-transparent blur-sm motion-safe:animate-shimmer"></span>
    </div>
    <div class="heritage-hero-content relative z-10 mx-auto grid w-full max-w-[1440px] grid-cols-1 items-end gap-12 px-5 pb-16 pt-44 sm:px-8 sm:pb-20 lg:grid-cols-[1fr_.55fr] lg:px-14 lg:pb-24">
        <div class="max-w-3xl">
            <p class="heritage-hero-eyebrow mb-5 inline-flex items-center gap-3 text-[10px] font-semibold uppercase tracking-[.28em] text-gold-300 motion-safe:animate-fade-up [animation-delay:100ms] sm:text-xs">
                <span class="h-px w-9 bg-gold-400"></span>{{ __('ui.heritage_experience') }}
            </p>
            <h1 data-animate-load class="heritage-hero-title max-w-3xl font-serif text-[clamp(3.2rem,8vw,7.4rem)] font-medium leading-[.94] tracking-[-.045em]">
                @if($homepageBanner)
                    <span class="block bg-gradient-to-r from-gold-200 via-gold to-gold-200 bg-clip-text text-transparent motion-safe:animate-fade-up">{{ $heroTitle }}</span>
                @else
                    <span class="block motion-safe:animate-fade-up [animation-delay:200ms]">{{ __('ui.hero_default_first') }}</span>
                    <span class="block motion-safe:animate-fade-up [animation-delay:350ms]">{{ __('ui.hero_default_second') }} <span class="bg-gradient-to-r from-gold-200 via-gold to-gold-200 bg-[length:200%_auto] bg-clip-text text-transparent motion-safe:animate-gold-shimmer">{{ __('ui.hero_default_third') }}</span></span>
                @endif
            </h1>
            <p class="heritage-hero-subtitle mt-7 max-w-xl text-sm leading-7 text-white motion-safe:animate-fade-up [animation-delay:500ms] sm:text-base sm:leading-8">
                {{ $heroSubtitle }}
            </p>
            <div class="heritage-hero-actions mt-8 flex flex-wrap items-center gap-3 motion-safe:animate-fade-up [animation-delay:650ms] sm:gap-5">
                <a href="{{ $heroLink }}" class="group inline-flex min-h-12 items-center justify-center gap-3 rounded-full bg-gold px-6 text-sm font-bold text-night transition duration-300 hover:-translate-y-0.5 hover:bg-gold-300 hover:shadow-lg hover:shadow-gold/30">
                    {{ $heroButtonText }}
                    <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 12h15m-6-6 6 6-6 6"/></svg>
                </a>
                @if($heroVideoUrl)
                    <a href="{{ $heroVideoUrl }}" target="_blank" rel="noopener" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-full border border-white/50 bg-night/30 px-5 text-sm font-semibold text-white backdrop-blur transition hover:bg-night/50 xl:hidden">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.5v13l10-6.5-10-6.5Z"/></svg>
                        {{ __('ui.watch_video') }}
                    </a>
                @endif
            </div>
        </div>
        <div class="hidden justify-self-end pb-2 motion-safe:animate-fade-up [animation-delay:850ms] lg:block">
            <p class="max-w-[13rem] border-l border-gold-300/70 pl-4 font-display text-lg italic leading-7 text-white">{{ __('ui.made_by_hand_told_by_heart') }}</p>
            <p class="mt-3 pl-4 text-[10px] font-semibold uppercase tracking-[.2em] text-gold-300">Aceh, Indonesia</p>
        </div>
    </div>
    <a href="#nilai" class="absolute bottom-7 right-6 hidden items-center gap-3 text-[10px] font-semibold uppercase tracking-[.18em] text-white transition hover:text-gold-200 sm:flex lg:right-12" aria-label="{{ __('ui.scroll_to_explore') }}">
        {{ __('ui.scroll_to_explore') }} <span class="grid h-8 w-8 place-items-center rounded-full border border-white/40">&darr;</span>
    </a>
</section>

<section id="nilai" class="scroll-mt-24 border-b border-border-subtle bg-cream" data-reveal-skip>
    <div class="mx-auto grid max-w-[1440px] grid-cols-2 divide-border-subtle px-5 sm:px-8 md:grid-cols-4 lg:px-14">
        @foreach([
            ['woven', __('ui.handmade'), __('ui.made_by_hand')],
            ['people', __('ui.local_artisans'), __('ui.support_local_aceh')],
            ['heritage', __('ui.aceh_heritage'), __('ui.keep_culture_alive')],
            ['craft', __('ui.authentic_craft'), __('ui.authentic_skill')],
        ] as $index => [$icon, $title, $description])
            <article data-animate-load class="flex items-center gap-3 border-b border-border-subtle py-5 even:pl-4 motion-safe:animate-fade-up sm:gap-4 sm:py-7 md:border-b-0 md:even:pl-0 {{ $index > 0 ? 'md:border-l md:pl-5 lg:pl-8' : '' }}" style="animation-delay: {{ $index * 100 }}ms">
                <span class="shrink-0 text-maroon" aria-hidden="true">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        @if($icon === 'woven')
                            <path d="M4 6h16M4 12h16M4 18h16M7 4v16m5-16v16m5-16v16"/>
                        @elseif($icon === 'people')
                            <circle cx="9" cy="8" r="3"/>
                            <path d="M3.5 20v-1a5.5 5.5 0 0 1 11 0v1z"/>
                            <circle cx="17" cy="9" r="2.5"/>
                            <path d="M16 14.5a4.5 4.5 0 0 1 4.5 4.5v1h-3"/>
                        @elseif($icon === 'heritage')
                            <path d="M12 3 19 6v5c0 4.5-2.8 7.7-7 10-4.2-2.3-7-5.5-7-10V6l7-3Z"/>
                            <path d="M8.5 12h7"/>
                        @else
                            <path d="m12 3 8.5 4.5L12 12 3.5 7.5 12 3Z"/>
                            <path d="M3.5 12 12 16.5l8.5-4.5M3.5 16.5 12 21l8.5-4.5M12 12v9"/>
                        @endif
                    </svg>
                </span>
                <div><h2 data-animate-load class="font-display text-sm font-semibold text-navy-900 sm:text-base">{{ $title }}</h2><p class="mt-1 text-[10px] leading-4 text-ink-faint sm:text-xs">{{ $description }}</p></div>
            </article>
        @endforeach
    </div>
</section>

<x-promo-kategori :products="$promoProducts" :campaign-keys="['songket']" />

<section id="kategori" class="scroll-mt-24 overflow-hidden bg-[#fbfaf7] py-16 sm:py-20 lg:py-28">
    <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-14">
        <div class="mb-9 flex flex-col gap-5 sm:mb-12 md:flex-row md:items-end md:justify-between">
            <div class="max-w-xl">
                <p class="eyebrow">{{ __('ui.choose_category') }}</p>
                <h2 class="section-title !mt-3 text-4xl sm:text-5xl">{{ __('ui.explore_categories') }}</h2>
                <p class="mt-4 max-w-lg text-sm leading-7 text-ink-muted">{{ __('ui.category_intro') }}</p>
            </div>
            <a href="{{ route('products.index') }}" data-page-transition class="group inline-flex w-fit items-center gap-3 border-b border-navy-800 pb-2 text-sm font-semibold text-navy-800 transition hover:border-accent-red hover:text-accent-red">
                {{ __('ui.browse_all_crafts') }} <span class="transition-transform group-hover:translate-x-1" aria-hidden="true">&rarr;</span>
            </a>
        </div>
        <div class="home-category-grid grid grid-cols-2 gap-4 sm:grid-cols-3 sm:gap-5 min-[1200px]:flex min-[1200px]:flex-nowrap min-[1200px]:gap-5" data-reveal-stagger>
            @foreach($homeCategories as $homeCategory)
                @if($categoryBySlug->has($homeCategory['slug']))
                    <x-category-card
                        :category="$categoryBySlug->get($homeCategory['slug'])"
                        :label="$homeCategory['label']"
                        :image="'images/categories/'.$homeCategory['image']"
                    />
                @endif
            @endforeach
        </div>
    </div>
</section>

<section id="featured-crafts" class="featured-crafts-section bg-surface-raised py-14 sm:py-20 lg:py-24">
    <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-14">
        <div class="featured-crafts-frame" data-reveal="up">
            <header class="mx-auto max-w-2xl text-center">
                <p class="eyebrow !text-navy-700">{{ __('ui.featured_collection') }}</p>
                <h2 class="mt-3 font-display text-4xl font-semibold tracking-tight text-navy-950 sm:text-5xl lg:text-6xl">{{ __('ui.featured_crafts') }}</h2>
                <p class="mx-auto mt-4 max-w-xl text-sm leading-7 text-ink-muted sm:text-base">{{ __('ui.featured_intro') }}</p>
            </header>

            @if($featured->isNotEmpty())
                <div class="featured-crafts-carousel mt-9 sm:mt-12" data-featured-carousel role="region" aria-roledescription="carousel" aria-label="{{ __('ui.featured_carousel') }}">
                    <div class="featured-crafts-carousel-viewport" data-carousel-viewport>
                        <div class="featured-crafts-carousel-track" data-carousel-track>
                            @foreach($featured as $product)
                                @php
                                    $productImage = $product->images->firstWhere('is_primary', true) ?? $product->images->first();
                                    $productImageUrl = \App\Support\ProductImageUrl::for($product, $productImage);
                                    $productBadge = ($product->reviews_count ?? 0) > 0
                                        ? __('ui.popular')
                                        : ($product->created_at && $product->created_at->gt(now()->subDays(30)) ? __('ui.new') : null);
                                @endphp
                                <article class="featured-craft-slide" data-carousel-slide data-reveal="up" aria-roledescription="slide" aria-label="{{ __('ui.craft_number', ['number' => $loop->iteration, 'total' => $featured->count()]) }}">
                                    <a href="{{ route('products.show', $product) }}" class="featured-craft-image-link" data-page-transition draggable="false" aria-label="{{ __('ui.view_product', ['product' => $product->name]) }}">
                                        <img src="{{ $productImageUrl }}" alt="{{ $product->name }}" class="featured-craft-image" loading="lazy" draggable="false">
                                    </a>
                                    @if($productBadge)
                                        <span class="featured-craft-badge">{{ $productBadge }}</span>
                                    @endif
                                    <div class="featured-craft-content">
                                        <p class="featured-craft-category">{{ $product->category->name }}</p>
                                        <a href="{{ route('products.show', $product) }}" class="featured-craft-name" data-page-transition draggable="false">{{ $product->name }}</a>
                                        <p class="featured-craft-description">{{ \Illuminate\Support\Str::limit($product->description, 92) }}</p>
                                        @if(($product->reviews_count ?? 0) > 0 && $product->reviews_avg_rating)
                                            <p class="featured-craft-rating" aria-label="{{ __('ui.rating_reviews', ['rating' => number_format($product->reviews_avg_rating, 1, ',', '.'), 'count' => $product->reviews_count]) }}">
                                                <svg class="inline h-3 w-3 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="m12 2.8 2.8 5.7 6.3.9-4.6 4.5 1.1 6.3-5.6-3-5.6 3 1.1-6.3-4.6-4.5 6.3-.9L12 2.8Z"/></svg>
                                                {{ number_format($product->reviews_avg_rating, 1, ',', '.') }}
                                                <span>({{ $product->reviews_count }})</span>
                                            </p>
                                        @else
                                            <p class="featured-craft-rating featured-craft-rating-empty">{{ __('ui.aceh_artisan_craft') }}</p>
                                        @endif
                                        <div class="featured-craft-card-footer">
                                            <p class="featured-craft-price">@money($product->price)</p>
                                            <form method="POST" action="{{ route('cart.store', $product) }}" class="featured-craft-cart-form">
                                                @csrf
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" class="featured-craft-cart-button" @disabled($product->stock < 1) aria-label="{{ $product->stock > 0 ? __('ui.add_to_cart_product', ['product' => $product->name]) : __('ui.product_sold_out', ['product' => $product->name]) }}">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3h2l2.2 12.2a2 2 0 0 0 2 1.7h8.4a2 2 0 0 0 1.9-1.5L21 8H6"/><circle cx="10" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>
                                                    <span>{{ $product->stock > 0 ? __('ui.add_to_cart') : __('ui.sold_out') }}</span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                    <button type="button" class="featured-crafts-arrow featured-crafts-arrow-prev" data-carousel-prev aria-label="{{ __('ui.previous_craft') }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                    </button>
                    <button type="button" class="featured-crafts-arrow featured-crafts-arrow-next" data-carousel-next aria-label="{{ __('ui.next_craft') }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                    </button>
                    <div class="featured-crafts-carousel-footer">
                        <p class="featured-crafts-position" data-carousel-position aria-live="polite"></p>
                        <div class="featured-crafts-dots" aria-label="{{ __('ui.choose_featured_craft') }}">
                            @foreach($featured as $product)
                                <button type="button" class="featured-crafts-dot" data-carousel-dot="{{ $loop->index }}" aria-label="{{ __('ui.show_craft', ['product' => $product->name]) }}" aria-pressed="false"></button>
                            @endforeach
                        </div>
                        <a href="{{ route('products.index') }}" class="featured-crafts-all-link" data-page-transition>{{ __('ui.all_collections_link') }} <span aria-hidden="true">&rarr;</span></a>
                    </div>
                </div>
            @else
                <div class="mt-10 rounded-3xl border border-white/80 bg-surface-raised/65 p-8 text-center text-sm text-ink-muted">{{ __('ui.featured_empty') }}</div>
            @endif
        </div>
    </div>
</section>

@if($sellers->isNotEmpty())
    <section class="artisan-showcase" data-artisan-carousel aria-label="{{ __('ui.meet_artisans') }}">
        <img src="{{ asset('images/motif-aceh.svg') }}" alt="" class="artisan-showcase-ornament" aria-hidden="true">
        <div class="artisan-showcase-inner">
            <header class="artisan-showcase-header" data-reveal="up">
                <div>
                    <p class="artisan-showcase-eyebrow">{{ __('ui.local_artisans') }} <span></span></p>
                    <h2>{{ __('ui.meet_artisans') }}</h2>
                    <p class="artisan-showcase-description">{{ __('ui.artisan_showcase_intro') }}</p>
                </div>
                <a href="{{ route('sellers.index') }}" class="artisan-showcase-all-link">{{ __('ui.all_artisans') }} <span aria-hidden="true">&rarr;</span></a>
            </header>

            <div class="artisan-carousel">
                <button type="button" class="artisan-carousel-arrow artisan-carousel-prev" data-artisan-prev aria-label="{{ __('ui.previous_artisan') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                </button>
                <div class="artisan-carousel-viewport" data-artisan-viewport>
                    <div class="artisan-carousel-track" data-artisan-track>
                        @foreach($sellers as $seller)
                            @php
                                $profileText = \Illuminate\Support\Str::lower($seller->shop_name.' '.$seller->description);
                                if (\Illuminate\Support\Str::contains($profileText, ['songket', 'tenun'])) {
                                    $craftCategory = 'Tenun & Songket';
                                    $craftImage = 'images/categories/tenun-songket.jpg';
                                } elseif (\Illuminate\Support\Str::contains($profileText, ['anyaman', 'pandan', 'rotan'])) {
                                    $craftCategory = 'Kerajinan Anyaman';
                                    $craftImage = 'images/anyaman-pengrajin.jpg';
                                } elseif (\Illuminate\Support\Str::contains($profileText, ['bordir', 'sulam', 'kerawang'])) {
                                    $craftCategory = 'Sulaman';
                                    $craftImage = 'images/categories/bordir.svg';
                                } elseif (\Illuminate\Support\Str::contains($profileText, ['ukir', 'pahat'])) {
                                    $craftCategory = 'Ukiran Kayu';
                                    $craftImage = 'images/categories/ukiran-kayu.jpg';
                                } else {
                                    $craftCategory = 'Karya Aceh';
                                    $craftImage = 'images/kriya-aceh-hero.jpg';
                                }
                            @endphp
                            <article class="artisan-profile-card" data-artisan-card data-reveal="up">
                                <a href="{{ route('sellers.show', $seller) }}" class="artisan-profile-image-link" aria-label="Lihat profil {{ $seller->shop_name }}">
                                    <img src="{{ asset($craftImage) }}" alt="Karya {{ $craftCategory }} dari {{ $seller->shop_name }}" class="artisan-profile-image" loading="lazy">
                                </a>
                                <div class="artisan-profile-copy">
                                    <span class="artisan-craft-badge">{{ $craftCategory }}</span>
                                    <h3>{{ $seller->shop_name }}</h3>
                                    <p class="artisan-profile-story">{{ \Illuminate\Support\Str::limit($seller->story, 104) }}</p>
                                    <a href="{{ route('sellers.show', $seller) }}" class="artisan-profile-link">Lihat Profil <span aria-hidden="true">&rarr;</span></a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
                <button type="button" class="artisan-carousel-arrow artisan-carousel-next" data-artisan-next aria-label="{{ __('ui.next_artisan') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                </button>
            </div>

            <div class="artisan-carousel-dots" role="group" aria-label="{{ __('ui.choose_artisan') }}">
                @foreach($sellers as $seller)
                    <button type="button" data-artisan-dot="{{ $loop->index }}" aria-label="{{ __('ui.show_artisan', ['artisan' => $seller->shop_name]) }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" class="{{ $loop->first ? 'is-active' : '' }}"></button>
                @endforeach
            </div>
        </div>
        <div class="artisan-showcase-wave" aria-hidden="true"></div>
    </section>
@endif

@if($stories->isNotEmpty())
    <section class="bg-surface-raised px-4 py-14 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <header class="flex flex-wrap items-end justify-between gap-4">
                <div><p class="eyebrow">{{ __('ui.story_behind_craft') }}</p><h2 class="section-title mt-2">{{ __('ui.artisan_stories_heading') }}</h2></div>
                <a class="text-sm font-semibold text-brand" href="{{ route('stories.index') }}">{{ __('ui.all_stories') }} <span aria-hidden="true">&rarr;</span></a>
            </header>
            <div class="mt-7 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($stories as $story)<x-story-card :story="$story" />@endforeach
            </div>
        </div>
    </section>
@endif

<section class="bg-navy-800 py-14 text-white sm:py-16">
    <div class="mx-auto flex max-w-[1440px] flex-col gap-6 px-5 sm:px-8 md:flex-row md:items-center md:justify-between lg:px-14">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[.22em] text-gold-300">{{ __('ui.for_local_artisans') }}</p>
            <h2 class="mt-2 font-display text-3xl sm:text-4xl">{{ __('ui.your_craft_deserves_recognition') }}</h2>
            <p class="mt-3 max-w-xl text-sm leading-6 text-navy-100">{{ __('ui.artisan_join_intro') }}</p>
        </div>
        <a href="{{ route('register') }}" class="inline-flex min-h-12 shrink-0 items-center justify-center gap-3 rounded-full bg-gold-400 px-6 text-sm font-bold text-navy-950 transition hover:-translate-y-0.5 hover:bg-gold-300">{{ __('ui.join_as_seller') }} <span aria-hidden="true">&rarr;</span></a>
    </div>
</section>
@endsection
