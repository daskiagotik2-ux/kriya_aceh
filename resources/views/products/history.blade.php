@extends('layouts.inside')
@section('title', __('ui.view_history_page_title'))
@section('content')
<section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-12">
    <p class="eyebrow">{{ __('ui.rediscover_crafts') }}</p>
    <h1 class="section-title">{{ __('ui.recently_viewed_products') }}</h1>
    @if($productViews->isEmpty())
        <div class="mt-6 rounded-2xl border border-dashed border-border-strong bg-surface-raised p-8 text-center">
            <h2 class="font-semibold text-ink">{{ __('ui.empty_view_history') }}</h2>
            <p class="mt-2 text-sm text-ink-muted">{{ __('ui.view_history_help') }}</p>
            <a href="{{ route('products.index') }}" class="btn-primary mt-4 inline-flex px-5 py-3">{{ __('ui.browse_catalog') }}</a>
        </div>
    @else
        <div class="mt-6 grid grid-cols-2 gap-3 sm:gap-5 md:grid-cols-3 lg:grid-cols-4">
            @foreach($productViews as $productView)
                <div class="min-w-0">
                    <x-product-card :product="$productView->product" />
                    <p class="mt-2 text-xs text-ink-faint">{{ __('ui.viewed_at', ['time' => $productView->viewed_at->locale(app()->getLocale())->diffForHumans()]) }}</p>
                </div>
            @endforeach
        </div>
        <div class="mt-6">{{ $productViews->links() }}</div>
    @endif
</section>
@endsection
