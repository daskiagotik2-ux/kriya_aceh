<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SellerProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SellerVerificationController extends Controller
{
    public function index(): View
    {
        return view('admin.sellers.index', ['sellers' => SellerProfile::with('user')->latest()->paginate(15)]);
    }

    public function show(SellerProfile $seller): View
    {
        return view('admin.sellers.show', compact('seller'));
    }

    public function update(Request $request, SellerProfile $seller): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
            'rejection_reason' => ['required_if:status,rejected', 'nullable', 'string', 'max:1000'],
        ], [
            'rejection_reason.required_if' => 'Alasan penolakan wajib diisi.',
            'rejection_reason.max' => 'Alasan penolakan maksimal 1.000 karakter.',
        ]);

        if ($data['status'] === 'approved') {
            $data['rejection_reason'] = null;
        }

        $seller->update($data);

        return redirect()->route('admin.sellers.index')->with('success', 'Status toko diperbarui.');
    }
}
