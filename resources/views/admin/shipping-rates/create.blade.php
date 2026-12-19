@extends('layouts.admin')
@section('page-title', 'Tambah tarif pengiriman')
@section('admin-content')
<form method="POST" action="{{ route('admin.shipping-rates.store') }}" class="card max-w-xl space-y-4">
    @csrf
    @include('admin.shipping-rates._form')
    <button class="btn-primary px-5 py-3">Simpan tarif</button>
</form>
@endsection
