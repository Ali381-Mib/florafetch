@extends('layouts.app')
@section('title', 'Edit Plant')
@section('content')
<h4>Edit Plant</h4>
<form method="POST" action="{{ route('admin.plants.update', $plant) }}" enctype="multipart/form-data" class="card p-3">
    @csrf @method('PUT')
    @include('admin.plants._form')
    <button class="btn btn-green mt-2">Update Plant</button>
</form>
@endsection
