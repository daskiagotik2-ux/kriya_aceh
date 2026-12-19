<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreHomepageBannerRequest;
use App\Models\HomepageBanner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HomepageBannerController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', HomepageBanner::class);
        $banners = HomepageBanner::query()->orderBy('sort_order')->orderByDesc('id')->paginate(20);

        return view('admin.banners.index', compact('banners'));
    }

    public function create(): View
    {
        Gate::authorize('create', HomepageBanner::class);

        return view('admin.banners.create');
    }

    public function store(StoreHomepageBannerRequest $request): RedirectResponse
    {
        $data = $request->validated();
        DB::transaction(function () use ($request, $data): void {
            if ($data['is_active']) {
                HomepageBanner::query()->where('is_active', true)->get()->each->update(['is_active' => false]);
            }

            HomepageBanner::create([
                ...$data,
                'image_path' => $request->file('image')->store('homepage-banners', 'public'),
            ]);
        });

        return redirect()->route('admin.banners.index')->with('success', 'Banner berhasil ditambahkan.');
    }

    public function edit(HomepageBanner $banner): View
    {
        Gate::authorize('update', $banner);

        return view('admin.banners.edit', compact('banner'));
    }

    public function update(StoreHomepageBannerRequest $request, HomepageBanner $banner): RedirectResponse
    {
        $data = $request->validated();
        $previousImagePath = $banner->image_path;
        $updatedImagePath = $previousImagePath;
        DB::transaction(function () use ($request, $data, $banner, &$updatedImagePath): void {
            if ($data['is_active']) {
                HomepageBanner::query()->where('id', '!=', $banner->id)->where('is_active', true)->get()->each->update(['is_active' => false]);
            }

            $updatedImagePath = $request->hasFile('image')
                ? $request->file('image')->store('homepage-banners', 'public')
                : $banner->image_path;
            $banner->update([...$data, 'image_path' => $updatedImagePath]);
        });
        if ($updatedImagePath !== $previousImagePath) {
            Storage::disk('public')->delete($previousImagePath);
        }

        return redirect()->route('admin.banners.index')->with('success', 'Banner berhasil diperbarui.');
    }

    public function destroy(HomepageBanner $banner): RedirectResponse
    {
        Gate::authorize('delete', $banner);
        $imagePath = $banner->image_path;
        $banner->delete();
        Storage::disk('public')->delete($imagePath);

        return back()->with('success', 'Banner dihapus.');
    }
}
