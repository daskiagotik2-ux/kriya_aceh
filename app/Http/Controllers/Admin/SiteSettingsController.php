<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateSiteSettingsRequest;
use App\Models\ShippingRate;
use App\Models\SiteSetting;
use App\Services\SiteSettingsService;
use App\Support\WhatsApp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SiteSettingsController extends Controller
{
    public function edit(): View
    {
        $settings = SiteSetting::query()->findOrFail(1);
        Gate::authorize('update', $settings);
        $shippingRateCount = ShippingRate::query()->count();

        return view('admin.settings.edit', compact('settings', 'shippingRateCount'));
    }

    public function update(UpdateSiteSettingsRequest $request, SiteSettingsService $siteSettings): RedirectResponse
    {
        $settings = SiteSetting::query()->findOrFail(1);
        Gate::authorize('update', $settings);
        $data = collect($request->validated())
            ->map(fn ($value) => $value ?? '')
            ->all();
        $data['contact_whatsapp'] = $data['contact_whatsapp'] !== ''
            ? WhatsApp::normalize($data['contact_whatsapp'])
            : '';
        $settings->update($data);
        $siteSettings->forget();

        return back()->with('success', 'Pengaturan situs berhasil diperbarui.');
    }
}
