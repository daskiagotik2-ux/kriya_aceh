@extends('layouts.admin')
@section('page-title', 'Ubah promo')
@section('admin-content')
<form method="POST" action="{{ route('admin.promotions.update', $promotion) }}" class="card space-y-5">@csrf @method('PUT') @include('admin.promotions._form')<div class="flex flex-wrap gap-3"><button class="btn-primary px-5 py-3">Simpan perubahan</button><a class="btn-quiet px-4 py-3" href="{{ route('admin.promotions.index') }}">Kembali</a></div></form>
@endsection
