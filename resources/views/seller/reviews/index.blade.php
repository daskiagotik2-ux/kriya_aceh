@extends('layouts.seller')
@section('page-title', 'Ulasan pembeli')
@section('seller-content')
<div class="space-y-4">
    @forelse($reviews as $review)
        <article class="rounded-2xl border border-border-subtle bg-surface-raised p-4 shadow-sm sm:p-5">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <a href="{{ route('products.show', $review->product) }}" class="font-semibold text-brand-strong hover:underline">{{ $review->product->name }}</a>
                    <p class="mt-1 text-xs text-ink-faint">Oleh {{ $review->user->name }} · {{ $review->created_at->format('d M Y') }}</p>
                </div>
                <span class="rounded-full bg-amber-50 px-3 py-1 text-sm font-bold text-amber-800" aria-label="Rating {{ $review->rating }} dari 5">&#9733; {{ $review->rating }}/5</span>
            </div>
            <p class="mt-3 whitespace-pre-line text-sm leading-6 text-ink-secondary">{{ $review->comment ?: 'Pembeli tidak menambahkan komentar.' }}</p>
            @if($review->seller_reply)
                <div class="mt-4 rounded-xl bg-cream-100 p-3">
                    <p class="text-xs font-bold uppercase tracking-wide text-brand">Balasan toko</p>
                    <p class="mt-1 whitespace-pre-line text-sm text-ink-secondary">{{ $review->seller_reply }}</p>
                    <p class="mt-2 text-xs text-ink-faint">{{ $review->seller_replied_at?->format('d M Y, H:i') }}</p>
                </div>
            @endif
            <form method="POST" action="{{ route('seller.reviews.reply', $review) }}" class="mt-4">
                @csrf
                @method('PUT')
                <label class="block text-sm font-medium text-ink-secondary" for="seller_reply_{{ $review->id }}">{{ $review->seller_reply ? 'Perbarui balasan' : 'Balas ulasan' }}</label>
                <textarea id="seller_reply_{{ $review->id }}" name="seller_reply" rows="3" maxlength="2000" required class="field mt-1 w-full" placeholder="Tulis balasan yang ramah dan profesional">{{ old('seller_reply', $review->seller_reply) }}</textarea>
                <button type="submit" class="btn-primary mt-2 px-4 py-2">{{ $review->seller_reply ? 'Simpan balasan' : 'Kirim balasan' }}</button>
            </form>
        </article>
    @empty
        <div class="rounded-2xl border border-dashed border-border-strong bg-surface-raised p-8 text-center">
            <h2 class="font-semibold text-ink">Belum ada ulasan</h2>
            <p class="mt-2 text-sm text-ink-muted">Ulasan pembeli untuk produk toko Anda akan muncul di sini.</p>
        </div>
    @endforelse
</div>
<div class="mt-6">{{ $reviews->links() }}</div>
@endsection
