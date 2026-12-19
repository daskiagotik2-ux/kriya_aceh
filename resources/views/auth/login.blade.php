@extends('layouts.login')

@section('title', __('ui.login_page_title'))
@section('content')
    <div class="login-emblem" aria-hidden="true">
        <svg viewBox="0 0 40 40" fill="none">
            <path d="M20 5c-3.8 3.2-5.7 6.3-5.7 9.4a5.7 5.7 0 0 0 11.4 0C25.7 11.3 23.8 8.2 20 5Z" />
            <path d="M8.2 15.4c-1.6 4.7-1.3 8.3.8 10.4a5.2 5.2 0 0 0 7.4-7.4c-2.1-2.1-5.7-2.4-8.2-3Zm23.6 0c1.6 4.7 1.3 8.3-.8 10.4a5.2 5.2 0 0 1-7.4-7.4c2.1-2.1 5.7-2.4 8.2-3Z" />
            <path d="M7 32c3.4-2.5 7.7-3.8 13-3.8S29.6 29.5 33 32M10 36h20" />
        </svg>
    </div>
    <p class="login-eyebrow">{{ __('ui.welcome_back') }}</p>
    <h1 id="login-title" class="login-title">{{ __('ui.welcome') }}</h1>
    <p class="login-intro">{{ __('ui.login_intro') }}</p>

    @if (session('status'))
        <div class="login-status" role="status">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="login-form">
        @csrf

        <div class="login-field">
            <label for="email" class="login-label">{{ __('ui.email_address') }}</label>
            <div class="login-input-wrap">
                <svg class="login-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="3.5" y="5" width="17" height="14" rx="2.5"/><path d="m5 7 7 5.5L19 7"/></svg>
                <input id="email" class="login-input" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@email.com">
            </div>
            <x-input-error :messages="$errors->get('email')" class="login-error" />
        </div>

        <div class="login-field">
            <label for="password" class="login-label">{{ __('ui.password') }}</label>
            <div class="login-input-wrap">
                <svg class="login-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 1 1 8 0v3M12 14v3"/></svg>
                <input id="password" class="login-input login-input-password" type="password" name="password" required autocomplete="current-password" placeholder="{{ __('ui.enter_password') }}">
                <button type="button" class="login-password-toggle" data-password-toggle aria-controls="password" aria-label="{{ __('ui.password_show') }}" aria-pressed="false">
                    <svg data-password-eye viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.7"/></svg>
                    <svg data-password-eye-off viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true" hidden><path d="m3 3 18 18M10.6 6.2A10.7 10.7 0 0 1 12 6c6.1 0 9.5 6 9.5 6a16 16 0 0 1-3.1 3.7M6.2 6.4C3.9 8 2.5 12 2.5 12s3.4 6 9.5 6c1.2 0 2.2-.2 3.2-.6"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="login-error" />
        </div>

        <div class="login-field">
            <label for="captcha_answer" class="login-label">{{ __('ui.security_verification') }}</label>
            <p id="captcha-question" class="mb-2 text-sm text-ink-muted">{{ __('ui.what_is_question', ['question' => $captchaQuestion]) }}</p>
            <div class="login-input-wrap">
                <input id="captcha_answer" class="login-input" type="number" name="captcha_answer" min="2" max="18" inputmode="numeric" autocomplete="off" aria-describedby="captcha-question" placeholder="{{ __('ui.security_answer_placeholder') }}" required>
            </div>
            <x-input-error :messages="$errors->get('captcha_answer')" class="login-error" />
        </div>

        <div class="login-options">
            <label class="login-remember">
                <input type="checkbox" name="remember" class="login-checkbox">
                <span>{{ __('ui.remember_me') }}</span>
            </label>
            <a href="{{ route('password.request') }}" class="login-forgot">{{ __('ui.forgot_password') }}</a>
        </div>

        <button type="submit" class="login-submit">
            <span>{{ __('ui.login') }}</span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 12h15m-6-6 6 6-6 6"/></svg>
        </button>
    </form>

    <div class="login-divider"><span>{{ __('ui.or') }}</span></div>
    <p class="login-signup">{{ __('ui.no_account_yet') }} <a href="{{ route('register') }}">{{ __('ui.register_now') }}</a></p>
@endsection
