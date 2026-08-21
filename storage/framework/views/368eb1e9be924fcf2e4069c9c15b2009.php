<?php $__env->startSection('title', $plant->name); ?>
<?php $__env->startSection('content'); ?>

<nav class="small text-muted mb-3">
    <a href="<?php echo e(route('home')); ?>" class="text-decoration-none">Shop</a> /
    <a href="<?php echo e(route('home', ['category' => $plant->category->slug])); ?>" class="text-decoration-none"><?php echo e($plant->category->name); ?></a> /
    <span><?php echo e($plant->name); ?></span>
</nav>

<div class="row g-4">
    <div class="col-md-5">
        <div class="checkout-section p-0 overflow-hidden position-relative">
            <div style="height:420px; background:#f0f4f0;" class="d-flex align-items-center justify-content-center">
                <img src="<?php echo e($plant->image_url); ?>" class="w-100 h-100" style="object-fit:contain">
            </div>
            <?php if($plant->stock < 1): ?>
                <span class="badge-stock" style="background:#c94f4f;">Out of Stock</span>
            <?php elseif($plant->stock <= 5): ?>
                <span class="badge-stock">Only <?php echo e($plant->stock); ?> left</span>
            <?php endif; ?>
            <?php if($plant->pet_friendly): ?>
                <span class="badge-pet"><i class="bi bi-heart-fill"></i> Pet Friendly</span>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-md-7">
        <div class="checkout-section">
            <span class="cat-tag"><?php echo e($plant->category->name); ?></span>
            <h2 class="fw-bold mb-1"><?php echo e($plant->name); ?></h2>
            <p class="text-muted fst-italic mb-2"><?php echo e($plant->botanical_name); ?></p>

            <div class="stars mb-3">
                <?php $avg = $plant->averageRating(); ?>
                <?php for($i=1; $i<=5; $i++): ?>
                    <i class="bi <?php echo e($i <= round($avg) ? 'bi-star-fill' : 'bi-star'); ?>"></i>
                <?php endfor; ?>
                <span class="text-muted small ms-1"><?php echo e($avg); ?> (<?php echo e($plant->reviews->count()); ?> reviews)</span>
            </div>

            <h3 class="price-tag mb-3">Rs. <?php echo e(number_format($plant->price)); ?></h3>
            <p class="text-muted"><?php echo e($plant->description); ?></p>

            <div class="row g-2 my-3">
                <div class="col-6"><div class="spec-pill"><i class="bi bi-arrows-expand"></i><div><small>Size</small><strong><?php echo e(ucfirst($plant->size)); ?></strong></div></div></div>
                <div class="col-6"><div class="spec-pill"><i class="bi bi-sun"></i><div><small>Sunlight</small><strong><?php echo e($plant->sunlight ?? 'N/A'); ?></strong></div></div></div>
                <div class="col-6"><div class="spec-pill"><i class="bi bi-droplet"></i><div><small>Watering</small><strong><?php echo e($plant->watering_frequency ?? 'N/A'); ?></strong></div></div></div>
                <div class="col-6"><div class="spec-pill"><i class="bi bi-flower2"></i><div><small>Soil</small><strong><?php echo e($plant->soil_type ?? 'N/A'); ?></strong></div></div></div>
                <div class="col-6"><div class="spec-pill"><i class="bi bi-thermometer-half"></i><div><small>Temperature</small><strong><?php echo e($plant->temperature_range ?? 'N/A'); ?></strong></div></div></div>
                <div class="col-6"><div class="spec-pill"><i class="bi bi-graph-up"></i><div><small>Growth</small><strong><?php echo e($plant->growth_rate ?? 'N/A'); ?></strong></div></div></div>
                <div class="col-6"><div class="spec-pill"><i class="bi bi-box-seam"></i><div><small>Stock</small><strong><?php echo e($plant->stock); ?> available</strong></div></div></div>
            </div>

            <hr class="my-3">

            <form method="POST" action="<?php echo e(route('cart.add', $plant)); ?>" id="plant-action-form" class="d-flex align-items-center gap-2 flex-wrap">
                <?php echo csrf_field(); ?>
                <div class="qty-stepper">
                    <button type="button" onclick="const i=this.nextElementSibling; if(i.value>1) i.value--">−</button>
                    <input type="number" name="quantity" value="1" min="1" max="<?php echo e($plant->stock); ?>">
                    <button type="button" onclick="const i=this.previousElementSibling; if(+i.value<<?php echo e($plant->stock); ?>) i.value++">+</button>
                </div>
                <button type="submit" formaction="<?php echo e(route('cart.add', $plant)); ?>" class="btn btn-outline-green py-2 flex-fill" <?php if($plant->stock < 1): echo 'disabled'; endif; ?>>
                    <i class="bi bi-cart-plus"></i> <?php echo e($plant->stock < 1 ? 'Out of Stock' : 'Add to Cart'); ?>

                </button>
                <button type="submit" formaction="<?php echo e(route('cart.buyNow', $plant)); ?>" class="btn btn-accent py-2 flex-fill" <?php if($plant->stock < 1): echo 'disabled'; endif; ?>>
                    <i class="bi bi-lightning-charge-fill"></i> Buy Now
                </button>
            </form>
        </div>

        <?php if($related->count()): ?>
            <div class="checkout-section">
                <h6><i class="bi bi-stars"></i> Frequently bought with</h6>
                <div class="d-flex gap-2 flex-wrap">
                    <?php $__currentLoopData = $related; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('plants.show', $r)); ?>" class="plant-pill">
                            <img src="<?php echo e($r->image_url); ?>" alt="<?php echo e($r->name); ?>">
                            <?php echo e($r->name); ?>

                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="checkout-section mt-2">
    <h6><i class="bi bi-chat-square-text"></i> Reviews</h6>

    <?php if(auth()->guard()->check()): ?>
        <form method="POST" action="<?php echo e(route('reviews.store', $plant)); ?>" enctype="multipart/form-data" class="filter-card p-3 mb-4">
            <?php echo csrf_field(); ?>
            <label class="form-label d-block">Your Rating</label>
            <div class="star-input mb-2">
                <input type="radio" name="rating" value="5" id="star5"><label for="star5"><i class="bi bi-star-fill"></i></label>
                <input type="radio" name="rating" value="4" id="star4"><label for="star4"><i class="bi bi-star-fill"></i></label>
                <input type="radio" name="rating" value="3" id="star3"><label for="star3"><i class="bi bi-star-fill"></i></label>
                <input type="radio" name="rating" value="2" id="star2"><label for="star2"><i class="bi bi-star-fill"></i></label>
                <input type="radio" name="rating" value="1" id="star1"><label for="star1"><i class="bi bi-star-fill"></i></label>
            </div>
            <label class="form-label">Comment</label>
            <textarea name="comment" class="form-control mb-2" rows="2"></textarea>
            <label class="form-label">Photo of your plant (optional)</label>
            <input type="file" name="photo" class="form-control mb-2">
            <button class="btn btn-green btn-sm"><i class="bi bi-send"></i> Submit Review</button>
        </form>
    <?php endif; ?>

    <?php $__empty_1 = true; $__currentLoopData = $plant->reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="cart-row">
            <div class="d-flex justify-content-between">
                <strong><?php echo e($review->user->name); ?></strong>
                <span class="stars">
                    <?php for($i=1; $i<=5; $i++): ?><i class="bi <?php echo e($i <= $review->rating ? 'bi-star-fill' : 'bi-star'); ?>"></i><?php endfor; ?>
                </span>
            </div>
            <p class="mb-1 mt-1"><?php echo e($review->comment); ?></p>
            <?php if($review->photo): ?>
                <img src="<?php echo e(asset('storage/'.$review->photo)); ?>" style="max-width:150px" class="rounded mb-1">
            <?php endif; ?>
            <?php if($review->admin_reply): ?>
                <div class="bg-light p-2 rounded mt-1 small"><strong>FloraFetch Team:</strong> <?php echo e($review->admin_reply); ?></div>
            <?php endif; ?>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="text-muted mb-0">No reviews yet — be the first!</p>
    <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\florafetch complete\florafetch\resources\views/plants/show.blade.php ENDPATH**/ ?>