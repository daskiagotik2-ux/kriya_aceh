@props(['story'])
@php
    $cover = $story->cover_image
        ? asset('storage/'.$story->cover_image)
        : asset('images/kriya-aceh-hero.jpg');
@endphp
<article class="overflow-hidden rounded-2xl border border-border-subtle bg-surface-raised shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
    <a href="{{ route('stories.show', $story) }}" class="block overflow-hidden bg-surface-soft">
        <img src="{{ $cover }}" alt="" class="aspect-[16/10] w-full object-cover transition duration-500 hover:scale-105" loading="lazy">
    </a>
    <div class="p-5">
        @if($story->seller)
            <p class="text-xs font-semibold uppercase tracking-wide text-gold-700">{{ $story->seller->shop_name }}</p>
        @else
            <p class="text-xs font-semibold uppercase tracking-wide text-gold-700">{{ __('ui.story_kriya_aceh') }}</p>
        @endif
        <h2 class="mt-2 font-display text-xl font-semibold text-ink-strong">
            <a href="{{ route('stories.show', $story) }}" class="hover:text-brand-strong">{{ $story->title }}</a>
        </h2>
        <p class="mt-2 text-sm leading-6 text-ink-muted">{{ $story->excerpt }}</p>
        <a href="{{ route('stories.show', $story) }}" class="mt-4 inline-flex text-sm font-semibold text-brand">{{ __('ui.read_story') }} <span class="ml-2" aria-hidden="true">&rarr;</span></a>
    </div>
</article>
