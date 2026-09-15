@extends('layouts.store')

@section('title', 'Razorpay Standard Checkout | Gifts & Wraps')

@section('content')
<div class="py-5" style="background: linear-gradient(180deg, #fdf8f9 0%, #ffffff 100%); min-height: 80vh;">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card border-0 shadow-xl rounded-3xl overflow-hidden">
                    <div class="p-4 text-white text-center" style="background: linear-gradient(135deg, #5c1830 0%, #8e2a4e 100%);">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-white text-pink-900 mb-3 shadow" style="width: 64px; height: 64px;">
                            <i class="fa-solid fa-credit-card fs-3 text-pink-700"></i>
                        </div>
                        <h2 class="h4 font-extrabold mb-1">Razorpay Standard Checkout</h2>
                        <p class="text-white-50 small mb-0">Secure payments with UPI, Credit/Debit Cards & Netbanking</p>
                    </div>

                    <div class="card-body p-4 p-md-5">
                        <!-- Status Messages -->
                        <div id="payment-alert-success" class="alert alert-success rounded-2xl d-none mb-4 shadow-sm">
                            <div class="d-flex align-items-center">
                                <i class="fa-solid fa-circle-check fs-4 me-3 text-emerald-600"></i>
                                <div>
                                    <h6 class="font-bold text-emerald-900 mb-1">Payment Successful!</h6>
                                    <p class="small text-emerald-700 mb-0" id="success-message">Your payment was verified successfully.</p>
                                </div>
                            </div>
                            <div class="mt-3 p-2.5 bg-white rounded-xl border border-emerald-200 small font-mono">
                                <div><strong>Payment ID:</strong> <span id="res-payment-id"></span></div>
                                <div><strong>Order ID:</strong> <span id="res-order-id"></span></div>
                            </div>
                        </div>

                        <div id="payment-alert-error" class="alert alert-danger rounded-2xl d-none mb-4 shadow-sm">
                            <div class="d-flex align-items-center">
                                <i class="fa-solid fa-triangle-exclamation fs-4 me-3 text-rose-600"></i>
                                <div>
                                    <h6 class="font-bold text-rose-900 mb-1">Payment Failed</h6>
                                    <p class="small text-rose-700 mb-0" id="error-message">An error occurred during payment processing.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Checkout Form -->
                        <form id="razorpay-standard-form">
                            <div class="mb-3">
                                <label for="checkout_amount" class="form-label font-bold text-slate-800 small">
                                    Amount (INR) <span class="text-rose-600">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-slate-50 border-slate-300 font-bold text-slate-600">₹</span>
                                    <input type="number" id="checkout_amount" class="form-control font-bold text-slate-900 border-slate-300" min="1" step="1" value="100" required>
                                </div>
                                <div class="form-text text-muted small">Minimum ₹1.00 (100 paise)</div>
                            </div>

                            <div class="mb-3">
                                <label for="customer_name" class="form-label font-bold text-slate-800 small">Full Name</label>
                                <input type="text" id="customer_name" class="form-control font-semibold text-slate-900 border-slate-300" value="{{ auth()->user()?->name ?? 'Demo Customer' }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="customer_email" class="form-label font-bold text-slate-800 small">Email Address</label>
                                <input type="email" id="customer_email" class="form-control font-semibold text-slate-900 border-slate-300" value="{{ auth()->user()?->email ?? 'demo@example.com' }}" required>
                            </div>

                            <div class="mb-4">
                                <label for="customer_phone" class="form-label font-bold text-slate-800 small">Phone Number</label>
                                <input type="tel" id="customer_phone" class="form-control font-semibold text-slate-900 border-slate-300" value="{{ auth()->user()?->phone ?? '9999999999' }}" required>
                            </div>

                            <button type="button" id="pay-button" class="btn w-100 py-3 rounded-full font-bold shadow-lg text-white" style="background: linear-gradient(135deg, #5c1830 0%, #8e2a4e 100%);">
                                <i class="fa-solid fa-lock me-2"></i> Pay Now with Razorpay
                            </button>

                            <div class="text-center mt-3">
                                <span class="small text-muted">
                                    <i class="fa-solid fa-shield-halved text-emerald-600 me-1"></i> 256-bit SSL Encrypted &amp; PCI-DSS Compliant
                                </span>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const payBtn = document.getElementById('pay-button');
    const successAlert = document.getElementById('payment-alert-success');
    const errorAlert = document.getElementById('payment-alert-error');
    const errorMsg = document.getElementById('error-message');
    const successMsg = document.getElementById('success-message');
    const resPaymentId = document.getElementById('res-payment-id');
    const resOrderId = document.getElementById('res-order-id');

    payBtn.addEventListener('click', async function (e) {
        e.preventDefault();

        // Reset alerts
        successAlert.classList.add('d-none');
        errorAlert.classList.add('d-none');

        const amountInput = parseFloat(document.getElementById('checkout_amount').value);
        if (isNaN(amountInput) || amountInput < 1) {
            errorMsg.textContent = 'Amount must be at least ₹1.00 (100 paise).';
            errorAlert.classList.remove('d-none');
            return;
        }

        const amountPaise = Math.round(amountInput * 100);
        const customerName = document.getElementById('customer_name').value.trim();
        const customerEmail = document.getElementById('customer_email').value.trim();
        const customerPhone = document.getElementById('customer_phone').value.trim();

        payBtn.disabled = true;
        payBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin me-2"></i> Initializing Order...';

        try {
            // STEP 1: BACKEND - Create Order
            const orderRes = await fetch('/api/create-order', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    amount: amountPaise,
                    currency: 'INR',
                    receipt: 'rcpt_' + Date.now()
                })
            });

            const orderData = await orderRes.json();

            if (!orderRes.ok || !orderData.order_id) {
                throw new Error(orderData.message || 'Failed to create order on server.');
            }

            // STEP 2: FRONTEND - Open Razorpay Standard Checkout Modal
            const options = {
                key: "{{ config('services.razorpay.key') }}",
                amount: orderData.amount,
                currency: orderData.currency,
                name: "Gifts and Wraps",
                description: "Standard Web Checkout",
                image: "{{ asset('assets/users/images/gifts-and-wraps-logo.png') }}",
                order_id: orderData.order_id,
                prefill: {
                    name: customerName,
                    email: customerEmail,
                    contact: customerPhone
                },
                theme: {
                    color: "#8e2a4e"
                },
                handler: async function (response) {
                    payBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin me-2"></i> Verifying Signature...';

                    try {
                        // STEP 3: BACKEND - Verify Signature
                        const verifyRes = await fetch('/api/verify-payment', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                razorpay_order_id: response.razorpay_order_id,
                                razorpay_payment_id: response.razorpay_payment_id,
                                razorpay_signature: response.razorpay_signature
                            })
                        });

                        const verifyData = await verifyRes.json();

                        if (verifyRes.ok && verifyData.success) {
                            resPaymentId.textContent = response.razorpay_payment_id;
                            resOrderId.textContent = response.razorpay_order_id;
                            successMsg.textContent = verifyData.message || 'Payment verified successfully!';
                            successAlert.classList.remove('d-none');
                        } else {
                            throw new Error(verifyData.message || 'Payment verification failed: Signature mismatch.');
                        }
                    } catch (verifyErr) {
                        errorMsg.textContent = verifyErr.message;
                        errorAlert.classList.remove('d-none');
                    } finally {
                        payBtn.disabled = false;
                        payBtn.innerHTML = '<i class="fa-solid fa-lock me-2"></i> Pay Now with Razorpay';
                    }
                },
                modal: {
                    ondismiss: function () {
                        payBtn.disabled = false;
                        payBtn.innerHTML = '<i class="fa-solid fa-lock me-2"></i> Pay Now with Razorpay';
                    }
                }
            };

            const rzp = new Razorpay(options);

            // Error handling for payment failed
            rzp.on('payment.failed', function (response) {
                errorMsg.textContent = 'Payment Failed: ' + (response.error.description || response.error.reason || 'Unknown error');
                errorAlert.classList.remove('d-none');
                payBtn.disabled = false;
                payBtn.innerHTML = '<i class="fa-solid fa-lock me-2"></i> Pay Now with Razorpay';
            });

            rzp.open();

        } catch (err) {
            errorMsg.textContent = err.message;
            errorAlert.classList.remove('d-none');
            payBtn.disabled = false;
            payBtn.innerHTML = '<i class="fa-solid fa-lock me-2"></i> Pay Now with Razorpay';
        }
    });
});
</script>
@endpush
