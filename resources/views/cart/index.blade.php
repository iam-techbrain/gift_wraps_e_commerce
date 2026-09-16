@extends('layouts.store')

@section('title', 'Shopping Cart | Gifts and Wraps')

@push('styles')
<style>
    .cart-card-luxury {
        background: #ffffff !important;
        color: #0f172a !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 24px !important;
        padding: 30px !important;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05) !important;
    }

    .cart-item-row {
        border-bottom: 1px solid #f1f5f9;
        padding: 20px 0;
    }

    .cart-item-row:last-child {
        border-bottom: none;
    }

    .cart-item-img {
        width: 90px;
        height: 90px;
        object-fit: cover;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
    }

    .summary-card-light {
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 24px !important;
        padding: 28px !important;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05) !important;
    }
    .hero-banner-cart {
        background: linear-gradient(135deg, rgba(92, 24, 48, 0.88) 0%, rgba(142, 42, 78, 0.88) 100%), url('https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=1600&q=80');
        background-size: cover;
        background-position: center;
        border-radius: 28px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 15px 35px rgba(142, 42, 78, 0.25);
    }
</style>
@endpush

@section('content')
<section class="page-wrap py-5">
    <div class="container-max">
        <!-- Hero Header Banner -->
        <div class="hero-banner-cart p-4 p-md-5 mb-5 text-white">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="badge bg-white/20 text-white border border-white/30 px-3.5 py-2 rounded-pill mb-3 inline-block font-bold">
                        <i class="fa-solid fa-bag-shopping text-amber-300 me-1"></i> Your Shopping Bag
                    </span>
                    <h1 class="text-4xl lg:text-5xl font-extrabold text-white mb-2 leading-tight" style="font-family: 'Playfair Display', Georgia, serif;">
                        Review & Complete Your Gift Bag
                    </h1>
                    <p class="text-slate-200 text-lg mb-0 font-medium max-w-2xl">
                        Handcrafted packaging, complimentary gift wrapping, and instant express delivery across India.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                    <a href="{{ route('products.index') }}" class="btn btn-light rounded-pill px-4 py-2.5 font-bold shadow-md">
                        <i class="fa-solid fa-plus me-1 text-pink-700"></i> Add More Gifts
                    </a>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-2xl p-4 mb-4 d-flex align-items-center gap-3" style="background: #ecfdf5; border-left: 5px solid #10b981 !important;">
                <i class="fa-solid fa-circle-check text-emerald-600 fs-4"></i>
                <span class="text-emerald-900 font-bold mb-0">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger border-0 shadow-sm rounded-2xl p-4 mb-4 d-flex align-items-center gap-3" style="background: #fef2f2; border-left: 5px solid #ef4444 !important;">
                <i class="fa-solid fa-triangle-exclamation text-rose-600 fs-4"></i>
                <span class="text-rose-900 font-bold mb-0">{{ session('error') }}</span>
            </div>
        @endif

        <div class="row g-4 lg:g-5">
            <!-- Left Side: Items List -->
            <div class="col-lg-8">
                <div class="cart-card-luxury">
                    @if($cartItems->count() > 0)
                        @foreach($cartItems as $item)
                            <div class="cart-item-row d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3" data-cart-item-id="{{ $item->id }}">
                                <div class="d-flex align-items-center gap-3">
                                    <a href="{{ route('products.show', $item->product->id) }}">
                                        @if($item->product->image)
                                            <img src="{{ Str::startsWith($item->product->image, ['http://', 'https://']) ? $item->product->image : (Str::startsWith($item->product->image, 'uploads/') ? asset($item->product->image) : asset('storage/' . $item->product->image)) }}" alt="{{ $item->product->name }}" class="cart-item-img">
                                        @else
                                            <img src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=300&q=80" alt="{{ $item->product->name }}" class="cart-item-img">
                                        @endif
                                    </a>
                                    <div>
                                        <span class="badge bg-pink-100 text-pink-800 font-bold px-2.5 py-1 rounded-full text-xs uppercase mb-1 inline-block">
                                            {{ $item->product->category->name ?? 'Gift' }}
                                        </span>
                                        <h5 class="text-slate-900 font-extrabold mb-1">
                                            <a href="{{ route('products.show', $item->product->id) }}" class="text-decoration-none text-slate-900 hover:text-pink-700">
                                                {{ $item->product->name }}
                                            </a>
                                        </h5>
                                        @if($item->custom_note)
                                            <small class="text-pink-700 font-semibold d-block">
                                                <i class="fa-solid fa-pen-fancy me-1"></i> Note: {{ $item->custom_note }}
                                            </small>
                                        @endif
                                        @if($item->product->sale_price && (float)$item->product->sale_price > 0 && (float)$item->product->sale_price < (float)$item->product->price)
                                            <span class="text-slate-500 font-medium small d-flex align-items-center gap-1 flex-wrap">
                                                <span>Unit Price:</span>
                                                <strong class="text-danger" style="color: #8e2a4e !important;">₹{{ number_format($item->product->sale_price, 2) }}</strong>
                                                <del class="text-muted ms-1 small">₹{{ number_format($item->product->price, 2) }}</del>
                                            </span>
                                        @else
                                            <span class="text-slate-500 font-medium small">Unit Price: ₹{{ number_format($item->product->effective_price, 2) }}</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="d-flex align-items-center justify-content-between justify-content-sm-end gap-4 mt-2 mt-sm-0">
                                    {{-- AJAX Quantity Stepper --}}
                                    <div class="d-flex align-items-center rounded-xl border border-slate-200 p-1 bg-slate-50" style="max-width: 115px;">
                                        <button type="button" class="btn btn-sm btn-light border-0 p-1 px-2 font-bold cart-step-btn" data-action="decrement" data-id="{{ $item->id }}">-</button>
                                        <input type="number" class="form-control form-control-sm text-center font-bold border-0 bg-transparent p-0 cart-qty-input" data-id="{{ $item->id }}" value="{{ $item->quantity }}" min="1" max="20" style="width: 40px;" readonly>
                                        <button type="button" class="btn btn-sm btn-light border-0 p-1 px-2 font-bold cart-step-btn" data-action="increment" data-id="{{ $item->id }}">+</button>
                                    </div>

                                    <div class="text-end" style="min-width: 90px;">
                                        @if($item->product->sale_price && (float)$item->product->sale_price > 0 && (float)$item->product->sale_price < (float)$item->product->price)
                                            <span class="fw-black fs-5 cart-item-subtotal d-block" data-item-subtotal-id="{{ $item->id }}" style="color: #8e2a4e;">
                                                ₹{{ number_format($item->product->sale_price * $item->quantity, 2) }}
                                            </span>
                                            <del class="text-muted small d-block">
                                                ₹{{ number_format($item->product->price * $item->quantity, 2) }}
                                            </del>
                                        @else
                                            <span class="fw-black fs-5 cart-item-subtotal" data-item-subtotal-id="{{ $item->id }}" style="color: #8e2a4e;">
                                                ₹{{ number_format($item->product->effective_price * $item->quantity, 2) }}
                                            </span>
                                        @endif
                                    </div>

                                    <button type="button" class="btn btn-link text-rose-600 p-1 remove-cart-item-btn text-decoration-none" data-id="{{ $item->id }}" data-url="{{ route('cart.destroy', $item->id) }}" title="Remove Item">
                                        <i class="fa-solid fa-trash-can fs-5"></i>
                                    </button>
                                </div>
                            </div>
                        @endforeach

                        <div class="mt-4 pt-3 border-top border-slate-200 text-end">
                            <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Clear entire cart?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm rounded-full px-3 font-semibold">
                                    <i class="fa-solid fa-trash-can me-1"></i> Clear Cart
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fa-solid fa-bag-shopping text-slate-300 display-1 mb-3"></i>
                            <h3 class="text-slate-900 font-extrabold mb-2">Your Shopping Cart is Empty</h3>
                            <p class="text-slate-500 font-medium mb-4">Discover something thoughtful and personalized for your loved ones.</p>
                            <a href="{{ route('products.index') }}" class="btn btn-gradient px-5 py-3 rounded-full font-bold shadow-md">
                                <i class="fa-solid fa-gift me-2"></i> Start Shopping Now
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right Side: Summary Sidebar -->
            <div class="col-lg-4">
                <div class="summary-card-light">
                    <h3 class="text-2xl font-extrabold text-slate-900 mb-4 pb-2 border-bottom border-slate-200">
                        Order Summary
                    </h3>

                    @if($cartItems->count() > 0)
                        @php
                            $subtotal = $total;
                            $taxRate = (float) \App\Models\SiteSetting::get('tax_rate', 5);
                            $standardShippingFee = (float) \App\Models\SiteSetting::get('shipping_fee', 50);
                            $freeShippingThreshold = (float) \App\Models\SiteSetting::get('free_shipping_threshold', 500);
                            $giftWrapFeeSetting = (float) \App\Models\SiteSetting::get('gift_wrap_fee', 40);
                            $serviceFeeSetting = (float) \App\Models\SiteSetting::get('service_fee', 60);

                            $appliedCoupon = session('coupon');
                            $discountAmount = $appliedCoupon ? $appliedCoupon['calculated_discount'] : 0;
                            $subtotalAfterDiscount = max(0, $subtotal - $discountAmount);
                            $taxAmount = round(($subtotalAfterDiscount * $taxRate) / 100, 2);
                            $shippingCost = ($freeShippingThreshold > 0 && $subtotalAfterDiscount >= $freeShippingThreshold) ? 0 : $standardShippingFee;
                            $baseGrandTotal = $subtotalAfterDiscount + $taxAmount + $shippingCost;
                        @endphp

                        <!-- Coupon Code Apply Box -->
                        <div class="p-3 rounded-2xl border border-slate-200 mb-4" style="background: #f8fafc;">
                            <label class="font-bold text-slate-800 small mb-2 d-block">
                                <i class="fa-solid fa-ticket text-pink-700 me-1"></i> Apply Coupon Code
                            </label>
                            @if($appliedCoupon)
                                <div class="d-flex align-items-center justify-content-between bg-emerald-50 border border-emerald-200 p-2.5 rounded-xl">
                                    <div>
                                        <span class="badge bg-emerald-600 text-white font-mono uppercase px-2 py-1">{{ $appliedCoupon['code'] }}</span>
                                        <span class="text-emerald-800 font-bold small ms-2">-₹{{ number_format($discountAmount, 2) }}</span>
                                    </div>
                                    <form action="{{ route('coupon.remove') }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-link text-rose-600 p-0 font-bold text-decoration-none" title="Remove Coupon">
                                            <i class="fa-solid fa-xmark fs-6"></i>
                                        </button>
                                    </form>
                                </div>
                            @else
                                <form action="{{ route('coupon.apply') }}" method="POST" class="d-flex gap-2">
                                    @csrf
                                    <input type="text" name="code" placeholder="Enter coupon code" required class="form-control rounded-xl uppercase font-mono font-bold text-slate-900 border-slate-300">
                                    <button type="submit" class="btn btn-dark rounded-xl px-3 font-bold shadow-sm" style="background: #5c1830;">Apply</button>
                                </form>
                            @endif
                        </div>

                        <div class="d-flex justify-content-between text-slate-600 font-medium mb-2.5">
                            <span>Bag Subtotal</span>
                            <span class="text-slate-900 font-bold" id="summary-subtotal">₹{{ number_format($subtotal, 2) }}</span>
                        </div>

                        @if($discountAmount > 0)
                            <div class="d-flex justify-content-between text-emerald-700 font-medium mb-2.5">
                                <span>Coupon Discount</span>
                                <span class="font-bold" id="summary-discount">-₹{{ number_format($discountAmount, 2) }}</span>
                            </div>
                        @endif

                        @if($taxRate > 0)
                            <div class="d-flex justify-content-between text-slate-600 font-medium mb-2.5">
                                <span>Estimated Tax ({{ $taxRate }}%)</span>
                                <span class="text-slate-900 font-bold" id="summary-tax">₹{{ number_format($taxAmount, 2) }}</span>
                            </div>
                        @endif

                        <div class="d-flex justify-content-between text-slate-600 font-medium mb-2.5">
                            <span>Delivery Charges</span>
                            <span class="text-slate-900 font-bold" id="summary-shipping">
                                @if($shippingCost == 0)
                                    <span class="text-emerald-600 font-extrabold">FREE</span>
                                @else
                                    ₹{{ number_format($shippingCost, 2) }}
                                @endif
                            </span>
                        </div>

                        <hr class="border-slate-200 my-3">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="fs-5 text-slate-900 font-extrabold">Grand Total</span>
                            <span class="fs-3 font-black text-pink-800" id="summary-grand-total">₹{{ number_format($baseGrandTotal, 2) }}</span>
                        </div>

                        <button type="button" class="btn btn-gradient w-100 py-3 rounded-full font-bold shadow-md mb-2" data-bs-toggle="modal" data-bs-target="#checkoutModal">
                            Proceed to Checkout <i class="fa-solid fa-arrow-right ms-2"></i>
                        </button>
                        
                        <a href="{{ route('products.index') }}" class="btn btn-outline-custom w-100 py-2.5 rounded-full font-bold text-center">
                            Continue Shopping
                        </a>
                    @else
                        <p class="text-slate-500 font-medium mb-0">Add gift items to view price summary.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Checkout Modal with Razorpay Integration -->
@if($cartItems->count() > 0)
    <div class="modal fade" id="checkoutModal" tabindex="-1" aria-labelledby="checkoutModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-3xl border-0 shadow-2xl overflow-hidden" style="background: #ffffff; color: #0f172a;">
                <div class="modal-header border-bottom border-slate-200 p-4" style="background: linear-gradient(135deg, #5c1830 0%, #8e2a4e 100%);">
                    <h5 class="modal-title font-extrabold text-white fs-4" id="checkoutModalLabel">
                        <i class="fa-solid fa-truck-fast text-amber-300 me-2"></i> Instant Gift Checkout
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="checkout-form" action="{{ route('orders.store') }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label font-bold text-slate-800 small mb-1">Full Recipient Name <span class="text-rose-600">*</span></label>
                                <input type="text" id="cust_name" name="customer_name" value="{{ old('customer_name', auth()->user()?->name ?? '') }}" required placeholder="Enter Your Full Name" class="form-control rounded-xl border-slate-300 p-2.5 font-semibold text-slate-900">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label font-bold text-slate-800 small mb-1">Email Address <span class="text-rose-600">*</span></label>
                                <input type="email" id="cust_email" name="customer_email" value="{{ old('customer_email', auth()->user()?->email ?? '') }}" required placeholder="Enter Your Email Address" class="form-control rounded-xl border-slate-300 p-2.5 font-semibold text-slate-900">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label font-bold text-slate-800 small mb-1">Mobile Phone Number <span class="text-rose-600">*</span></label>
                                <input type="text" id="cust_phone" name="customer_phone" value="{{ old('customer_phone', auth()->user()?->phone ?? '') }}" required placeholder="Enter Your Mobile Number" class="form-control rounded-xl border-slate-300 p-2.5 font-semibold text-slate-900">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label font-bold text-slate-800 small mb-1">Payment Method <span class="text-rose-600">*</span></label>
                                <select id="pay_method" name="payment_method" class="form-select rounded-xl border-slate-300 p-2.5 font-bold text-slate-900" required>
                                    <option value="cod" selected>💵 Cash on Delivery (COD)</option>
                                    <option value="razorpay">💳 Razorpay (UPI, Credit/Debit Cards, Netbanking)</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label font-bold text-slate-800 small mb-1">Full Delivery Address (Street, City, Pincode) <span class="text-rose-600">*</span></label>
                                @php
                                    $defaultAddress = '';
                                    if (auth()->check() && auth()->user()->address) {
                                        $defaultAddress = auth()->user()->address;
                                        if (auth()->user()->city) $defaultAddress .= ', ' . auth()->user()->city;
                                        if (auth()->user()->state) $defaultAddress .= ', ' . auth()->user()->state;
                                        if (auth()->user()->pincode) $defaultAddress .= ' - ' . auth()->user()->pincode;
                                    }
                                @endphp
                                <textarea id="cust_address" name="shipping_address" required rows="2" class="form-control rounded-xl border-slate-300 p-2.5 font-semibold text-slate-900" placeholder="Enter complete shipping address with landmark and PIN code">{{ old('shipping_address', $defaultAddress) }}</textarea>
                            </div>

                            {{-- Optional Extra Charges Section --}}
                            <div class="col-12">
                                <div class="p-3 rounded-xl border border-slate-200 bg-slate-50">
                                    <h6 class="font-extrabold text-slate-900 mb-2 small text-uppercase"><i class="fa-solid fa-wand-magic-sparkles text-pink-700 me-1"></i> Optional Add-ons & Extra Services</h6>
                                    
                                    <div class="form-check mb-2">
                                        <input class="form-check-input addon-checkbox" type="checkbox" name="add_gift_wrap" value="1" id="add_gift_wrap" data-fee="{{ $giftWrapFeeSetting }}">
                                        <label class="form-check-label font-bold text-slate-800 small" for="add_gift_wrap">
                                            🎁 Premium Luxury Gift Wrapping & Card (+ ₹{{ number_format($giftWrapFeeSetting, 2) }})
                                        </label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input addon-checkbox" type="checkbox" name="add_express_service" value="1" id="add_express_service" data-fee="{{ $serviceFeeSetting }}">
                                        <label class="form-check-label font-bold text-slate-800 small" for="add_express_service">
                                            ⚡ Express Priority Handling & Delivery (+ ₹{{ number_format($serviceFeeSetting, 2) }})
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label font-bold text-slate-800 small mb-1">Delivery Notes (Optional)</label>
                                <input type="text" id="cust_notes" name="notes" placeholder="Special delivery time or instructions" class="form-control rounded-xl border-slate-300 p-2.5 font-medium text-slate-900">
                            </div>
                        </div>

                        <!-- Razorpay Alert Container -->
                        <div id="razorpay-error-alert" class="alert alert-danger rounded-xl mt-3 d-none"></div>
                    </div>
                    <div class="modal-footer border-top border-slate-200 p-3.5 bg-slate-50 d-flex justify-content-between align-items-center">
                        <button type="button" class="btn btn-light rounded-full px-4 font-bold" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" id="pay-submit-btn" class="btn btn-gradient rounded-full px-5 py-2.5 font-bold shadow-md">
                            <i class="fa-solid fa-lock me-1.5"></i> <span id="btn-text">Pay with Razorpay (₹<span id="modal-pay-amount">{{ number_format($baseGrandTotal, 2) }}</span>)</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        // AJAX Cart Quantity Stepper (+ / -)
        document.querySelectorAll('.cart-step-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const itemId = this.dataset.id;
                const action = this.dataset.action;
                const row = document.querySelector(`[data-cart-item-id="${itemId}"]`);
                const input = row ? row.querySelector('.cart-qty-input') : null;
                if (!input) return;

                let currentQty = parseInt(input.value) || 1;
                let newQty = action === 'increment' ? currentQty + 1 : currentQty - 1;
                if (newQty < 1 || newQty > 20) return;

                input.value = newQty;

                fetch(`/cart/${itemId}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ quantity: newQty })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const subtotalEl = row.querySelector('[data-item-subtotal-id]');
                        if (subtotalEl) {
                            subtotalEl.textContent = data.formatted_item_subtotal;
                        }
                        updateSummaryDisplay(data.summary);
                        document.querySelectorAll('[data-cart-count]').forEach(badge => {
                            badge.textContent = data.cart_count;
                        });
                    }
                })
                .catch(err => console.error('Cart update error:', err));
            });
        });

        // AJAX Remove Item Handler
        document.querySelectorAll('.remove-cart-item-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const itemId = this.dataset.id;
                const destroyUrl = this.dataset.url;
                const row = document.querySelector(`[data-cart-item-id="${itemId}"]`);

                if (!confirm('Are you sure you want to remove this item from your gift bag?')) return;

                fetch(destroyUrl, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        if (row) {
                            row.style.transition = 'all 0.4s ease';
                            row.style.opacity = '0';
                            row.style.transform = 'translateY(-10px)';
                            setTimeout(() => {
                                row.remove();
                                if (document.querySelectorAll('[data-cart-item-id]').length === 0) {
                                    location.reload();
                                }
                            }, 400);
                        }

                        updateSummaryDisplay(data.summary);
                        document.querySelectorAll('[data-cart-count]').forEach(badge => {
                            badge.textContent = data.cart_count;
                            if (data.cart_count === 0) badge.classList.add('d-none');
                        });
                        
                        if (window.showLuxuryToast) {
                            window.showLuxuryToast("Item Removed", "Product removed from cart", "info");
                        }
                    }
                })
                .catch(err => console.error('Cart remove error:', err));
            });
        });

        function updateSummaryDisplay(summary) {
            if (!summary) return;
            const subtotalEl = document.getElementById('summary-subtotal');
            const taxEl = document.getElementById('summary-tax');
            const shippingEl = document.getElementById('summary-shipping');
            const grandTotalEl = document.getElementById('summary-grand-total');
            const modalAmountEl = document.getElementById('modal-pay-amount');

            if (subtotalEl) subtotalEl.textContent = summary.formatted_subtotal;
            if (taxEl) taxEl.textContent = summary.formatted_tax;
            if (shippingEl) shippingEl.textContent = summary.formatted_shipping;
            if (grandTotalEl) grandTotalEl.textContent = summary.formatted_grand_total;
            if (modalAmountEl) modalAmountEl.textContent = summary.formatted_grand_total.replace('₹', '');
        }

        const payMethodSelect = document.getElementById('pay_method');
        const btnText = document.getElementById('btn-text');
        const checkoutForm = document.getElementById('checkout-form');
        const submitBtn = document.getElementById('pay-submit-btn');
        const errorAlert = document.getElementById('razorpay-error-alert');

        if (payMethodSelect && btnText) {
            payMethodSelect.addEventListener('change', function() {
                if (this.value === 'razorpay') {
                    btnText.textContent = 'Pay with Razorpay (₹{{ number_format($grandTotal ?? 0, 2) }})';
                } else {
                    btnText.textContent = 'Confirm Cash on Delivery';
                }
            });
        }

        if (checkoutForm) {
            checkoutForm.addEventListener('submit', function(e) {
                const method = payMethodSelect.value;
                if (method === 'razorpay') {
                    e.preventDefault();
                    
                    submitBtn.disabled = true;
                    btnText.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin me-1"></i> Opening Gateway...';
                    errorAlert.classList.add('d-none');

                    const formData = {
                        customer_name: document.getElementById('cust_name').value,
                        customer_email: document.getElementById('cust_email').value,
                        customer_phone: document.getElementById('cust_phone').value,
                        shipping_address: document.getElementById('cust_address').value,
                        notes: document.getElementById('cust_notes').value
                    };

                    fetch("{{ route('razorpay.initiate') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(formData)
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (!data.success) {
                            throw new Error(data.message || 'Could not initiate Razorpay order.');
                        }

                        const options = {
                            "key": data.key_id,
                            "amount": data.amount,
                            "currency": "INR",
                            "name": "Gifts and Wraps",
                            "description": "Order Payment",
                            "image": "{{ asset('assets/users/images/gifts-and-wraps-logo.png') }}",
                            "handler": function (response) {
                                btnText.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin me-1"></i> Verifying Payment...';
                                fetch("{{ route('razorpay.verify') }}", {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                        'Accept': 'application/json'
                                    },
                                    body: JSON.stringify({
                                        order_id: data.order_id,
                                        razorpay_payment_id: response.razorpay_payment_id,
                                        razorpay_order_id: response.razorpay_order_id || '',
                                        razorpay_signature: response.razorpay_signature || ''
                                    })
                                })
                                .then(vRes => vRes.json())
                                .then(vData => {
                                    if (vData.success) {
                                        window.location.href = vData.redirect_url;
                                    } else {
                                        alert('Payment verification failed: ' + vData.message);
                                        submitBtn.disabled = false;
                                        btnText.textContent = 'Pay with Razorpay (₹{{ number_format($grandTotal ?? 0, 2) }})';
                                    }
                                })
                                .catch(err => {
                                    alert('Verification error: ' + err.message);
                                    submitBtn.disabled = false;
                                    btnText.textContent = 'Pay with Razorpay (₹{{ number_format($grandTotal ?? 0, 2) }})';
                                });
                            },
                            "prefill": {
                                "name": data.customer_name,
                                "email": data.customer_email,
                                "contact": data.customer_phone
                            },
                            "theme": {
                                "color": "#8e2a4e"
                            },
                            "modal": {
                                "ondismiss": function() {
                                    submitBtn.disabled = false;
                                    btnText.textContent = 'Pay with Razorpay (₹{{ number_format($grandTotal ?? 0, 2) }})';
                                }
                            }
                        };

                        if (data.razorpay_order_id) {
                            options.order_id = data.razorpay_order_id;
                        }

                        const rzp = new Razorpay(options);
                        rzp.on('payment.failed', function (response) {
                            errorAlert.textContent = 'Payment Failed: ' + (response.error.description || response.error.reason || 'Payment was unsuccessful.');
                            errorAlert.classList.remove('d-none');
                            submitBtn.disabled = false;
                            btnText.textContent = 'Pay with Razorpay (₹{{ number_format($grandTotal ?? 0, 2) }})';
                        });
                        rzp.open();

                    })
                    .catch(err => {
                        errorAlert.textContent = err.message;
                        errorAlert.classList.remove('d-none');
                        submitBtn.disabled = false;
                        btnText.textContent = 'Pay with Razorpay (₹{{ number_format($grandTotal ?? 0, 2) }})';
                    });
                }
            });
        }
    });
</script>
@endpush
