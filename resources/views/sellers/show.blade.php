@extends('layouts.app')
@section('title', $seller->shop_name.' — Pengrajin Kriya Aceh')
@section('description', \Illuminate\Support\Str::limit($seller->description, 155))
@section('content')
<section class="seller-page">
    <img src="{{ asset('images/motif-aceh.svg') }}" alt="" class="seller-page-ornament seller-page-ornament-top" aria-hidden="true">
    <img src="{{ asset('images/motif-aceh.svg') }}" alt="" class="seller-page-ornament seller-page-ornament-bottom" aria-hidden="true">
    <div class="seller-page-inner">
        <aside class="seller-story-panel" data-reveal="left">
            <p class="seller-page-eyebrow">{{ __('ui.local_artisans') }} <span>—</span> {{ $seller->city }}</p>
            <h1>{{ $seller->shop_name }}</h1>
            <x-verified-artisan-badge class="mt-3" />
            <p class="seller-page-description">{{ $seller->description }}</p>
            @if($seller->is_demo)
                <span class="seller-demo-note">{{ __('ui.seller_profile_demo') }}</span>
            @endif

            <div class="seller-story-note">
                <span class="seller-story-flower" aria-hidden="true">❋</span>
                <p class="seller-story-text">{{ $seller->story ?: __('ui.artisan_story_fallback') }}</p>
            </div>
            <p class="seller-owner-name">{{ $seller->user->name }}</p>
            <a href="{{ route('products.index', ['seller' => $seller->slug]) }}" class="seller-all-products-link">{{ __('ui.all_seller_products') }} <span aria-hidden="true">→</span></a>
        </aside>

        <section class="seller-products-panel" id="seller-products" data-seller-carousel aria-label="{{ __('ui.products_of_shop', ['shop' => $seller->shop_name]) }}">
            <header class="seller-products-header" data-reveal="up">
                <div>
                    <p class="seller-products-eyebrow"><span></span>{{ __('ui.shop_featured_work') }}</p>
                    <h2>{{ __('ui.products_of_shop', ['shop' => $seller->shop_name]) }}</h2>
                </div>
                @if($seller->whatsapp)
                    <a target="_blank" rel="noopener noreferrer" class="seller-contact-link" href="{{ \App\Support\WhatsApp::link($seller->whatsapp, "Halo {$seller->shop_name}, saya ingin bertanya tentang karya Anda.") }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.4 8.4 0 0 1-12.4 7.4L3 20l1.2-5.3A8.4 8.4 0 1 1 21 11.5Z"/><path d="M8.5 8.5c.4 2.2 2.8 4.6 5 5"/></svg>
                        {{ __('ui.contact_artisan') }}
                    </a>
                @endif
            </header>

            @if($products->isNotEmpty())
                <div class="seller-product-carousel">
                    <div class="seller-product-viewport" data-seller-product-viewport>
                        <div class="seller-product-track" data-seller-product-track>
                            @foreach($products as $product)
                                @php
                                    $image = $product->images->firstWhere('is_primary', true) ?? $product->images->first();
                                    $imageUrl = \App\Support\ProductImageUrl::for($product, $image);
                                @endphp
                                <article class="seller-product-card" data-seller-product-card data-reveal="up">
                                    <a href="{{ route('products.show', $product) }}" class="seller-product-image-link" aria-label="{{ __('ui.view_product', ['product' => $product->name]) }}">
                                        <img src="{{ $imageUrl }}" alt="{{ $product->name }}" class="seller-product-image" loading="lazy">
                                        @if($product->is_demo)
                                            <span class="seller-product-demo-badge">{{ __('ui.product_sample') }}</span>
                                        @endif
                                    </a>
                                    <div class="seller-product-copy">
                                        <div class="seller-product-meta">
                                            <span>{{ $product->category->name }}</span>
                                            <span>{{ $seller->city }}</span>
                                        </div>
                                        <p class="seller-product-shop">{{ $seller->shop_name }}</p>
                                        <h3><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></h3>
                                        <div class="seller-product-price-row">
                                            <strong>@money($product->price)</strong>
                                            <span class="{{ $product->stock > 0 ? 'is-available' : 'is-sold-out' }}">{{ $product->stock > 0 ? __('ui.product_available') : __('ui.product_sold_out_short') }}</span>
                                        </div>
                                        <a href="{{ route('products.show', $product) }}" class="seller-product-detail-link">{{ __('ui.product_detail_link') }} <span aria-hidden="true">→</span></a>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                    @if($products->count() > 1)
                        <div class="seller-carousel-controls">
                            <button type="button" class="seller-carousel-arrow" data-seller-prev aria-label="{{ __('ui.previous_product') }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                            </button>
                            <div class="seller-carousel-dots" role="group" aria-label="{{ __('ui.choose_product_group') }}">
                                @foreach($products as $product)
                                    <button type="button" data-seller-dot="{{ $loop->index }}" class="{{ $loop->first ? 'is-active' : '' }}" aria-label="{{ __('ui.product_group_number', ['number' => $loop->iteration]) }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}"></button>
                                @endforeach
                            </div>
                            <button type="button" class="seller-carousel-arrow" data-seller-next aria-label="{{ __('ui.next_product') }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                            </button>
                        </div>
                    @endif
                </div>
            @else
                <div class="seller-products-empty">{{ __('ui.seller_products_empty') }}</div>
            @endif

            <x-pagination :paginator="$products" />
        </section>
    </div>
    <div class="seller-page-wave" aria-hidden="true"></div>
</section>
@endsection
