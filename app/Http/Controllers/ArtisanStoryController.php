<?php

namespace App\Http\Controllers;

use App\Models\ArtisanStory;
use Illuminate\View\View;

class ArtisanStoryController extends Controller
{
    public function index(): View
    {
        return view('stories.index', [
            'stories' => ArtisanStory::query()
                ->where('is_published', true)
                ->whereNotNull('published_at')
                ->with('seller')
                ->orderByDesc('published_at')
                ->paginate(9),
        ]);
    }

    public function show(ArtisanStory $story): View
    {
        abort_unless($story->is_published && $story->published_at !== null, 404);
        $story->load('seller');

        return view('stories.show', compact('story'));
    }
}
