@extends('layouts.admin')
@section('page-title', 'Ubah banner')
@section('admin-content')
<form method="POST" action="{{ route('admin.banners.update', $banner) }}" enctype="multipart/form-data" class="card space-y-5">@csrf @method('PUT') @include('admin.banners._form')<div class="flex flex-wrap gap-3"><button class="btn-primary px-5 py-3">Simpan perubahan</button><a class="btn-quiet px-4 py-3" href="{{ route('admin.banners.index') }}">Kembali</a></div></form>
@endsection
