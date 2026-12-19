<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\SellerReplyRequest;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $sellerProfileId = $request->user()->sellerProfile->id;
        $reviews = Review::query()
            ->whereHas('product', fn ($products) => $products->where('seller_profile_id', $sellerProfileId))
            ->with(['user', 'product'])
            ->latest()
            ->paginate(15);

        return view('seller.reviews.index', compact('reviews'));
    }

    public function reply(SellerReplyRequest $request, Review $review): RedirectResponse
    {
        $review->update([
            'seller_reply' => $request->validated('seller_reply'),
            'seller_replied_at' => now(),
        ]);

        return back()->with('success', 'Balasan ulasan berhasil disimpan.');
    }
}
