@if($errors->any())
    <section class="mx-auto mt-4 max-w-7xl rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900 sm:px-6 lg:px-8" role="alert" aria-labelledby="validation-summary-title">
        <h2 id="validation-summary-title" class="font-semibold">{{ __('ui.form_has_errors') }}</h2>
        <ul class="mt-1 list-inside list-disc space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </section>
@endif
