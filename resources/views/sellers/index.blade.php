@extends('layouts.app')
@section('title', __('ui.seller_directory_title'))
@section('description', __('ui.seller_directory_description'))
@section('content')
<div class="seller-directory-page">
    <section class="seller-directory-hero">
        <img src="{{ asset('images/motif-aceh.svg') }}" alt="" class="seller-directory-ornament" aria-hidden="true">
        <div class="seller-directory-hero-inner" data-reveal="up">
            <p class="seller-directory-breadcrumb"><a href="{{ route('home') }}">{{ __('ui.home') }}</a><span aria-hidden="true">/</span>{{ __('ui.seller_directory_breadcrumb') }}</p>
            <p class="seller-directory-eyebrow"><span aria-hidden="true">✦</span> {{ __('ui.stories_from_rencong_land') }}</p>
            <h1>{{ __('ui.explore_aceh_artisans') }} <span>Aceh</span></h1>
            <p class="seller-directory-intro">{{ __('ui.seller_directory_description') }}</p>
            <span class="seller-directory-total">{{ __('ui.registered_artisans', ['count' => $sellers->total()]) }}</span>
        </div>
    </section>

    <section class="seller-directory-content" aria-label="{{ __('ui.artisan_directory') }}">
        <div class="seller-directory-content-inner">
            <form method="GET" action="{{ route('sellers.index') }}" class="seller-directory-filters" role="search">
                <label class="seller-directory-search" for="seller-search">
                    <span class="sr-only">{{ __('ui.search_artisan_shop') }}</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.5 4.5"/></svg>
                    <input id="seller-search" type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('ui.search_artisan_shop_placeholder') }}" autocomplete="off">
                </label>

                <label class="seller-directory-select">
                    <span class="sr-only">{{ __('ui.filter_region') }}</span>
                    <select name="city" aria-label="{{ __('ui.filter_region') }}">
                        <option value="">{{ __('ui.all_regions') }}</option>
                        @foreach($regions as $region)
                            <option value="{{ $region }}" @selected(request('city') === $region)>{{ $region }}</option>
                        @endforeach
                    </select>
                    <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m5 7.5 5 5 5-5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </label>

                <label class="seller-directory-select">
                    <span class="sr-only">{{ __('ui.filter_craft_category') }}</span>
                    <select name="category" aria-label="{{ __('ui.filter_craft_category') }}">
                        <option value="">{{ __('ui.all_categories') }}</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m5 7.5 5 5 5-5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </label>

                <div class="seller-directory-filter-actions">
                    <button type="submit" class="seller-directory-submit">{{ __('ui.search_artisans') }}</button>
                    <a href="{{ route('sellers.index') }}" class="seller-directory-reset">{{ __('ui.reset') }}</a>
                </div>
            </form>

            <div class="seller-directory-results-heading">
                <div>
                    <p class="seller-directory-results-eyebrow">{{ __('ui.discover_crafts_and_stories') }}</p>
                    <h2>{{ __('ui.local_artisans_heading') }}</h2>
                </div>
                <p class="seller-directory-result-count">{{ __('ui.showing_artisans', ['first' => $sellers->firstItem() ?? 0, 'last' => $sellers->lastItem() ?? 0, 'total' => $sellers->total()]) }}</p>
            </div>

            @if($sellers->isNotEmpty())
                <div class="seller-directory-grid">
                    @foreach($sellers as $seller)
                        @php
                            $shopCategories = $categoriesBySeller->get($seller->id, collect());
                            $firstCategory = $shopCategories->first();
                            $categoryImages = [
                                'aksesoris' => 'images/categories/aksesoris.jpg',
                                'anyaman' => 'images/categories/anyaman.jpg',
                                'bordir' => 'images/categories/bordir.svg',
                                'gerabah' => 'images/categories/gerabah.jpg',
                                'rencong-logam' => 'images/categories/rencong-logam.svg',
                                'souvenir' => 'images/categories/souvenir.svg',
                                'tenun-songket' => 'images/categories/tenun-songket.jpg',
                                'ukiran-kayu' => 'images/categories/ukiran-kayu.jpg',
                            ];
                            $directoryImage = $seller->logo
                                ? (\Illuminate\Support\Str::startsWith($seller->logo, ['http://', 'https://']) ? $seller->logo : asset('storage/'.$seller->logo))
                                : asset($categoryImages[$firstCategory->slug ?? ''] ?? 'images/kriya-aceh-hero.jpg');
                        @endphp
                        <article class="seller-directory-card" data-reveal="up">
                            <a href="{{ route('sellers.show', $seller) }}" class="seller-directory-image-link" aria-label="{{ __('ui.visit_shop_named', ['shop' => $seller->shop_name]) }}">
                                <img src="{{ $directoryImage }}" alt="{{ __('ui.aceh_crafts') }} {{ $firstCategory->name ?? __('ui.aceh_artisan_category') }} — {{ $seller->shop_name }}" class="seller-directory-image" loading="lazy">
                                <span class="seller-directory-location">
                                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 8.3c0 4.2-6 9-6 9s-6-4.8-6-9a6 6 0 1 1 12 0Z"/><circle cx="10" cy="8" r="2"/></svg>
                                    {{ $seller->city }}
                                </span>
                            </a>
                            <div class="seller-directory-card-content">
                                <p class="seller-directory-owner">{{ $seller->user->name }}</p>
                                <h3><a href="{{ route('sellers.show', $seller) }}">{{ $seller->shop_name }}</a></h3>
                                <x-verified-artisan-badge class="mt-2" />
                                <p class="seller-directory-description">{{ \Illuminate\Support\Str::limit($seller->description ?: __('ui.find_crafts_by_local_artisans'), 115) }}</p>
                                <div class="seller-directory-card-meta">
                                    <div class="seller-directory-categories" aria-label="{{ __('ui.craft_categories') }}">
                                        @forelse($shopCategories->take(2) as $shopCategory)
                                            <span>{{ $shopCategory->name }}</span>
                                        @empty
                                            <span>{{ __('ui.aceh_crafts') }}</span>
                                        @endforelse
                                        @if($shopCategories->count() > 2)
                                            <span>+{{ $shopCategories->count() - 2 }}</span>
                                        @endif
                                    </div>
                                    <span class="seller-directory-product-count">{{ __('ui.product_count', ['count' => $seller->active_products_count]) }}</span>
                                </div>
                                <a href="{{ route('sellers.show', $seller) }}" class="seller-directory-visit-link">{{ __('ui.visit_shop_link') }} <span aria-hidden="true">→</span></a>
                            </div>
                        </article>
                    @endforeach
                </div>
                <x-pagination :paginator="$sellers" />
            @else
                <div class="seller-directory-empty">
                    <span aria-hidden="true">✧</span>
                    <h3>{{ __('ui.artisan_not_found') }}</h3>
                    <p>{{ __('ui.change_artisan_search_filter') }}</p>
                    <a href="{{ route('sellers.index') }}">{{ __('ui.show_all_artisans') }}</a>
                </div>
            @endif
        </div>
    </section>
</div>
@endsection
