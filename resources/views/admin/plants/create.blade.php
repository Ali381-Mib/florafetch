@extends('layouts.app')
@section('title', 'Add Plant')
@section('content')
<h4>Add Plant</h4>
<form method="POST" action="{{ route('admin.plants.store') }}" enctype="multipart/form-data" class="card p-3">
    @csrf
    @include('admin.plants._form')
    <button class="btn btn-green mt-2">Save Plant</button>
</form>
@endsection
