<?php $__env->startSection('title', 'Checkout'); ?>
<?php $__env->startSection('content'); ?>

<h4 class="fw-bold mb-4"><i class="bi bi-bag-check"></i> Checkout</h4>

<div class="checkout-steps mb-4">
    <div class="checkout-step done"><span class="step-num"><i class="bi bi-check-lg"></i></span> Cart</div>
    <div class="checkout-step-line"></div>
    <div class="checkout-step active"><span class="step-num">2</span> Checkout</div>
    <div class="checkout-step-line"></div>
    <div class="checkout-step"><span class="step-num">3</span> Confirmation</div>
</div>

<?php if($errors->any()): ?>
    <div class="alert alert-danger">
        <strong>Please fix the following before placing your order:</strong>
        <ul class="mb-0">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" action="<?php echo e(route('checkout.store')); ?>">
    <?php echo csrf_field(); ?>
    <div class="row g-4">
        <div class="col-md-7 order-2 order-md-1">
            <div class="checkout-section">
                <h6><i class="bi bi-geo-alt"></i> Delivery Address</h6>
                <?php $__currentLoopData = $addresses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $addr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="form-check option-check">
                        <input class="form-check-input" type="radio" name="address_id" value="<?php echo e($addr->id); ?>" id="addr<?php echo e($addr->id); ?>">
                        <label class="form-check-label" for="addr<?php echo e($addr->id); ?>">
                            <strong><?php echo e($addr->label); ?></strong><?php echo e($addr->name ? ' ('.$addr->name.')' : ''); ?>: <?php echo e($addr->address_line); ?>, <?php echo e($addr->city); ?> (<?php echo e($addr->phone); ?>)
                        </label>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <hr>
                <p class="small text-muted mb-2">Or add a new address:</p>
                <input type="text" name="new_name" placeholder="Recipient full name" class="form-control mb-2">
                <input type="text" name="new_address_line" placeholder="Address line" class="form-control mb-2">
                <div class="row g-2">
                    <div class="col-6"><input type="text" name="new_city" placeholder="City" class="form-control"></div>
                    <div class="col-6"><input type="text" name="new_phone" placeholder="Phone" class="form-control"></div>
                </div>
            </div>

            <div class="checkout-section">
                <h6><i class="bi bi-calendar-check"></i> Delivery Details</h6>
                <label class="form-label">Estimated Delivery Date</label>
                <div class="delivery-date-box">
                    <i class="bi bi-truck"></i>
                    <div>
                        <strong><?php echo e(\Carbon\Carbon::now()->addDays(3)->format('d M Y')); ?></strong>
                        <span>Auto-calculated (3 days from order date) — no need to enter manually</span>
                    </div>
                </div>
                <label class="form-label">Special Instructions</label>
                <textarea name="instructions" class="form-control" placeholder="e.g. handle delicate plants with care" rows="2"></textarea>
            </div>

            <div class="checkout-section">
                <h6><i class="bi bi-cash-coin"></i> Payment Method</h6>

                <div class="form-check option-check">
                    <input class="form-check-input" type="radio" name="payment_method" value="cod" id="pm_cod" checked>
                    <label class="form-check-label d-flex align-items-center gap-2" for="pm_cod">
                        <i class="bi bi-cash"></i> Cash on Delivery
                    </label>
                </div>
                <div class="form-check option-check">
                    <input class="form-check-input" type="radio" name="payment_method" value="jazzcash" id="pm_jazzcash" onclick="showWallet('jazzcash')">
                    <label class="form-check-label d-flex align-items-center gap-2" for="pm_jazzcash">
                        <i class="bi bi-phone"></i> JazzCash
                    </label>
                </div>
                <div class="form-check option-check">
                    <input class="form-check-input" type="radio" name="payment_method" value="easypaisa" id="pm_easypaisa" onclick="showWallet('easypaisa')">
                    <label class="form-check-label d-flex align-items-center gap-2" for="pm_easypaisa">
                        <i class="bi bi-phone"></i> EasyPaisa
                    </label>
                </div>
                <div class="form-check option-check">
                    <input class="form-check-input" type="radio" name="payment_method" value="card" id="pm_card" onclick="showWallet('card')">
                    <label class="form-check-label d-flex align-items-center gap-2" for="pm_card">
                        <i class="bi bi-credit-card"></i> Debit / Credit Card
                    </label>
                </div>

                <div id="wallet_fields" style="display:none" class="wallet-panel">
                    <div id="wallet_number_field">
                        <label class="form-label small">Mobile Account Number</label>
                        <input type="text" name="wallet_number" class="form-control mb-2" placeholder="03XXXXXXXXX">
                    </div>
                    <div id="card_fields" style="display:none">
                        <label class="form-label small">Card Number</label>
                        <input type="text" name="card_number" class="form-control mb-2" placeholder="1234 5678 9012 3456" maxlength="19">
                        <div class="row g-2">
                            <div class="col-6"><input type="text" name="card_expiry" class="form-control" placeholder="MM/YY"></div>
                            <div class="col-6"><input type="text" name="card_cvv" class="form-control" placeholder="CVV"></div>
                        </div>
                    </div>
                    <p class="small text-muted mb-0"><i class="bi bi-info-circle"></i> Demo checkout — no real transaction is processed.</p>
                </div>
            </div>
        </div>

        <div class="col-md-5 order-1 order-md-2">
            <div class="summary-card checkout-summary" style="position: sticky; top: 20px;">
                <h6 class="mb-3"><i class="bi bi-receipt"></i> Order Summary</h6>
                <?php $__currentLoopData = $plants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="d-flex justify-content-between small mb-2">
                        <span><?php echo e($plant->name); ?> × <?php echo e($cart[$plant->id]); ?></span>
                        <span>Rs. <?php echo e(number_format($plant->price * $cart[$plant->id])); ?></span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <hr>
                <div class="d-flex justify-content-between fw-bold fs-5 mb-3">
                    <span>Total</span><span>Rs. <?php echo e(number_format($total)); ?></span>
                </div>
                <button class="btn btn-green w-100 py-2"><i class="bi bi-check-circle"></i> Place Order</button>
            </div>
        </div>
    </div>
</form>

<script>
function showWallet(type) {
    document.getElementById('wallet_fields').style.display = 'block';
    document.getElementById('wallet_number_field').style.display = (type === 'card') ? 'none' : 'block';
    document.getElementById('card_fields').style.display = (type === 'card') ? 'block' : 'none';
}
document.getElementById('pm_cod').addEventListener('click', function() {
    document.getElementById('wallet_fields').style.display = 'none';
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\florafetch complete\florafetch\resources\views/cart/checkout.blade.php ENDPATH**/ ?>