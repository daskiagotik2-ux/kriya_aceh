@extends('layouts.seller')
@section('page-title', 'Tambah produk')
@section('seller-content')
<form method="POST" action="{{ route('seller.products.store') }}" enctype="multipart/form-data" class="card space-y-4">@csrf @include('seller.products._form', ['product' => null])<button class="btn-primary px-6 py-3">Simpan produk</button></form>
@endsection
