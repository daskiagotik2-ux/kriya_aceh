@extends('layouts.admin')
@section('page-title', 'Kelola promo')
@section('admin-content')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <p class="max-w-2xl text-sm text-ink-muted">Promo disimpan di database dan dapat diubah tanpa mengedit file aplikasi. Promo yang pernah dipakai dinonaktifkan, bukan dihapus.</p>
    <a class="btn-primary px-4 py-2" href="{{ route('admin.promotions.create') }}">Tambah promo</a>
</div>
<div class="space-y-3">
    @forelse($promotions as $promotion)
        <article class="rounded-2xl border border-border-subtle bg-surface-raised p-4 shadow-sm sm:flex sm:items-center sm:justify-between sm:gap-4">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="font-semibold text-ink">{{ $promotion->name }}</h2>
                    <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $promotion->is_active ? 'bg-emerald-50 text-emerald-800' : 'bg-surface-soft text-ink-muted' }}">{{ $promotion->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                </div>
                <p class="mt-1 text-sm text-ink-muted">{{ $promotion->badge }} · {{ $promotion->category }}</p>
                <p class="mt-1 text-xs text-ink-faint">Kunci: {{ $promotion->key }} · Kuota: {{ $promotion->quota_remaining === null ? 'tanpa batas' : $promotion->quota_remaining.' dari '.$promotion->quota_total }}{{ $promotion->ends_at ? ' · Berakhir '.$promotion->ends_at->format('d M Y H:i') : '' }}</p>
            </div>
            <a class="btn-outline mt-3 shrink-0 px-4 py-2 sm:mt-0" href="{{ route('admin.promotions.edit', $promotion) }}">Ubah</a>
        </article>
    @empty
        <p class="card text-sm text-ink-faint">Belum ada promo.</p>
    @endforelse
</div>
<div class="mt-5">{{ $promotions->links() }}</div>
@endsection
