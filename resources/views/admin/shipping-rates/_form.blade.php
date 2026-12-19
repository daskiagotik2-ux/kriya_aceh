<div>
    <label class="form-label" for="destination_city">Kota tujuan</label>
    <input id="destination_city" class="field w-full" name="destination_city" required maxlength="120" value="{{ old('destination_city', $shippingRate->destination_city ?? '') }}" placeholder="Contoh: Banda Aceh">
    @error('destination_city')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
</div>
<div>
    <label class="form-label" for="courier">Kurir</label>
    <select id="courier" class="field w-full" name="courier" required>
        @foreach(['JNE', 'J&T', 'SiCepat', 'Pos Indonesia'] as $courier)
            <option value="{{ $courier }}" @selected(old('courier', $shippingRate->courier ?? 'JNE') === $courier)>{{ $courier }}</option>
        @endforeach
    </select>
    @error('courier')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
</div>
<div>
    <label class="form-label" for="first_kg_fee">Tarif hingga 1 kg (rupiah)</label>
    <input id="first_kg_fee" class="field w-full" type="number" name="first_kg_fee" min="0" max="100000000" required value="{{ old('first_kg_fee', $shippingRate->first_kg_fee ?? '') }}">
    @error('first_kg_fee')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
</div>
<div>
    <label class="form-label" for="additional_kg_fee">Tarif setiap kg tambahan (rupiah)</label>
    <input id="additional_kg_fee" class="field w-full" type="number" name="additional_kg_fee" min="0" max="100000000" required value="{{ old('additional_kg_fee', $shippingRate->additional_kg_fee ?? '') }}">
    @error('additional_kg_fee')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
</div>
<div>
    <label class="form-label" for="provider_destination_id">ID area provider <span class="text-ink-faint">(opsional)</span></label>
    <input id="provider_destination_id" class="field w-full" name="provider_destination_id" maxlength="120" value="{{ old('provider_destination_id', $shippingRate->provider_destination_id ?? '') }}">
    <p class="mt-1 text-xs text-ink-faint">Disiapkan untuk pemetaan ke layanan ongkir eksternal.</p>
    @error('provider_destination_id')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
</div>
<label class="flex items-center gap-2 text-sm font-medium text-ink-secondary">
    <input type="checkbox" name="is_active" value="1" @checked((bool) old('is_active', $shippingRate->is_active ?? true))>
    Tarif aktif dan tersedia saat checkout
</label>
