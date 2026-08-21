@extends('layouts.app')
@section('title', 'Shop Plants')
@section('content')

@php
    $categoryIcons = [
        'indoor' => 'bi-tree',
        'outdoor' => 'bi-sun',
        'succulents' => 'bi-flower1',
        'flowering' => 'bi-flower2',
        'medicinal' => 'bi-heart-pulse',
        'accessories' => 'bi-basket',
    ];
@endphp

<div class="hero-banner mb-4">
    <span class="hero-eyebrow"><i class="bi bi-stars"></i> Fresh from our nursery, daily</span>
    <h1>Bring Nature Home <i class="bi bi-flower2"></i></h1>
    <p>Healthy, hand-picked plants delivered to your door. Cash on delivery, always.</p>
    <form method="GET" class="hero-search">
        <i class="bi bi-search hero-search-icon"></i>
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search for Snake Plant, Aloe Vera, Cactus...">
        <button type="submit">Search</button>
    </form>
    <div class="hero-trust">
        <span><i class="bi bi-truck"></i> Fast Delivery</span>
        <span><i class="bi bi-cash-coin"></i> Cash on Delivery</span>
        <span><i class="bi bi-flower1"></i> 30+ Plant Varieties</span>
    </div>
</div>

<div class="category-scroll mb-4">
    @foreach($categories as $cat)
        <a href="{{ route('home', ['category' => $cat->slug]) }}" class="category-pill {{ request('category')==$cat->slug ? 'active' : '' }}">
            <i class="bi {{ $categoryIcons[$cat->slug] ?? 'bi-flower1' }}"></i>
            <span>{{ $cat->name }}</span>
        </a>
    @endforeach
    @if(request()->hasAny(['category','low_maintenance','pet_friendly','min_price','max_price','q']))
        <a href="{{ route('home') }}" class="category-pill"><i class="bi bi-x-circle"></i> Clear filters</a>
    @endif
</div>

<div class="row g-4">
    <div class="col-lg-3">
        <form method="GET" class="filter-card p-3 mb-3">
            <h6 class="d-flex align-items-center gap-2"><i class="bi bi-sliders"></i> Filters</h6>
            <input type="hidden" name="q" value="{{ request('q') }}">

            <label class="form-label">Category</label>
            <select name="category" class="form-select form-select-sm">
                <option value="">All</option>
                @foreach($categories as $c)
                    <option value="{{ $c->slug }}" @selected(request('category')==$c->slug)>{{ $c->name }}</option>
                @endforeach
            </select>

            <div class="form-check mt-3">
                <input class="form-check-input" type="checkbox" name="low_maintenance" value="1" id="lm" @checked(request('low_maintenance'))>
                <label class="form-check-label" for="lm">Low Maintenance</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="pet_friendly" value="1" id="pf" @checked(request('pet_friendly'))>
                <label class="form-check-label" for="pf">Pet Friendly</label>
            </div>

            <label class="form-label">Price Range (Rs.)</label>
            <div class="d-flex gap-2">
                <input type="number" name="min_price" placeholder="Min" value="{{ request('min_price') }}" class="form-control form-control-sm">
                <input type="number" name="max_price" placeholder="Max" value="{{ request('max_price') }}" class="form-control form-control-sm">
            </div>

            <label class="form-label">Growth Rate</label>
            <select name="growth_rate" class="form-select form-select-sm">
                <option value="">Any</option>
                @foreach(['Slow','Medium','Fast'] as $g)
                    <option value="{{ $g }}" @selected(request('growth_rate')==$g)>{{ $g }}</option>
                @endforeach
            </select>

            <button class="btn btn-green btn-sm w-100 mt-3"><i class="bi bi-funnel"></i> Apply Filters</button>
        </form>
    </div>

    <div class="col-lg-9">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <p class="text-muted mb-0">{{ $plants->total() }} plants found</p>
        </div>

        <div class="row g-3">
            @forelse($plants as $plant)
                <div class="col-6 col-md-4">
                    <div class="product-card">
                        <a href="{{ route('plants.show', $plant) }}" class="img-wrap d-block">
                            <img src="{{ $plant->image_url }}" alt="{{ $plant->name }}" loading="lazy">
                            @if($plant->stock <= 5 && $plant->stock > 0)
                                <span class="badge-stock">Only {{ $plant->stock }} left</span>
                            @elseif($plant->stock == 0)
                                <span class="badge-stock" style="background:#c62828">Out of stock</span>
                            @endif
                            @if($plant->pet_friendly)
                                <span class="badge-pet"><i class="bi bi-heart-fill"></i> Pet Safe</span>
                            @endif
                        </a>
                        <div class="body">
                            <span class="cat-tag">{{ $plant->category->name }}</span>
                            <a href="{{ route('plants.show', $plant) }}" class="text-decoration-none text-dark">
                                <h6>{{ $plant->name }}</h6>
                            </a>
                            <div class="stars mb-1">
                                @php $avg = $plant->averageRating(); @endphp
                                @for($i=1; $i<=5; $i++)
                                    <i class="bi {{ $i <= round($avg) ? 'bi-star-fill' : 'bi-star' }}"></i>
                                @endfor
                                <span class="text-muted small">({{ $plant->reviews->count() }})</span>
                            </div>
                            <div class="price-row">
                                <span class="price-tag"><small>Rs.</small>{{ number_format($plant->price) }}</span>
                                <form method="POST" action="{{ route('cart.add', $plant) }}">
                                    @csrf
                                    <button class="btn-add-cart" @disabled($plant->stock < 1) title="Add to cart">
                                        <i class="bi bi-cart-plus"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="bi bi-emoji-frown fs-1 text-muted"></i>
                    <p class="text-muted mt-2">No plants match your filters. Try clearing them.</p>
                </div>
            @endforelse
        </div>
        <div class="mt-4">{{ $plants->links() }}</div>
    </div>
</div>

<div class="row text-center g-3 my-5 py-4 reveal" style="background:#fff;border-radius:16px;">
    <div class="col-6 col-md-3">
        <h3 class="fw-bold text-success mb-0">{{ \App\Models\Plant::count() }}+</h3>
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
@endsection