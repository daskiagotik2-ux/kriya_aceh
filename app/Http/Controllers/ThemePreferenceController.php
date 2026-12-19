<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateThemePreferenceRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class ThemePreferenceController extends Controller
{
    public function update(UpdateThemePreferenceRequest $request): JsonResponse|RedirectResponse
    {
        $user = $request->user();
        $user->update(['theme' => $request->validated('theme')]);

        if ($request->expectsJson()) {
            return response()->json(['theme' => $user->theme]);
        }

        return back()->with('status', 'theme-updated');
    }
}
