@extends('layouts.app')
@section('title', __('ui.artisan_stories_page_title'))
@section('description', __('ui.artisan_stories_description'))
@section('content')
<section class="bg-cream-100 px-4 py-14 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl">
        <p class="eyebrow">{{ __('ui.story_behind_craft') }}</p>
        <h1 class="section-title mt-2">{{ __('ui.stories_from_aceh') }}</h1>
        <p class="mt-3 max-w-2xl text-sm leading-7 text-ink-muted">{{ __('ui.stories_intro') }}</p>
        @if($stories->isNotEmpty())
            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($stories as $story)<x-story-card :story="$story" />@endforeach
            </div>
            <div class="mt-8">{{ $stories->links() }}</div>
        @else
            <div class="mt-10 overflow-hidden rounded-[1.75rem] border border-maroon-100 bg-surface-raised shadow-sm">
                <div class="grid md:grid-cols-[minmax(15rem,0.8fr)_minmax(0,1.2fr)]">
                    <div class="relative flex min-h-64 items-center justify-center overflow-hidden bg-gradient-to-br from-maroon-950 via-maroon-900 to-maroon-800 px-8 py-10 text-cream-100">
                        <div aria-hidden="true" class="absolute -left-12 -top-14 h-48 w-48 rounded-full border border-gold-400/20"></div>
                        <div aria-hidden="true" class="absolute -bottom-20 -right-10 h-64 w-64 rounded-full border border-gold-400/20"></div>
                        <div class="relative text-center">
                            <span class="mx-auto flex h-24 w-24 items-center justify-center rounded-full border border-gold-400/40 bg-surface-raised/5 text-gold-300">
                                <svg aria-hidden="true" class="h-12 w-12" viewBox="0 0 48 48" fill="none">
                                    <path d="M24 14c-5.8-4-12-3-15-2v23c4-.9 9.5-.7 15 3m0-24c5.8-4 12-3 15-2v23c-4-.9-9.5-.7-15 3m0-24v24m-9-18c2-.2 4.2.1 6 1m-6 5c2-.2 4.2.1 6 1m12-7c-2-.2-4.2.1-6 1m6 5c-2-.2-4.2.1-6 1" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <p class="mt-4 font-display text-lg font-semibold">{{ __('ui.artisan_stories') }}</p>
                            <p class="mt-1 text-xs uppercase tracking-[0.2em] text-gold-200">Kriya Aceh</p>
                        </div>
                    </div>
                    <div class="flex flex-col justify-center p-7 sm:p-10 lg:p-12">
                        <p class="eyebrow">{{ __('ui.artisan_stories') }}</p>
                        <h2 class="mt-3 font-display text-2xl font-semibold leading-tight text-ink-strong sm:text-3xl">{{ __('ui.stories_empty_title') }}</h2>
                        <p class="mt-4 max-w-xl text-sm leading-7 text-ink-muted">{{ __('ui.stories_empty') }}</p>
                        <div class="mt-7 flex flex-wrap gap-3">
                            <a class="btn-primary inline-flex items-center gap-2 px-5 py-3" href="{{ route('sellers.index') }}">
                                {{ __('ui.explore_aceh_artisans') }} <span aria-hidden="true">&rarr;</span>
                            </a>
                            <a class="btn-outline inline-flex items-center gap-2 px-5 py-3" href="{{ route('products.index') }}">
                                {{ __('ui.browse_catalog') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
