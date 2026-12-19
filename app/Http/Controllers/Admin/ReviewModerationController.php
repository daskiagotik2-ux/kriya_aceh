<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReviewModerationRequest;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ReviewModerationController extends Controller
{
    public function index(): View
    {
        $reviews = Review::query()->with(['user', 'product.seller'])->latest()->paginate(20);

        return view('admin.moderation.reviews', compact('reviews'));
    }

    public function update(ReviewModerationRequest $request, Review $review): RedirectResponse
    {
        Gate::authorize('moderate', $review);
        $data = $request->validated();
        $isVisible = (bool) $data['is_visible'];
        $review->update([
            'is_visible' => $isVisible,
            'moderation_note' => $isVisible ? null : $data['moderation_note'],
        ]);

        return back()->with('success', $isVisible ? 'Ulasan ditampilkan kembali.' : 'Ulasan disembunyikan.');
    }
}
