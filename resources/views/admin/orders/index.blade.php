@extends('layouts.app')
@section('title', 'Manage Orders')
@section('content')
<h4>Manage Orders</h4>
<table class="table bg-white">
    <thead><tr><th>#</th><th>Customer</th><th>Total</th><th>Status</th><th>Update</th></tr></thead>
    <tbody>
    @foreach($orders as $order)
        <tr>
            <td>{{ $order->id }}</td>
            <td>{{ $order->user->name }}</td>
            <td>Rs. {{ number_format($order->total) }}</td>
            <td>{{ \App\Models\Order::STATUSES[$order->status] }}</td>
            <td>
                <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="d-flex gap-1">
                    @csrf @method('PATCH')
                    <select name="status" class="form-select form-select-sm">
                        @foreach(\App\Models\Order::STATUSES as $key => $label)
                            <option value="{{ $key }}" @selected($order->status==$key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-sm btn-green">Update</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
{{ $orders->links() }}
@endsection
