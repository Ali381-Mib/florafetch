<?php $__env->startSection('title', 'Shop Plants'); ?>
<?php $__env->startSection('content'); ?>

<?php
    $categoryIcons = [
        'indoor' => 'bi-tree',
        'outdoor' => 'bi-sun',
        'succulents' => 'bi-flower1',
        'flowering' => 'bi-flower2',
        'medicinal' => 'bi-heart-pulse',
        'accessories' => 'bi-basket',
    ];
?>

<div class="hero-banner mb-4">
    <span class="hero-eyebrow"><i class="bi bi-stars"></i> Fresh from our nursery, daily</span>
    <h1>Bring Nature Home <i class="bi bi-flower2"></i></h1>
    <p>Healthy, hand-picked plants delivered to your door. Cash on delivery, always.</p>
    <form method="GET" class="hero-search">
        <i class="bi bi-search hero-search-icon"></i>
        <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Search for Snake Plant, Aloe Vera, Cactus...">
        <button type="submit">Search</button>
    </form>
    <div class="hero-trust">
        <span><i class="bi bi-truck"></i> Fast Delivery</span>
        <span><i class="bi bi-cash-coin"></i> Cash on Delivery</span>
        <span><i class="bi bi-flower1"></i> 30+ Plant Varieties</span>
    </div>
</div>

<div class="category-scroll mb-4">
    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('home', ['category' => $cat->slug])); ?>" class="category-pill <?php echo e(request('category')==$cat->slug ? 'active' : ''); ?>">
            <i class="bi <?php echo e($categoryIcons[$cat->slug] ?? 'bi-flower1'); ?>"></i>
            <span><?php echo e($cat->name); ?></span>
        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php if(request()->hasAny(['category','low_maintenance','pet_friendly','min_price','max_price','q'])): ?>
        <a href="<?php echo e(route('home')); ?>" class="category-pill"><i class="bi bi-x-circle"></i> Clear filters</a>
    <?php endif; ?>
</div>

<div class="row g-4">
    <div class="col-lg-3">
        <form method="GET" class="filter-card p-3 mb-3">
            <h6 class="d-flex align-items-center gap-2"><i class="bi bi-sliders"></i> Filters</h6>
            <input type="hidden" name="q" value="<?php echo e(request('q')); ?>">

            <label class="form-label">Category</label>
            <select name="category" class="form-select form-select-sm">
                <option value="">All</option>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($c->slug); ?>" <?php if(request('category')==$c->slug): echo 'selected'; endif; ?>><?php echo e($c->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>

            <div class="form-check mt-3">
                <input class="form-check-input" type="checkbox" name="low_maintenance" value="1" id="lm" <?php if(request('low_maintenance')): echo 'checked'; endif; ?>>
                <label class="form-check-label" for="lm">Low Maintenance</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="pet_friendly" value="1" id="pf" <?php if(request('pet_friendly')): echo 'checked'; endif; ?>>
                <label class="form-check-label" for="pf">Pet Friendly</label>
            </div>

            <label class="form-label">Price Range (Rs.)</label>
            <div class="d-flex gap-2">
                <input type="number" name="min_price" placeholder="Min" value="<?php echo e(request('min_price')); ?>" class="form-control form-control-sm">
                <input type="number" name="max_price" placeholder="Max" value="<?php echo e(request('max_price')); ?>" class="form-control form-control-sm">
            </div>

            <label class="form-label">Growth Rate</label>
            <select name="growth_rate" class="form-select form-select-sm">
                <option value="">Any</option>
                <?php $__currentLoopData = ['Slow','Medium','Fast']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($g); ?>" <?php if(request('growth_rate')==$g): echo 'selected'; endif; ?>><?php echo e($g); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>

            <button class="btn btn-green btn-sm w-100 mt-3"><i class="bi bi-funnel"></i> Apply Filters</button>
        </form>
    </div>

    <div class="col-lg-9">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <p class="text-muted mb-0"><?php echo e($plants->total()); ?> plants found</p>
        </div>

        <div class="row g-3">
            <?php $__empty_1 = true; $__currentLoopData = $plants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="col-6 col-md-4">
                    <div class="product-card">
                        <a href="<?php echo e(route('plants.show', $plant)); ?>" class="img-wrap d-block">
                            <img src="<?php echo e($plant->image_url); ?>" alt="<?php echo e($plant->name); ?>" loading="lazy">
                            <?php if($plant->stock <= 5 && $plant->stock > 0): ?>
                                <span class="badge-stock">Only <?php echo e($plant->stock); ?> left</span>
                            <?php elseif($plant->stock == 0): ?>
                                <span class="badge-stock" style="background:#c62828">Out of stock</span>
                            <?php endif; ?>
                            <?php if($plant->pet_friendly): ?>
                                <span class="badge-pet"><i class="bi bi-heart-fill"></i> Pet Safe</span>
                            <?php endif; ?>
                        </a>
                        <div class="body">
                            <span class="cat-tag"><?php echo e($plant->category->name); ?></span>
                            <a href="<?php echo e(route('plants.show', $plant)); ?>" class="text-decoration-none text-dark">
                                <h6><?php echo e($plant->name); ?></h6>
                            </a>
                            <div class="stars mb-1">
                                <?php $avg = $plant->averageRating(); ?>
                                <?php for($i=1; $i<=5; $i++): ?>
                                    <i class="bi <?php echo e($i <= round($avg) ? 'bi-star-fill' : 'bi-star'); ?>"></i>
                                <?php endfor; ?>
                                <span class="text-muted small">(<?php echo e($plant->reviews->count()); ?>)</span>
                            </div>
                            <div class="price-row">
                                <span class="price-tag"><small>Rs.</small><?php echo e(number_format($plant->price)); ?></span>
                                <form method="POST" action="<?php echo e(route('cart.add', $plant)); ?>">
                                    <?php echo csrf_field(); ?>
                                    <button class="btn-add-cart" <?php if($plant->stock < 1): echo 'disabled'; endif; ?> title="Add to cart">
                                        <i class="bi bi-cart-plus"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-12 text-center py-5">
                    <i class="bi bi-emoji-frown fs-1 text-muted"></i>
                    <p class="text-muted mt-2">No plants match your filters. Try clearing them.</p>
                </div>
            <?php endif; ?>
        </div>
        <div class="mt-4"><?php echo e($plants->links()); ?></div>
    </div>
</div>

<div class="row text-center g-3 my-5 py-4 reveal" style="background:#fff;border-radius:16px;">
    <div class="col-6 col-md-3">
        <h3 class="fw-bold text-success mb-0"><?php echo e(\App\Models\Plant::count()); ?>+</h3>
        <p class="text-muted small mb-0">Plant Varieties</p>
    </div>
    <div class="col-6 col-md-3">
        <h3 class="fw-bold text-success mb-0">2,500+</h3>
        <p class="text-muted small mb-0">Happy Customers</p>
    </div>
    <div class="col-6 col-md-3">
        <h3 class="fw-bold text-success mb-0">100%</h3>
        <p class="text-muted small mb-0">Cash on Delivery</p>
    </div>
    <div class="col-6 col-md-3">
        <h3 class="fw-bold text-success mb-0">24-48h</h3>
        <p class="text-muted small mb-0">Fast Delivery</p>
    </div>
</div>

<h5 class="text-center fw-bold mb-4 reveal">What Our Customers Say</h5>
<div class="row g-3 mb-5 reveal">
    <div class="col-md-4">
        <div class="filter-card p-4 h-100">
            <div class="stars mb-2"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
            <p class="small">"My Snake Plant arrived in perfect condition and the delivery guy was super careful with it. Ordering again!"</p>
            <p class="fw-semibold small mb-0">— Ayesha, Lahore</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="filter-card p-4 h-100">
            <div class="stars mb-2"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
            <p class="small">"Loved being able to pay cash on delivery. The plant was healthier than what I've seen in local nurseries."</p>
            <p class="fw-semibold small mb-0">— Bilal, Karachi</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="filter-card p-4 h-100">
            <div class="stars mb-2"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star"></i></div>
            <p class="small">"Great variety of succulents, easy checkout, and the order tracking made me feel confident about delivery."</p>
            <p class="fw-semibold small mb-0">— Hina, Islamabad</p>
        </div>
    </div>
</div>

<div class="rounded-4 p-5 text-center text-white mb-4 reveal" style="background:linear-gradient(120deg,#5BA150,#3f7836);">
    <h5 class="fw-bold">Get 10% Off Your First Order</h5>
    <p class="small mb-3 opacity-75">Subscribe for plant care tips and exclusive deals.</p>
    <form class="d-flex justify-content-center gap-2 flex-wrap" onsubmit="event.preventDefault(); this.querySelector('button').innerHTML='<i class=\'bi bi-check2\'></i> Subscribed!';">
        <input type="email" placeholder="Enter your email" class="form-control" style="max-width:280px" required>
        <button class="btn btn-accent px-4">Subscribe</button>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\florafetch complete\florafetch\resources\views/plants/index.blade.php ENDPATH**/ ?>