<?php $__env->startSection('title', 'Manage Categories'); ?>
<?php $__env->startSection('content'); ?>
<h4>Manage Categories</h4>
<form method="POST" action="<?php echo e(route('admin.categories.store')); ?>" class="d-flex gap-2 mb-3">
    <?php echo csrf_field(); ?>
    <input type="text" name="name" class="form-control" placeholder="Category name (e.g. Succulents)" required>
    <button class="btn btn-green">Add</button>
</form>
<table class="table bg-white">
    <thead><tr><th>Name</th><th>Plants</th><th></th></tr></thead>
    <tbody>
    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($cat->name); ?></td>
            <td><?php echo e($cat->plants_count); ?></td>
            <td>
                <form method="POST" action="<?php echo e(route('admin.categories.destroy', $cat)); ?>" onsubmit="return confirm('Delete?')">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\florafetch complete\florafetch\resources\views/admin/categories/index.blade.php ENDPATH**/ ?>