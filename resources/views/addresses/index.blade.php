@extends('layouts.app')
@section('title', 'My Addresses')
@section('content')

<h4 class="fw-bold mb-4"><i class="bi bi-geo-alt"></i> My Delivery Addresses</h4>

@if (session('status'))
    <div class="alert alert-success py-2 small">{{ session('status') }}</div>
@endif
@if (session('error'))
    <div class="alert alert-danger py-2 small">{{ session('error') }}</div>
@endif

<div class="row g-4">
    <div class="col-lg-7">
        @forelse($addresses as $addr)
            <div class="cart-row d-flex justify-content-between align-items-start flex-wrap gap-2">
                <div>
                    <strong>{{ $addr->label }}</strong>
                    @if($addr->is_default)<span class="badge bg-success ms-2">Default</span>@endif
                    <p class="mb-0 small mt-1"><i class="bi bi-person"></i> {{ $addr->name }}</p>
                    <p class="mb-0 text-muted small">{{ $addr->address_line }}, {{ $addr->city }}</p>
                    <p class="mb-0 text-muted small"><i class="bi bi-telephone"></i> {{ $addr->phone }}</p>
                </div>
                <div class="d-flex gap-2">
                    @if(!$addr->is_default)
                        <form method="POST" action="{{ route('addresses.default', $addr) }}">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm btn-outline-green">Set Default</button>
                        </form>
                    @endif
                    <form method="POST" action="{{ route('addresses.destroy', $addr) }}" onsubmit="return confirm('Remove this address?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
        @empty
            <div class="text-center py-5">
                <i class="bi bi-geo fs-1 text-muted"></i>
                <p class="text-muted mt-2">No saved addresses yet. Add one to make checkout faster.</p>
            </div>
        @endforelse
    </div>

    <div class="col-lg-5">
        <div class="filter-card p-3">
            <h6><i class="bi bi-plus-circle"></i> Add New Address</h6>
            @if ($errors->any())
                <div class="alert alert-danger py-2 small">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form method="POST" action="{{ route('addresses.store') }}">
                @csrf
                <label class="form-label">Recipient Name</label>
                <input type="text" name="name" class="form-control mb-2" placeholder="Full name of person receiving delivery" value="{{ old('name') }}" required>
                <label class="form-label">Label</label>
                <select name="label" class="form-select mb-2">
                    <option>Home</option>
                    <option>Office</option>
                    <option>Other</option>
                </select>
                <label class="form-label">Address</label>
                <input type="text" name="address_line" class="form-control mb-2" placeholder="House #, street, area" value="{{ old('address_line') }}" required>
                <label class="form-label">City</label>
                <input type="text" name="city" class="form-control mb-2" value="{{ old('city') }}" required>
                <label class="form-label">Active Phone Number</label>
                <input type="text" name="phone" class="form-control mb-2" placeholder="03XXXXXXXXX (reachable for delivery call)" value="{{ old('phone') }}" required>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="is_default" value="1" id="isDefault">
                    <label class="form-check-label" for="isDefault">Set as default address</label>
                </div>
                <button class="btn btn-green w-100">Save Address</button>
            </form>
        </div>
    </div>
</div>
@endsection