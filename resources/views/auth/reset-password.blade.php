<x-guest-layout>
    <h1 class="font-display text-3xl font-semibold text-ink-strong">{{ __('ui.new_password_title') }}</h1>
    <form method="POST" action="{{ route('password.store') }}" class="mt-7 space-y-4">@csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <div><label class="form-label" for="email">{{ __('ui.email_address') }}</label><input id="email" class="field w-full" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username"></div>
        <div><label class="form-label" for="password">{{ __('ui.new_password') }}</label><input id="password" class="field w-full" type="password" name="password" required autocomplete="new-password"></div>
        <div><label class="form-label" for="password_confirmation">{{ __('ui.repeat_password') }}</label><input id="password_confirmation" class="field w-full" type="password" name="password_confirmation" required autocomplete="new-password"></div>
        <button class="btn-primary px-5 py-3">{{ __('ui.save_new_password') }}</button>
    </form>
</x-guest-layout>
