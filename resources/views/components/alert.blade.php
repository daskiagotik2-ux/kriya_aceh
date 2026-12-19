@if(session('success'))
    <div class="mx-auto max-w-7xl px-4 pt-4 sm:px-6 lg:px-8" role="status">
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    </div>
@endif
