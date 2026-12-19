@extends('layouts.app')
@section('title', $catalogCategory ? $catalogCategory->name.' — '.__('ui.catalog_category_title') : __('ui.catalog_title'))
@section('description', $catalogCategory ? __('ui.catalog_category_description', ['category' => $catalogCategory->name]) : __('ui.catalog_description'))
@section('content')
@php
    $selectedCategory = $catalogCategory ? $catalogCategory->slug : request('category');
@endphp
<div class="catalog-page">
    <section class="catalog-hero" style="--catalog-hero-image: url('{{ asset('images/kriya-aceh-hero.jpg') }}')">
        <img src="{{ asset('images/motif-aceh.svg') }}" alt="" class="catalog-hero-ornament" aria-hidden="true">
        <div class="catalog-hero-inner">
            <p class="catalog-eyebrow"><span aria-hidden="true">✧</span> {{ __('ui.catalog_eyebrow') }} <i></i></p>
            <h1>{{ __('ui.catalog_hero_title') }} <span>{{ __('ui.catalog_hero_highlight') }}</span></h1>
            <p class="catalog-hero-description">{{ __('ui.catalog_hero_description') }}</p>
        </div>
        <form method="GET" action="{{ route('products.index') }}" class="catalog-search-panel" role="search">
            @if(request()->filled('seller'))
                <input type="hidden" name="seller" value="{{ request('seller') }}">
            @endif
            <div class="catalog-search-autocomplete">
                <label class="catalog-search-field" for="catalog-search">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.5 4.5"/></svg>
                    <input id="catalog-search" type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('ui.search_products_placeholder') }}" aria-label="{{ __('ui.search_products_label') }}" autocomplete="off" data-product-suggest-input data-suggest-url="{{ route('products.suggest') }}" aria-autocomplete="list" aria-controls="product-search-suggestions" aria-expanded="false">
                </label>
                <div id="product-search-suggestions" class="catalog-search-suggestions" role="listbox" hidden data-product-suggestions></div>
                <span class="sr-only" aria-live="polite" data-product-suggest-status></span>
            </div>
            <label class="catalog-category-field">
                <span class="sr-only">{{ __('ui.select_category') }}</span>
                <select name="category" aria-label="{{ __('ui.product_category') }}">
                    <option value="">{{ __('ui.all_categories') }}</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->slug }}" @selected($selectedCategory === $category->slug)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m5 7.5 5 5 5-5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </label>
            <button type="submit" class="catalog-submit-filter">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true"><path d="M4 7h10M18 7h2M4 17h2m4 0h10"/><circle cx="16" cy="7" r="2"/><circle cx="8" cy="17" r="2"/></svg>
                {{ __('ui.apply_filter') }}
            </button>
        </form>
    </section>

    <section class="catalog-results" aria-label="{{ __('ui.catalog_results') }}">
        <img src="{{ asset('images/motif-aceh.svg') }}" alt="" class="catalog-results-ornament" aria-hidden="true">
        <div class="catalog-results-inner">
            <div class="catalog-toolbar">
                <div class="catalog-result-count">
                    <span class="catalog-count-mark" aria-hidden="true">✦</span>
                    <p>{{ __('ui.showing_crafts', ['first' => $products->firstItem() ?? 0, 'last' => $products->lastItem() ?? 0, 'total' => $products->total()]) }}</p>
                    @if(isset($sellerFilter) && $sellerFilter)
                        <span class="catalog-filter-context">{{ __('ui.shop_label') }} <strong>{{ $sellerFilter->shop_name }}</strong></span>
                    @endif
                </div>
                <div class="catalog-view-switch" role="group" aria-label="{{ __('ui.product_view') }}">
                    <button type="button" class="is-active" data-catalog-view="grid" aria-label="{{ __('ui.grid_view') }}" aria-pressed="true">
                        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><rect x="3" y="3" width="5.5" height="5.5" rx="1"/><rect x="11.5" y="3" width="5.5" height="5.5" rx="1"/><rect x="3" y="11.5" width="5.5" height="5.5" rx="1"/><rect x="11.5" y="11.5" width="5.5" height="5.5" rx="1"/></svg>
                    </button>
                    <button type="button" data-catalog-view="list" aria-label="{{ __('ui.list_view') }}" aria-pressed="false">
                        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M7.5 5h9M7.5 10h9m-9 5h9"/><circle cx="4" cy="5" r=".7"/><circle cx="4" cy="10" r=".7"/><circle cx="4" cy="15" r=".7"/></svg>
                    </button>
                </div>
            </div>

            <details class="catalog-advanced-filters catalog-results-filters">
                <summary>{{ __('ui.advanced_filters') }} <span aria-hidden="true">⌄</span></summary>
                <form method="GET" action="{{ route('products.index') }}" class="catalog-advanced-filter-form">
                    @if($selectedCategory)<input type="hidden" name="category" value="{{ $selectedCategory }}">@endif
                    @if(request()->filled('seller'))<input type="hidden" name="seller" value="{{ request('seller') }}">@endif
                    @if(request()->filled('q'))<input type="hidden" name="q" value="{{ request('q') }}">@endif
                    <div class="catalog-advanced-filter-grid">
                        <label class="catalog-filter-field">{{ __('ui.material') }}
                            <select name="material">
                                <option value="">{{ __('ui.all_materials') }}</option>
                                @foreach($filterOptions['materials'] as $material)
                                    <option value="{{ $material }}" @selected(request('material') === $material)>{{ $material }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="catalog-filter-field">{{ __('ui.artisan_location') }}
                            <select name="city">
                                <option value="">{{ __('ui.all_locations') }}</option>
                                @foreach($filterOptions['cities'] as $city)
                                    <option value="{{ $city }}" @selected(request('city') === $city)>{{ $city }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="catalog-filter-field">{{ __('ui.minimum_price_rp') }}
                            <input type="number" name="min_price" min="0" max="1000000000" value="{{ request('min_price') }}" inputmode="numeric">
                        </label>
                        <label class="catalog-filter-field">{{ __('ui.maximum_price_rp') }}
                            <input type="number" name="max_price" min="0" max="1000000000" value="{{ request('max_price') }}" inputmode="numeric">
                        </label>
                        <label class="catalog-filter-field">{{ __('ui.minimum_rating') }}
                            <select name="min_rating">
                                <option value="">{{ __('ui.all_ratings') }}</option>
                                @foreach([3, 3.5, 4, 4.5, 5] as $rating)
                                    <option value="{{ $rating }}" @selected((string) request('min_rating') === (string) $rating)>{{ __('ui.stars_and_up', ['rating' => number_format($rating, 1, ',', '.')]) }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="catalog-filter-field">{{ __('ui.maximum_rating') }}
                            <select name="max_rating">
                                <option value="">{{ __('ui.unlimited') }}</option>
                                @foreach([3, 3.5, 4, 4.5, 5] as $rating)
                                    <option value="{{ $rating }}" @selected((string) request('max_rating') === (string) $rating)>{{ __('ui.stars', ['rating' => number_format($rating, 1, ',', '.')]) }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="catalog-filter-field">{{ __('ui.sort_by') }}
                            <select name="sort">
                                <option value="latest" @selected(request('sort', 'latest') === 'latest')>{{ __('ui.latest') }}</option>
                                <option value="price_asc" @selected(request('sort') === 'price_asc')>{{ __('ui.lowest_price') }}</option>
                                <option value="price_desc" @selected(request('sort') === 'price_desc')>{{ __('ui.highest_price') }}</option>
                                <option value="rating_desc" @selected(request('sort') === 'rating_desc')>{{ __('ui.highest_rating') }}</option>
                            </select>
                        </label>
                    </div>
                    <button class="catalog-advanced-submit" type="submit">{{ __('ui.apply_advanced_filters') }}</button>
                </form>
            </details>

            @if($products->isEmpty())
                <div class="catalog-empty-state">
                    <span aria-hidden="true">✧</span>
                    <h2>{{ __('ui.no_matching_products') }}</h2>
                    <p>{{ __('ui.try_other_search_filters') }}</p>
                    <a href="{{ route('products.index') }}">{{ __('ui.view_all_crafts') }} <span aria-hidden="true">→</span></a>
                </div>
            @endif

            <div class="catalog-products-grid" data-catalog-products data-reveal-stagger>
                @php
                    $promoPricing = app(\App\Services\PromotionPricingService::class);
                @endphp
                @foreach($products as $product)
                    @php
                        $image = $product->images->firstWhere('is_primary', true) ?? $product->images->first();
                        $imageUrl = \App\Support\ProductImageUrl::for($product, $image);
                        $campaign = $promoPricing->campaignFor($product);
                        $campaignRecord = $campaign ? $promoPricing->campaignRecord($campaign['key']) : null;
                        $price = $promoPricing->breakdown($product, 1, $campaign, $campaignRecord);
                        $displayPrice = $price['promo_units'] > 0 ? $price['promo_price'] : $price['base_price'];
                        $discount = $displayPrice < $product->price && $product->price > 0
                            ? (int) round((($product->price - $displayPrice) / $product->price) * 100)
                            : null;
                    @endphp
                    <article class="catalog-product-card" data-reveal="zoom">
                        <div class="catalog-product-photo">
                            <a href="{{ route('products.show', $product) }}" class="catalog-product-image-link" aria-label="{{ __('ui.view_product', ['product' => $product->name]) }}">
                                <img src="{{ $imageUrl }}" alt="{{ $product->name }}" loading="lazy">
                            </a>
                            @if($discount)
                                <span class="catalog-discount-badge">-{{ $discount }}%</span>
                            @elseif($product->is_demo)
                                <span class="catalog-discount-badge catalog-example-badge">{{ __('ui.selected_craft') }}</span>
                            @endif
                            @auth
                                @if(in_array(auth()->user()->role, ['buyer', 'seller'], true))
                                    <form method="POST" action="{{ route($product->is_wishlisted ? 'wishlists.destroy' : 'wishlists.store', $product) }}" @if($product->is_wishlisted) data-confirm="{{ __('ui.confirm_remove_favorite') }}" @endif>
                                        @csrf
                                        @if($product->is_wishlisted) @method('DELETE') @endif
                                        <button type="submit" class="catalog-favorite-button {{ $product->is_wishlisted ? 'is-favorite' : '' }}" aria-label="{{ $product->is_wishlisted ? __('ui.remove_from_favorites', ['product' => $product->name]) : __('ui.add_to_favorites', ['product' => $product->name]) }}" aria-pressed="{{ $product->is_wishlisted ? 'true' : 'false' }}">
                                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M20.8 8.7c0 4.1-8.8 10-8.8 10s-8.8-5.9-8.8-10a4.7 4.7 0 0 1 8.8-2.3 4.7 4.7 0 0 1 8.8 2.3Z"/></svg>
                                        </button>
                                    </form>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="catalog-favorite-button" aria-label="{{ __('ui.login_to_save_favorite', ['product' => $product->name]) }}">
                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M20.8 8.7c0 4.1-8.8 10-8.8 10s-8.8-5.9-8.8-10a4.7 4.7 0 0 1 8.8-2.3 4.7 4.7 0 0 1 8.8 2.3Z"/></svg>
                                </a>
                            @endauth
                        </div>
                        <div class="catalog-product-content">
                            <p class="catalog-product-category">{{ $product->category->name }}</p>
                            <a href="{{ route('products.show', $product) }}" class="catalog-product-title">{{ $product->name }}</a>
                            <p class="catalog-product-origin">
                                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M16 8.3c0 4.3-6 9-6 9s-6-4.7-6-9a6 6 0 1 1 12 0Z"/><circle cx="10" cy="8" r="2"/></svg>
                                {{ $product->seller->city ?? __('ui.artisan_city_default') }}
                            </p>
                            <p class="catalog-product-shop">{{ $product->seller->shop_name ?? __('ui.aceh_artisan') }}</p>
                            <div class="catalog-price-row">
                                <strong>@money($displayPrice)</strong>
                                @if($discount)
                                    <del>@money($product->price)</del>
                                @endif
                            </div>
                            <div class="catalog-product-actions">
                                @if($product->variants_count > 0)
                                    <a href="{{ route('products.show', $product) }}" class="catalog-cart-button">
                                        {{ __('ui.choose_variant') }}
                                    </a>
                                @else
                                    <form method="POST" action="{{ route('cart.store', $product) }}">
                                        @csrf
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="catalog-cart-button" @disabled($product->stock < 1)>
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3h2l2.2 12.2a2 2 0 0 0 2 1.7h8.4a2 2 0 0 0 1.9-1.5L21 8H6"/><circle cx="10" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>
                                            {{ $product->stock > 0 ? __('ui.add_to_cart_full') : __('ui.stock_sold_out') }}
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('products.show', $product) }}" class="catalog-detail-button" aria-label="{{ __('ui.view_product_details', ['product' => $product->name]) }}">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach

            </div>

            @if($products->hasPages())
                @php
                    $pageStart = max(1, $products->currentPage() - 1);
                    $pageEnd = min($products->lastPage(), $pageStart + 2);
                    $pageStart = max(1, $pageEnd - 2);
                @endphp
                <nav class="catalog-pagination" aria-label="{{ __('ui.catalog_pagination') }}">
                    @if($products->onFirstPage())
                        <span class="catalog-page-arrow is-disabled" aria-hidden="true">←</span>
                    @else
                        <a href="{{ $products->previousPageUrl() }}" class="catalog-page-arrow" aria-label="{{ __('ui.previous_page') }}">←</a>
                    @endif
                    <div class="catalog-page-dots">
                        @for($page = $pageStart; $page <= $pageEnd; $page++)
                            <a href="{{ $products->url($page) }}" @class(['catalog-page-dot', 'is-active' => $page === $products->currentPage()]) aria-label="{{ __('ui.page_number', ['page' => $page]) }}" @if($page === $products->currentPage()) aria-current="page" @endif></a>
                        @endfor
                    </div>
                    @if($products->hasMorePages())
                        <a href="{{ $products->nextPageUrl() }}" class="catalog-page-arrow" aria-label="{{ __('ui.next_page') }}">→</a>
                    @else
                        <span class="catalog-page-arrow is-disabled" aria-hidden="true">→</span>
                    @endif
                </nav>
            @endif
        </div>
    </section>
</div>
@endsection
