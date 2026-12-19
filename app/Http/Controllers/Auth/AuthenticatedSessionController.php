<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\CartMergeService;
use App\Support\AuthCaptcha;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(Request $request, AuthCaptcha $captcha): View
    {
        return view('auth.login', ['captchaQuestion' => $captcha->issue($request)]);
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request, CartMergeService $carts): RedirectResponse
    {
        $guestSessionId = $request->session()->getId();
        $request->authenticate();
        $merge = $carts->merge($guestSessionId, $request->user());

        $request->session()->regenerate();

        $response = redirect()->intended(route('dashboard', absolute: false));

        if ($merge['adjusted'] > 0) {
            return $response->with('warning', 'Keranjang tamu digabung. Item yang tidak tersedia atau melebihi stok telah disesuaikan.');
        }

        return $merge['merged'] > 0
            ? $response->with('success', 'Keranjang tamu berhasil digabung dengan keranjang akun.')
            : $response;
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
