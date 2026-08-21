@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('content')
<h4 class="fw-bold mb-4"><i class="bi bi-speedometer2"></i> Admin Dashboard</h4>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="admin-stat"><i class="bi bi-people"></i><small>Customers</small><h4>{{ $stats['total_users'] }}</h4></div></div>
    <div class="col-md-3"><div class="admin-stat green"><i class="bi bi-flower1"></i><small>Plants Listed</small><h4>{{ $stats['total_plants'] }}</h4></div></div>
    <div class="col-md-3"><div class="admin-stat orange"><i class="bi bi-box-seam"></i><small>Orders</small><h4>{{ $stats['total_orders'] }}</h4></div></div>
    <div class="col-md-3"><div class="admin-stat dark"><i class="bi bi-cash-stack"></i><small>Total Sales</small><h4>Rs. {{ number_format($stats['total_sales']) }}</h4></div></div>
</div>

<div class="d-flex gap-2 mb-4 flex-wrap">
    <a href="{{ route('admin.plants.index') }}" class="btn btn-green"><i class="bi bi-flower1"></i> Manage Plants</a>
    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-success"><i class="bi bi-box-seam"></i> Manage Orders</a>
    <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline-success"><i class="bi bi-star"></i> Manage Reviews</a>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-success"><i class="bi bi-tags"></i> Manage Categories</a>
</div>

<div class="checkout-section p-0">
    <h6 class="p-3 mb-0 border-bottom"><i class="bi bi-clock-history"></i> Recent Orders</h6>
    <table class="table mb-0 align-middle">
        <thead class="table-light"><tr><th>#</th><th>Customer</th><th>Total</th><th>Status</th></tr></thead>
        <tbody>
        @foreach($recentOrders as $order)
            <tr>
                <td>#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</td>
                <td>{{ $order->user->name }}</td>
                <td>Rs. {{ number_format($order->total) }}</td>
                <td><span class="status-pill">{{ ucfirst(str_replace('_',' ',$order->status)) }}</span></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection