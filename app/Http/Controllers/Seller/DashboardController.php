<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\SellerApplicationRequest;
use App\Models\SellerProfile;
use App\Support\WhatsApp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $seller = $request->user()->sellerProfile;

        if ($seller?->status === 'approved' && ! $seller->products()->exists()) {
            return redirect()->route('seller.products.create');
        }

        return view('seller.dashboard', [
            'seller' => $seller,
            'productCount' => $seller?->products()->count() ?? 0,
            'orderCount' => $seller?->orders()->count() ?? 0,
            'salesTotal' => $seller?->orders()->whereIn('status', ['paid', 'processed', 'shipped', 'completed'])->sum('total') ?? 0,
            'recentOrders' => $seller?->orders()->with('buyer', 'items')->latest()->take(5)->get() ?? collect(),
        ]);
    }

    public function applyForm(Request $request): View
    {
        abort_unless(
            in_array($request->user()->role, ['buyer', 'seller'], true)
                && (! $request->user()->sellerProfile || $request->user()->sellerProfile->status === 'rejected'),
            403,
        );

        return view('seller.apply', ['seller' => $request->user()->sellerProfile]);
    }

    public function apply(SellerApplicationRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['whatsapp'] = WhatsApp::normalize($data['whatsapp']);

        DB::transaction(function () use ($request, $data): void {
            $user = $request->user();
            $seller = SellerProfile::query()->where('user_id', $user->id)->lockForUpdate()->first();
            $profileData = [
                ...$data,
                'slug' => Str::slug($data['shop_name']).'-'.Str::lower(Str::random(5)),
                'status' => 'pending',
                'rejection_reason' => null,
            ];

            if ($seller) {
                abort_unless($seller->status === 'rejected', 403);
                $seller->update($profileData);
            } else {
                SellerProfile::create([
                    ...$profileData,
                    'user_id' => $user->id,
                ]);
            }

            if ($user->role !== 'seller') {
                $user->update(['role' => 'seller']);
            }
        });

        return redirect()->route('seller.dashboard')->with('success', 'Pendaftaran toko dikirim untuk ditinjau admin.');
    }
}
