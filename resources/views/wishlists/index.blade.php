@extends('layouts.inside')
@section('title', __('ui.wishlist_page_title'))
@section('content')
<section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-12">
    <p class="eyebrow">{{ __('ui.your_selected_crafts') }}</p>
    <h1 class="section-title">{{ __('ui.my_favorites_title') }}</h1>
    @if($wishlists->isEmpty())
        <div class="mt-6 rounded-2xl border border-dashed border-border-strong bg-surface-raised p-8 text-center">
            <h2 class="font-semibold text-ink">{{ __('ui.no_favorite_crafts') }}</h2>
            <p class="mt-2 text-sm text-ink-muted">{{ __('ui.save_favorite_help') }}</p>
            <a href="{{ route('products.index') }}" class="btn-primary mt-4 inline-flex px-5 py-3">{{ __('ui.browse_catalog') }}</a>
        </div>
    @else
        <div class="mt-6 grid grid-cols-2 gap-3 sm:gap-5 md:grid-cols-3 lg:grid-cols-4">
            @foreach($wishlists as $wishlist)
                <div class="flex min-w-0 flex-col">
                    <x-product-card :product="$wishlist->product" />
                    <form method="POST" action="{{ route('wishlists.destroy', $wishlist->product) }}" class="mt-2" data-confirm="{{ __('ui.confirm_remove_favorite') }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full rounded-xl border border-border-strong px-3 py-2 text-xs font-semibold text-ink-secondary transition hover:border-maroon-700 hover:text-brand">{{ __('ui.remove_from_favorites_button') }}</button>
                    </form>
                </div>
            @endforeach
        </div>
        <div class="mt-6">{{ $wishlists->links() }}</div>
    @endif
</section>
@endsection
