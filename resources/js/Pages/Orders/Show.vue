<script setup>
import { ref, computed, onMounted } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import StoreLayout from '@/Layouts/StoreLayout.vue';

const props = defineProps({
    order: {
        type: Object,
        required: true,
    },
});

const page = usePage();
const isPaying = ref(false);
const paymentError = ref('');

const currentStatus = computed(() => {
    return (props.order.order_status || props.order.status || 'pending').toLowerCase();
});

const isPaymentPending = computed(() => {
    return (props.order.payment_status || '').toLowerCase() === 'pending';
});

const isPaymentFailed = computed(() => {
    return (props.order.payment_status || '').toLowerCase() === 'failed' || currentStatus.value === 'cancelled';
});

const isRazorpay = computed(() => {
    return (props.order.payment_method || '').toLowerCase() === 'razorpay';
});

const steps = [
    { key: 'pending', label: 'Order Placed', icon: 'fa-solid fa-receipt' },
    { key: 'processing', label: 'Processing & Wrapping', icon: 'fa-solid fa-box' },
    { key: 'shipped', label: 'Dispatched / In Transit', icon: 'fa-solid fa-truck-fast' },
    { key: 'delivered', label: 'Delivered', icon: 'fa-solid fa-gift' },
];

const currentStepIndex = computed(() => {
    switch (currentStatus.value) {
        case 'delivered': return 3;
        case 'shipped': return 2;
        case 'processing': return 1;
        case 'pending': return 0;
        default: return 0;
    }
});

const resolveUrl = (img) => {
    if (!img) return 'https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=200&q=80';
    if (img.startsWith('http://') || img.startsWith('https://')) return img;
    if (img.startsWith('uploads/')) return `/${img}`;
    return `/storage/${img}`;
};

const getStatusBadgeClass = (status) => {
    switch (status) {
        case 'delivered':
            return 'bg-emerald-50 text-emerald-700 border-emerald-200';
        case 'shipped':
            return 'bg-blue-50 text-blue-700 border-blue-200';
        case 'processing':
            return 'bg-indigo-50 text-indigo-700 border-indigo-200';
        case 'cancelled':
            return 'bg-rose-50 text-rose-700 border-rose-200';
        default:
            return 'bg-amber-50 text-amber-700 border-amber-200';
    }
};

const getPaymentBadgeClass = (status) => {
    switch ((status || '').toLowerCase()) {
        case 'paid':
            return 'bg-emerald-50 text-emerald-700 border-emerald-200';
        case 'failed':
            return 'bg-rose-50 text-rose-700 border-rose-200';
        default:
            return 'bg-amber-50 text-amber-700 border-amber-200';
    }
};

// Dynamically load Razorpay checkout script if needed
const loadRazorpay = () => {
    return new Promise((resolve) => {
        if (window.Razorpay) {
            resolve(true);
            return;
        }
        const script = document.createElement('script');
        script.src = 'https://checkout.razorpay.com/v1/checkout.js';
        script.onload = () => resolve(true);
        script.onerror = () => resolve(false);
        document.body.appendChild(script);
    });
};

const refreshOrderStatus = () => {
    window.location.reload();
};

// Complete pending or retry failed payment via Razorpay
const payNow = async () => {
    if (isPaying.value) return;
    isPaying.value = true;
    paymentError.value = '';

    try {
        const loaded = await loadRazorpay();
        if (!loaded) {
            paymentError.value = 'Failed to load Razorpay SDK. Please check your internet connection.';
            isPaying.value = false;
            return;
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const response = await fetch(`/orders/${props.order.id}/razorpay/initiate`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
        });

        const data = await response.json();

        if (!data.success || !data.razorpay_order_id) {
            paymentError.value = data.message || 'Could not initiate Razorpay payment.';
            isPaying.value = false;
            return;
        }

        const options = {
            key: data.key_id || 'rzp_test_Tcc6Np58yDKzMs',
            amount: data.amount,
            currency: 'INR',
            name: 'Gifts and Wraps',
            description: `Payment for Order #${props.order.order_number || props.order.id}`,
            image: '/assets/users/images/gifts-and-wraps-logo.png',
            order_id: data.razorpay_order_id,
            handler: function (res) {
                // Safety timer for page freeze
                const safetyTimer = setTimeout(() => {
                    window.location.reload();
                }, 12000);

                router.post('/razorpay/verify', {
                    razorpay_payment_id: res.razorpay_payment_id,
                    razorpay_order_id: res.razorpay_order_id,
                    razorpay_signature: res.razorpay_signature,
                    order_id: props.order.id,
                }, {
                    preserveScroll: true,
                    onSuccess: () => {
                        clearTimeout(safetyTimer);
                        window.location.reload();
                    },
                    onError: (err) => {
                        clearTimeout(safetyTimer);
                        console.error('Verification error:', err);
                        window.location.reload();
                    }
                });
            },
            prefill: {
                name: props.order.customer_name,
                email: props.order.customer_email,
                contact: props.order.customer_phone,
            },
            theme: {
                color: '#691733',
            },
            modal: {
                ondismiss: function () {
                    isPaying.value = false;
                }
            }
        };

        const rzp = new window.Razorpay(options);

        // Handle failure inside Razorpay popup
        rzp.on('payment.failed', function (failedRes) {
            const errDesc = failedRes.error?.description || 'Payment was declined or failed by bank.';
            paymentError.value = errDesc;
            fetch('/razorpay/failed', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    order_id: props.order.id,
                    error_description: errDesc,
                    error_code: failedRes.error?.code,
                }),
            }).finally(() => {
                window.location.reload();
            });
        });

        rzp.open();
        isPaying.value = false;
    } catch (err) {
        console.error(err);
        paymentError.value = 'An error occurred while connecting to Razorpay.';
        isPaying.value = false;
    }
};

// Google Ads Purchase Conversion Tracking
const trackPurchaseConversion = () => {
    if (!props.order) return;

    const paymentStatus = (props.order.payment_status || '').toLowerCase();
    const paymentMethod = (props.order.payment_method || '').toLowerCase();
    const orderStatus = (props.order.order_status || '').toLowerCase();

    // Do not trigger conversion if order is cancelled or payment failed
    if (paymentStatus === 'failed' || orderStatus === 'cancelled') {
        return;
    }

    // Must be either paid online or placed via Cash on Delivery
    const isSuccessfulOrder = paymentStatus === 'paid' || paymentMethod === 'cod';
    if (!isSuccessfulOrder) {
        return;
    }

    const urlParams = typeof window !== 'undefined' ? new URLSearchParams(window.location.search) : null;
    const isPurchasedUrl = urlParams?.has('purchased');
    const flashSuccess = page.props.flash?.success;

    // Check if placed within the last 15 minutes
    const createdAtTime = props.order.created_at ? new Date(props.order.created_at).getTime() : 0;
    const isRecent = createdAtTime > 0 && (Date.now() - createdAtTime) < 15 * 60 * 1000;

    const shouldTrack = isPurchasedUrl || !!flashSuccess || isRecent;
    const storageKey = `gads_conv_AW18551488392_${props.order.id}`;
    const alreadyTracked = typeof window !== 'undefined' && window.sessionStorage.getItem(storageKey);

    if (shouldTrack && !alreadyTracked) {
        const orderValue = parseFloat(props.order.total_amount) || 1.0;
        const transactionId = String(props.order.order_number || props.order.id || '');

        if (typeof window.gtag === 'function') {
            window.gtag('event', 'conversion', {
                'send_to': 'AW-18551488392/ccbBCKujjLEdEIj_hI5F',
                'value': orderValue,
                'currency': 'INR',
                'transaction_id': transactionId,
            });
        } else if (window.dataLayer) {
            window.dataLayer.push({
                'event': 'conversion',
                'send_to': 'AW-18551488392/ccbBCKujjLEdEIj_hI5F',
                'value': orderValue,
                'currency': 'INR',
                'transaction_id': transactionId,
            });
        }

        if (typeof window !== 'undefined') {
            window.sessionStorage.setItem(storageKey, 'true');
        }
    }
};

const isOrderConfirmedBanner = computed(() => {
    const isPaid = (props.order.payment_status || '').toLowerCase() === 'paid';
    const isCod = (props.order.payment_method || '').toLowerCase() === 'cod';
    const isFailed = (props.order.payment_status || '').toLowerCase() === 'failed' || currentStatus.value === 'cancelled';
    if (isFailed || (!isPaid && !isCod)) return false;

    const urlParams = typeof window !== 'undefined' ? new URLSearchParams(window.location.search) : null;
    return !!page.props.flash?.success || !!urlParams?.has('purchased');
});

onMounted(() => {
    trackPurchaseConversion();
});
</script>

<template>
    <StoreLayout>
        <Head :title="`Order #${order.order_number || order.id} Details | Gifts and Wraps`" />

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-7">
            
            <!-- Breadcrumbs -->
            <div class="flex items-center gap-2 text-xs text-slate-500 font-medium">
                <Link href="/dashboard" class="hover:text-[#691733] transition-colors">Dashboard</Link>
                <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
                <Link href="/orders" class="hover:text-[#691733] transition-colors">My Orders</Link>
                <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
                <span class="text-slate-800 font-semibold">Order #{{ order.order_number || order.id }}</span>
            </div>

            <!-- Header Card -->
            <div class="bg-white rounded-2xl p-6 sm:p-7 border border-slate-200/80 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="text-[11px] font-semibold text-[#691733] uppercase tracking-widest block mb-0.5">Order Details</span>
                    <h1 class="text-xl sm:text-2xl font-serif font-bold text-slate-900 tracking-tight">
                        Order #{{ order.order_number || order.id }}
                    </h1>
                    <p class="text-xs text-slate-500 mt-1">
                        Placed on {{ new Date(order.created_at).toLocaleString('en-IN', { dateStyle: 'long', timeStyle: 'short' }) }}
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <span
                        class="px-3 py-1 rounded-full text-xs font-semibold uppercase tracking-wider border shadow-2xs"
                        :class="getStatusBadgeClass(currentStatus)"
                    >
                        Status: {{ currentStatus }}
                    </span>
                </div>
            </div>

            <!-- Order Placed / Payment Successful Confirmation Banner -->
            <div
                v-if="isOrderConfirmedBanner"
                class="bg-emerald-50 border border-emerald-200/90 rounded-2xl p-5 shadow-xs flex items-start gap-3.5"
            >
                <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5">
                    <i class="fa-solid fa-circle-check text-xl"></i>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-emerald-950">Thank You for Your Order! 🎉</h4>
                    <p class="text-xs text-emerald-800/90 mt-0.5 leading-relaxed">
                        Your order has been confirmed successfully. We have received your order details and sent a confirmation email. We're packing your gift with care!
                    </p>
                </div>
            </div>

            <!-- Failed / Cancelled Payment Alert Banner -->
            <div
                v-if="isPaymentFailed && isRazorpay"
                class="bg-rose-50/95 border border-rose-200 rounded-2xl p-5 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4"
            >
                <div class="flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center shrink-0 mt-0.5">
                        <i class="fa-solid fa-triangle-exclamation text-lg"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-rose-950">Payment Failed / Order Cancelled</h4>
                        <p class="text-xs text-rose-800/90 mt-0.5 leading-relaxed">
                            The previous payment attempt was declined or cancelled. No amount was deducted from your account. You can retry safely below using UPI, Card, or Net Banking.
                        </p>
                        <p v-if="paymentError || order.notes" class="text-xs font-semibold text-rose-700 mt-1.5 flex items-center gap-1.5">
                            <i class="fa-solid fa-circle-info"></i> {{ paymentError || order.notes }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <button
                        type="button"
                        @click="refreshOrderStatus"
                        class="px-3.5 py-2 rounded-full border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-semibold transition"
                        title="Refresh Status"
                    >
                        <i class="fa-solid fa-rotate-right me-1"></i> Refresh
                    </button>
                    <button
                        type="button"
                        @click="payNow"
                        :disabled="isPaying"
                        class="pay-now-btn"
                    >
                        <i v-if="isPaying" class="fa-solid fa-circle-notch fa-spin"></i>
                        <i v-else class="fa-solid fa-rotate-left"></i>
                        <span>{{ isPaying ? 'Opening Gateway...' : 'Retry Payment' }}</span>
                    </button>
                </div>
            </div>

            <!-- Pending Payment Alert Banner (If Razorpay & Pending) -->
            <div
                v-else-if="isPaymentPending && isRazorpay"
                class="bg-amber-50/90 border border-amber-200 rounded-2xl p-5 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4"
            >
                <div class="flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 mt-0.5">
                        <i class="fa-solid fa-clock text-lg"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-amber-900">Payment Pending via Razorpay</h4>
                        <p class="text-xs text-amber-800/90 mt-0.5 leading-relaxed">
                            Your order has been registered, but online payment is awaiting completion. Click below to securely pay via UPI, Cards, or Net Banking.
                        </p>
                        <p v-if="paymentError" class="text-xs font-semibold text-rose-600 mt-1.5">
                            <i class="fa-solid fa-circle-exclamation me-1"></i> {{ paymentError }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <button
                        type="button"
                        @click="refreshOrderStatus"
                        class="px-3.5 py-2 rounded-full border border-amber-300 text-amber-800 hover:bg-amber-100/70 text-xs font-semibold transition"
                        title="Refresh Status"
                    >
                        <i class="fa-solid fa-rotate-right me-1"></i> Refresh
                    </button>
                    <button
                        type="button"
                        @click="payNow"
                        :disabled="isPaying"
                        class="pay-now-btn"
                    >
                        <i v-if="isPaying" class="fa-solid fa-circle-notch fa-spin"></i>
                        <i v-else class="fa-solid fa-bolt"></i>
                        <span>{{ isPaying ? 'Opening Gateway...' : 'Pay Now via Razorpay' }}</span>
                    </button>
                </div>
            </div>

            <!-- Live Tracking Stepper -->
            <div class="bg-white rounded-2xl p-6 sm:p-7 border border-slate-200/80 shadow-sm space-y-5">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-800 flex items-center gap-2">
                    <i class="fa-solid fa-route text-[#691733]"></i> Live Delivery Progress
                </h3>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div
                        v-for="(step, idx) in steps"
                        :key="step.key"
                        class="p-4 rounded-xl border transition-all flex flex-col items-center text-center space-y-2"
                        :class="idx <= currentStepIndex 
                            ? 'bg-[#691733]/5 border-[#691733]/25 text-[#691733]' 
                            : 'bg-slate-50/70 border-slate-200/80 text-slate-400'"
                    >
                        <div
                            class="w-10 h-10 rounded-xl flex items-center justify-center text-sm shadow-2xs"
                            :class="idx <= currentStepIndex ? 'bg-[#691733] text-white' : 'bg-slate-200 text-slate-500'"
                        >
                            <i :class="step.icon"></i>
                        </div>
                        <span class="text-xs font-semibold leading-tight">{{ step.label }}</span>
                        <span v-if="idx <= currentStepIndex" class="text-[11px] font-medium text-emerald-700 flex items-center gap-1">
                            <i class="fa-solid fa-check text-[10px]"></i> Completed
                        </span>
                        <span v-else class="text-[11px] font-normal text-slate-400">Upcoming</span>
                    </div>
                </div>
            </div>

            <!-- Order Items & Shipping Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-7">
                
                <!-- Left 2 Cols: Order Items -->
                <div class="lg:col-span-2 bg-white rounded-2xl p-6 sm:p-7 border border-slate-200/80 shadow-sm space-y-4">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900 pb-3 border-b border-slate-100 flex items-center justify-between">
                        <span>Items in Your Hamper ({{ order.items ? order.items.length : 0 }})</span>
                        <span class="text-[11px] text-slate-400 font-normal uppercase">Verified</span>
                    </h3>

                    <div class="divide-y divide-slate-100">
                        <div
                            v-for="item in order.items"
                            :key="item.id"
                            class="py-4 flex items-center justify-between gap-4 first:pt-1 last:pb-1"
                        >
                            <div class="flex items-center gap-4">
                                <img
                                    :src="resolveUrl(item.product?.image)"
                                    :alt="item.product_name || item.product?.name"
                                    class="w-15 h-15 rounded-xl object-cover border border-slate-100 shrink-0 shadow-2xs"
                                />
                                <div>
                                    <h4 class="font-semibold text-xs sm:text-sm text-slate-900 leading-snug">
                                        {{ item.product_name || item.product?.name || 'Luxury Gift Hamper' }}
                                    </h4>
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        Qty: {{ item.quantity }} × ₹{{ Number(item.unit_price || item.price || 0).toLocaleString('en-IN') }}
                                    </p>
                                    <p v-if="item.custom_note" class="text-[11px] text-[#691733] italic mt-0.5 flex items-center gap-1">
                                        <i class="fa-solid fa-pen-nib text-[10px]"></i> "{{ item.custom_note }}"
                                    </p>
                                </div>
                            </div>

                            <span class="text-sm font-bold text-slate-900 shrink-0">
                                ₹{{ Number(item.subtotal || ((item.unit_price || item.price || 0) * item.quantity)).toLocaleString('en-IN') }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Right Col: Shipping & Summary -->
                <div class="space-y-6">
                    
                    <!-- Delivery Address Card -->
                    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-3">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-800 flex items-center gap-1.5">
                            <i class="fa-solid fa-location-dot text-[#691733]"></i> Delivery Information
                        </h3>
                        <div class="text-xs text-slate-600 space-y-1.5 leading-relaxed">
                            <p class="font-bold text-slate-900 text-[13px]">{{ order.customer_name }}</p>
                            <p class="whitespace-pre-line text-slate-600">{{ order.shipping_address }}</p>
                            <div class="pt-1.5 border-t border-slate-100 flex flex-col gap-1 text-[11px] text-slate-500">
                                <p><i class="fa-solid fa-phone text-slate-400 w-4"></i> {{ order.customer_phone }}</p>
                                <p><i class="fa-solid fa-envelope text-slate-400 w-4"></i> {{ order.customer_email }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Info Card -->
                    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-4">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-800 flex items-center gap-1.5">
                            <i class="fa-solid fa-credit-card text-[#691733]"></i> Payment & Billing
                        </h3>
                        
                        <div class="space-y-2 text-xs text-slate-600">
                            <div class="flex justify-between items-center py-0.5">
                                <span class="text-slate-500">Payment Method:</span>
                                <span class="font-bold uppercase text-slate-900 tracking-wider text-[11px]">
                                    {{ order.payment_method }}
                                </span>
                            </div>

                            <div class="flex justify-between items-center py-0.5">
                                <span class="text-slate-500">Payment Status:</span>
                                <span
                                    class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider border shadow-2xs"
                                    :class="getPaymentBadgeClass(order.payment_status)"
                                >
                                    {{ order.payment_status || 'Pending' }}
                                </span>
                            </div>

                            <div class="pt-2 border-t border-slate-100 space-y-1 text-slate-500">
                                <div class="flex justify-between">
                                    <span>Items Subtotal:</span>
                                    <span class="font-medium text-slate-800">₹{{ Number(order.subtotal || 0).toLocaleString('en-IN') }}</span>
                                </div>
                                <div v-if="Number(order.discount_amount) > 0" class="flex justify-between text-emerald-600 font-medium">
                                    <span>Discount ({{ order.coupon_code }}):</span>
                                    <span>- ₹{{ Number(order.discount_amount).toLocaleString('en-IN') }}</span>
                                </div>
                                <div v-if="Number(order.tax) > 0" class="flex justify-between">
                                    <span>GST / Taxes:</span>
                                    <span class="font-medium text-slate-800">₹{{ Number(order.tax).toLocaleString('en-IN') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Shipping Delivery:</span>
                                    <span class="font-medium text-slate-800">
                                        {{ Number(order.shipping_cost) > 0 ? `₹${Number(order.shipping_cost).toLocaleString('en-IN')}` : 'Free' }}
                                    </span>
                                </div>
                                <div v-if="Number(order.gift_wrap_cost) > 0" class="flex justify-between">
                                    <span>Luxury Gift Wrapping:</span>
                                    <span class="font-medium text-slate-800">₹{{ Number(order.gift_wrap_cost).toLocaleString('en-IN') }}</span>
                                </div>
                                <div v-if="Number(order.service_charge) > 0" class="flex justify-between">
                                    <span>Express Handling:</span>
                                    <span class="font-medium text-slate-800">₹{{ Number(order.service_charge).toLocaleString('en-IN') }}</span>
                                </div>
                            </div>

                            <div class="pt-3 border-t border-slate-200 flex justify-between items-baseline">
                                <span class="font-bold text-slate-800 text-xs">Total Amount:</span>
                                <span class="text-xl font-black text-[#691733] tracking-tight">
                                    ₹{{ Number(order.total_amount).toLocaleString('en-IN') }}
                                </span>
                            </div>
                        </div>

                        <!-- Pay Now / Retry button inside the Payment Card if pending or failed -->
                        <div v-if="(isPaymentPending || isPaymentFailed) && isRazorpay" class="pt-2">
                            <button
                                type="button"
                                @click="payNow"
                                :disabled="isPaying"
                                class="w-full pay-now-btn justify-center"
                            >
                                <i v-if="isPaying" class="fa-solid fa-circle-notch fa-spin"></i>
                                <i v-else-if="isPaymentFailed" class="fa-solid fa-rotate-left"></i>
                                <i v-else class="fa-solid fa-shield-halved"></i>
                                <span>{{ isPaying ? 'Processing...' : (isPaymentFailed ? 'Retry Payment Online' : 'Pay Online Now') }}</span>
                            </button>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </StoreLayout>
</template>

<style scoped>
.pay-now-btn {
    background: linear-gradient(135deg, #691733 0%, #8e2a4e 100%);
    color: #ffffff;
    border: none;
    border-radius: 50px;
    padding: 10px 22px;
    font-size: 0.82rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    box-shadow: 0 4px 14px rgba(105, 23, 51, 0.28);
    transition: all 0.2s ease;
    letter-spacing: 0.01em;
}

.pay-now-btn:hover:not(:disabled) {
    background: linear-gradient(135deg, #7a1b3c 0%, #9e3057 100%);
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(105, 23, 51, 0.38);
}

.pay-now-btn:disabled {
    opacity: 0.7;
    cursor: not-allowed;
}
</style>
