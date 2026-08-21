@extends('layouts.app')
@section('title', $plant->name)
@section('content')

<nav class="small text-muted mb-3">
    <a href="{{ route('home') }}" class="text-decoration-none">Shop</a> /
    <a href="{{ route('home', ['category' => $plant->category->slug]) }}" class="text-decoration-none">{{ $plant->category->name }}</a> /
    <span>{{ $plant->name }}</span>
</nav>

<div class="row g-4">
    <div class="col-md-5">
        <div class="checkout-section p-0 overflow-hidden position-relative">
            <div style="height:420px; background:#f0f4f0;" class="d-flex align-items-center justify-content-center">
                <img src="{{ $plant->image_url }}" class="w-100 h-100" style="object-fit:contain">
            </div>
            @if($plant->stock < 1)
                <span class="badge-stock" style="background:#c94f4f;">Out of Stock</span>
            @elseif($plant->stock <= 5)
                <span class="badge-stock">Only {{ $plant->stock }} left</span>
            @endif
            @if($plant->pet_friendly)
                <span class="badge-pet"><i class="bi bi-heart-fill"></i> Pet Friendly</span>
            @endif
        </div>
    </div>

    <div class="col-md-7">
        <div class="checkout-section">
            <span class="cat-tag">{{ $plant->category->name }}</span>
            <h2 class="fw-bold mb-1">{{ $plant->name }}</h2>
            <p class="text-muted fst-italic mb-2">{{ $plant->botanical_name }}</p>

            <div class="stars mb-3">
                @php $avg = $plant->averageRating(); @endphp
                @for($i=1; $i<=5; $i++)
                    <i class="bi {{ $i <= round($avg) ? 'bi-star-fill' : 'bi-star' }}"></i>
                @endfor
                <span class="text-muted small ms-1">{{ $avg }} ({{ $plant->reviews->count() }} reviews)</span>
            </div>

            <h3 class="price-tag mb-3">Rs. {{ number_format($plant->price) }}</h3>
            <p class="text-muted">{{ $plant->description }}</p>

            <div class="row g-2 my-3">
                <div class="col-6"><div class="spec-pill"><i class="bi bi-arrows-expand"></i><div><small>Size</small><strong>{{ ucfirst($plant->size) }}</strong></div></div></div>
                <div class="col-6"><div class="spec-pill"><i class="bi bi-sun"></i><div><small>Sunlight</small><strong>{{ $plant->sunlight ?? 'N/A' }}</strong></div></div></div>
                <div class="col-6"><div class="spec-pill"><i class="bi bi-droplet"></i><div><small>Watering</small><strong>{{ $plant->watering_frequency ?? 'N/A' }}</strong></div></div></div>
                <div class="col-6"><div class="spec-pill"><i class="bi bi-flower2"></i><div><small>Soil</small><strong>{{ $plant->soil_type ?? 'N/A' }}</strong></div></div></div>
                <div class="col-6"><div class="spec-pill"><i class="bi bi-thermometer-half"></i><div><small>Temperature</small><strong>{{ $plant->temperature_range ?? 'N/A' }}</strong></div></div></div>
                <div class="col-6"><div class="spec-pill"><i class="bi bi-graph-up"></i><div><small>Growth</small><strong>{{ $plant->growth_rate ?? 'N/A' }}</strong></div></div></div>
                <div class="col-6"><div class="spec-pill"><i class="bi bi-box-seam"></i><div><small>Stock</small><strong>{{ $plant->stock }} available</strong></div></div></div>
            </div>

            <hr class="my-3">

            <form method="POST" action="{{ route('cart.add', $plant) }}" id="plant-action-form" class="d-flex align-items-center gap-2 flex-wrap">
                @csrf
                <div class="qty-stepper">
                    <button type="button" onclick="const i=this.nextElementSibling; if(i.value>1) i.value--">−</button>
                    <input type="number" name="quantity" value="1" min="1" max="{{ $plant->stock }}">
                    <button type="button" onclick="const i=this.previousElementSibling; if(+i.value<{{ $plant->stock }}) i.value++">+</button>
                </div>
                <button type="submit" formaction="{{ route('cart.add', $plant) }}" class="btn btn-outline-green py-2 flex-fill" @disabled($plant->stock < 1)>
                    <i class="bi bi-cart-plus"></i> {{ $plant->stock < 1 ? 'Out of Stock' : 'Add to Cart' }}
                </button>
                <button type="submit" formaction="{{ route('cart.buyNow', $plant) }}" class="btn btn-accent py-2 flex-fill" @disabled($plant->stock < 1)>
                    <i class="bi bi-lightning-charge-fill"></i> Buy Now
                </button>
            </form>
        </div>

        @if($related->count())
            <div class="checkout-section">
                <h6><i class="bi bi-stars"></i> Frequently bought with</h6>
                <div class="d-flex gap-2 flex-wrap">
                    @foreach($related as $r)
                        <a href="{{ route('plants.show', $r) }}" class="plant-pill">
                            <img src="{{ $r->image_url }}" alt="{{ $r->name }}">
                            {{ $r->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>

<div class="checkout-section mt-2">
    <h6><i class="bi bi-chat-square-text"></i> Reviews</h6>

    @auth
        <form method="POST" action="{{ route('reviews.store', $plant) }}" enctype="multipart/form-data" class="filter-card p-3 mb-4">
            @csrf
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
    @endauth

    @forelse($plant->reviews as $review)
        <div class="cart-row">
            <div class="d-flex justify-content-between">
                <strong>{{ $review->user->name }}</strong>
                <span class="stars">
                    @for($i=1; $i<=5; $i++)<i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>@endfor
                </span>
            </div>
            <p class="mb-1 mt-1">{{ $review->comment }}</p>
            @if($review->photo)
                <img src="{{ asset('storage/'.$review->photo) }}" style="max-width:150px" class="rounded mb-1">
            @endif
            @if($review->admin_reply)
                <div class="bg-light p-2 rounded mt-1 small"><strong>FloraFetch Team:</strong> {{ $review->admin_reply }}</div>
            @endif
        </div>
    @empty
        <p class="text-muted mb-0">No reviews yet — be the first!</p>
    @endforelse
</div>

@endsection