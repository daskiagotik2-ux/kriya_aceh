<dialog class="w-[calc(100%-2rem)] max-w-md rounded-2xl border border-border-subtle p-0 shadow-2xl backdrop:bg-night/50" data-confirmation-dialog aria-labelledby="confirmation-dialog-title">
    <div class="p-6">
        <h2 id="confirmation-dialog-title" class="font-display text-xl font-semibold text-ink-strong">{{ __('ui.confirm_action') }}</h2>
        <p class="mt-3 text-sm leading-6 text-ink-muted" data-confirmation-message></p>
        <div class="mt-6 flex justify-end gap-3">
            <button type="button" class="btn-quiet px-4 py-2" data-confirmation-cancel>{{ __('ui.cancel') }}</button>
            <button type="button" class="rounded-xl bg-red-700 px-4 py-2 font-semibold text-white hover:bg-red-800" data-confirmation-accept>{{ __('ui.confirm') }}</button>
        </div>
    </div>
</dialog>
