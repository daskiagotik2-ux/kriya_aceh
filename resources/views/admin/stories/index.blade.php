@extends('layouts.admin')
@section('page-title', 'Blog & cerita pengrajin')
@section('admin-content')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <p class="max-w-2xl text-sm text-ink-muted">Terbitkan kisah di balik karya dan proses para pengrajin Aceh.</p>
    <a class="btn-primary px-4 py-2" href="{{ route('admin.stories.create') }}">Tulis cerita</a>
</div>
<div class="overflow-hidden rounded-2xl border border-border-subtle bg-surface-raised">
    <div class="divide-y divide-border-subtle">
        @forelse($stories as $story)
            <article class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="font-semibold text-ink-strong">{{ $story->title }}</h2>
                    <p class="mt-1 text-sm text-ink-faint">{{ $story->seller?->shop_name ?? 'Cerita umum' }} · {{ $story->is_published ? 'Terbit' : 'Belum terbit' }}</p>
                </div>
                <div class="flex items-center gap-4 text-sm">
                    @if($story->is_published)<a class="font-semibold text-ink-secondary" href="{{ route('stories.show', $story) }}">Lihat</a>@endif
                    <a class="font-semibold text-brand" href="{{ route('admin.stories.edit', $story) }}">Ubah</a>
                    <form method="POST" action="{{ route('admin.stories.destroy', $story) }}" data-confirm="{{ __('ui.confirm_remove_story') }}">@csrf @method('DELETE')<button class="font-semibold text-red-700" type="submit">Hapus</button></form>
                </div>
            </article>
        @empty
            <p class="p-5 text-sm text-ink-faint">Belum ada cerita.</p>
        @endforelse
    </div>
</div>
<div class="mt-5">{{ $stories->links() }}</div>
@endsection
