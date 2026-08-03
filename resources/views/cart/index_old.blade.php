@extends('layouts.store')

@section('title', 'Shopping Cart - Gift Wraps')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold text-light mb-1">Your Shopping Cart</h1>
            <p class="text-muted mb-0">Review items, customize gift notes, and proceed to checkout</p>
        </div>
        @if($cartItems->count() > 0)
            <form action="{{ route('cart.clear') }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="fa-solid fa-trash me-1"></i> Clear Cart
                </button>
            </form>
        @endif
    </div>

    @if($cartItems->count() > 0)
        <div class="row g-4">
            <!-- Cart Items List -->
            <div class="col-lg-8">
                <div class="d-flex flex-column gap-3">
                    @foreach($cartItems as $item)
                        <div class="glass-card p-4 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-3 overflow-hidden" style="width: 70px; height: 70px; background: #182232; flex-shrink: 0;">
                                    @if($item->product?->image)
                                        <img src="{{ $item->product->image }}" alt="{{ $item->product->name }}" class="w-100 h-100 object-cover">
                                    @else
                                        <div class="w-100 h-100 d-flex align-items-center justify-content-center text-pink-400">
                                            <i class="fa-solid fa-gift fs-4"></i>
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <h6 class="text-light fw-bold mb-1">{{ $item->product?->name ?? 'Product Unavailable' }}</h6>
                                    <span class="text-pink-400 font-semibold small">₹{{ number_format($item->product?->effective_price ?? 0, 2) }} each</span>
                                    @if($item->custom_note)
                                        <p class="text-muted small mb-0 mt-1"><i class="fa-solid fa-note-sticky text-amber-400 me-1"></i> Note: {{ $item->custom_note }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="d-flex align-items-center gap-3 ms-auto ms-sm-0">
                                <!-- Update Quantity Form -->
                                <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-flex align-items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="form-control form-control-sm bg-dark border-secondary text-light text-center" style="width: 65px;">
                                    <button type="submit" class="btn btn-outline-secondary btn-sm" title="Update Quantity">
                                        <i class="fa-solid fa-arrows-rotate"></i>
                                    </button>
                                </form>

                                <span class="fw-bold text-light min-w-80 text-end">₹{{ number_format($item->subtotal, 2) }}</span>

                                <!-- Delete Form -->
                                <form action="{{ route('cart.destroy', $item->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-link text-danger p-0 border-0 ms-2">
                                        <i class="fa-solid fa-xmark fs-5"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Order Summary & Checkout -->
            <div class="col-lg-4">
                <div class="glass-card p-4">
                    <h5 class="fw-bold text-light mb-4">Order Summary</h5>

                    @php
                        $subtotal = $total;
                        $tax = round($subtotal * 0.05, 2);
                        $shipping = $subtotal > 500 ? 0.00 : 50.00;
                        $grandTotal = $subtotal + $tax + $shipping;
                    @endphp

                    <div class="d-flex justify-content-between mb-2 text-muted">
                        <span>Subtotal</span>
                        <span class="text-light">₹{{ number_format($subtotal, 2) }}</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2 text-muted">
                        <span>Estimated Tax (5%)</span>
                        <span class="text-light">₹{{ number_format($tax, 2) }}</span>
                    </div>

                    <div class="d-flex justify-content-between mb-3 text-muted">
                        <span>Shipping Fee</span>
                        <span class="{{ $shipping == 0 ? 'text-emerald-400 fw-bold' : 'text-light' }}">
                            {{ $shipping == 0 ? 'FREE' : '₹'.number_format($shipping, 2) }}
                        </span>
                    </div>

                    <hr class="border-secondary opacity-25">

                    <div class="d-flex justify-content-between mb-4">
                        <span class="fw-bold text-light fs-5">Grand Total</span>
                        <span class="fw-bold text-pink-400 fs-4">₹{{ number_format($grandTotal, 2) }}</span>
                    </div>

                    <!-- Checkout Form Modal Trigger -->
                    <button type="button" class="btn btn-gradient btn-lg w-100" data-bs-toggle="modal" data-bs-target="#checkoutModal">
                        Proceed to Checkout <i class="fa-solid fa-arrow-right ms-2"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Checkout Modal -->
        <div class="modal fade" id="checkoutModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content glass-card border-secondary text-light">
                    <div class="modal-header border-secondary border-opacity-25">
                        <h5 class="modal-title fw-bold"><i class="fa-solid fa-truck-ramp-box me-2 text-pink-400"></i> Checkout Details</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('orders.store') }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label text-muted small">Customer Full Name</label>
                                <input type="text" name="customer_name" value="{{ auth()->user()?->name ?? '' }}" required class="form-control bg-dark border-secondary text-light">
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label text-muted small">Email Address</label>
                                    <input type="email" name="customer_email" value="{{ auth()->user()?->email ?? '' }}" required class="form-control bg-dark border-secondary text-light">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted small">Phone Number</label>
                                    <input type="text" name="customer_phone" required placeholder="+91 9876543210" class="form-control bg-dark border-secondary text-light">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small">Shipping Address</label>
                                <textarea name="shipping_address" rows="3" required class="form-control bg-dark border-secondary text-light" placeholder="Full Delivery Address with Pincode"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small">Payment Method</label>
                                <select name="payment_method" class="form-select bg-dark border-secondary text-light">
                                    <option value="cod">Cash on Delivery (COD)</option>
                                    <option value="stripe">Online Card / UPI (Stripe)</option>
                                    <option value="razorpay">Razorpay</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small">Special Instructions / Gift Delivery Note</label>
                                <input type="text" name="notes" placeholder="e.g. Leave with security guard if unavailable" class="form-control bg-dark border-secondary text-light">
                            </div>
                        </div>
                        <div class="modal-footer border-secondary border-opacity-25">
                            <button type="button" class="btn btn-outline-custom" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-gradient">Confirm & Place Order</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @else
        <div class="glass-card text-center p-5">
            <i class="fa-solid fa-shopping-bag text-muted fs-1 mb-3"></i>
            <h4 class="text-light mb-2">Your Cart is Currently Empty</h4>
            <p class="text-muted mb-4">Explore our luxury gift wrap collections and add items to your cart.</p>
            <a href="{{ route('products.index') }}" class="btn btn-gradient btn-lg">Browse Products</a>
        </div>
    @endif
</div>
@endsection
