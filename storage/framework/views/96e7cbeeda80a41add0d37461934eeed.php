<?php $__env->startSection('title', 'Order #'.$order->id); ?>
<?php $__env->startSection('content'); ?>
<h4>Order #<?php echo e($order->id); ?></h4>

<div class="card p-3 mb-3">
    <h6>Status Timeline</h6>
    <div class="d-flex justify-content-between">
        <?php $statuses = array_keys(\App\Models\Order::STATUSES); $current = array_search($order->status, $statuses); ?>
        <?php $__currentLoopData = \App\Models\Order::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $idx = array_search($key, $statuses); ?>
            <div class="text-center">
                <div class="rounded-circle <?php echo e($idx <= $current ? 'bg-success' : 'bg-secondary'); ?>" style="width:20px;height:20px;margin:auto"></div>
                <small><?php echo e($label); ?></small>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>

<div class="card p-3 mb-3">
    <h6>Items</h6>
    <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="d-flex justify-content-between">
            <span><?php echo e($item->plant->name); ?> x<?php echo e($item->quantity); ?></span>
            <span>Rs. <?php echo e(number_format($item->price * $item->quantity)); ?></span>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <hr>
    <div class="d-flex justify-content-between fw-bold"><span>Total</span><span>Rs. <?php echo e(number_format($order->total)); ?></span></div>
</div>

<div class="card p-3">
    <h6>Delivery Address</h6>
    <p>
        <?php if($order->address->name): ?><strong><?php echo e($order->address->name); ?></strong><br><?php endif; ?>
        <?php echo e($order->address->address_line); ?>, <?php echo e($order->address->city); ?> (<?php echo e($order->address->phone); ?>)
    </p>
    <p><strong>Delivery Date:</strong> <?php echo e($order->delivery_date); ?></p>
    <p><strong>Payment:</strong> <?php echo e($order->paymentMethodLabel()); ?></p>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\florafetch complete\florafetch\resources\views/orders/show.blade.php ENDPATH**/ ?>