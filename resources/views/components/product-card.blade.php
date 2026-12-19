@props(['product'])
@php
    $image = $product->images->firstWhere('is_primary', true) ?? $product->images->first();
    $imageUrl = \App\Support\ProductImageUrl::for($product, $image);
@endphp
<article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-border-subtle bg-surface-raised transition duration-300 hover:-translate-y-1 hover:border-gold-500 hover:shadow-xl hover:shadow-navy-900/10" data-reveal="zoom">
    <a href="{{ route('products.show', $product) }}" class="relative block overflow-hidden bg-surface-soft">
        <img src="{{ $imageUrl }}" alt="{{ $product->name }}" class="aspect-[4/3] w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
        @if($product->is_demo)<span class="absolute left-3 top-3 rounded-full bg-surface-raised/95 px-2.5 py-1 text-[10px] font-bold text-navy-800 shadow-sm">{{ __('ui.product_sample') }}</span>@endif
    </a>
    <div class="flex flex-1 flex-col p-3.5 sm:p-4">
        <div class="flex items-center justify-between gap-2 text-[11px] font-medium text-ink-faint sm:text-xs">
            <span class="truncate">{{ $product->category->name }}</span>
            <span class="shrink-0">{{ $product->seller->city ?? __('ui.artisan_city_default') }}</span>
        </div>
        <a href="{{ route('products.show', $product) }}" class="mt-2 line-clamp-2 min-h-10 font-semibold leading-5 text-navy-900 transition hover:text-accent-red">{{ $product->name }}</a>
        <p class="mt-1 truncate text-xs text-ink-faint">{{ $product->seller->shop_name ?? __('ui.aceh_artisan') }}</p>

        <div class="mt-auto pt-3">
            @if(($product->reviews_count ?? 0) > 0 && $product->reviews_avg_rating)
                <p class="mb-1.5 flex items-center gap-1 text-xs text-ink-muted" aria-label="{{ __('ui.rating_reviews', ['rating' => number_format($product->reviews_avg_rating, 1, ',', '.'), 'count' => $product->reviews_count]) }}">
                    <span class="text-gold-700" aria-hidden="true">&#9733;</span>
                    <span class="font-semibold">{{ number_format($product->reviews_avg_rating, 1, ',', '.') }}</span>
                    <span>({{ __('ui.reviews_count', ['count' => $product->reviews_count]) }})</span>
                </p>
            @endif
            <div class="flex items-end justify-between gap-2">
                <p class="text-base font-bold text-navy-800 sm:text-lg">@money($product->discountedPrice())</p>
                <span class="text-[11px] font-medium {{ $product->stock > 0 ? 'text-emerald-700' : 'text-accent-red' }}">{{ $product->stock > 0 ? __('ui.product_available') : __('ui.product_sold_out_short') }}</span>
            </div>
            @if($product->currentDiscountPercent())<p class="mt-1 text-xs text-ink-faint"><del>@money($product->price)</del> · {{ __('ui.shop_discount') }} {{ $product->currentDiscountPercent() }}%</p>@endif
            <a href="{{ route('products.show', $product) }}" class="mt-3 inline-flex w-full items-center justify-center rounded-xl border border-navy-200 px-3 py-2 text-xs font-bold text-navy-800 transition hover:border-navy-800 hover:bg-navy-800 hover:text-white">{{ __('ui.product_detail_link') }}</a>
        </div>
    </div>
</article>
