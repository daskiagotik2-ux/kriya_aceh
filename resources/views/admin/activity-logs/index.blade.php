@extends('layouts.admin')
@section('page-title', 'Log aktivitas admin')
@section('admin-content')
<p class="mb-5 text-sm text-ink-muted">Log mencatat identitas admin, aksi, objek, alamat IP, dan nama field yang berubah. Nilai rekening/QRIS tidak disalin ke log.</p>
<div class="overflow-x-auto rounded-2xl border border-border-subtle bg-surface-raised">
    <table class="w-full min-w-[700px] text-left text-sm">
        <thead class="bg-surface-muted text-xs uppercase text-ink-faint"><tr><th class="p-4">Waktu</th><th class="p-4">Admin</th><th class="p-4">Aksi</th><th class="p-4">Objek</th><th class="p-4">Field berubah</th><th class="p-4">IP</th></tr></thead>
        <tbody class="divide-y divide-border-subtle">
            @forelse($activities as $activity)
                <tr><td class="whitespace-nowrap p-4">{{ $activity->created_at->format('d M Y H:i:s') }}</td><td class="p-4">{{ $activity->user?->name ?? 'Akun dihapus' }}</td><td class="p-4">{{ $activity->action }}</td><td class="p-4">{{ $activity->subject_type }} #{{ $activity->subject_id ?? '—' }}</td><td class="p-4">{{ implode(', ', $activity->properties['fields'] ?? []) ?: '—' }}</td><td class="p-4">{{ $activity->ip_address ?: '—' }}</td></tr>
            @empty
                <tr><td colspan="6" class="p-8 text-center text-ink-faint">Belum ada aktivitas tercatat.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-5">{{ $activities->links() }}</div>
@endsection
