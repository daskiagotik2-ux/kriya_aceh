@extends('layouts.admin')
@section('page-title', 'Tulis cerita')
@section('admin-content')
<form class="card mx-auto max-w-3xl" method="POST" action="{{ route('admin.stories.store') }}" enctype="multipart/form-data">
    @include('admin.stories._form', ['story' => null])
</form>
@endsection
