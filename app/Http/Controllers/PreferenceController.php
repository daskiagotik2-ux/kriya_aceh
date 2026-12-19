<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePreferencesRequest;
use Illuminate\Http\RedirectResponse;

class PreferenceController extends Controller
{
    public function update(UpdatePreferencesRequest $request): RedirectResponse
    {
        $preferences = $request->validated();
        $request->session()->put([
            'locale' => $preferences['locale'],
            'display_currency' => $preferences['display_currency'],
        ]);

        $returnTo = parse_url($preferences['return_to']);
        $sameHost = isset($returnTo['host']) && $returnTo['host'] === $request->getHost();
        abort_unless($sameHost, 422, __('ui.invalid_return_url'));

        $query = [];
        parse_str($returnTo['query'] ?? '', $query);
        unset($query['display_currency']);
        $query['lang'] = $preferences['locale'];
        $path = $returnTo['path'] ?? '/';
        $url = $request->getSchemeAndHttpHost().$path.'?'.http_build_query($query);

        return redirect()->to($url);
    }
}
