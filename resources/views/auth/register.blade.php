@extends('layouts.login')

@section('title', __('ui.register_page_title'))
@section('stage_class', 'register-stage')
@section('card_class', 'register-card')

@section('content')
    <div class="login-emblem" aria-hidden="true">
        <svg viewBox="0 0 40 40" fill="none">
            <path d="M20 5c-3.8 3.2-5.7 6.3-5.7 9.4a5.7 5.7 0 0 0 11.4 0C25.7 11.3 23.8 8.2 20 5Z" />
            <path d="M8.2 15.4c-1.6 4.7-1.3 8.3.8 10.4a5.2 5.2 0 0 0 7.4-7.4c-2.1-2.1-5.7-2.4-8.2-3Zm23.6 0c1.6 4.7 1.3 8.3-.8 10.4a5.2 5.2 0 0 1-7.4-7.4c2.1-2.1 5.7-2.4 8.2-3Z" />
            <path d="M7 32c3.4-2.5 7.7-3.8 13-3.8S29.6 29.5 33 32M10 36h20" />
        </svg>
    </div>
    <p class="login-eyebrow">{{ __('ui.join_us') }}</p>
    <h1 id="login-title" class="login-title">{{ __('ui.register') }}</h1>
    <p class="login-intro">{{ __('ui.register_intro') }}</p>

    @if (session('status'))
        <div class="login-status" role="status">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="login-form register-form">
        @csrf

        <div class="login-field">
            <label for="name" class="login-label">{{ __('ui.name') }}</label>
            <div class="login-input-wrap">
                <svg class="login-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M5 21v-2a7 7 0 0 1 14 0v2"/></svg>
                <input id="name" class="login-input" type="text" name="name" value="{{ old('name') }}" required autocomplete="name" placeholder="{{ __('ui.enter_full_name_short') }}">
            </div>
            <x-input-error :messages="$errors->get('name')" class="login-error" />
        </div>

        <div class="login-field">
            <label for="email" class="login-label">Email</label>
            <div class="login-input-wrap">
                <svg class="login-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="3.5" y="5" width="17" height="14" rx="2.5"/><path d="m5 7 7 5.5L19 7"/></svg>
                <input id="email" class="login-input" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="nama@email.com">
            </div>
            <x-input-error :messages="$errors->get('email')" class="login-error" />
        </div>

        <div class="login-field">
            <label for="phone" class="login-label">{{ __('ui.whatsapp_optional', ['optional' => __('ui.optional')]) }}</label>
            <div class="login-input-wrap">
                <svg class="login-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.5 11.5a8.4 8.4 0 0 1-12.4 7.4L3 20l1.2-4.8A8.4 8.4 0 1 1 20.5 11.5Z"/><path d="M8.5 8.2c.4 2.8 2.5 4.9 5.3 5.3"/></svg>
                <input id="phone" class="login-input" type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" placeholder="08xx xxxx xxxx">
            </div>
            <x-input-error :messages="$errors->get('phone')" class="login-error" />
        </div>

        <div class="login-field">
            <label for="password" class="login-label">{{ __('ui.password') }}</label>
            <div class="login-input-wrap">
                <svg class="login-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 1 1 8 0v3M12 14v3"/></svg>
                <input id="password" class="login-input login-input-password" type="password" name="password" required autocomplete="new-password" placeholder="{{ __('ui.enter_password') }}">
                <button type="button" class="login-password-toggle" data-password-toggle aria-controls="password" aria-label="{{ __('ui.password_show') }}" aria-pressed="false">
                    <svg data-password-eye viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.7"/></svg>
                    <svg data-password-eye-off viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true" hidden><path d="m3 3 18 18M10.6 6.2A10.7 10.7 0 0 1 12 6c6.1 0 9.5 6 9.5 6a16 16 0 0 1-3.1 3.7M6.2 6.4C3.9 8 2.5 12 2.5 12s3.4 6 9.5 6c1.2 0 2.2-.2 3.2-.6"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="login-error" />
        </div>

        <div class="login-field">
            <label for="password_confirmation" class="login-label">{{ __('ui.repeat_password') }}</label>
            <div class="login-input-wrap">
                <svg class="login-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 1 1 8 0v3M12 14v3"/></svg>
                <input id="password_confirmation" class="login-input login-input-password" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="{{ __('ui.repeat_password_placeholder') }}">
                <button type="button" class="login-password-toggle" data-password-toggle aria-controls="password_confirmation" aria-label="{{ __('ui.password_show') }}" aria-pressed="false">
                    <svg data-password-eye viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.7"/></svg>
                    <svg data-password-eye-off viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true" hidden><path d="m3 3 18 18M10.6 6.2A10.7 10.7 0 0 1 12 6c6.1 0 9.5 6 9.5 6a16 16 0 0 1-3.1 3.7M6.2 6.4C3.9 8 2.5 12 2.5 12s3.4 6 9.5 6c1.2 0 2.2-.2 3.2-.6"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="login-error" />
        </div>

        <div class="login-field">
            <label for="captcha_answer" class="login-label">{{ __('ui.security_verification') }}</label>
            <p id="captcha-question" class="mb-2 text-sm text-ink-muted">{{ __('ui.what_is_question', ['question' => $captchaQuestion]) }}</p>
            <div class="login-input-wrap">
                <input id="captcha_answer" class="login-input" type="number" name="captcha_answer" min="2" max="18" inputmode="numeric" autocomplete="off" aria-describedby="captcha-question" placeholder="{{ __('ui.security_answer_placeholder') }}" required>
            </div>
            <x-input-error :messages="$errors->get('captcha_answer')" class="login-error" />
        </div>

        <button type="submit" class="login-submit">
            <span>{{ __('ui.register_now') }}</span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 12h15m-6-6 6 6-6 6"/></svg>
        </button>
    </form>

    <div class="login-divider register-divider"><span>{{ __('ui.or') }}</span></div>
    <p class="login-signup">{{ __('ui.already_have_account') }} <a href="{{ route('login') }}">{{ __('ui.sign_in') }}</a></p>
@endsection
