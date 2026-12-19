@extends('layouts.admin')
@section('page-title', 'Edit kategori')
@section('admin-content')
<form method="POST" action="{{ route('admin.categories.update', $category) }}" class="card max-w-xl space-y-4">@csrf @method('PUT') @include('admin.categories._form')<button class="btn-primary px-5 py-3">Simpan perubahan</button></form>
@endsection
