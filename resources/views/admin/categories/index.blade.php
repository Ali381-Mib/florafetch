@extends('layouts.app')
@section('title', 'Manage Categories')
@section('content')
<h4>Manage Categories</h4>
<form method="POST" action="{{ route('admin.categories.store') }}" class="d-flex gap-2 mb-3">
    @csrf
    <input type="text" name="name" class="form-control" placeholder="Category name (e.g. Succulents)" required>
    <button class="btn btn-green">Add</button>
</form>
<table class="table bg-white">
    <thead><tr><th>Name</th><th>Plants</th><th></th></tr></thead>
    <tbody>
    @foreach($categories as $cat)
        <tr>
            <td>{{ $cat->name }}</td>
            <td>{{ $cat->plants_count }}</td>
            <td>
                <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" onsubmit="return confirm('Delete?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
@endsection
