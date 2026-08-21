@extends('layouts.app')
@section('title', 'Order #'.$order->id)
@section('content')
<h4>Order #{{ $order->id }}</h4>

<div class="card p-3 mb-3">
    <h6>Status Timeline</h6>
    <div class="d-flex justify-content-between">
        @php $statuses = array_keys(\App\Models\Order::STATUSES); $current = array_search($order->status, $statuses); @endphp
        @foreach(\App\Models\Order::STATUSES as $key => $label)
            @php $idx = array_search($key, $statuses); @endphp
            <div class="text-center">
                <div class="rounded-circle {{ $idx <= $current ? 'bg-success' : 'bg-secondary' }}" style="width:20px;height:20px;margin:auto"></div>
                <small>{{ $label }}</small>
            </div>
        @endforeach
    </div>
</div>

<div class="card p-3 mb-3">
    <h6>Items</h6>
    @foreach($order->items as $item)
        <div class="d-flex justify-content-between">
            <span>{{ $item->plant->name }} x{{ $item->quantity }}</span>
            <span>Rs. {{ number_format($item->price * $item->quantity) }}</span>
        </div>
    @endforeach
    <hr>
    <div class="d-flex justify-content-between fw-bold"><span>Total</span><span>Rs. {{ number_format($order->total) }}</span></div>
</div>

<div class="card p-3">
    <h6>Delivery Address</h6>
    <p>
        @if($order->address->name)<strong>{{ $order->address->name }}</strong><br>@endif
        {{ $order->address->address_line }}, {{ $order->address->city }} ({{ $order->address->phone }})
    </p>
    <p><strong>Delivery Date:</strong> {{ $order->delivery_date }}</p>
    <p><strong>Payment:</strong> {{ $order->paymentMethodLabel() }}</p>
</div>
@endsection
