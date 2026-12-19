@extends('layouts.app')
@section('title', $story->title.' ” Cerita Kriya Aceh')
@section('description', $story->excerpt)
@section('og_type', 'article')
@section('canonical_url', route('stories.show', $story))
@if($story->cover_image)@section('og_image', asset('storage/'.$story->cover_image))@endif
@section('content')
<article class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8">
    <a href="{{ route('stories.index') }}" class="text-sm font-semibold text-brand">{{ __('ui.all_stories_link') }}</a>
    <header class="mt-6">
        @if($story->seller)
            <p class="eyebrow">
                <a href="{{ route('sellers.show', $story->seller) }}">{{ $story->seller->shop_name }}</a>
            </p>
        @else
            <p class="eyebrow">{{ __('ui.story_behind_craft') }}</p>
        @endif
        <h1 class="mt-2 font-display text-3xl font-semibold text-ink-strong sm:text-5xl">{{ $story->title }}</h1>
        <p class="mt-4 text-lg leading-8 text-ink-muted">{{ $story->excerpt }}</p>
        <p class="mt-4 text-xs text-ink-faint">{{ $story->published_at->locale(app()->getLocale())->translatedFormat('d F Y') }}</p>
    </header>
    @if($story->cover_image)
        <img class="mt-8 max-h-[34rem] w-full rounded-3xl object-cover" src="{{ asset('storage/'.$story->cover_image) }}" alt="{{ $story->title }}">
    @endif
    <div class="mt-8 whitespace-pre-line text-base leading-8 text-ink-secondary">{{ $story->body }}</div>
    @if($story->seller)
        <aside class="mt-10 rounded-2xl border border-border-subtle bg-cream-100 p-5">
            <p class="text-sm text-ink-muted">{{ __('ui.get_to_know_artisan') }}</p>
            <a class="mt-2 inline-flex items-center gap-2 font-semibold text-brand-strong" href="{{ route('sellers.show', $story->seller) }}">{{ $story->seller->shop_name }} <x-verified-artisan-badge /></a>
        </aside>
    @endif
</article>
@endsection
