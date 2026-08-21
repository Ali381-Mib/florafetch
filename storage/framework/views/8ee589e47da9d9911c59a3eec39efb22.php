<?php $__env->startSection('title', 'Your Cart'); ?>
<?php $__env->startSection('content'); ?>

<h4 class="fw-bold mb-4"><i class="bi bi-cart3"></i> Your Cart</h4>

<?php if($items->isEmpty()): ?>
    <div class="text-center py-5">
        <i class="bi bi-cart-x fs-1 text-muted"></i>
        <p class="text-muted mt-2">Your cart is empty.</p>
        <a href="<?php echo e(route('home')); ?>" class="btn btn-green"><i class="bi bi-arrow-left"></i> Browse Plants</a>
    </div>
<?php else: ?>
    <div class="row g-4">
        <div class="col-lg-8">
            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="cart-row d-flex align-items-center gap-3 flex-wrap">
                    <img src="<?php echo e($item['plant']->image_url); ?>" alt="<?php echo e($item['plant']->name); ?>">
                    <div class="flex-grow-1">
                        <h6 class="mb-1"><?php echo e($item['plant']->name); ?></h6>
                        <p class="text-muted small mb-0">Rs. <?php echo e(number_format($item['plant']->price)); ?> each</p>
                    </div>

                    <form method="POST" action="<?php echo e(route('cart.update', $item['plant'])); ?>" class="d-flex align-items-center gap-2">
                        <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                        <div class="qty-stepper">
                            <button type="button" onclick="let i=this.nextElementSibling; if(i.value>1){i.value--; this.closest('form').submit();}">−</button>
                            <input type="number" name="quantity" value="<?php echo e($item['quantity']); ?>" min="1" onchange="this.form.submit()">
                            <button type="button" onclick="let i=this.previousElementSibling; i.value=+i.value+1; this.closest('form').submit();">+</button>
                        </div>
                    </form>

                    <span class="fw-bold" style="min-width:90px; text-align:right">Rs. <?php echo e(number_format($item['subtotal'])); ?></span>

                    <form method="POST" action="<?php echo e(route('cart.remove', $item['plant'])); ?>">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="col-lg-4">
            <div class="summary-card">
                <h6 class="mb-3">Order Summary</h6>
                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="d-flex justify-content-between small mb-2 text-muted">
                        <span><?php echo e($item['plant']->name); ?> × <?php echo e($item['quantity']); ?></span>
                        <span>Rs. <?php echo e(number_format($item['subtotal'])); ?></span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <hr>
                <div class="d-flex justify-content-between fw-bold fs-5 mb-3">
                    <span>Total</span><span>Rs. <?php echo e(number_format($total)); ?></span>
                </div>
                <a href="<?php echo e(route('checkout.show')); ?>" class="btn btn-green w-100 py-2">
                    <i class="bi bi-bag-check"></i> Proceed to Checkout
                </a>
                <p class="small text-muted mt-2 mb-0 text-center"><i class="bi bi-truck"></i> Cash on Delivery available</p>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\florafetch complete\florafetch\resources\views/cart/index.blade.php ENDPATH**/ ?>