@extends('layouts.inside')
@section('title', 'Alamat Tersimpan ” Kriya Aceh')
@section('content')
<section class="mx-auto max-w-5xl px-4 py-8 sm:px-6 sm:py-12">
    <p class="eyebrow">Akun Anda</p>
    <h1 class="section-title">Alamat tersimpan</h1>
    <p class="mt-2 max-w-2xl text-sm leading-6 text-ink-muted">Simpan beberapa alamat untuk mempercepat checkout. Pilih alamat utama sebagai pilihan awal.</p>

    <div class="mt-7 grid gap-5 lg:grid-cols-[minmax(0,1.3fr)_minmax(18rem,.7fr)]">
        <div class="space-y-4">
            @forelse($addresses as $address)
                <article class="rounded-2xl border border-border-subtle bg-surface-raised p-4 shadow-sm sm:p-5">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                        <h2 class="font-semibold text-ink">{{ $address->label }}</h2>
                        @if($address->is_default)<span class="rounded-full bg-maroon-50 px-3 py-1 text-xs font-semibold text-brand">Alamat utama</span>@endif
                    </div>
                    <form method="POST" action="{{ route('addresses.update', $address) }}" class="space-y-3">
                        @csrf
                        @method('PATCH')
                        <div class="grid gap-3 sm:grid-cols-2">
                            <label class="text-sm font-medium text-ink-secondary">Label
                                <input class="field mt-1 w-full" name="label" value="{{ old('label', $address->label) }}" required maxlength="80">
                            </label>
                            <label class="text-sm font-medium text-ink-secondary">Nama penerima
                                <input class="field mt-1 w-full" name="recipient_name" value="{{ old('recipient_name', $address->recipient_name) }}" required maxlength="120">
                            </label>
                            <label class="text-sm font-medium text-ink-secondary">Nomor telepon
                                <input class="field mt-1 w-full" name="phone" type="tel" value="{{ old('phone', $address->phone) }}" required maxlength="30" inputmode="tel">
                            </label>
                            <label class="text-sm font-medium text-ink-secondary">Kota/Kabupaten
                                <input class="field mt-1 w-full" name="city" value="{{ old('city', $address->city) }}" required maxlength="100">
                            </label>
                            <label class="text-sm font-medium text-ink-secondary">Provinsi
                                <input class="field mt-1 w-full" name="province" value="{{ old('province', $address->province) }}" required maxlength="100">
                            </label>
                            <label class="text-sm font-medium text-ink-secondary">Kode pos <span class="font-normal text-ink-faint">(opsional)</span>
                                <input class="field mt-1 w-full" name="postal_code" value="{{ old('postal_code', $address->postal_code) }}" maxlength="15" inputmode="numeric">
                            </label>
                        </div>
                        <label class="block text-sm font-medium text-ink-secondary">Alamat lengkap
                            <textarea class="field mt-1 w-full" name="address_line" rows="3" required maxlength="2000">{{ old('address_line', $address->address_line) }}</textarea>
                        </label>
                        <label class="flex items-center gap-2 text-sm text-ink-secondary">
                            <input type="hidden" name="is_default" value="0">
                            <input type="checkbox" name="is_default" value="1" @checked(old('is_default', $address->is_default))>
                            Jadikan alamat utama
                        </label>
                        <div class="flex flex-wrap gap-2">
                            <button class="btn-primary px-4 py-2" type="submit">Simpan perubahan</button>
                        </div>
                    </form>
                    <form method="POST" action="{{ route('addresses.destroy', $address) }}" class="mt-2" data-confirm="{{ __('ui.confirm_remove_address') }}">
                        @csrf
                        @method('DELETE')
                        <button class="text-sm font-semibold text-red-700 hover:text-red-900" type="submit">Hapus alamat</button>
                    </form>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-border-strong bg-surface-raised p-6 text-center">
                    <h2 class="font-semibold text-ink">Belum ada alamat tersimpan</h2>
                    <p class="mt-1 text-sm text-ink-muted">Tambahkan alamat di samping agar checkout berikutnya lebih cepat.</p>
                </div>
            @endforelse
        </div>

        <section class="h-fit rounded-2xl border border-border-subtle bg-surface-raised p-4 shadow-sm sm:p-5">
            <h2 class="font-display text-xl font-semibold text-ink-strong">Tambah alamat</h2>
            <form method="POST" action="{{ route('addresses.store') }}" class="mt-4 space-y-3">
                @csrf
                <label class="block text-sm font-medium text-ink-secondary">Label alamat
                    <input class="field mt-1 w-full" name="label" value="{{ old('label') }}" placeholder="Rumah, kantor..." required maxlength="80">
                </label>
                <label class="block text-sm font-medium text-ink-secondary">Nama penerima
                    <input class="field mt-1 w-full" name="recipient_name" value="{{ old('recipient_name') }}" required maxlength="120">
                </label>
                <label class="block text-sm font-medium text-ink-secondary">Nomor telepon
                    <input class="field mt-1 w-full" name="phone" type="tel" value="{{ old('phone') }}" required maxlength="30" inputmode="tel">
                </label>
                <label class="block text-sm font-medium text-ink-secondary">Alamat lengkap
                    <textarea class="field mt-1 w-full" name="address_line" rows="3" required maxlength="2000">{{ old('address_line') }}</textarea>
                </label>
                <div class="grid gap-3 sm:grid-cols-2">
                    <label class="text-sm font-medium text-ink-secondary">Kota/Kabupaten
                        <input class="field mt-1 w-full" name="city" value="{{ old('city') }}" required maxlength="100">
                    </label>
                    <label class="text-sm font-medium text-ink-secondary">Provinsi
                        <input class="field mt-1 w-full" name="province" value="{{ old('province') }}" required maxlength="100">
                    </label>
                    <label class="text-sm font-medium text-ink-secondary">Kode pos
                        <input class="field mt-1 w-full" name="postal_code" value="{{ old('postal_code') }}" maxlength="15" inputmode="numeric">
                    </label>
                </div>
                <label class="flex items-center gap-2 text-sm text-ink-secondary">
                    <input type="hidden" name="is_default" value="0">
                    <input type="checkbox" name="is_default" value="1" @checked(old('is_default', $addresses->isEmpty()))>
                    Jadikan alamat utama
                </label>
                @if($errors->any())<p class="text-sm text-red-700" role="alert">{{ $errors->first() }}</p>@endif
                <button class="btn-primary w-full px-5 py-3" type="submit">Simpan alamat</button>
            </form>
        </section>
    </div>
</section>
@endsection
