@extends('layouts.admin')
@section('page-title', 'Edit tarif pengiriman')
@section('admin-content')
<form method="POST" action="{{ route('admin.shipping-rates.update', $shippingRate) }}" class="card max-w-xl space-y-4">
    @csrf
    @method('PUT')
    @include('admin.shipping-rates._form')
    <button class="btn-primary px-5 py-3">Simpan perubahan</button>
</form>
@endsection
