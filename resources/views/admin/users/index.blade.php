@extends('layouts.admin')
@section('page-title', 'Pengguna')
@section('admin-content')
<form method="GET" class="mb-5 flex gap-3"><select class="field" name="role"><option value="">Semua peran</option>@foreach(['admin','seller','buyer'] as $role)<option value="{{ $role }}" @selected(request('role') === $role)>{{ ucfirst($role) }}</option>@endforeach</select><button class="btn-outline px-4 py-2">Filter</button></form>
<div class="overflow-x-auto rounded-2xl border border-border-subtle bg-surface-raised"><table class="w-full min-w-[650px] text-left text-sm"><thead class="bg-surface-muted text-xs uppercase text-ink-faint"><tr><th class="p-4">Nama</th><th class="p-4">Email</th><th class="p-4">Telepon</th><th class="p-4">Peran</th><th class="p-4">Bergabung</th></tr></thead><tbody class="divide-y divide-border-subtle">@foreach($users as $user)<tr><td class="p-4 font-semibold">{{ $user->name }}</td><td class="p-4">{{ $user->email }}</td><td class="p-4">{{ $user->phone ?: '”' }}</td><td class="p-4 capitalize">{{ $user->role }}</td><td class="p-4">{{ $user->created_at->format('d M Y') }}</td></tr>@endforeach</tbody></table></div><x-pagination :paginator="$users" />
@endsection
