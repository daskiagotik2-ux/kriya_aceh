@extends('layouts.app')
@section('title', __('ui.cart_page_title'))
@section('description', __('ui.cart_page_description'))
@section('content')
<div class="cart-page">
    <div class="cart-background-motifs" aria-hidden="true">
        <img class="cart-background-motif-lower" src="{{ asset('images/motif-aceh.svg') }}" alt="">
        <img class="cart-background-motif-upper" src="{{ asset('images/motif-aceh.svg') }}" alt="">
    </div>
    <section class="cart-hero">
        <div class="cart-hero-motif" aria-hidden="true">
            <img src="{{ asset('images/motif-aceh.svg') }}" alt="">
        </div>
        <div class="mx-auto max-w-[1440px] px-5 pb-9 pt-7 sm:px-8 sm:pb-12 lg:px-14">
            <nav class="cart-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">{{ __('ui.home') }}</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">{{ __('ui.cart') }}</span>
            </nav>
            <div class="relative z-10 mt-5 max-w-2xl">
                <p class="eyebrow">{{ __('ui.save_selected_crafts') }}</p>
                <h1 class="cart-title">{{ __('ui.cart_title') }}</h1>
                <p class="mt-2 max-w-xl text-sm leading-6 text-ink-muted sm:text-base">{{ __('ui.cart_intro') }}</p>
            </div>
            <svg class="cart-house-art" viewBox="0 0 520 230" fill="none" aria-hidden="true">
                <g stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m52 112 202-96 211 96-45 18-166-75-158 75-44-18Z" stroke-width="4"/>
                    <path d="m90 112 164-76 169 76M112 125v71m45-89v91m193-91v91m45-72v68M95 196h315M110 139h281M110 160h281M128 181h246" stroke-width="2.5"/>
                    <path d="m157 92 97-45 101 45m-174 4v30m18-38v38m24-47v47m26-54v54m27-46v46m27-36v36m24-26v26M178 137v18m18-18v18m18-18v18m18-18v18m62-18v18m18-18v18m18-18v18m18-18v18" stroke-width="1.5"/>
                    <path d="M205 196v-27a49 49 0 0 1 98 0v27m-49-75v75M38 207h441" stroke-width="2"/>
                    <path d="M70 207c26-20 48-20 72 0m284 0c22-18 42-18 64 0" stroke-width="2"/>
                </g>
            </svg>
        </div>
    </section>

    <div class="mx-auto max-w-[1440px] px-5 py-7 sm:px-8 sm:py-10 lg:px-14 lg:py-12">
        @if($cart->items->isEmpty())
            <section class="cart-empty-card">
                <span class="cart-empty-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 4h2l2.2 12.2a2 2 0 0 0 2 1.7h8.4a2 2 0 0 0 1.9-1.5L21 8H6"/><circle cx="10" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>
                </span>
                <h2 class="mt-5 font-display text-2xl font-semibold text-ink">{{ __('ui.empty_cart_title') }}</h2>
                <p class="mt-2 max-w-md text-sm leading-6 text-ink-muted">{{ __('ui.empty_cart_description') }}</p>
                <a href="{{ route('products.index') }}" class="cart-primary-button mt-6">{{ __('ui.browse_collection') }} <span aria-hidden="true">&rarr;</span></a>
            </section>
        @else
            <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_360px] lg:gap-8">
                <section aria-label="{{ __('ui.products_in_cart') }}">
                    <div class="cart-list-toolbar">
                        <label class="inline-flex cursor-pointer items-center gap-3 text-sm font-semibold text-ink-strong">
                            <input type="checkbox" data-cart-select-all class="cart-checkbox">
                            <span>{{ __('ui.select_all_to_remove') }}</span>
                            <span class="text-xs font-normal text-ink-faint" data-cart-selected-count></span>
                        </label>
                        <div class="flex flex-wrap items-center gap-2">
                            <form id="cart-delete-selected" method="POST" action="{{ route('cart.items.destroy') }}" data-confirm="{{ __('ui.confirm_remove_selected_cart_items') }}">
                                @csrf
                                @method('DELETE')
                            </form>
                            <button type="submit" form="cart-delete-selected" class="cart-text-button" data-cart-delete-selected>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M4 7h16M10 11v6m4-6v6M6 7l1 14h10l1-14M9 7V4h6v3"/></svg>
                                {{ __('ui.remove_selected') }}
                            </button>
                            <form method="POST" action="{{ route('cart.clear') }}" data-cart-clear-form data-confirm="{{ __('ui.confirm_clear_cart') }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="cart-text-button cart-delete-all">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M4 7h16M10 11v6m4-6v6M6 7l1 14h10l1-14M9 7V4h6v3"/></svg>
                                    {{ __('ui.remove_all') }}
                                </button>
                            </form>
                        </div>
                    </div>
                    <p class="cart-selection-help">{{ __('ui.cart_selection_help') }}</p>

                    <div class="space-y-3">
                        @foreach($cart->items as $item)
                            @php
                                $photo = $item->product->images->firstWhere('is_primary', true) ?? $item->product->images->first();
                                $imageUrl = \App\Support\ProductImageUrl::for($item->product, $photo);
                            @endphp
                            <article class="cart-product-card">
                                <label class="cart-product-select" aria-label="{{ __('ui.select_product_to_remove', ['product' => $item->product->name]) }}">
                                    <input type="checkbox" name="item_ids[]" value="{{ $item->id }}" form="cart-delete-selected" data-cart-item-checkbox class="cart-checkbox">
                                </label>
                                <a href="{{ route('products.show', $item->product) }}" class="cart-product-image">
                                    <img src="{{ $imageUrl }}" alt="{{ $item->product->name }}" loading="lazy">
                                </a>
                                <div class="cart-product-main">
                                    <a class="cart-product-name" href="{{ route('products.show', $item->product) }}">{{ $item->product->name }}</a>
                                    <p class="cart-product-shop">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M3 10h18v11H3zM5 10l2-6h10l2 6M8 14v3m4-3v3m4-3v3"/></svg>
                                        {{ $item->product->seller->shop_name }}
                                    </p>
                                    @if($item->productVariant)
                                        <p class="mt-1 text-xs text-ink-muted">{{ __('ui.variant_label') }} {{ $item->productVariant->label }}</p>
                                    @endif
                                    @if($item->promo_breakdown['promo_units'] > 0)
                                        @if($item->promo_breakdown['savings'] > 0)<p class="mt-2 text-xs text-ink-faint line-through">@money($item->promo_breakdown['list_price']) {{ __('ui.unit') }}</p>@endif
                                        <p class="cart-product-price">@money($item->promo_breakdown['promo_price']) <span>{{ __('ui.promo_unit') }}</span></p>
                                        @if($item->promo_breakdown['regular_units'] > 0)
                                            <p class="mt-1 text-xs text-ink-faint">{{ __('ui.other_units_price', ['quantity' => $item->promo_breakdown['regular_units'], 'price' => \App\Support\Money::format($item->promo_breakdown['base_price'])]) }}</p>
                                        @endif
                                    @elseif($item->promo_breakdown['savings'] > 0)
                                        <p class="mt-2 text-xs text-ink-faint line-through">@money($item->promo_breakdown['list_price']) {{ __('ui.unit') }}</p>
                                        <p class="cart-product-price">@money($item->promo_breakdown['base_price']) <span>{{ __('ui.after_shop_discount') }}</span></p>
                                    @else
                                        <p class="cart-product-price">@money($item->promo_breakdown['base_price'])</p>
                                    @endif
                                    @if($item->promo_breakdown['savings'] > 0)<p class="mt-1 text-xs font-semibold text-emerald-700">{{ __('ui.you_save', ['amount' => \App\Support\Money::format($item->promo_breakdown['savings'])]) }}</p>@endif
                                </div>
                                <div class="cart-product-actions">
                                    <form method="POST" action="{{ route('cart.update', $item) }}" class="cart-quantity-form" data-cart-quantity-form>
                                        @csrf
                                        @method('PATCH')
                                        <div class="cart-quantity-control" aria-label="{{ __('ui.quantity_control') }}">
                                            <button type="button" data-quantity-step="-1" aria-label="{{ __('ui.decrease_quantity') }}">-</button>
                                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}" required aria-label="{{ __('ui.quantity_for_product', ['product' => $item->product->name]) }}">
                                            <button type="button" data-quantity-step="1" aria-label="{{ __('ui.increase_quantity') }}">+</button>
                                        </div>
                                        <button type="submit" class="cart-update-button">{{ __('ui.update') }}</button>
                                    </form>
                                    <form method="POST" action="{{ route('cart.destroy', $item) }}" data-cart-remove-form data-confirm="{{ __('ui.confirm_remove_cart_item') }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="cart-remove-button">{{ __('ui.delete') }}</button>
                                    </form>
                                </div>
                                <p class="cart-product-subtotal">
                                    <span>{{ __('ui.item_subtotal') }}</span>
                                    <strong>@money($item->promo_breakdown['total'])</strong>
                                </p>
                            </article>
                        @endforeach
                    </div>

                    <a href="{{ route('products.index') }}" class="cart-continue-link">
                        <span aria-hidden="true">←</span> {{ __('ui.continue_shopping') }}
                    </a>
                </section>

                <aside class="cart-summary-card" aria-labelledby="cart-summary-title">
                    <h2 id="cart-summary-title" class="cart-summary-header">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M5 8h14v13H5zM8 8V6a4 4 0 0 1 8 0v2m-5 5v3"/></svg>
                        {{ __('ui.shopping_summary') }}
                    </h2>
                    <div class="p-5 sm:p-6">
                        <div class="cart-summary-line">
                            <span>{{ __('ui.subtotal_after_promotion') }}</span>
                            <strong>@money($cartSubtotal)</strong>
                        </div>
                        @if($promoSavings > 0)
                            <div class="cart-summary-line cart-savings mt-3">
                                <span>{{ __('ui.promotion_savings') }}</span>
                                <strong>@money($promoSavings)</strong>
                            </div>
                        @endif
                        <div class="cart-shipping-info">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M3 7h11v11H3zM14 11h4l3 3v4h-7z"/><circle cx="7.5" cy="19" r="1.5"/><circle cx="17.5" cy="19" r="1.5"/></svg>
                            <div>
                                <p class="font-semibold text-ink-strong">{{ __('ui.shipping_cost') }}</p>
                                @if(auth()->user()?->address)
                                    <p class="mt-1 text-xs leading-5 text-ink-faint">{{ \Illuminate\Support\Str::limit(auth()->user()->address, 70) }}</p>
                                @else
                                    <p class="mt-1 text-xs leading-5 text-ink-faint">{{ __('ui.shipping_by_shop_and_promotion') }}</p>
                                @endif
                            </div>
                            <a href="{{ route('checkout.index') }}" aria-label="{{ __('ui.enter_shipping_address_checkout') }}">&rsaquo;</a>
                        </div>
                        <div class="cart-summary-total">
                            <span>{{ __('ui.provisional_total') }} <small>{{ __('ui.excluding_shipping') }}</small></span>
                            <strong>@money($cartSubtotal)</strong>
                        </div>
                        <p class="cart-summary-explainer">{{ __('ui.cart_summary_explanation') }}</p>
                        <div class="cart-next-step">
                            <strong>{{ __('ui.next_at_checkout') }}</strong>
                            <p>{{ __('ui.checkout_next_steps') }}</p>
                        </div>
                        <a href="{{ route('checkout.index') }}" class="cart-checkout-button">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M5 9h14v12H5zM8 9V6a4 4 0 0 1 8 0v3"/></svg>
                            {{ __('ui.continue_to_checkout') }} <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </aside>
            </div>
        @endif
    </div>
</div>
@endsection
