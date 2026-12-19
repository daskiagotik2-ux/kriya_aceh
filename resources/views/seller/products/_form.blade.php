<div><label class="form-label">Nama produk (Bahasa Indonesia)</label><input class="field w-full" name="name" required value="{{ old('name', $product?->getRawOriginal('name')) }}"></div>
<div><label class="form-label">Nama produk (English, opsional)</label><input class="field w-full" name="name_en" value="{{ old('name_en', $product?->name_translations['en'] ?? '') }}"></div>
<div><label class="form-label">Kategori</label><select class="field w-full" name="category_id" required>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', $product?->category_id) == $category->id)>{{ $category->name }}</option>@endforeach</select></div>
<div><label class="form-label">Deskripsi (Bahasa Indonesia)</label><textarea class="field w-full" name="description" rows="5" required>{{ old('description', $product?->getRawOriginal('description')) }}</textarea></div>
<div><label class="form-label">Deskripsi (English, opsional)</label><textarea class="field w-full" name="description_en" rows="5">{{ old('description_en', $product?->description_translations['en'] ?? '') }}</textarea></div>
<div class="grid gap-4 sm:grid-cols-2"><div><label class="form-label">Bahan</label><input class="field w-full" name="material" value="{{ old('material', $product?->material) }}"></div><div><label class="form-label">Dimensi</label><input class="field w-full" name="dimension" value="{{ old('dimension', $product?->dimension) }}"></div></div>
<div class="grid gap-4 sm:grid-cols-3"><div><label class="form-label" for="price">Harga (Rp)</label><input id="price" class="field w-full" type="text" inputmode="decimal" name="price" required value="{{ old('price', $product?->price) }}" aria-describedby="price-help"><p id="price-help" class="mt-1 text-xs text-ink-faint">Masukkan harga produk. Pemisah ribuan titik atau koma boleh digunakan.</p></div><div><label class="form-label">Stok total</label><input class="field w-full" type="number" min="0" name="stock" required value="{{ old('stock', $product?->stock ?? 1) }}"><p class="mt-1 text-xs text-ink-faint">Stok bersama untuk semua variasi.</p></div><div><label class="form-label">Berat (gram)</label><input class="field w-full" type="number" min="1" name="weight" required value="{{ old('weight', $product?->weight ?? 500) }}"></div></div>
<section class="rounded-xl border border-border-subtle p-4">
    <h2 class="font-semibold text-ink">Diskon produk</h2>
    <p class="mt-1 text-xs text-ink-faint">Diskon berlaku di luar promo kategori. Atur tanggal bila diskon ingin dijadwalkan.</p>
    <div class="mt-3 grid gap-3 sm:grid-cols-3">
        <label class="text-sm font-medium text-ink-secondary">Diskon (%)
            <input class="field mt-1 w-full" type="number" name="discount_percent" min="1" max="90" value="{{ old('discount_percent', $product?->discount_percent) }}">
        </label>
        <label class="text-sm font-medium text-ink-secondary">Mulai
            <input class="field mt-1 w-full" type="datetime-local" name="discount_starts_at" value="{{ old('discount_starts_at', $product?->discount_starts_at?->format('Y-m-d\TH:i')) }}">
        </label>
        <label class="text-sm font-medium text-ink-secondary">Berakhir
            <input class="field mt-1 w-full" type="datetime-local" name="discount_ends_at" value="{{ old('discount_ends_at', $product?->discount_ends_at?->format('Y-m-d\TH:i')) }}">
        </label>
    </div>
</section>
@php
    $variantRows = old('variants');
    if (! is_array($variantRows)) {
        $variantRows = $product?->variants?->map(fn ($variant) => [
            'id' => $variant->id,
            'size' => $variant->size,
            'color' => $variant->color,
        ])->all() ?? [];
    }
    if ($variantRows === [] || (filled(end($variantRows)['size'] ?? null) || filled(end($variantRows)['color'] ?? null))) {
        $variantRows[] = ['size' => '', 'color' => ''];
    }
@endphp
<section class="rounded-xl border border-border-subtle p-4">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div><h2 class="font-semibold text-ink">Variasi produk</h2><p class="mt-1 text-xs text-ink-faint">Ukuran dan/atau warna; semua variasi memakai stok total produk bersama.</p></div>
        <button type="button" class="btn-quiet px-3 py-2 text-sm" data-add-product-variant>+ Tambah variasi</button>
    </div>
    <div class="mt-3 space-y-3" data-product-variant-list data-next-index="{{ count($variantRows) }}">
        @foreach($variantRows as $index => $variant)
            <div class="grid items-end gap-3 rounded-lg bg-surface-muted p-3 sm:grid-cols-[1fr_1fr_auto]" data-product-variant-row>
                @if(!empty($variant['id']))<input type="hidden" name="variants[{{ $index }}][id]" value="{{ $variant['id'] }}">@endif
                <label class="text-sm font-medium text-ink-secondary">Ukuran
                    <input class="field mt-1 w-full" name="variants[{{ $index }}][size]" value="{{ $variant['size'] ?? '' }}" maxlength="50" placeholder="S, M, L, 20 cm...">
                </label>
                <label class="text-sm font-medium text-ink-secondary">Warna
                    <input class="field mt-1 w-full" name="variants[{{ $index }}][color]" value="{{ $variant['color'] ?? '' }}" maxlength="50" placeholder="Merah, hitam...">
                </label>
                <button type="button" class="rounded-lg px-3 py-2 text-sm font-semibold text-red-700 hover:bg-red-50" data-remove-product-variant>Hapus baris</button>
            </div>
        @endforeach
    </div>
    <template data-product-variant-template>
        <div class="grid items-end gap-3 rounded-lg bg-surface-muted p-3 sm:grid-cols-[1fr_1fr_auto]" data-product-variant-row>
            <label class="text-sm font-medium text-ink-secondary">Ukuran
                <input class="field mt-1 w-full" name="variants[__INDEX__][size]" maxlength="50" placeholder="S, M, L, 20 cm...">
            </label>
            <label class="text-sm font-medium text-ink-secondary">Warna
                <input class="field mt-1 w-full" name="variants[__INDEX__][color]" maxlength="50" placeholder="Merah, hitam...">
            </label>
            <button type="button" class="rounded-lg px-3 py-2 text-sm font-semibold text-red-700 hover:bg-red-50" data-remove-product-variant>Hapus baris</button>
        </div>
    </template>
</section>
@if($product)
    <fieldset data-product-image-fieldset>
        <legend class="form-label">Pertahankan foto yang ada (hapus centang untuk menghapus)</legend>
        <div class="mt-2 flex flex-wrap gap-3" data-product-image-list>
            @foreach($product->images as $image)
                <label class="rounded-xl border p-2 text-xs" data-product-image-id="{{ $image->id }}">
                    <input type="checkbox" name="existing_images[]" value="{{ $image->id }}" checked>
                    <img class="mt-2 h-20 w-20 rounded object-cover" src="{{ \App\Support\ProductImageUrl::for($product, $image) }}" alt="">
                    <span data-product-image-primary>{{ $image->is_primary ? 'Foto utama' : '' }}</span>
                </label>
            @endforeach
        </div>
    </fieldset>
@endif
<div>
    <label class="form-label" for="product-images">Tambah foto (maks. 6, JPG/PNG/WebP; foto pertama jadi foto utama)</label>
    <input
        id="product-images"
        class="field w-full"
        type="file"
        name="images[]"
        accept="image/jpeg,image/png,image/webp"
        multiple
        @if($product) data-auto-save-product-images data-image-upload-url="{{ route('seller.products.images.store', $product) }}" @endif
        @required(!$product)
    >
    <p class="mt-1 text-xs text-ink-faint">{{ $product ? 'Foto akan langsung diunggah dan disimpan saat dipilih.' : 'Foto disimpan bersama produk saat formulir disimpan.' }}</p>
    @if($product)<p class="mt-1 text-sm font-medium" role="status" aria-live="polite" data-product-image-upload-status></p>@endif
</div>
