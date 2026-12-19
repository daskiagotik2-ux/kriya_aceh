<div><label class="form-label">Nama kategori (Bahasa Indonesia)</label><input class="field w-full" name="name" required value="{{ old('name', $category?->getRawOriginal('name') ?? '') }}"></div>
<div><label class="form-label">Nama kategori (English, opsional)</label><input class="field w-full" name="name_en" value="{{ old('name_en', $category?->name_translations['en'] ?? '') }}"></div>
<div><label class="form-label">Ikon (opsional)</label><input class="field w-full" name="icon" value="{{ old('icon', $category->icon ?? '✦') }}" maxlength="50"></div>
