@extends('layouts.admin')
@section('page-title', 'Ubah cerita')
@section('admin-content')
<form class="card mx-auto max-w-3xl" method="POST" action="{{ route('admin.stories.update', $story) }}" enctype="multipart/form-data">
    @method('PUT')
    @include('admin.stories._form')
</form>
@endsection
