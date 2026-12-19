@extends('layouts.seller')
@section('page-title', 'Edit produk')
@section('seller-content')
<form method="POST" action="{{ route('seller.products.update', $product) }}" enctype="multipart/form-data" class="card space-y-4">@csrf @method('PUT') @include('seller.products._form')<button class="btn-primary px-6 py-3">Simpan perubahan</button></form>
@endsection
