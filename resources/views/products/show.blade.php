@extends('layouts.app')
@section('title', $product->name.' ” Kriya Aceh')
@section('description', \Illuminate\Support\Str::limit($product->description, 155))
@section('og_type', 'product')
@section('canonical_url', route('products.show', $product))
@section('og_image', \App\Support\ProductImageUrl::for(
    $product,
    $product->images->firstWhere('is_primary', true) ?? $product->images->first(),
    false
))
@section('structured-data')
    <script type="application/ld+json">@json($productSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)</script>
@endsection
@section('content')
<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="grid gap-10 lg:grid-cols-2">
        <div class="space-y-3" data-reveal="left">
            @forelse($product->images as $image)
                @php($src = \App\Support\ProductImageUrl::for($product, $image, false))
                <img src="{{ $src }}" alt="{{ $product->name }}" class="max-h-[560px] w-full rounded-3xl bg-surface-soft object-cover" loading="{{ $loop->first ? 'eager' : 'lazy' }}" @if($loop->first) fetchpriority="high" @endif data-reveal="zoom">
            @empty<img src="{{ \App\Support\ProductImageUrl::for($product) }}" alt="{{ $product->name }}" class="w-full rounded-3xl" data-reveal="zoom">
            @endforelse
        </div>
        <div data-reveal="right">
            <div class="flex flex-wrap gap-2"><span class="rounded-full bg-gold-100 px-3 py-1 text-xs font-semibold text-gold-800">{{ $product->category->name }}</span>@if($product->is_demo)<span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-800">{{ __('ui.sample_data_notice') }}</span>@endif</div>
            <h1 class="mt-4 font-display text-3xl font-semibold text-ink-strong sm:text-4xl">{{ $product->name }}</h1>
            <p class="mt-3"><x-rating-stars :rating="$averageRating ?? 0" /> <span class="ml-1 text-xs text-ink-faint">({{ __('ui.review_count', ['count' => $product->reviews->count()]) }})</span></p>
            <div class="mt-6">
                <p class="text-3xl font-bold text-brand-strong">@money($priceBreakdown['base_price'])</p>
                @if($priceBreakdown['discount_percent'] > 0)<p class="mt-1 text-sm text-ink-faint"><del>@money($priceBreakdown['list_price'])</del> · {{ __('ui.shop_discount') }} {{ $priceBreakdown['discount_percent'] }}%</p>@endif
            </div>
            <p class="mt-3 leading-7 text-ink-muted">{{ $product->description }}</p>
            <dl class="mt-6 grid grid-cols-2 gap-4 border-y border-border-subtle py-5 text-sm"><div><dt class="text-ink-faint">{{ __('ui.material_label') }}</dt><dd class="mt-1 font-medium">{{ $product->material ?: __('ui.handmade_item') }}</dd></div><div><dt class="text-ink-faint">{{ __('ui.dimensions') }}</dt><dd class="mt-1 font-medium">{{ $product->dimension ?: '”' }}</dd></div><div><dt class="text-ink-faint">{{ __('ui.weight') }}</dt><dd class="mt-1 font-medium">{{ __('ui.grams', ['weight' => number_format($product->weight)]) }}</dd></div><div><dt class="text-ink-faint">{{ __('ui.stock') }}</dt><dd class="mt-1 font-medium">{{ __('ui.available_stock', ['count' => $product->stock]) }}</dd></div></dl>
            <a href="{{ route('sellers.show', $product->seller) }}" class="mt-6 flex items-center gap-3 rounded-2xl border border-border-subtle p-4 hover:border-gold-400" aria-label="{{ __('ui.visit_shop_named', ['shop' => $product->seller->shop_name]) }}"><span class="grid h-11 w-11 place-items-center rounded-full bg-maroon-50 font-display text-lg text-brand">{{ mb_substr($product->seller->shop_name, 0, 1) }}</span><span><span class="block text-xs text-ink-faint">{{ __('ui.created_by') }}</span><strong>{{ $product->seller->shop_name }}</strong><span class="block text-xs text-ink-faint">{{ $product->seller->city }}</span></span><x-verified-artisan-badge class="ml-auto" /><span class="text-sm text-brand">{{ __('ui.visit_shop') }} &rarr;</span></a>
            <div class="mt-6 flex flex-wrap gap-3">
                @if($product->variants->isNotEmpty())
                    <fieldset class="mb-1 w-full">
                        <legend class="mb-2 text-sm font-semibold text-ink-strong">{{ __('ui.choose_product_variant') }}</legend>
                        <div class="flex flex-wrap gap-2">
                            @foreach($product->variants as $variant)
                                <label class="cursor-pointer rounded-xl border border-border-strong px-3 py-2 text-sm has-[:checked]:border-maroon-800 has-[:checked]:bg-maroon-50 has-[:checked]:text-brand-strong">
                                    <input class="sr-only" type="radio" name="product_variant_id" value="{{ $variant->id }}" form="add-product-to-cart" required>
                                    {{ $variant->label }}
                                </label>
                            @endforeach
                        </div>
                        @error('product_variant_id')<p class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror
                    </fieldset>
                @endif
                @auth
                    @if(in_array(auth()->user()->role, ['buyer', 'seller'], true))
                        @if($product->stock > 0)<form id="add-product-to-cart" method="POST" action="{{ route('cart.store', $product) }}" class="flex flex-wrap items-center gap-2">@csrf<input class="field w-20" type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" aria-label="{{ __('ui.quantity') }}"><button class="btn-outline px-5 py-3" type="submit" name="intent" value="cart">{{ __('ui.add_to_cart_full') }}</button><button class="btn-primary px-6 py-3" type="submit" name="intent" value="checkout">{{ __('ui.buy_now') }}</button></form>@endif
                        @if($wishlist)
                            <form method="POST" action="{{ route('wishlists.destroy', $product) }}" data-confirm="{{ __('ui.confirm_remove_favorite') }}">@csrf @method('DELETE')<button class="btn-outline px-5 py-3" type="submit">{{ __('ui.remove_from_favorites_button') }}</button></form>
                        @else
                            <form method="POST" action="{{ route('wishlists.store', $product) }}">@csrf<button class="btn-outline px-5 py-3" type="submit">{{ __('ui.save_to_favorites') }}</button></form>
                        @endif
                    @endif
                @else<form id="add-product-to-cart" method="POST" action="{{ route('cart.store', $product) }}" class="flex flex-wrap items-center gap-2">@csrf<input class="field w-20" type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" aria-label="{{ __('ui.quantity') }}"><button class="btn-outline px-5 py-3" type="submit" name="intent" value="cart" @disabled($product->stock < 1)>{{ __('ui.add_to_cart_full') }}</button><button class="btn-primary px-6 py-3" type="submit" name="intent" value="checkout" @disabled($product->stock < 1)>{{ __('ui.buy_now') }}</button></form>@endauth
                <button type="button" class="btn-outline px-5 py-3" data-share-product data-share-title="{{ $product->name }}" data-share-url="{{ route('products.show', $product) }}">{{ __('ui.share_product') }}</button>
                <span class="text-sm text-ink-muted" aria-live="polite" data-share-status></span>
                @if($product->seller->whatsapp)
                    @php($sellerMessage = __('ui.seller_whatsapp_message', ['shop' => $product->seller->shop_name, 'product' => $product->name, 'url' => route('products.show', $product)]))
                    <a target="_blank" rel="noopener noreferrer" href="{{ \App\Support\WhatsApp::link($product->seller->whatsapp, $sellerMessage) }}" class="btn-outline px-6 py-3">{{ __('ui.chat_with_seller') }}</a>
                @endif
            </div>
            @if($product->reviews->isNotEmpty())<div class="mt-10"><h2 class="font-display text-xl font-semibold">{{ __('ui.buyer_reviews') }}</h2><div class="mt-4 space-y-4">@foreach($product->reviews as $review)<article class="border-b border-border-subtle pb-4"><div class="flex justify-between"><strong class="text-sm">{{ $review->user->name }}</strong><x-rating-stars :rating="$review->rating" /></div><p class="mt-2 whitespace-pre-line text-sm text-ink-muted">{{ $review->comment }}</p>@if($review->seller_reply)<div class="mt-3 rounded-xl bg-cream-100 p-3"><p class="text-xs font-bold uppercase text-brand">{{ __('ui.shop_reply') }}</p><p class="mt-1 whitespace-pre-line text-sm text-ink-secondary">{{ $review->seller_reply }}</p></div>@endif</article>@endforeach</div></div>@endif
        </div>
    </div>
    @if($related->isNotEmpty())<section class="mt-16"><h2 class="section-title mb-6">{{ __('ui.similar_crafts') }}</h2><div class="grid grid-cols-2 gap-4 md:grid-cols-4" data-reveal-stagger>@foreach($related as $relatedProduct)<x-product-card :product="$relatedProduct" />@endforeach</div></section>@endif
</div>
@endsection
