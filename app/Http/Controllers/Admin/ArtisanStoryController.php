<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaveArtisanStoryRequest;
use App\Models\ArtisanStory;
use App\Models\SellerProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ArtisanStoryController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', ArtisanStory::class);

        return view('admin.stories.index', [
            'stories' => ArtisanStory::query()->with('seller')->latest()->paginate(20),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', ArtisanStory::class);

        return view('admin.stories.create', [
            'sellers' => SellerProfile::query()->where('status', 'approved')->orderBy('shop_name')->get(),
        ]);
    }

    public function store(SaveArtisanStoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $image = $request->file('cover_image');
        unset($data['cover_image']);
        $data['created_by'] = $request->user()->id;
        $data['cover_image'] = $image?->store('artisan-stories', 'public');
        $data['published_at'] = $data['is_published'] ? now() : null;

        ArtisanStory::create($data);

        return redirect()->route('admin.stories.index')->with('success', 'Cerita berhasil disimpan.');
    }

    public function edit(ArtisanStory $story): View
    {
        Gate::authorize('update', $story);

        return view('admin.stories.edit', [
            'story' => $story,
            'sellers' => SellerProfile::query()->where('status', 'approved')->orderBy('shop_name')->get(),
        ]);
    }

    public function update(SaveArtisanStoryRequest $request, ArtisanStory $story): RedirectResponse
    {
        $data = $request->validated();
        $previousImage = $story->cover_image;
        $image = $request->file('cover_image');
        unset($data['cover_image']);
        $data['cover_image'] = $image?->store('artisan-stories', 'public') ?? $previousImage;
        $data['published_at'] = $data['is_published'] ? ($story->published_at ?? now()) : null;
        $story->update($data);

        if ($image && $previousImage) {
            Storage::disk('public')->delete($previousImage);
        }

        return redirect()->route('admin.stories.index')->with('success', 'Cerita berhasil diperbarui.');
    }

    public function destroy(ArtisanStory $story): RedirectResponse
    {
        Gate::authorize('delete', $story);
        $image = $story->cover_image;
        $story->delete();

        if ($image) {
            Storage::disk('public')->delete($image);
        }

        return redirect()->route('admin.stories.index')->with('success', 'Cerita berhasil dihapus.');
    }
}
