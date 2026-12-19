@extends('layouts.admin')
@section('page-title', 'Banner beranda')
@section('admin-content')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <p class="max-w-2xl text-sm text-ink-muted">Satu banner aktif ditampilkan pada hero beranda. Mengaktifkan banner baru otomatis menonaktifkan banner sebelumnya.</p>
    <a class="btn-primary px-4 py-2" href="{{ route('admin.banners.create') }}">Tambah banner</a>
</div>
<div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
    @forelse($banners as $banner)
        <article class="overflow-hidden rounded-2xl border border-border-subtle bg-surface-raised shadow-sm">
            <img class="h-44 w-full object-cover" src="{{ asset('storage/'.$banner->image_path) }}" alt="">
            <div class="p-4">
                <div class="flex items-start justify-between gap-2"><h2 class="font-semibold">{{ $banner->title }}</h2><span class="rounded-full px-2 py-1 text-xs {{ $banner->is_active ? 'bg-emerald-50 text-emerald-800' : 'bg-surface-soft text-ink-muted' }}">{{ $banner->is_active ? 'Aktif' : 'Nonaktif' }}</span></div>
                <p class="mt-2 line-clamp-3 text-sm text-ink-muted">{{ $banner->subtitle }}</p>
                <p class="mt-2 truncate text-xs text-ink-faint">Urutan {{ $banner->sort_order }} · {{ $banner->button_text }}</p>
                <div class="mt-4 flex gap-3"><a class="font-semibold text-brand" href="{{ route('admin.banners.edit', $banner) }}">Ubah</a><form method="POST" action="{{ route('admin.banners.destroy', $banner) }}" data-confirm="{{ __('ui.confirm_remove_banner') }}">@csrf @method('DELETE')<button class="font-semibold text-red-700">Hapus</button></form></div>
            </div>
        </article>
    @empty
        <p class="card text-sm text-ink-faint">Belum ada banner. Beranda masih menggunakan banner bawaan.</p>
    @endforelse
</div>
<div class="mt-5">{{ $banners->links() }}</div>
@endsection
