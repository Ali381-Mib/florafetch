<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <h4 class="fw-bold mb-4"><i class="bi bi-person-circle"></i> My Profile</h4>

            <div class="filter-card p-3 mb-3 d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white"
                     style="width:64px;height:64px;background:#2E7D32;font-size:1.5rem;flex-shrink:0;">
                    <?php echo e(strtoupper(substr($user->name, 0, 1))); ?>

                </div>
                <div>
                    <h5 class="mb-0 fw-bold"><?php echo e($user->name); ?></h5>
                    <p class="text-muted small mb-0"><i class="bi bi-envelope"></i> <?php echo e($user->email); ?></p>
                    <p class="text-muted small mb-0"><i class="bi bi-calendar3"></i> Customer since <?php echo e($user->created_at->format('d M Y')); ?></p>
                </div>
            </div>

            <div class="filter-card p-3 mb-3">
                <h6><i class="bi bi-box-seam"></i> Order Overview</h6>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <div class="p-3 rounded-3 text-center" style="background:#f0f4f0;">
                            <div class="fs-4 fw-bold"><?php echo e($orderCount); ?></div>
                            <div class="small text-muted">Total Orders</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-3 text-center" style="background:#f0f4f0;">
                            <div class="fs-4 fw-bold"><?php echo e($activeOrders); ?></div>
                            <div class="small text-muted">In Progress</div>
                        </div>
                    </div>
                </div>

                <?php $__empty_1 = true; $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                        <div>
                            <strong>Order #<?php echo e(str_pad($order->id, 6, '0', STR_PAD_LEFT)); ?></strong>
                            <p class="text-muted small mb-0"><?php echo e($order->created_at->format('d M Y')); ?> &middot; Rs. <?php echo e(number_format($order->total)); ?></p>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-success mb-1"><?php echo e(\App\Models\Order::STATUSES[$order->status]); ?></span>
                            <br>
                            <a href="<?php echo e(route('orders.show', $order)); ?>" class="small">Track Order</a>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-muted small mb-0">You haven't placed any orders yet.</p>
                <?php endif; ?>

                <?php if($orderCount > 0): ?>
                    <a href="<?php echo e(route('orders.index')); ?>" class="btn btn-outline-green btn-sm mt-3">View All Orders</a>
                <?php endif; ?>
            </div>

            <div class="filter-card p-3 mb-3">
                <h6>Profile Information</h6>
                <?php if(session('status') === 'profile-updated'): ?>
                    <div class="alert alert-success small">Saved.</div>
                <?php endif; ?>
                <form method="POST" action="<?php echo e(route('profile.update')); ?>">
                    <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                    <label class="form-label">Name</label>
                    <input type="text" name="name" value="<?php echo e(old('name', $user->name)); ?>" class="form-control mb-3" required>
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="<?php echo e(old('email', $user->email)); ?>" class="form-control mb-3" required>
                    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-danger small"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-danger small"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <button class="btn btn-green">Save</button>
                </form>
            </div>

            <div class="filter-card p-3 mb-3">
                <h6>Update Password</h6>
                <?php if(session('status') === 'password-updated'): ?>
                    <div class="alert alert-success small">Password updated.</div>
                <?php endif; ?>
                <form method="POST" action="<?php echo e(route('password.update')); ?>">
                    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                    <label class="form-label">Current Password</label>
                    <input type="password" name="current_password" class="form-control mb-3">
                    <?php $__errorArgs = ['current_password', 'updatePassword'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-danger small"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <label class="form-label">New Password</label>
                    <input type="password" name="password" class="form-control mb-3">
                    <?php $__errorArgs = ['password', 'updatePassword'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-danger small"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <label class="form-label">Confirm New Password</label>
                    <input type="password" name="password_confirmation" class="form-control mb-3">
                    <button class="btn btn-green">Update Password</button>
                </form>
            </div>

            <div class="filter-card p-3 border-danger">
                <h6 class="text-danger">Delete Account</h6>
                <p class="small text-muted">This will permanently delete your account and all its data.</p>
                <form method="POST" action="<?php echo e(route('profile.destroy')); ?>" onsubmit="return confirm('Are you sure? This cannot be undone.')">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <label class="form-label small">Enter your password to confirm</label>
                    <input type="password" name="password" class="form-control mb-3" style="max-width:300px">
                    <button class="btn btn-outline-danger">Delete Account</button>
                </form>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH D:\florafetch complete\florafetch\resources\views/profile/edit.blade.php ENDPATH**/ ?>