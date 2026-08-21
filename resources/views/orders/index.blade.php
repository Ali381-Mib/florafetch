@extends('layouts.app')
@section('title', 'My Orders')
@section('content')
<h4 class="fw-bold mb-4"><i class="bi bi-box-seam"></i> My Orders</h4>

@forelse($orders as $order)
    <div class="cart-row d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <strong>Order #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</strong>
            <p class="text-muted small mb-0">{{ $order->created_at->format('d M Y') }}</p>
        </div>
        <span class="fw-bold">Rs. {{ number_format($order->total) }}</span>
        <span class="badge bg-success">{{ \App\Models\Order::STATUSES[$order->status] }}</span>
        <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-green">View Details</a>
    </div>
@empty
    <div class="text-center py-5">
        <i class="bi bi-inbox fs-1 text-muted"></i>
        <p class="text-muted mt-2">You haven't placed any orders yet.</p>
        <a href="{{ route('home') }}" class="btn btn-green">Start Shopping</a>
    </div>
@endforelse

<div class="mt-3">{{ $orders->links() }}</div>
@endsection
