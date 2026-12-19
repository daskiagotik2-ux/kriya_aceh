@extends('layouts.admin')
@section('page-title', 'Tinjau toko')
@section('admin-content')
<div class="card"><p class="text-sm text-ink-faint">Pemilik: {{ $seller->user->name }} · {{ $seller->user->email }}</p><h2 class="mt-2 font-display text-2xl font-semibold">{{ $seller->shop_name }}</h2><p class="mt-1 text-sm text-ink-faint">{{ $seller->city }} · WhatsApp {{ $seller->whatsapp ?: '”' }}</p><h3 class="mt-6 font-semibold">Tentang toko</h3><p class="mt-2 leading-7 text-ink-muted">{{ $seller->description }}</p><h3 class="mt-5 font-semibold">Cerita pengrajin</h3><p class="mt-2 whitespace-pre-line leading-7 text-ink-muted">{{ $seller->story ?: 'Belum ada cerita.' }}</p><p class="mt-5 text-sm">Status: <strong class="capitalize">{{ $seller->status }}</strong></p>
    @if($seller->rejection_reason)<div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-4"><h3 class="font-semibold text-amber-950">Alasan penolakan</h3><p class="mt-1 whitespace-pre-line text-sm text-amber-900">{{ $seller->rejection_reason }}</p></div>@endif
    @if($seller->status === 'pending')
        <div class="mt-6 flex flex-wrap items-start gap-5">
            <form method="POST" action="{{ route('admin.sellers.update', $seller) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="approved"><button class="btn-primary px-5 py-3">Setujui toko</button></form>
            <form method="POST" action="{{ route('admin.sellers.update', $seller) }}" class="w-full max-w-lg space-y-2">@csrf @method('PATCH')<input type="hidden" name="status" value="rejected"><label class="form-label" for="rejection_reason">Alasan penolakan</label><textarea id="rejection_reason" class="field w-full" name="rejection_reason" rows="3" maxlength="1000" required>{{ old('rejection_reason') }}</textarea>@error('rejection_reason')<p class="text-sm text-red-700">{{ $message }}</p>@enderror<button class="btn-outline px-5 py-3">Tolak pendaftaran</button></form>
        </div>
    @endif
</div>
@endsection
