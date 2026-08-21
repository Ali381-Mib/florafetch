@extends('layouts.app')
@section('title', 'Order Confirmed')
@section('content')

<div class="text-center mb-4">
    <div class="success-badge"><i class="bi bi-check-lg"></i></div>
    <h3 class="fw-bold mt-3">Thank you! Your order is confirmed.</h3>
    <p class="text-muted">A confirmation has been placed for Order #{{ $order->id }}</p>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="checkout-section mb-3">
            <div class="d-flex justify-content-between mb-2 flex-wrap gap-2">
                <span><strong>Order Number:</strong> #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</span>
                <span><strong>Date:</strong> {{ $order->created_at->format('d M Y, h:i A') }}</span>
            </div>
            <div class="d-flex justify-content-between mb-3 flex-wrap gap-2">
                <span><strong>Payment Method:</strong> {{ $order->paymentMethodLabel() }}</span>
                <span><strong>Estimated Delivery:</strong> {{ \Carbon\Carbon::parse($order->delivery_date)->format('d M Y') }}</span>
            </div>
            <hr>

            <h6><i class="bi bi-geo-alt"></i> Delivery Address</h6>
            <p class="mb-3">
                @if($order->address->name)<strong>{{ $order->address->name }}</strong><br>@endif
                {{ $order->address->address_line }}, {{ $order->address->city }} ({{ $order->address->phone }})
            </p>

            <h6><i class="bi bi-receipt"></i> Order Summary</h6>
            <table class="table table-sm align-middle">
                <thead class="table-light"><tr><th>Plant</th><th>Qty</th><th class="text-end">Subtotal</th></tr></thead>
                <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->plant->name }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td class="text-end">Rs. {{ number_format($item->price * $item->quantity) }}</td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot>
                    <tr class="fw-bold">
                        <td colspan="2">Total</td>
                        <td class="text-end">Rs. {{ number_format($order->total) }}</td>
                    </tr>
                </tfoot>
            </table>

            @if($order->instructions)
                <p class="small text-muted mb-0"><strong>Delivery instructions:</strong> {{ $order->instructions }}</p>
            @endif
        </div>

        <div class="d-flex gap-2 justify-content-center flex-wrap">
            <a href="{{ route('orders.invoice', $order) }}" class="btn btn-outline-secondary" target="_blank"><i class="bi bi-download"></i> Download Invoice</a>
            <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-success"><i class="bi bi-truck"></i> Track This Order</a>
            <a href="{{ route('home') }}" class="btn btn-green"><i class="bi bi-shop"></i> Continue Shopping</a>
        </div>
    </div>
</div>
@endsection