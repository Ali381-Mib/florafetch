@extends('layouts.app')
@section('title', 'Your Cart')
@section('content')

<h4 class="fw-bold mb-4"><i class="bi bi-cart3"></i> Your Cart</h4>

@if($items->isEmpty())
    <div class="text-center py-5">
        <i class="bi bi-cart-x fs-1 text-muted"></i>
        <p class="text-muted mt-2">Your cart is empty.</p>
        <a href="{{ route('home') }}" class="btn btn-green"><i class="bi bi-arrow-left"></i> Browse Plants</a>
    </div>
@else
    <div class="row g-4">
        <div class="col-lg-8">
            @foreach($items as $item)
                <div class="cart-row d-flex align-items-center gap-3 flex-wrap">
                    <img src="{{ $item['plant']->image_url }}" alt="{{ $item['plant']->name }}">
                    <div class="flex-grow-1">
                        <h6 class="mb-1">{{ $item['plant']->name }}</h6>
                        <p class="text-muted small mb-0">Rs. {{ number_format($item['plant']->price) }} each</p>
                    </div>

                    <form method="POST" action="{{ route('cart.update', $item['plant']) }}" class="d-flex align-items-center gap-2">
                        @csrf @method('PATCH')
                        <div class="qty-stepper">
                            <button type="button" onclick="let i=this.nextElementSibling; if(i.value>1){i.value--; this.closest('form').submit();}">−</button>
                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" onchange="this.form.submit()">
                            <button type="button" onclick="let i=this.previousElementSibling; i.value=+i.value+1; this.closest('form').submit();">+</button>
                        </div>
                    </form>

                    <span class="fw-bold" style="min-width:90px; text-align:right">Rs. {{ number_format($item['subtotal']) }}</span>

                    <form method="POST" action="{{ route('cart.remove', $item['plant']) }}">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            @endforeach
        </div>

        <div class="col-lg-4">
            <div class="summary-card">
                <h6 class="mb-3">Order Summary</h6>
                @foreach($items as $item)
                    <div class="d-flex justify-content-between small mb-2 text-muted">
                        <span>{{ $item['plant']->name }} × {{ $item['quantity'] }}</span>
                        <span>Rs. {{ number_format($item['subtotal']) }}</span>
                    </div>
                @endforeach
                <hr>
                <div class="d-flex justify-content-between fw-bold fs-5 mb-3">
                    <span>Total</span><span>Rs. {{ number_format($total) }}</span>
                </div>
                <a href="{{ route('checkout.show') }}" class="btn btn-green w-100 py-2">
                    <i class="bi bi-bag-check"></i> Proceed to Checkout
                </a>
                <p class="small text-muted mt-2 mb-0 text-center"><i class="bi bi-truck"></i> Cash on Delivery available</p>
            </div>
        </div>
    </div>
@endif
@endsection
