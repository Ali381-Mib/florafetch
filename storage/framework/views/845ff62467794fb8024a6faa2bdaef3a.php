<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', 'FloraFetch'); ?> - FloraFetch</title>
    <style>
        @font-face { font-family:'Poppins'; src:url('/fonts/Poppins-Regular.ttf'); font-weight:400; }
        @font-face { font-family:'Poppins'; src:url('/fonts/Poppins-Medium.ttf'); font-weight:500; }
        @font-face { font-family:'Poppins'; src:url('/fonts/Poppins-SemiBold.ttf'); font-weight:600; }
        @font-face { font-family:'Poppins'; src:url('/fonts/Poppins-Bold.ttf'); font-weight:700; }
</style>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <style>
        :root {
            --brand: #5BA150;
            --brand-dark: #3f7836;
            --brand-light: #eaf5e8;
            --accent: #ff9800;
            --text-dark: #1b1f1a;
            --radius: 14px;
        }
        * { font-family: 'Poppins', sans-serif; }
        body { background: #f4f7f4 url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI2MCIgaGVpZ2h0PSI2MCI+PGNpcmNsZSBjeD0iMzAiIGN5PSIzMCIgcj0iMS41IiBmaWxsPSIjZTBlOGUwIi8+PC9zdmc+') repeat; color: var(--text-dark); }

        .site-navbar {
            background: rgba(255,255,255,0.92); backdrop-filter: blur(8px);
            box-shadow: 0 2px 14px rgba(24,60,20,0.07); border-bottom:1px solid #eef1ee;
            position: sticky; top: 0; z-index: 1000; padding: 12px 0;
        }
        .navbar-brand {
            font-weight:800; color:var(--brand-dark) !important; font-size:1.4rem;
            display:flex; align-items:center; gap:8px; text-decoration:none;
        }
        .navbar-brand i {
            background:var(--brand-light); color:var(--brand); width:34px; height:34px;
            border-radius:9px; display:flex; align-items:center; justify-content:center; font-size:1.05rem;
        }
        .nav-link-icon {
            color: #566056; text-decoration:none; display:flex; align-items:center; gap:6px;
            font-weight:600; font-size:0.9rem; position:relative; padding:8px 12px; border-radius:999px;
            transition: all .15s ease;
        }
        .nav-link-icon:hover { color: var(--brand-dark); background:var(--brand-light); }
        .nav-link-icon.active { color: var(--brand-dark); background:var(--brand-light); }
        .nav-link-icon.profile-chip { background:#f4f7f4; }
        .cart-badge {
            position:absolute; top:2px; right:2px; background:var(--accent); color:#fff;
            font-size:0.62rem; font-weight:700; border-radius:50%; width:17px; height:17px;
            display:flex; align-items:center; justify-content:center; box-shadow:0 0 0 2px #fff;
        }

        .btn-green {
            background: var(--brand); color:#fff; border-color:var(--brand);
            font-weight:600; border-radius:8px; padding:8px 18px; transition: all .15s ease;
        }
        .btn-green:hover { background:var(--brand-dark); color:#fff; border-color:var(--brand-dark); transform: translateY(-1px); }
        .btn-outline-green {
            background:#fff; color:var(--brand); border:1.5px solid var(--brand);
            font-weight:600; border-radius:8px; padding:7px 16px;
        }
        .btn-outline-green:hover { background:var(--brand-light); color:var(--brand-dark); }
        .btn-accent { background:var(--accent); color:#fff; border-color:var(--accent); font-weight:700; border-radius:8px; }
        .btn-accent:hover { background:#e68900; color:#fff; }

        .hero-banner {
            position:relative; min-height: 380px; border-radius: var(--radius); overflow:hidden;
            background: linear-gradient(125deg, rgba(15,45,22,0.75), rgba(20,60,30,0.5)),
                        url('<?php echo e(asset('images/hero-plants-v2.svg')); ?>') center/cover no-repeat,
                        url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI4MCIgaGVpZ2h0PSI4MCI+PHBhdGggZD0iTTQwIDE1YzEwIDAgMTggOCAxOCAxOHMtOCAxOC0xOCAxOC0xOC04LTE4LTE4IDgtMTggMTgtMTh6IiBmaWxsPSJub25lIiBzdHJva2U9InJnYmEoMjU1LDI1NSwyNTUsMC4wOCkiIHN0cm9rZS13aWR0aD0iMS41Ii8+PC9zdmc+') repeat, #143c1e;
            display:flex; flex-direction:column; align-items:center; justify-content:center;
            text-align:center; color:#fff; padding: 48px 20px;
        }
        .hero-banner::after {
            content:''; position:absolute; inset:0; pointer-events:none;
            background: radial-gradient(circle at 85% 15%, rgba(255,152,0,0.25), transparent 45%);
        }
        .hero-banner > * { position:relative; z-index:1; }
        .hero-eyebrow {
            display:inline-flex; align-items:center; gap:6px; background:rgba(255,255,255,0.16);
            backdrop-filter: blur(6px); border:1px solid rgba(255,255,255,0.35); color:#fff;
            font-size:0.8rem; font-weight:600; padding:6px 16px; border-radius:999px; margin-bottom:16px;
        }
        .hero-banner h1 { font-weight:700; font-size: clamp(1.8rem, 4vw, 3rem); margin-bottom:10px; }
        .hero-banner p { font-size: clamp(0.9rem, 2vw, 1.15rem); opacity:0.95; margin-bottom:0; }
        .hero-search {
            max-width: 560px; width:100%; margin-top:24px;
            display:flex; align-items:center; background:#fff; border-radius:999px; overflow:hidden;
            box-shadow:0 10px 30px rgba(0,0,0,0.25); transition: box-shadow .2s;
        }
        .hero-search:focus-within { box-shadow:0 10px 34px rgba(255,152,0,0.35); }
        .hero-search-icon { padding:0 0 0 20px; color:#9aa89a; font-size:1.05rem; }
        .hero-search input { border:none; padding:14px 12px; flex:1; font-size:0.95rem; outline:none; }
        .hero-search button { border:none; background:var(--accent); color:#fff; padding:0 26px; height:48px; font-weight:600; transition: background .15s; }
        .hero-search button:hover { background:#e68900; }
        .hero-trust {
            display:flex; flex-wrap:wrap; justify-content:center; gap:22px; margin-top:26px;
            font-size:0.85rem; font-weight:500; opacity:0.95;
        }
        .hero-trust span { display:flex; align-items:center; gap:6px; }

        .category-pill {
            display:flex; align-items:center; gap:8px; background:#fff; padding:6px 16px 6px 6px;
            border-radius:999px; text-decoration:none; color:var(--text-dark); font-weight:600;
            box-shadow: 0 1px 6px rgba(0,0,0,0.08); transition: all .15s; white-space:nowrap;
        }
        .category-pill:hover { box-shadow:0 4px 14px rgba(46,125,50,0.25); color:var(--brand); transform:translateY(-2px); }
        .category-pill.active { background:var(--brand); color:#fff; }
        .category-pill i { font-size: 20px; width:36px; height:36px; border-radius:50%; background:var(--brand-light); color:var(--brand-dark); display:flex; align-items:center; justify-content:center; }
        .category-pill.active i { background:rgba(255,255,255,0.2); color:#fff; }
        .plant-pill { display:flex; align-items:center; gap:8px; background:#fff; border:1px solid #e5e5e0; border-radius:999px; padding:6px 14px 6px 6px; text-decoration:none; color:var(--text-dark); font-weight:500; font-size:14px; }
        .plant-pill:hover { box-shadow:0 4px 14px rgba(46,125,50,0.25); color:var(--brand); }
        .plant-pill img { width:36px; height:36px; border-radius:50%; object-fit:cover; flex-shrink:0; }
        .category-scroll { display:flex; gap:10px; overflow-x:auto; padding-bottom:6px; scrollbar-width: thin; }

        .product-card {
            background:#fff; border-radius:var(--radius); overflow:hidden; border:1px solid #eef1ee;
            height:100%; display:flex; flex-direction:column; transition: all .25s ease; position:relative;
            box-shadow:0 2px 10px rgba(24,60,20,0.05);
        }
        .product-card:hover { box-shadow:0 14px 32px rgba(24,60,20,0.13); transform: translateY(-5px); border-color:transparent; }
        .product-card .img-wrap { position:relative; overflow:hidden; aspect-ratio: 4 / 3; height:auto; background:#f0f4f0; display:flex; align-items:center; justify-content:center; }
        .product-card img { width:100%; height:100%; object-fit:contain; object-position:center; transition: transform .35s ease; }
        .product-card:hover img { transform: scale(1.07); }
        .badge-stock {
            position:absolute; top:10px; left:10px; background:var(--accent); color:#fff;
            font-size:0.68rem; font-weight:700; padding:4px 10px; border-radius:999px; box-shadow:0 3px 8px rgba(255,152,0,0.35);
        }
        .badge-pet {
            position:absolute; top:10px; right:10px; background:rgba(255,255,255,0.94); color:var(--brand-dark);
            font-size:0.68rem; font-weight:700; padding:4px 8px; border-radius:999px; box-shadow:0 2px 8px rgba(0,0,0,0.08);
        }
        .product-card .body { padding:14px 16px 16px; display:flex; flex-direction:column; flex:1; }
        .product-card .cat-tag {
            display:inline-block; font-size:0.68rem; color:var(--brand-dark); background:var(--brand-light);
            text-transform:uppercase; letter-spacing:.04em; font-weight:700; padding:3px 9px; border-radius:6px;
            width:fit-content; margin-bottom:4px;
        }
        .product-card h6 { font-weight:700; margin: 2px 0 6px; font-size:0.98rem; }
        .stars { color:#ffb400; font-size:0.8rem; letter-spacing:1px; }
        .price-tag { font-weight:800; color:var(--brand-dark); font-size:1.15rem; margin-top:auto; }
        .price-tag small { font-weight:600; font-size:0.7rem; color:#8a938a; display:block; margin-bottom:-2px; }
        .price-row { display:flex; justify-content:space-between; align-items:flex-end; margin-top:10px; }
        .btn-add-cart {
            background:var(--brand); color:#fff; border:none; border-radius:10px;
            width:40px; height:40px; display:flex; align-items:center; justify-content:center; transition: all .18s;
            box-shadow:0 4px 12px rgba(91,161,80,0.35);
        }
        .btn-add-cart:hover { background:var(--brand-dark); transform: scale(1.1) rotate(-4deg); }
        .btn-add-cart:disabled { background:#ccc; box-shadow:none; }

        .qty-stepper { display:flex; align-items:center; border:1px solid #dde3dd; border-radius:8px; overflow:hidden; width:fit-content; }
        .qty-stepper button { background:#f4f7f4; border:none; width:34px; height:34px; font-weight:700; color:var(--brand); }
        .qty-stepper button:hover { background:var(--brand-light); }
        .qty-stepper input { border:none; width:44px; text-align:center; font-weight:600; }

        .spec-pill {
            display:flex; align-items:center; gap:10px; background:var(--brand-light); border:1px solid #d7ead4;
            border-radius:10px; padding:9px 12px; height:100%;
        }
        .spec-pill i { font-size:1.05rem; color:var(--brand-dark); flex-shrink:0; }
        .spec-pill small { display:block; color:#5c6b5c; font-size:0.68rem; font-weight:600; text-transform:uppercase; letter-spacing:.03em; }
        .spec-pill strong { display:block; font-size:0.88rem; color:var(--text-dark); }
        .filter-card { background:#fff; border-radius:var(--radius); border:1px solid #eef1ee; }
        .filter-card label { font-weight:600; font-size:0.85rem; margin-top:10px; }
        .filter-card .form-control, .filter-card .form-select { border-radius:8px; }

        .checkout-section { background:#fff; border-radius:var(--radius); border:1px solid #eef1ee; padding:22px; margin-bottom:18px; }
        .checkout-section h6 { display:flex; align-items:center; gap:8px; font-weight:700; margin-bottom:16px; color:var(--text-dark); font-size:1rem; }
        .checkout-section h6 i { color:var(--brand); font-size:1.15rem; }
        .checkout-section .form-control, .checkout-section .form-select { border-radius:8px; }

        .option-check { border:1.5px solid #e7ebe7; border-radius:10px; padding:12px 14px; margin-bottom:10px; transition: all .15s ease; cursor:pointer; }
        .option-check:hover { border-color:var(--brand); background:var(--brand-light); }
        .option-check:has(input:checked) { border-color:var(--brand); background:var(--brand-light); box-shadow:0 0 0 1px var(--brand); }
        .option-check .form-check-input:checked { background-color:var(--brand); border-color:var(--brand); }
        .option-check .form-check-label { cursor:pointer; width:100%; font-weight:600; font-size:0.92rem; }

        .cart-row { background:#fff; border-radius:var(--radius); padding:16px; margin-bottom:12px; border:1px solid #eef1ee; }
        .cart-row img { width:80px; height:80px; object-fit:cover; border-radius:8px; }
        .cart-row { transition:box-shadow .15s; }
        .cart-row:hover { box-shadow:0 6px 16px rgba(24,60,20,0.1); }
        .cart-row img { border-radius:10px; }
        .summary-card { background:#fff; border-radius:var(--radius); padding:20px; border:1px solid #eef1ee; position:sticky; top:90px; }
        .summary-card.checkout-summary { border-top:4px solid var(--accent); padding:22px; }
        .summary-card.checkout-summary h6 { font-weight:700; font-size:1.05rem; display:flex; align-items:center; gap:8px; }
        .summary-card .btn-green { transition: all .15s ease; }
        .summary-card .btn-green:hover { transform: translateY(-2px); box-shadow:0 8px 18px rgba(63,120,54,0.35); }

        .checkout-steps { display:flex; align-items:center; justify-content:center; gap:0; max-width:480px; margin:0 auto 28px; }
        .checkout-step { display:flex; align-items:center; gap:8px; font-size:0.85rem; font-weight:600; color:#9aa89a; white-space:nowrap; }
        .checkout-step .step-num {
            width:26px; height:26px; border-radius:50%; background:#eef1ee; color:#9aa89a;
            display:flex; align-items:center; justify-content:center; font-size:0.8rem; font-weight:700;
        }
        .checkout-step.active { color:var(--text-dark); }
        .checkout-step.active .step-num { background:var(--brand); color:#fff; }
        .checkout-step.done { color:var(--brand); }
        .checkout-step.done .step-num { background:var(--brand-light); color:var(--brand); }
        .checkout-step-line { flex:1; height:2px; background:#eef1ee; margin:0 10px; }

        .delivery-date-box {
            display:flex; align-items:center; gap:12px; background:var(--brand-light); border:1px solid #d7ead4;
            border-radius:10px; padding:12px 14px; margin-bottom:14px;
        }
        .delivery-date-box i { font-size:1.3rem; color:var(--brand); }
        .delivery-date-box strong { display:block; font-size:0.95rem; color:var(--text-dark); }
        .delivery-date-box span { display:block; font-size:0.78rem; color:#5c6b5c; }

        .wallet-panel { margin-top:10px; padding-top:14px; border-top:1px dashed #e0e6e0; }

        .admin-stat {
    background:#fff; border:1px solid #eef1ee; border-radius:var(--radius); padding:18px;
    border-left:4px solid var(--brand); box-shadow:0 2px 10px rgba(24,60,20,0.05);
}
        .admin-stat i { font-size:1.3rem; color:var(--brand); }
        .admin-stat.green { border-left-color:#5b9d50; }
        .admin-stat.orange { border-left-color:var(--accent); }
        .admin-stat.orange i { color:var(--accent); }
        .admin-stat.dark { border-left-color:var(--brand-dark); }
        .admin-stat.dark i { color:var(--brand-dark); }
        .admin-stat small { display:block; color:#8a938a; margin:8px 0 2px; font-weight:600; }
        .admin-stat h4 { font-weight:800; margin:0; }
        .status-pill { background:var(--brand-light); color:var(--brand-dark); padding:4px 10px; border-radius:999px; font-size:0.78rem; font-weight:600; text-transform:capitalize; }
        .success-badge {
                width:76px; height:76px; border-radius:50%; background:var(--brand-light); color:var(--brand);
                display:flex; align-items:center; justify-content:center; font-size:2.2rem; margin:0 auto;
                box-shadow:0 0 0 8px rgba(91,161,80,0.08);
}
        footer.site-footer { background: #16321a; color:#d9e6da; margin-top:60px; padding:40px 0 20px; }
        footer.site-footer a { color:#bcd6bf; text-decoration:none; transition: color .15s; }
        footer.site-footer a:hover { color:#fff; padding-left:2px; }
        footer.site-footer h6 { color:#fff; font-weight:600; margin-bottom:14px; }
        .footer-social a {
            display:inline-flex; align-items:center; justify-content:center;
            width:36px; height:36px; border-radius:50%; background:rgba(255,255,255,0.08);
            margin-right:8px; font-size:1rem;
        }
        .footer-social a:hover { background:var(--brand); transform:translateY(-2px); }

        /* ---------- Loading bar (NProgress) ---------- */
        #nprogress .bar { background:var(--accent) !important; height:3px; }
        #nprogress .peg { box-shadow: 0 0 10px var(--accent), 0 0 5px var(--accent) !important; }

        /* ---------- Scroll reveal ---------- */
        .reveal { opacity:0; transform:translateY(24px); transition: opacity .6s ease, transform .6s ease; }
        .reveal.is-visible { opacity:1; transform:translateY(0); }

        /* ---------- Star rating input (interactive) ---------- */
        .star-input { display:inline-flex; flex-direction:row-reverse; gap:2px; }
        .star-input input { display:none; }
        .star-input label { font-size:1.6rem; color:#ddd; cursor:pointer; transition: color .1s; }
        .star-input input:checked ~ label,
        .star-input label:hover,
        .star-input label:hover ~ label { color:#ffb400; }

        @keyframes fadeInUp {
            from { opacity:0; transform: translateY(16px); }
            to { opacity:1; transform: translateY(0); }
        }
        .hero-banner, .category-scroll { animation: fadeInUp .5s ease both; }

        @media (max-width: 767px) {
            .hero-banner { min-height: 220px; padding: 24px 14px; }
            .summary-card { position:static; }
        }
    </style>
</head>
<body>
    <nav class="site-navbar">
        <div class="container d-flex align-items-center flex-wrap gap-3">
            <a class="navbar-brand" href="<?php echo e(route('home')); ?>"><i class="bi bi-flower1"></i> Flora Fetch</a>

            <div class="ms-auto d-flex align-items-center gap-2 flex-wrap">
                <a href="<?php echo e(route('home')); ?>" class="nav-link-icon <?php echo e(request()->routeIs('home') ? 'active' : ''); ?>"><i class="bi bi-house-door fs-5"></i><span class="d-none d-sm-inline">Home</span></a>
                <a href="<?php echo e(route('cart.index')); ?>" class="nav-link-icon <?php echo e(request()->routeIs('cart.*') ? 'active' : ''); ?>" style="position:relative;">
                    <i class="bi bi-cart3 fs-5"></i>
                    <span class="d-none d-sm-inline">Cart</span>
                    <?php if(session('cart') && count(session('cart'))): ?>
                        <span class="cart-badge"><?php echo e(array_sum(session('cart'))); ?></span>
                    <?php endif; ?>
                </a>
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('orders.index')); ?>" class="nav-link-icon <?php echo e(request()->routeIs('orders.*') ? 'active' : ''); ?>"><i class="bi bi-box-seam fs-5"></i><span class="d-none d-sm-inline">Orders</span></a>
                    <a href="<?php echo e(route('addresses.index')); ?>" class="nav-link-icon <?php echo e(request()->routeIs('addresses.*') ? 'active' : ''); ?>"><i class="bi bi-geo-alt fs-5"></i><span class="d-none d-sm-inline">Addresses</span></a>
                    <?php if(auth()->user()->isAdmin()): ?>
                        <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-link-icon <?php echo e(request()->routeIs('admin.*') ? 'active' : ''); ?>"><i class="bi bi-speedometer2 fs-5"></i><span class="d-none d-sm-inline">Admin</span></a>
                    <?php endif; ?>
                    <a href="<?php echo e(route('profile.edit')); ?>" class="nav-link-icon profile-chip <?php echo e(request()->routeIs('profile.*') ? 'active' : ''); ?>"><i class="bi bi-person-circle fs-5"></i><span class="d-none d-sm-inline"><?php echo e(auth()->user()->name); ?></span></a>
                    <form method="POST" action="<?php echo e(route('logout')); ?>" class="m-0">
                        <?php echo csrf_field(); ?>
                        <button class="btn btn-outline-green btn-sm">Logout</button>
                    </form>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="nav-link-icon">Login</a>
                    <a href="<?php echo e(route('register')); ?>" class="btn btn-green btn-sm">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        <?php if(session('status')): ?>
            <div class="alert alert-success d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill"></i> <?php echo e(session('status')); ?>

            </div>
        <?php endif; ?>
        <?php echo $__env->yieldContent('content'); ?>
    </div>

    <footer class="site-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <h6><i class="bi bi-flower1"></i> FloraFetch</h6>
                    <p class="small mb-3 opacity-75">Healthy, hand-picked plants delivered to your door. Cash on delivery, always.</p>
                    <div class="footer-social">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-whatsapp"></i></a>
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <h6>Shop</h6>
                    <div class="d-flex flex-column gap-2 small">
                        <a href="<?php echo e(route('home')); ?>">All Plants</a>
                        <a href="<?php echo e(route('cart.index')); ?>">Cart</a>
                        <?php if(auth()->guard()->check()): ?><a href="<?php echo e(route('orders.index')); ?>">My Orders</a><?php endif; ?>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <h6>Account</h6>
                    <div class="d-flex flex-column gap-2 small">
                        <?php if(auth()->guard()->check()): ?>
                            <a href="<?php echo e(route('profile.edit')); ?>">My Profile</a>
                            <a href="<?php echo e(route('addresses.index')); ?>">My Addresses</a>
                        <?php else: ?>
                            <a href="<?php echo e(route('login')); ?>">Login</a>
                            <a href="<?php echo e(route('register')); ?>">Sign Up</a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-3">
                    <h6>Contact</h6>
                    <p class="small mb-1 opacity-75"><i class="bi bi-envelope"></i> support@florafetch.test</p>
                    <p class="small mb-1 opacity-75"><i class="bi bi-telephone"></i> 0300-1234567</p>
                    <p class="small opacity-75"><i class="bi bi-geo-alt"></i> Sialkot, Pakistan</p>
                </div>
            </div>
            <hr class="opacity-25 my-4">
            <div class="text-center small opacity-75">&copy; <?php echo e(date('Y')); ?> FloraFetch — CS519 Final Project</div>
        </div>
    </footer>

    <script type="module">
        NProgress.configure({ showSpinner: false });
        document.addEventListener('click', function (e) {
            const link = e.target.closest('a[href]');
            if (link && link.target !== '_blank' && link.href.startsWith(window.location.origin) && !link.href.includes('#')) {
                NProgress.start();
            }
        });
        document.addEventListener('submit', function () { NProgress.start(); });
        window.addEventListener('pageshow', function () { NProgress.done(); });

        // Scroll reveal animations
        const revealEls = document.querySelectorAll('.reveal');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        revealEls.forEach(el => observer.observe(el));
    </script>
</body>
</html><?php /**PATH D:\florafetch complete\florafetch\resources\views/layouts/app.blade.php ENDPATH**/ ?>