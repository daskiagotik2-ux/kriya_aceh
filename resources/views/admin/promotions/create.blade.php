@extends('layouts.admin')
@section('page-title', 'Tambah promo')
@section('admin-content')
<form method="POST" action="{{ route('admin.promotions.store') }}" class="card space-y-5">@csrf @include('admin.promotions._form', ['promotion' => null])<div class="flex flex-wrap gap-3"><button class="btn-primary px-5 py-3">Simpan promo</button><a class="btn-quiet px-4 py-3" href="{{ route('admin.promotions.index') }}">Batal</a></div></form>
@endsection
