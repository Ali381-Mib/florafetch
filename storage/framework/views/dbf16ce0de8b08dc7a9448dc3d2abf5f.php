<?php $__env->startSection('title', 'My Addresses'); ?>
<?php $__env->startSection('content'); ?>

<h4 class="fw-bold mb-4"><i class="bi bi-geo-alt"></i> My Delivery Addresses</h4>

<?php if(session('status')): ?>
    <div class="alert alert-success py-2 small"><?php echo e(session('status')); ?></div>
<?php endif; ?>
<?php if(session('error')): ?>
    <div class="alert alert-danger py-2 small"><?php echo e(session('error')); ?></div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-7">
        <?php $__empty_1 = true; $__currentLoopData = $addresses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $addr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="cart-row d-flex justify-content-between align-items-start flex-wrap gap-2">
                <div>
                    <strong><?php echo e($addr->label); ?></strong>
                    <?php if($addr->is_default): ?><span class="badge bg-success ms-2">Default</span><?php endif; ?>
                    <p class="mb-0 small mt-1"><i class="bi bi-person"></i> <?php echo e($addr->name); ?></p>
                    <p class="mb-0 text-muted small"><?php echo e($addr->address_line); ?>, <?php echo e($addr->city); ?></p>
                    <p class="mb-0 text-muted small"><i class="bi bi-telephone"></i> <?php echo e($addr->phone); ?></p>
                </div>
                <div class="d-flex gap-2">
                    <?php if(!$addr->is_default): ?>
                        <form method="POST" action="<?php echo e(route('addresses.default', $addr)); ?>">
                            <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                            <button class="btn btn-sm btn-outline-green">Set Default</button>
                        </form>
                    <?php endif; ?>
                    <form method="POST" action="<?php echo e(route('addresses.destroy', $addr)); ?>" onsubmit="return confirm('Remove this address?')">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="text-center py-5">
                <i class="bi bi-geo fs-1 text-muted"></i>
                <p class="text-muted mt-2">No saved addresses yet. Add one to make checkout faster.</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="col-lg-5">
        <div class="filter-card p-3">
            <h6><i class="bi bi-plus-circle"></i> Add New Address</h6>
            <?php if($errors->any()): ?>
                <div class="alert alert-danger py-2 small">
                    <ul class="mb-0 ps-3">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>
            <form method="POST" action="<?php echo e(route('addresses.store')); ?>">
                <?php echo csrf_field(); ?>
                <label class="form-label">Recipient Name</label>
                <input type="text" name="name" class="form-control mb-2" placeholder="Full name of person receiving delivery" value="<?php echo e(old('name')); ?>" required>
                <label class="form-label">Label</label>
                <select name="label" class="form-select mb-2">
                    <option>Home</option>
                    <option>Office</option>
                    <option>Other</option>
                </select>
                <label class="form-label">Address</label>
                <input type="text" name="address_line" class="form-control mb-2" placeholder="House #, street, area" value="<?php echo e(old('address_line')); ?>" required>
                <label class="form-label">City</label>
                <input type="text" name="city" class="form-control mb-2" value="<?php echo e(old('city')); ?>" required>
                <label class="form-label">Active Phone Number</label>
                <input type="text" name="phone" class="form-control mb-2" placeholder="03XXXXXXXXX (reachable for delivery call)" value="<?php echo e(old('phone')); ?>" required>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="is_default" value="1" id="isDefault">
                    <label class="form-check-label" for="isDefault">Set as default address</label>
                </div>
                <button class="btn btn-green w-100">Save Address</button>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\florafetch complete\florafetch\resources\views/addresses/index.blade.php ENDPATH**/ ?>