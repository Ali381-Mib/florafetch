<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice #{{ $order->id }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; color:#222; }
        h1 { color:#5BA150; }
        table { width:100%; border-collapse: collapse; margin-top:20px; }
        th, td { border:1px solid #ddd; padding:8px; text-align:left; }
        th { background:#f0f7f0; }
        .totals { text-align:right; margin-top:10px; }
        .header { display:flex; justify-content:space-between; }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h1>🌿 FloraFetch</h1>
        <div>
            <p><strong>Invoice #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</strong></p>
            <p>{{ $order->created_at->format('d M Y') }}</p>
        </div>
    </div>

    <p><strong>Billed To:</strong> {{ $order->user->name }} ({{ $order->user->email }})</p>
    <p><strong>Delivery Address:</strong> {{ $order->address->name ? $order->address->name.' - ' : '' }}{{ $order->address->address_line }}, {{ $order->address->city }} ({{ $order->address->phone }})</p>
    <p><strong>Payment Method:</strong> {{ $order->paymentMethodLabel() }}</p>

    <table>
        <thead>
            <tr><th>Plant</th><th>Unit Price</th><th>Qty</th><th>Subtotal</th></tr>
        </thead>
        <tbody>
        @foreach($order->items as $item)
            <tr>
                <td>{{ $item->plant->name }}</td>
                <td>Rs. {{ number_format($item->price) }}</td>
                <td>{{ $item->quantity }}</td>
                <td>Rs. {{ number_format($item->price * $item->quantity) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <div class="totals">
        <h3>Total: Rs. {{ number_format($order->total) }}</h3>
    </div>

    <p style="margin-top:40px; font-size:12px; color:#777;">Thank you for shopping with FloraFetch. This invoice is payable in cash upon delivery.</p>
</body>
</html>
