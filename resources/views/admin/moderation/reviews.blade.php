@extends('layouts.admin')
@section('page-title', 'Moderasi ulasan')
@section('admin-content')
<div class="space-y-4">
    @forelse($reviews as $review)
        <article class="rounded-2xl border border-border-subtle bg-surface-raised p-4 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div><h2 class="font-semibold text-ink">{{ $review->product->name }}</h2><p class="mt-1 text-xs text-ink-faint">{{ $review->product->seller->shop_name }} · {{ $review->user->name }} · {{ $review->created_at->format('d M Y') }}</p></div>
                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $review->is_visible ? 'bg-emerald-50 text-emerald-800' : 'bg-surface-soft text-ink-secondary' }}">{{ $review->is_visible ? 'Tampil' : 'Disembunyikan' }} · {{ $review->rating }}/5</span>
            </div>
            <p class="mt-3 whitespace-pre-line text-sm leading-6 text-ink-secondary">{{ $review->comment ?: 'Tanpa komentar.' }}</p>
            @if($review->moderation_note)<p class="mt-2 text-sm text-amber-800">Catatan moderasi: {{ $review->moderation_note }}</p>@endif
            <form method="POST" action="{{ route('admin.reviews.moderation', $review) }}" class="mt-4 flex flex-wrap items-end gap-3">@csrf @method('PATCH')
                @if($review->is_visible)
                    <div class="min-w-[220px] flex-1"><label class="form-label" for="review-note-{{ $review->id }}">Alasan menyembunyikan ulasan</label><input id="review-note-{{ $review->id }}" class="field w-full" name="moderation_note" required maxlength="1000"></div><button class="btn-outline px-4 py-2" name="is_visible" value="0">Sembunyikan</button>
                @else
                    <input type="hidden" name="is_visible" value="1"><button class="btn-primary px-4 py-2">Tampilkan kembali</button>
                @endif
            </form>
        </article>
    @empty
        <p class="card text-sm text-ink-faint">Belum ada ulasan.</p>
    @endforelse
</div>
<div class="mt-5">{{ $reviews->links() }}</div>
@endsection
