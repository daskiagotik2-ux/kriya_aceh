@extends('layouts.seller')
@section('page-title', 'Produk saya')
@section('seller-content')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <p class="max-w-2xl text-sm text-ink-muted">Perbarui stok beberapa produk sekaligus. Stok berlaku bersama untuk seluruh variasi.</p>
    <a class="btn-primary px-5 py-3" href="{{ route('seller.products.create') }}">+ Tambah produk</a>
</div>
<form id="bulk-stock-update" method="POST" action="{{ route('seller.products.bulk-stock') }}">
    @csrf
    @method('PATCH')
</form>
<div class="overflow-x-auto rounded-2xl border border-border-subtle bg-surface-raised">
    <table class="w-full min-w-[780px] text-left text-sm">
        <thead class="bg-surface-muted text-xs uppercase text-ink-faint"><tr><th class="p-4">Produk</th><th class="p-4">Variasi</th><th class="p-4">Harga</th><th class="p-4">Stok</th><th class="p-4">Aksi</th></tr></thead>
        <tbody class="divide-y divide-border-subtle">
            @forelse($products as $product)
                <tr>
                    <td class="p-4"><span class="font-semibold">{{ $product->name }}</span><span class="mt-1 block text-xs text-ink-faint">{{ $product->category->name }}</span></td>
                    <td class="p-4">
                        @forelse($product->variants as $variant)
                            <span class="mb-1 inline-block rounded-full bg-cream-100 px-2 py-1 text-xs">{{ $variant->label }}</span>
                        @empty
                            <span class="text-xs text-ink-faint">Tanpa variasi</span>
                        @endforelse
                    </td>
                    <td class="p-4">
                        @money($product->discountedPrice())
                        @if($product->currentDiscountPercent())<del class="block text-xs text-ink-faint">@money($product->price)</del>@endif
                    </td>
                    <td class="p-4">
                        <label class="sr-only" for="stock_{{ $product->id }}">Stok {{ $product->name }}</label>
                        <input id="stock_{{ $product->id }}" class="field w-24" form="bulk-stock-update" type="number" min="0" max="1000000" name="stocks[{{ $product->id }}]" value="{{ $product->stock }}" required>
                    </td>
                    <td class="p-4"><div class="flex gap-3"><a class="font-semibold text-brand" href="{{ route('seller.products.edit', $product) }}">Edit</a><form method="POST" action="{{ route('seller.products.destroy', $product) }}" data-confirm="{{ __('ui.confirm_remove_product') }}">@csrf @method('DELETE')<button class="font-semibold text-red-700" type="submit">Hapus</button></form></div></td>
                </tr>
            @empty
                <tr><td colspan="5" class="p-8 text-center text-ink-faint">Belum ada produk. Tambahkan karya pertama Anda.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@if($products->isNotEmpty())
    <div class="mt-4 flex justify-end"><button class="btn-primary px-5 py-3" form="bulk-stock-update" type="submit">Simpan semua stok</button></div>
@endif
<x-pagination :paginator="$products" />
@endsection
