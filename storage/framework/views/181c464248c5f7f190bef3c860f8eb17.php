<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice #<?php echo e($order->id); ?></title>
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
            <p><strong>Invoice #<?php echo e(str_pad($order->id, 6, '0', STR_PAD_LEFT)); ?></strong></p>
            <p><?php echo e($order->created_at->format('d M Y')); ?></p>
        </div>
    </div>

    <p><strong>Billed To:</strong> <?php echo e($order->user->name); ?> (<?php echo e($order->user->email); ?>)</p>
    <p><strong>Delivery Address:</strong> <?php echo e($order->address->name ? $order->address->name.' - ' : ''); ?><?php echo e($order->address->address_line); ?>, <?php echo e($order->address->city); ?> (<?php echo e($order->address->phone); ?>)</p>
    <p><strong>Payment Method:</strong> <?php echo e($order->paymentMethodLabel()); ?></p>

    <table>
        <thead>
            <tr><th>Plant</th><th>Unit Price</th><th>Qty</th><th>Subtotal</th></tr>
        </thead>
        <tbody>
        <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($item->plant->name); ?></td>
                <td>Rs. <?php echo e(number_format($item->price)); ?></td>
                <td><?php echo e($item->quantity); ?></td>
                <td>Rs. <?php echo e(number_format($item->price * $item->quantity)); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <div class="totals">
        <h3>Total: Rs. <?php echo e(number_format($order->total)); ?></h3>
    </div>

    <p style="margin-top:40px; font-size:12px; color:#777;">Thank you for shopping with FloraFetch. This invoice is payable in cash upon delivery.</p>
</body>
</html>
<?php /**PATH D:\florafetch complete\florafetch\resources\views/orders/invoice.blade.php ENDPATH**/ ?>