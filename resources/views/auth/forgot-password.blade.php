<x-guest-layout>
    <h1 class="font-display text-3xl font-semibold text-ink-strong">{{ __('ui.reset_password_title') }}</h1>
    <p class="mt-3 text-sm leading-6 text-ink-muted">{{ __('ui.reset_password_description') }}</p>
    @if(session('status'))<div class="mt-4 rounded-lg bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('status') }}</div>@endif
    <form method="POST" action="{{ route('password.email') }}" class="mt-7 space-y-4">@csrf
        <div><label class="form-label" for="email">{{ __('ui.email_address') }}</label><input id="email" class="field w-full" type="email" name="email" value="{{ old('email') }}" required autofocus></div>
        <button class="btn-primary px-5 py-3">{{ __('ui.send_reset_link') }}</button>
    </form>
</x-guest-layout>
