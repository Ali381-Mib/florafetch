<?php $__env->startSection('title', 'My Orders'); ?>
<?php $__env->startSection('content'); ?>
<h4 class="fw-bold mb-4"><i class="bi bi-box-seam"></i> My Orders</h4>

<?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="cart-row d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <strong>Order #<?php echo e(str_pad($order->id, 6, '0', STR_PAD_LEFT)); ?></strong>
            <p class="text-muted small mb-0"><?php echo e($order->created_at->format('d M Y')); ?></p>
        </div>
        <span class="fw-bold">Rs. <?php echo e(number_format($order->total)); ?></span>
        <span class="badge bg-success"><?php echo e(\App\Models\Order::STATUSES[$order->status]); ?></span>
        <a href="<?php echo e(route('orders.show', $order)); ?>" class="btn btn-sm btn-outline-green">View Details</a>
    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="text-center py-5">
        <i class="bi bi-inbox fs-1 text-muted"></i>
        <p class="text-muted mt-2">You haven't placed any orders yet.</p>
        <a href="<?php echo e(route('home')); ?>" class="btn btn-green">Start Shopping</a>
    </div>
<?php endif; ?>

<div class="mt-3"><?php echo e($orders->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\florafetch complete\florafetch\resources\views/orders/index.blade.php ENDPATH**/ ?>