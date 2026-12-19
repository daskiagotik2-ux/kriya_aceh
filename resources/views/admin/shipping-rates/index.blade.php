@extends('layouts.admin')
@section('page-title', 'Tarif pengiriman')
@section('admin-content')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <p class="max-w-2xl text-sm leading-6 text-ink-muted">Atur ongkir berdasarkan kota tujuan, kurir, dan berat paket. Tarif pertama berlaku hingga 1 kg; setiap kilogram berikutnya memakai tarif tambahan.</p>
    <a class="btn-primary px-5 py-3" href="{{ route('admin.shipping-rates.create') }}">+ Tambah tarif</a>
</div>
<div class="overflow-x-auto rounded-2xl border border-border-subtle bg-surface-raised">
    <table class="w-full text-left text-sm">
        <thead class="bg-surface-muted text-xs uppercase text-ink-faint"><tr><th class="p-4">Kota tujuan</th><th class="p-4">Kurir</th><th class="p-4">1 kg pertama</th><th class="p-4">Tambahan / kg</th><th class="p-4">Status</th><th class="p-4">Aksi</th></tr></thead>
        <tbody class="divide-y divide-border-subtle">
            @forelse($shippingRates as $shippingRate)
                <tr>
                    <td class="p-4 font-semibold">{{ $shippingRate->destination_city }}</td>
                    <td class="p-4">{{ $shippingRate->courier }}</td>
                    <td class="p-4">@money($shippingRate->first_kg_fee)</td>
                    <td class="p-4">@money($shippingRate->additional_kg_fee)</td>
                    <td class="p-4">{{ $shippingRate->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                    <td class="p-4"><div class="flex gap-3">
                        <a class="font-semibold text-brand" href="{{ route('admin.shipping-rates.edit', $shippingRate) }}">Edit</a>
                        <form method="POST" action="{{ route('admin.shipping-rates.destroy', $shippingRate) }}" data-confirm="{{ __('ui.confirm_remove_shipping_rate') }}">@csrf @method('DELETE')<button class="font-semibold text-red-700">Hapus</button></form>
                    </div></td>
                </tr>
            @empty
                <tr><td class="p-6 text-ink-muted" colspan="6">Belum ada tarif. Tambahkan tarif kota dan kurir agar checkout dapat digunakan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<x-pagination :paginator="$shippingRates" />
@endsection
