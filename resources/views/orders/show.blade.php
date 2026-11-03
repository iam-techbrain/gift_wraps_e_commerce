@extends('layouts.store')

@section('title', 'Order #' . $order->order_number . ' | Gifts and Wraps')

@push('styles')
<style>
    /* Order Details Light Container */
    .order-detail-luxury {
        background: #ffffff !important;
        color: #0f172a !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 24px !important;
        padding: 30px !important;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06) !important;
    }

    .info-card-light {
        background: #f8fafc !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 16px !important;
        padding: 20px !important;
    }

    .order-table-light th {
        background: #f1f5f9 !important;
        color: #475569 !important;
        font-weight: 700 !important;
        border-bottom: 2px solid #e2e8f0 !important;
        padding: 14px 16px !important;
    }

    .order-table-light td {
        color: #0f172a !important;
        padding: 16px !important;
        border-bottom: 1px solid #f1f5f9 !important;
    }
    .hero-banner-order-show {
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
        <div class="hero-banner-order-show p-4 p-md-5 mb-4 text-white">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="badge bg-white/20 text-white border border-white/30 px-3.5 py-2 rounded-pill mb-3 inline-block font-bold">
                        <i class="fa-solid fa-file-invoice text-amber-300 me-1"></i> Official Gift Invoice
                    </span>
                    <h1 class="text-4xl lg:text-5xl font-extrabold text-white mb-2 leading-tight" style="font-family: 'Playfair Display', Georgia, serif;">
                        Order Details
                    </h1>
                    <p class="text-slate-200 text-lg mb-0 font-medium max-w-2xl">
                        Placed on {{ $order->created_at->format('F d, Y - h:i A') }} | Live Tracking & Payment Verification
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                    <a href="{{ route('orders.index') }}" class="btn btn-light rounded-pill px-4 py-2.5 font-bold shadow-md">
                        <i class="fa-solid fa-arrow-left me-1 text-pink-700"></i> Back to Orders
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Order Container (Clean White) -->
        <div class="order-detail-luxury">
            <!-- Header Section -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 border-bottom border-slate-200 pb-4 mb-4">
                <div>
                    <span class="badge bg-pink-100 text-pink-700 font-bold px-3 py-1 rounded-pill mb-2 inline-block">
                        <i class="fa-solid fa-file-invoice me-1"></i> Official Purchase Invoice
                    </span>
                    <h1 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mb-1">Order #{{ $order->order_number }}</h1>
                    <p class="text-slate-500 small mb-0 font-medium">
                        <i class="fa-regular fa-calendar me-1"></i> Placed on {{ $order->created_at->format('F d, Y - h:i A') }}
                    </p>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-2">
                    @if($order->order_status == 'delivered')
                        <span class="badge bg-emerald-100 text-emerald-800 border border-emerald-300 px-3.5 py-2 rounded-pill font-bold fs-6">
                            <i class="fa-solid fa-circle-check me-1"></i> {{ ucfirst($order->order_status) }}
                        </span>
                    @elseif($order->order_status == 'cancelled')
                        <span class="badge bg-rose-100 text-rose-800 border border-rose-300 px-3.5 py-2 rounded-pill font-bold fs-6">
                            <i class="fa-solid fa-circle-xmark me-1"></i> {{ ucfirst($order->order_status) }}
                        </span>
                    @else
                        <span class="badge bg-amber-100 text-amber-800 border border-amber-300 px-3.5 py-2 rounded-pill font-bold fs-6">
                            <i class="fa-solid fa-truck-ramp-box me-1"></i> {{ ucfirst($order->order_status ?? 'Processing') }}
                        </span>
                    @endif

                    <span class="badge bg-slate-100 text-slate-800 border border-slate-300 px-3.5 py-2 rounded-pill font-bold fs-6">
                        Payment: {{ strtoupper($order->payment_status) }} ({{ strtoupper($order->payment_method ?? 'COD') }})
                    </span>

                    @if($order->payment_status == 'pending')
                        <button type="button" id="pay-now-btn" class="btn btn-gradient btn-sm rounded-pill px-4 py-2 font-bold shadow">
                            <i class="fa-solid fa-credit-card me-1"></i> Pay Now via Razorpay (₹{{ number_format($order->total_amount, 2) }})
                        </button>
                    @endif
                </div>
            </div>


            <!-- Customer & Price Breakdown Row -->
            <div class="row g-4 mb-5">
                <!-- Customer Info -->
                <div class="col-md-6">
                    <div class="info-card-light h-100">
                        <h5 class="text-slate-900 font-extrabold mb-3 pb-2 border-bottom border-slate-200">
                            <i class="fa-solid fa-truck-fast me-2" style="color: #8e2a4e;"></i> Shipping & Customer Info
                        </h5>
                        <div class="mb-2">
                            <span class="text-slate-500 small font-semibold">Recipient Name:</span>
                            <strong class="text-slate-900 d-block font-bold">{{ $order->customer_name }}</strong>
                        </div>
                        <div class="mb-2">
                            <span class="text-slate-500 small font-semibold">Email & Phone:</span>
                            <span class="text-slate-800 d-block font-medium">{{ $order->customer_email }} | {{ $order->customer_phone }}</span>
                        </div>
                        <div>
                            <span class="text-slate-500 small font-semibold">Delivery Address:</span>
                            <p class="text-slate-800 mb-0 font-medium leading-relaxed">{{ $order->shipping_address }}</p>
                        </div>
                        @if($order->notes)
                            <div class="mt-3 p-2.5 rounded-lg bg-amber-50 border border-amber-200">
                                <small class="text-amber-800 font-bold d-block"><i class="fa-solid fa-note-sticky me-1"></i> Special Note:</small>
                                <span class="text-amber-900 small font-medium">{{ $order->notes }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Price Breakdown -->
                <div class="col-md-6">
                    <div class="info-card-light h-100 d-flex flex-column">
                        <h5 class="text-slate-900 font-extrabold mb-3 pb-2 border-bottom border-slate-200">
                            <i class="fa-solid fa-receipt me-2" style="color: #8e2a4e;"></i> Payment Summary
                        </h5>
                        <div class="d-flex justify-content-between text-slate-600 mb-2 font-medium">
                            <span>Items Subtotal</span>
                            <span class="text-slate-900 font-bold">₹{{ number_format($order->subtotal, 2) }}</span>
                        </div>

                        @if($order->discount_amount > 0)
                            <div class="d-flex justify-content-between text-emerald-700 mb-2 font-medium">
                                <span>Coupon Discount ({{ $order->coupon_code }})</span>
                                <span class="font-bold">-₹{{ number_format($order->discount_amount, 2) }}</span>
                            </div>
                        @endif

                        @if($order->tax > 0)
                            <div class="d-flex justify-content-between text-slate-600 mb-2 font-medium">
                                <span>GST / Taxes</span>
                                <span class="text-slate-900 font-bold">₹{{ number_format($order->tax, 2) }}</span>
                            </div>
                        @endif

                        <div class="d-flex justify-content-between text-slate-600 mb-2 font-medium">
                            <span>Delivery Charges</span>
                            <span class="text-slate-900 font-bold">
                                @if($order->shipping_cost > 0)
                                    ₹{{ number_format($order->shipping_cost, 2) }}
                                @else
                                    <span class="text-emerald-600 font-bold">FREE</span>
                                @endif
                            </span>
                        </div>

                        @if($order->gift_wrap_cost > 0)
                            <div class="d-flex justify-content-between text-slate-600 mb-2 font-medium">
                                <span>Premium Gift Wrapping</span>
                                <span class="text-slate-900 font-bold">₹{{ number_format($order->gift_wrap_cost, 2) }}</span>
                            </div>
                        @endif

                        @if($order->service_charge > 0)
                            <div class="d-flex justify-content-between text-slate-600 mb-2 font-medium">
                                <span>Express Priority Service</span>
                                <span class="text-slate-900 font-bold">₹{{ number_format($order->service_charge, 2) }}</span>
                            </div>
                        @endif

                        <hr class="border-slate-200 mt-auto">
                        <div class="d-flex justify-content-between align-items-center pt-2">
                            <span class="font-extrabold text-slate-900 fs-5">Total Paid Amount</span>
                            <span class="font-black fs-3" style="color: #8e2a4e !important;">₹{{ number_format($order->total_amount, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Items Table -->
            <h5 class="text-slate-900 font-extrabold mb-3">
                <i class="fa-solid fa-gifts me-2" style="color: #8e2a4e;"></i> Purchased Gift Items ({{ $order->items->count() }})
            </h5>
            <div class="table-responsive rounded-3 overflow-hidden border border-slate-200">
                <table class="table order-table-light align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Item Details</th>
                            <th class="text-center">Unit Price</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>
                                    <b class="text-slate-900 font-bold fs-6 d-block">{{ $item->product_name }}</b>
                                    @if($item->custom_note)
                                        <small class="text-pink-700 font-semibold"><i class="fa-solid fa-pen-fancy me-1"></i> Note: {{ $item->custom_note }}</small>
                                    @endif
                                </td>
                                <td class="text-center text-slate-600 font-medium">₹{{ number_format($item->unit_price, 2) }}</td>
                                <td class="text-center text-slate-900 font-bold fs-6">{{ $item->quantity }}</td>
                                <td class="text-end font-extrabold fs-6" style="color: #8e2a4e;">₹{{ number_format($item->subtotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection

@if($order->payment_status == 'pending')
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const payNowBtn = document.getElementById('pay-now-btn');
        if (payNowBtn) {
            payNowBtn.addEventListener('click', function() {
                payNowBtn.disabled = true;
                payNowBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin me-1"></i> Connecting...';

                fetch("{{ route('razorpay.initiate-order', $order->id) }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (!data.success) {
                        alert(data.message || 'Payment initiation failed.');
                        payNowBtn.disabled = false;
                        payNowBtn.innerHTML = '<i class="fa-solid fa-credit-card me-1"></i> Pay Now via Razorpay';
                        return;
                    }

                    const options = {
                        "key": data.key_id,
                        "amount": data.amount,
                        "currency": "INR",
                        "name": "Gifts and Wraps",
                        "description": "Order #{{ $order->order_number }}",
                        "image": "{{ asset('assets/users/images/gifts-and-wraps-logo.png') }}",
                        "handler": function (response) {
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
                                    window.location.reload();
                                } else {
                                    alert('Payment verification failed: ' + vData.message);
                                    payNowBtn.disabled = false;
                                }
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
                                payNowBtn.disabled = false;
                                payNowBtn.innerHTML = '<i class="fa-solid fa-credit-card me-1"></i> Pay Now via Razorpay';
                            }
                        }
                    };

                    if (data.razorpay_order_id) {
                        options.order_id = data.razorpay_order_id;
                    }

                    const rzp = new Razorpay(options);
                    rzp.on('payment.failed', function (response) {
                        alert('Payment Failed: ' + (response.error.description || response.error.reason || 'Payment could not be completed.'));
                        payNowBtn.disabled = false;
                        payNowBtn.innerHTML = '<i class="fa-solid fa-credit-card me-1"></i> Pay Now via Razorpay';
                    });
                    rzp.open();

                })
                .catch(err => {
                    alert('Error: ' + err.message);
                    payNowBtn.disabled = false;
                    payNowBtn.innerHTML = '<i class="fa-solid fa-credit-card me-1"></i> Pay Now via Razorpay';
                });
            });
        }
    });
</script>
@endpush
@endif

@push('scripts')
<!-- Event snippet for Purchase conversion page -->
<script>
    @if(($order->payment_status === 'paid' || $order->payment_method === 'cod') && $order->order_status !== 'cancelled')
    (function() {
        var storageKey = 'gads_conv_AW18551488392_{{ $order->id }}';
        if (!sessionStorage.getItem(storageKey)) {
            var gtagFn = window.gtag || function() {
                (window.dataLayer = window.dataLayer || []).push(arguments);
            };
            gtagFn('event', 'conversion', {
                'send_to': 'AW-18551488392/ccbBCKujjLEdEIj_hI5F',
                'value': {{ (float) $order->total_amount }},
                'currency': 'INR',
                'transaction_id': '{{ $order->order_number ?? $order->id }}'
            });
            sessionStorage.setItem(storageKey, 'true');
        }
    })();
    @endif
</script>
@endpush

