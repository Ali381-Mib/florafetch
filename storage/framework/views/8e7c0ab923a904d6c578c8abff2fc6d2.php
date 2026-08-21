<?php $__env->startSection('title', 'Order Confirmed'); ?>
<?php $__env->startSection('content'); ?>

<div class="text-center mb-4">
    <div class="success-badge"><i class="bi bi-check-lg"></i></div>
    <h3 class="fw-bold mt-3">Thank you! Your order is confirmed.</h3>
    <p class="text-muted">A confirmation has been placed for Order #<?php echo e($order->id); ?></p>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="checkout-section mb-3">
            <div class="d-flex justify-content-between mb-2 flex-wrap gap-2">
                <span><strong>Order Number:</strong> #<?php echo e(str_pad($order->id, 6, '0', STR_PAD_LEFT)); ?></span>
                <span><strong>Date:</strong> <?php echo e($order->created_at->format('d M Y, h:i A')); ?></span>
            </div>
            <div class="d-flex justify-content-between mb-3 flex-wrap gap-2">
                <span><strong>Payment Method:</strong> <?php echo e($order->paymentMethodLabel()); ?></span>
                <span><strong>Estimated Delivery:</strong> <?php echo e(\Carbon\Carbon::parse($order->delivery_date)->format('d M Y')); ?></span>
            </div>
            <hr>

            <h6><i class="bi bi-geo-alt"></i> Delivery Address</h6>
            <p class="mb-3">
                <?php if($order->address->name): ?><strong><?php echo e($order->address->name); ?></strong><br><?php endif; ?>
                <?php echo e($order->address->address_line); ?>, <?php echo e($order->address->city); ?> (<?php echo e($order->address->phone); ?>)
            </p>

            <h6><i class="bi bi-receipt"></i> Order Summary</h6>
            <table class="table table-sm align-middle">
                <thead class="table-light"><tr><th>Plant</th><th>Qty</th><th class="text-end">Subtotal</th></tr></thead>
                <tbody>
                <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($item->plant->name); ?></td>
                        <td><?php echo e($item->quantity); ?></td>
                        <td class="text-end">Rs. <?php echo e(number_format($item->price * $item->quantity)); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
                <tfoot>
                    <tr class="fw-bold">
                        <td colspan="2">Total</td>
                        <td class="text-end">Rs. <?php echo e(number_format($order->total)); ?></td>
                    </tr>
                </tfoot>
            </table>

            <?php if($order->instructions): ?>
                <p class="small text-muted mb-0"><strong>Delivery instructions:</strong> <?php echo e($order->instructions); ?></p>
            <?php endif; ?>
        </div>

        <div class="d-flex gap-2 justify-content-center flex-wrap">
            <a href="<?php echo e(route('orders.invoice', $order)); ?>" class="btn btn-outline-secondary" target="_blank"><i class="bi bi-download"></i> Download Invoice</a>
            <a href="<?php echo e(route('orders.show', $order)); ?>" class="btn btn-outline-success"><i class="bi bi-truck"></i> Track This Order</a>
            <a href="<?php echo e(route('home')); ?>" class="btn btn-green"><i class="bi bi-shop"></i> Continue Shopping</a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\florafetch complete\florafetch\resources\views/orders/confirmation.blade.php ENDPATH**/ ?>