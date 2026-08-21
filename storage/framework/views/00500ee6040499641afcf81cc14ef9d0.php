<?php $__env->startSection('title', 'Manage Reviews'); ?>
<?php $__env->startSection('content'); ?>
<h4>Manage Reviews</h4>
<?php $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="card p-3 mb-2">
        <strong><?php echo e($review->user->name); ?></strong> on <em><?php echo e($review->plant->name); ?></em> — ⭐ <?php echo e($review->rating); ?>

        <p><?php echo e($review->comment); ?></p>
        <?php if($review->admin_reply): ?>
            <div class="bg-light p-2 rounded">Reply: <?php echo e($review->admin_reply); ?></div>
        <?php else: ?>
            <form method="POST" action="<?php echo e(route('admin.reviews.reply', $review)); ?>" class="d-flex gap-1">
                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                <input type="text" name="admin_reply" class="form-control form-control-sm" placeholder="Write a reply...">
                <button class="btn btn-sm btn-green">Reply</button>
            </form>
        <?php endif; ?>
        <form method="POST" action="<?php echo e(route('admin.reviews.destroy', $review)); ?>" class="mt-1">
            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
            <button class="btn btn-sm btn-outline-danger">Remove</button>
        </form>
    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php echo e($reviews->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\florafetch complete\florafetch\resources\views/admin/reviews/index.blade.php ENDPATH**/ ?>