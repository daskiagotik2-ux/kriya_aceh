@extends('layouts.admin')
@section('page-title', 'Tambah kategori')
@section('admin-content')
<form method="POST" action="{{ route('admin.categories.store') }}" class="card max-w-xl space-y-4">@csrf @include('admin.categories._form')<button class="btn-primary px-5 py-3">Simpan kategori</button></form>
@endsection
