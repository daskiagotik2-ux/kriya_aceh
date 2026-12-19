@csrf
<div class="grid gap-5">
    <div>
        <label class="form-label" for="title">Judul</label>
        <input class="field w-full" id="title" name="title" value="{{ old('title', $story?->title) }}" required maxlength="180">
        @error('title')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="form-label" for="slug">Slug URL</label>
        <input class="field w-full" id="slug" name="slug" value="{{ old('slug', $story?->slug) }}" required maxlength="180">
        @error('slug')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="form-label" for="seller_profile_id">Pengrajin (opsional)</label>
        <select class="field w-full" id="seller_profile_id" name="seller_profile_id">
            <option value="">Cerita umum</option>
            @foreach($sellers as $seller)
                <option value="{{ $seller->id }}" @selected((string) old('seller_profile_id', $story?->seller_profile_id) === (string) $seller->id)>{{ $seller->shop_name }}</option>
            @endforeach
        </select>
        @error('seller_profile_id')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="form-label" for="excerpt">Ringkasan</label>
        <textarea class="field w-full" id="excerpt" name="excerpt" rows="3" maxlength="500" required>{{ old('excerpt', $story?->excerpt) }}</textarea>
        @error('excerpt')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="form-label" for="body">Isi cerita</label>
        <textarea class="field w-full" id="body" name="body" rows="12" maxlength="50000" required>{{ old('body', $story?->body) }}</textarea>
        <p class="mt-1 text-xs text-ink-faint">Teks biasa; gunakan baris baru untuk memisahkan paragraf.</p>
        @error('body')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="form-label" for="cover_image">Foto sampul (opsional)</label>
        <input class="field w-full" id="cover_image" name="cover_image" type="file" accept=".jpg,.jpeg,.png,.webp">
        @if($story?->cover_image)<img class="mt-3 h-32 w-48 rounded-xl object-cover" src="{{ asset('storage/'.$story->cover_image) }}" alt="Sampul saat ini">@endif
        @error('cover_image')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
    </div>
    <label class="flex items-center gap-2 text-sm font-medium"><input type="hidden" name="is_published" value="0"><input type="checkbox" name="is_published" value="1" @checked((bool) old('is_published', $story?->is_published ?? true))> Terbitkan cerita untuk publik</label>
    @error('is_published')<p class="text-sm text-red-700">{{ $message }}</p>@enderror
</div>
<div class="mt-6 flex gap-3"><button class="btn-primary px-5 py-3" type="submit">Simpan cerita</button><a class="btn-outline px-5 py-3" href="{{ route('admin.stories.index') }}">Batal</a></div>
