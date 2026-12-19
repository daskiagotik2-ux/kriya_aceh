<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAddressRequest;
use App\Http\Requests\UpdateAddressRequest;
use App\Models\Address;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AddressController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', Address::class);
        $addresses = auth()->user()->addresses()->orderByDesc('is_default')->latest()->get();

        return view('addresses.index', compact('addresses'));
    }

    public function store(StoreAddressRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        DB::transaction(function () use ($user, &$data) {
            $data['is_default'] = ($data['is_default'] ?? false) || ! $user->addresses()->exists();
            if ($data['is_default']) {
                $user->addresses()->update(['is_default' => false]);
            }
            $user->addresses()->create($data);
        });

        return back()->with('success', 'Alamat berhasil disimpan.');
    }

    public function update(UpdateAddressRequest $request, Address $address): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        DB::transaction(function () use ($user, $address, &$data) {
            if ($data['is_default'] ?? false) {
                $user->addresses()->whereKeyNot($address->id)->update(['is_default' => false]);
            }
            $address->update($data);
        });

        return back()->with('success', 'Alamat berhasil diperbarui.');
    }

    public function destroy(Address $address): RedirectResponse
    {
        Gate::authorize('delete', $address);
        $user = auth()->user();
        $wasDefault = $address->is_default;
        $address->delete();

        if ($wasDefault) {
            $user->addresses()->latest()->first()?->update(['is_default' => true]);
        }

        return back()->with('success', 'Alamat berhasil dihapus.');
    }
}
