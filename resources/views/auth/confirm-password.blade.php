<x-guest-layout>
    <h1 class="font-display text-3xl font-semibold text-ink-strong">{{ __('ui.confirm_password_title') }}</h1>
    <p class="mt-3 text-sm text-ink-muted">{{ __('ui.confirm_password_description') }}</p>
    <form method="POST" action="{{ route('password.confirm') }}" class="mt-7 space-y-4">@csrf
        <div><label class="form-label" for="password">{{ __('ui.password') }}</label><input id="password" class="field w-full" type="password" name="password" required autocomplete="current-password"></div>
        <button class="btn-primary px-5 py-3">{{ __('ui.confirm') }}</button>
    </form>
</x-guest-layout>
