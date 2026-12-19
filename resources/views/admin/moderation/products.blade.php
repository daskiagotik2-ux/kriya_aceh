@extends('layouts.admin')
@section('page-title', 'Moderasi produk')
@section('admin-content')
<div class="space-y-4">
    @forelse($products as $product)
        <article class="rounded-2xl border border-border-subtle bg-surface-raised p-4 shadow-sm sm:flex sm:items-start sm:justify-between sm:gap-6">
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2"><a class="font-semibold text-brand-strong hover:underline" href="{{ route('products.show', $product) }}">{{ $product->name }}</a><span class="rounded-full px-2.5 py-1 text-xs {{ $product->is_active ? 'bg-emerald-50 text-emerald-800' : 'bg-surface-soft text-ink-secondary' }}">{{ $product->is_active ? 'Tampil' : 'Disembunyikan' }}</span></div>
                <p class="mt-1 text-sm text-ink-muted">{{ $product->seller->shop_name }} · {{ $product->category->name }} · @money($product->price)</p>
                @if($product->moderation_note)<p class="mt-2 text-sm text-amber-800">Catatan moderasi: {{ $product->moderation_note }}</p>@endif
                <form method="POST" action="{{ route('admin.products.moderation', $product) }}" class="mt-4 grid gap-3 sm:grid-cols-[1fr_auto]">@csrf @method('PATCH')
                    @if($product->is_active)
                        <div><label class="sr-only" for="product-note-{{ $product->id }}">Alasan menyembunyikan {{ $product->name }}</label><input id="product-note-{{ $product->id }}" class="field w-full" name="moderation_note" required maxlength="1000" placeholder="Alasan menyembunyikan produk"></div>
                        <button class="btn-outline px-4 py-2" name="is_active" value="0">Sembunyikan</button>
                    @else
                        <input type="hidden" name="is_active" value="1"><button class="btn-primary px-4 py-2 sm:col-start-2">Tampilkan kembali</button>
                    @endif
                </form>
            </div>
        </article>
    @empty
        <p class="card text-sm text-ink-faint">Belum ada produk untuk dimoderasi.</p>
    @endforelse
</div>
<div class="mt-5">{{ $products->links() }}</div>
@endsection
