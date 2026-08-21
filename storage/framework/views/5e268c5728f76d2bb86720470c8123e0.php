<?php $__env->startSection('title', 'Admin Dashboard'); ?>
<?php $__env->startSection('content'); ?>
<h4 class="fw-bold mb-4"><i class="bi bi-speedometer2"></i> Admin Dashboard</h4>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="admin-stat"><i class="bi bi-people"></i><small>Customers</small><h4><?php echo e($stats['total_users']); ?></h4></div></div>
    <div class="col-md-3"><div class="admin-stat green"><i class="bi bi-flower1"></i><small>Plants Listed</small><h4><?php echo e($stats['total_plants']); ?></h4></div></div>
    <div class="col-md-3"><div class="admin-stat orange"><i class="bi bi-box-seam"></i><small>Orders</small><h4><?php echo e($stats['total_orders']); ?></h4></div></div>
    <div class="col-md-3"><div class="admin-stat dark"><i class="bi bi-cash-stack"></i><small>Total Sales</small><h4>Rs. <?php echo e(number_format($stats['total_sales'])); ?></h4></div></div>
</div>

<div class="d-flex gap-2 mb-4 flex-wrap">
    <a href="<?php echo e(route('admin.plants.index')); ?>" class="btn btn-green"><i class="bi bi-flower1"></i> Manage Plants</a>
    <a href="<?php echo e(route('admin.orders.index')); ?>" class="btn btn-outline-success"><i class="bi bi-box-seam"></i> Manage Orders</a>
    <a href="<?php echo e(route('admin.reviews.index')); ?>" class="btn btn-outline-success"><i class="bi bi-star"></i> Manage Reviews</a>
    <a href="<?php echo e(route('admin.categories.index')); ?>" class="btn btn-outline-success"><i class="bi bi-tags"></i> Manage Categories</a>
</div>

<div class="checkout-section p-0">
    <h6 class="p-3 mb-0 border-bottom"><i class="bi bi-clock-history"></i> Recent Orders</h6>
    <table class="table mb-0 align-middle">
        <thead class="table-light"><tr><th>#</th><th>Customer</th><th>Total</th><th>Status</th></tr></thead>
        <tbody>
        <?php $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td>#<?php echo e(str_pad($order->id, 6, '0', STR_PAD_LEFT)); ?></td>
                <td><?php echo e($order->user->name); ?></td>
                <td>Rs. <?php echo e(number_format($order->total)); ?></td>
                <td><span class="status-pill"><?php echo e(ucfirst(str_replace('_',' ',$order->status))); ?></span></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\florafetch complete\florafetch\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>