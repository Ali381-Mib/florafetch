@extends('layouts.app')
@section('title', 'Manage Plants')
@section('content')
<div class="d-flex justify-content-between">
    <h4>Manage Plants</h4>
    <a href="{{ route('admin.plants.create') }}" class="btn btn-green">+ Add Plant</a>
</div>
<table class="table bg-white align-middle">
    <thead><tr><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th></th></tr></thead>
    <tbody>
    @foreach($plants as $plant)
        <tr>
            <td><img src="{{ $plant->image_url }}" style="width:60px;height:60px;object-fit:cover;border-radius:8px"></td>
            <td>{{ $plant->name }}</td>
            <td>{{ $plant->category->name }}</td>
            <td>Rs. {{ number_format($plant->price) }}</td>
            <td>{{ $plant->stock }}</td>
            <td class="d-flex gap-1">
                <a href="{{ route('admin.plants.edit', $plant) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                <form method="POST" action="{{ route('admin.plants.destroy', $plant) }}" onsubmit="return confirm('Delete this plant?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
{{ $plants->links() }}
@endsection
