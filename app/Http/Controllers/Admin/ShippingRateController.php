<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreShippingRateRequest;
use App\Http\Requests\UpdateShippingRateRequest;
use App\Models\ShippingRate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ShippingRateController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', ShippingRate::class);
        $shippingRates = ShippingRate::query()->orderBy('destination_city')->orderBy('courier')->paginate(20);

        return view('admin.shipping-rates.index', compact('shippingRates'));
    }

    public function create(): View
    {
        Gate::authorize('create', ShippingRate::class);

        return view('admin.shipping-rates.create');
    }

    public function store(StoreShippingRateRequest $request): RedirectResponse
    {
        Gate::authorize('create', ShippingRate::class);
        $data = $request->validated();
        $data['is_active'] = (bool) ($data['is_active'] ?? false);

        ShippingRate::create($data);

        return redirect()->route('admin.shipping-rates.index')->with('success', 'Tarif pengiriman ditambahkan.');
    }

    public function edit(ShippingRate $shippingRate): View
    {
        Gate::authorize('update', $shippingRate);

        return view('admin.shipping-rates.edit', compact('shippingRate'));
    }

    public function update(UpdateShippingRateRequest $request, ShippingRate $shippingRate): RedirectResponse
    {
        Gate::authorize('update', $shippingRate);
        $data = $request->validated();
        $data['is_active'] = (bool) ($data['is_active'] ?? false);

        $shippingRate->update($data);

        return redirect()->route('admin.shipping-rates.index')->with('success', 'Tarif pengiriman diperbarui.');
    }

    public function destroy(ShippingRate $shippingRate): RedirectResponse
    {
        Gate::authorize('delete', $shippingRate);
        $shippingRate->delete();

        return redirect()->route('admin.shipping-rates.index')->with('success', 'Tarif pengiriman dihapus.');
    }
}
