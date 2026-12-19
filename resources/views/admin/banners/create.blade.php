@extends('layouts.admin')
@section('page-title', 'Tambah banner')
@section('admin-content')
<form method="POST" action="{{ route('admin.banners.store') }}" enctype="multipart/form-data" class="card space-y-5">@csrf @include('admin.banners._form', ['banner' => null])<div class="flex flex-wrap gap-3"><button class="btn-primary px-5 py-3">Simpan banner</button><a class="btn-quiet px-4 py-3" href="{{ route('admin.banners.index') }}">Batal</a></div></form>
@endsection
