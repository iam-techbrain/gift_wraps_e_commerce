<script setup>
import { ref, computed } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import StoreLayout from '@/Layouts/StoreLayout.vue';

const page = usePage();

const props = defineProps({
    cartItems: {
        type: Array,
        default: () => [],
    },
    summary: {
        type: Object,
        default: () => ({}),
    },
    appliedCoupon: {
        type: Object,
        default: null,
    },
});

const user = computed(() => page.props.auth?.user);

// Coupon input
const couponCode = ref('');
const isApplyingCoupon = ref(false);

// Checkout Modal & Form
const showCheckoutModal = ref(false);
const isCheckingOut = ref(false);

const form = ref({
    customer_name: user.value?.name || '',
    customer_email: user.value?.email || '',
    customer_phone: user.value?.phone || '',
    shipping_address: user.value?.address ? `${user.value.address}${user.value.city ? ', ' + user.value.city : ''}${user.value.state ? ', ' + user.value.state : ''}${user.value.pincode ? ' - ' + user.value.pincode : ''}` : '',
    payment_method: 'cod',
    add_gift_wrap: false,
    add_express_service: false,
    notes: '',
});

const giftWrapFee = 40;
const expressFee = 60;

const totalPayableAmount = computed(() => {
    let total = Number(props.summary?.grand_total || 0);
    if (form.value.add_gift_wrap) total += giftWrapFee;
    if (form.value.add_express_service) total += expressFee;
    return total;
});

const totalPayableFormatted = computed(() => {
    return '₹' + totalPayableAmount.value.toFixed(2);
});

const resolveUrl = (img) => {
    if (!img) return 'https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=300&q=80';
    if (img.startsWith('http://') || img.startsWith('https://')) return img;
    if (img.startsWith('uploads/')) return `/${img}`;
    return `/storage/${img}`;
};

const hasSale = (product) => {
    if (!product) return false;
    const sale = Number(product.sale_price);
    const reg = Number(product.price);
    return !isNaN(sale) && sale > 0 && sale < reg;
};

const getUnitPrice = (product) => {
    if (!product) return 0;
    if (hasSale(product)) {
        return Number(product.sale_price);
    }
    return Number(product.effective_price || product.price || 0);
};

const formatAmount = (val) => {
    const num = Number(val);
    return isNaN(num) ? '0.00' : num.toFixed(2);
};

const updateQuantity = (cartItem, newQty) => {
    if (newQty < 1) return;
    router.put(`/cart/${cartItem.id}`, {
        quantity: newQty,
    }, {
        preserveScroll: true,
    });
};

const removeItem = (cartItem) => {
    if (!confirm('Are you sure you want to remove this item from your gift bag?')) return;
    router.delete(`/cart/${cartItem.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            if (typeof window !== 'undefined' && window.showLuxuryToast) {
                window.showLuxuryToast('Removed from Bag', 'Item was removed from your cart.', 'info');
            }
        },
    });
};

const clearCart = () => {
    if (confirm('Are you sure you want to clear your entire cart?')) {
        router.delete('/cart-clear', {
            preserveScroll: true,
        });
    }
};

const applyCoupon = () => {
    if (!couponCode.value.trim()) return;
    isApplyingCoupon.value = true;
    router.post('/coupon/apply', {
        code: couponCode.value.trim(),
    }, {
        preserveScroll: true,
        onFinish: () => {
            isApplyingCoupon.value = false;
            couponCode.value = '';
        },
    });
};

const removeCoupon = () => {
    router.post('/coupon/remove', {}, {
        preserveScroll: true,
    });
};

// Checkout & Razorpay Handler
const handleCheckout = () => {
    if (isCheckingOut.value) return;
    isCheckingOut.value = true;

    if (form.value.payment_method === 'razorpay') {
        fetch('/razorpay/initiate', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || page.props.csrf_token,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                customer_name: form.value.customer_name,
                customer_email: form.value.customer_email,
                customer_phone: form.value.customer_phone,
                shipping_address: form.value.shipping_address,
                add_gift_wrap: form.value.add_gift_wrap ? 1 : 0,
                add_express_service: form.value.add_express_service ? 1 : 0,
                notes: form.value.notes,
            }),
        })
        .then(res => res.json())
        .then(data => {
            if (data.success && data.razorpay_order_id) {
                const options = {
                    key: data.key_id || data.razorpay_key,
                    amount: data.amount,
                    currency: 'INR',
                    name: 'Gifts and Wraps',
                    description: 'Luxury Gift Hamper Order',
                    image: '/assets/users/images/gifts-and-wraps-logo.png',
                    order_id: data.razorpay_order_id,
                    handler: function (response) {
                        if (typeof window !== 'undefined' && window.showLuxuryToast) {
                            window.showLuxuryToast('Payment Received', 'Securing and confirming your order...', 'info');
                        }

                        // Safety timer in case of network or browser freeze
                        const safetyTimeout = setTimeout(() => {
                            window.location.href = `/orders/${data.order_id}`;
                        }, 12000);

                        router.post('/razorpay/verify', {
                            razorpay_payment_id: response.razorpay_payment_id,
                            razorpay_order_id: response.razorpay_order_id,
                            razorpay_signature: response.razorpay_signature,
                            order_id: data.order_id,
                        }, {
                            onSuccess: () => {
                                clearTimeout(safetyTimeout);
                            },
                            onError: () => {
                                clearTimeout(safetyTimeout);
                                window.location.href = `/orders/${data.order_id}`;
                            }
                        });
                    },
                    prefill: {
                        name: form.value.customer_name,
                        email: form.value.customer_email,
                        contact: form.value.customer_phone,
                    },
                    theme: {
                        color: '#691733',
                    },
                    modal: {
                        ondismiss: function () {
                            isCheckingOut.value = false;
                            // Take user to order page where they can retry payment anytime
                            router.visit(`/orders/${data.order_id}`);
                        }
                    }
                };

                const rzp = new window.Razorpay(options);

                // Handle payment failed event (card declined, UPI timeout, etc.)
                rzp.on('payment.failed', function (failedResponse) {
                    const errDesc = failedResponse.error?.description || 'Payment transaction failed or was declined.';
                    fetch('/razorpay/failed', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || page.props.csrf_token,
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({
                            order_id: data.order_id,
                            error_description: errDesc,
                            error_code: failedResponse.error?.code,
                        }),
                    }).finally(() => {
                        router.visit(`/orders/${data.order_id}`);
                    });
                });

                rzp.open();
                isCheckingOut.value = false;
                showCheckoutModal.value = false;
            } else {
                alert(data.message || 'Payment initiation failed.');
                isCheckingOut.value = false;
            }
        })
        .catch(err => {
            console.error(err);
            alert('Something went wrong during payment setup.');
            isCheckingOut.value = false;
        });
    } else {
        // Standard Cash on Delivery
        router.post('/orders', {
            customer_name: form.value.customer_name,
            customer_email: form.value.customer_email,
            customer_phone: form.value.customer_phone,
            shipping_address: form.value.shipping_address,
            payment_method: form.value.payment_method,
            add_gift_wrap: form.value.add_gift_wrap ? 1 : 0,
            add_express_service: form.value.add_express_service ? 1 : 0,
            notes: form.value.notes,
        }, {
            onFinish: () => {
                isCheckingOut.value = false;
                showCheckoutModal.value = false;
            },
        });
    }
};
</script>

<template>
    <StoreLayout>
        <Head title="Shopping Cart | Gifts and Wraps" />

        <div class="cart-page-wrapper">
            <div class="container-max">
                
                <!-- Hero Header Banner -->
                <div class="hero-banner-cart">
                    <div class="hero-banner-content">
                        <div class="hero-banner-text">
                            <span class="cart-badge">
                                <i class="fa-solid fa-bag-shopping text-amber-300 me-1.5"></i> Your Shopping Bag
                            </span>
                            <h1 class="cart-hero-title">
                                Review & Complete Your Gift Bag
                            </h1>
                            <p class="cart-hero-subtitle">
                                Handcrafted packaging, complimentary gift wrapping, and instant express delivery across India.
                            </p>
                        </div>
                        <div class="hero-banner-action">
                            <Link href="/products" class="btn-add-more">
                                <i class="fa-solid fa-plus text-[#691733] me-1.5"></i> Add More Gifts
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Main Cart Section -->
                <div v-if="cartItems.length > 0" class="cart-grid-layout">
                    
                    <!-- Left Column: Items List -->
                    <div class="cart-items-column">
                        <div class="cart-card-luxury">
                            <div
                                v-for="item in cartItems"
                                :key="item.id"
                                class="cart-item-row"
                            >
                                <div class="item-left-info">
                                    <Link :href="`/products/${item.product?.id}`" class="item-thumb-link">
                                        <img
                                            :src="resolveUrl(item.product?.image)"
                                            :alt="item.product?.name"
                                            class="cart-item-img"
                                        />
                                    </Link>
                                    <div class="item-details">
                                        <span class="category-badge">
                                            {{ item.product?.category?.name || 'Gift' }}
                                        </span>
                                        <h5 class="item-title">
                                            <Link :href="`/products/${item.product?.id}`">
                                                {{ item.product?.name }}
                                            </Link>
                                        </h5>
                                        <div v-if="item.custom_note" class="custom-note-text">
                                            <i class="fa-solid fa-pen-fancy me-1"></i> Note: {{ item.custom_note }}
                                        </div>
                                        <div class="unit-price-text flex items-center gap-1.5 flex-wrap">
                                            <span>Unit Price:</span>
                                            <template v-if="hasSale(item.product)">
                                                <span class="font-bold text-[#8e2a4e]">₹{{ formatAmount(getUnitPrice(item.product)) }}</span>
                                                <del class="text-slate-400 text-xs">₹{{ formatAmount(item.product.price) }}</del>
                                                <span class="text-[10px] font-extrabold uppercase px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    Save {{ Math.round(((Number(item.product.price) - Number(item.product.sale_price)) / Number(item.product.price)) * 100) }}%
                                                </span>
                                            </template>
                                            <template v-else>
                                                <span class="font-medium text-slate-700">₹{{ formatAmount(getUnitPrice(item.product)) }}</span>
                                            </template>
                                        </div>
                                    </div>
                                </div>

                                <div class="item-right-actions">
                                    <!-- Stepper -->
                                    <div class="qty-stepper">
                                        <button
                                            type="button"
                                            class="qty-btn"
                                            @click="updateQuantity(item, item.quantity - 1)"
                                        >-</button>
                                        <span class="qty-display">{{ item.quantity }}</span>
                                        <button
                                            type="button"
                                            class="qty-btn"
                                            @click="updateQuantity(item, item.quantity + 1)"
                                        >+</button>
                                    </div>

                                    <!-- Subtotal -->
                                    <div class="item-subtotal text-end">
                                        <template v-if="hasSale(item.product)">
                                            <div class="font-black text-base text-[#8e2a4e] leading-tight">
                                                ₹{{ formatAmount(getUnitPrice(item.product) * item.quantity) }}
                                            </div>
                                            <del class="text-slate-400 text-xs font-normal block">
                                                ₹{{ formatAmount(Number(item.product.price) * item.quantity) }}
                                            </del>
                                        </template>
                                        <template v-else>
                                            <div class="font-black text-base text-slate-900 leading-tight">
                                                ₹{{ formatAmount(getUnitPrice(item.product) * item.quantity) }}
                                            </div>
                                        </template>
                                    </div>

                                    <!-- Remove Button -->
                                    <button
                                        type="button"
                                        class="btn-remove-item"
                                        @click="removeItem(item)"
                                        title="Remove Item"
                                    >
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Bottom Clear Cart -->
                            <div class="cart-card-footer">
                                <Link href="/products" class="continue-shopping-link">
                                    <i class="fa-solid fa-arrow-left me-1"></i> Continue Shopping
                                </Link>
                                <button type="button" @click="clearCart" class="btn-clear-cart">
                                    <i class="fa-solid fa-trash-can me-1"></i> Clear Cart
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Summary & Checkout -->
                    <div class="cart-summary-column">
                        <div class="summary-card-luxury">
                            <h3 class="summary-title">Order Summary</h3>

                            <!-- Coupon Code Apply Box -->
                            <div class="coupon-box">
                                <label class="coupon-label">
                                    <i class="fa-solid fa-ticket text-[#691733] me-1.5"></i> Apply Coupon Code
                                </label>
                                <div v-if="appliedCoupon" class="coupon-applied-bar">
                                    <div>
                                        <span class="coupon-code-badge">{{ appliedCoupon.code }}</span>
                                        <span class="coupon-discount-text">-{{ summary.formatted_discount || `₹${summary.discount_amount}` }}</span>
                                    </div>
                                    <button @click="removeCoupon" type="button" class="btn-remove-coupon" title="Remove Coupon">
                                        <i class="fa-solid fa-xmark"></i>
                                    </button>
                                </div>
                                <form v-else @submit.prevent="applyCoupon" class="coupon-form">
                                    <input
                                        v-model="couponCode"
                                        type="text"
                                        placeholder="ENTER COUPON CODE"
                                        required
                                        class="coupon-input"
                                    />
                                    <button type="submit" :disabled="isApplyingCoupon" class="btn-apply-coupon">
                                        {{ isApplyingCoupon ? '...' : 'Apply' }}
                                    </button>
                                </form>
                            </div>

                            <!-- Summary Price Rows -->
                            <div class="summary-row">
                                <span>Bag Subtotal</span>
                                <span class="summary-val-dark">{{ summary.formatted_subtotal || `₹${summary.subtotal || 0}` }}</span>
                            </div>

                            <div v-if="summary.discount_amount > 0" class="summary-row text-emerald-700">
                                <span>Coupon Discount</span>
                                <span class="summary-val-green">-{{ summary.formatted_discount || `₹${summary.discount_amount}` }}</span>
                            </div>

                            <div class="summary-row">
                                <span>Estimated Tax</span>
                                <span class="summary-val-dark">{{ summary.formatted_tax || `₹${summary.tax_amount || 0}` }}</span>
                            </div>

                            <div class="summary-row">
                                <span>Delivery Charges</span>
                                <span :class="summary.shipping_cost == 0 ? 'summary-val-green' : 'summary-val-dark'">
                                    {{ summary.shipping_cost == 0 ? 'FREE' : (summary.formatted_shipping || `₹${summary.shipping_cost}`) }}
                                </span>
                            </div>

                            <hr class="summary-divider" />

                            <!-- Grand Total -->
                            <div class="summary-total-row">
                                <span class="total-label">Grand Total</span>
                                <span class="total-amount">{{ summary.formatted_grand_total || `₹${summary.grand_total || 0}` }}</span>
                            </div>

                            <!-- Proceed Button -->
                            <button
                                type="button"
                                @click="showCheckoutModal = true"
                                class="btn-proceed-checkout"
                            >
                                <span>Proceed to Checkout</span>
                                <i class="fa-solid fa-arrow-right ms-2"></i>
                            </button>

                            <Link href="/products" class="btn-continue-shopping">
                                Continue Shopping
                            </Link>
                        </div>
                    </div>

                </div>

                <!-- Empty Cart State -->
                <div v-else class="empty-cart-card">
                    <div class="empty-cart-icon-circle">
                        <i class="fa-solid fa-bag-shopping"></i>
                    </div>
                    <h3 class="empty-cart-title">Your Shopping Cart is Empty</h3>
                    <p class="empty-cart-desc">Discover something thoughtful and personalized for your loved ones.</p>
                    <Link href="/products" class="btn-start-shopping">
                        <i class="fa-solid fa-gift me-2"></i> Start Shopping Now
                    </Link>
                </div>

            </div>
        </div>

        <!-- Portaled Checkout Modal (Teleported to body, crisp & sharp) -->
        <Teleport to="body">
            <transition
                enter-active-class="transition duration-200 ease-out"
                enter-from-class="opacity-0 scale-95"
                enter-to-class="opacity-100 scale-100"
                leave-active-class="transition duration-150 ease-in"
                leave-from-class="opacity-100 scale-100"
                leave-to-class="opacity-0 scale-95"
            >
                <div v-if="showCheckoutModal" class="checkout-modal-backdrop" @click.self="showCheckoutModal = false">
                    <div class="checkout-modal-dialog">
                        
                        <!-- Modal Header -->
                        <div class="checkout-modal-header">
                            <h5 class="modal-title-luxury">
                                <i class="fa-solid fa-truck-fast text-amber-300 me-2.5"></i> Instant Gift Checkout
                            </h5>
                            <button type="button" class="modal-close-btn" @click="showCheckoutModal = false" title="Close">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>

                        <!-- Modal Form -->
                        <form @submit.prevent="handleCheckout" class="checkout-modal-form">
                            <div class="modal-body-scrollable">
                                
                                <!-- Recipient Name -->
                                <div class="form-group mb-3">
                                    <label class="checkout-form-label">
                                        Full Recipient Name <span class="text-rose-600">*</span>
                                    </label>
                                    <input
                                        v-model="form.customer_name"
                                        type="text"
                                        required
                                        placeholder="Enter Your Full Name"
                                        class="checkout-input"
                                    />
                                </div>

                                <!-- Email & Phone 2-Col -->
                                <div class="form-grid-2 mb-3">
                                    <div class="form-group">
                                        <label class="checkout-form-label">
                                            Email Address <span class="text-rose-600">*</span>
                                        </label>
                                        <input
                                            v-model="form.customer_email"
                                            type="email"
                                            required
                                            placeholder="Enter Your Email Address"
                                            class="checkout-input"
                                        />
                                    </div>

                                    <div class="form-group">
                                        <label class="checkout-form-label">
                                            Phone / Mobile Number <span class="text-rose-600">*</span>
                                        </label>
                                        <input
                                            v-model="form.customer_phone"
                                            type="tel"
                                            required
                                            placeholder="Enter Your Mobile Number"
                                            class="checkout-input"
                                        />
                                    </div>
                                </div>

                                <!-- Delivery Address -->
                                <div class="form-group mb-3.5">
                                    <label class="checkout-form-label">
                                        Complete Delivery Address <span class="text-rose-600">*</span>
                                    </label>
                                    <textarea
                                        v-model="form.shipping_address"
                                        required
                                        rows="2"
                                        placeholder="Flat / House No, Street, Landmark, City, State, PIN Code"
                                        class="checkout-input"
                                    ></textarea>
                                </div>

                                <!-- Payment Method Choice -->
                                <div class="form-group mb-3.5">
                                    <label class="checkout-form-label">
                                        Select Payment Method <span class="text-rose-600">*</span>
                                    </label>
                                    <div class="payment-methods-grid">
                                        <label
                                            class="payment-method-card"
                                            :class="{ 'selected': form.payment_method === 'razorpay' }"
                                        >
                                            <input type="radio" v-model="form.payment_method" value="razorpay" class="hidden-radio" />
                                            <div class="payment-icon-wrap">
                                                <i class="fa-solid fa-shield-halved"></i>
                                            </div>
                                            <div class="payment-text">
                                                <strong>UPI / Card / NetBanking</strong>
                                                <small>Razorpay Instant</small>
                                            </div>
                                        </label>

                                        <label
                                            class="payment-method-card"
                                            :class="{ 'selected': form.payment_method === 'cod' }"
                                        >
                                            <input type="radio" v-model="form.payment_method" value="cod" class="hidden-radio" />
                                            <div class="payment-icon-wrap">
                                                <i class="fa-solid fa-money-bill-wave"></i>
                                            </div>
                                            <div class="payment-text">
                                                <strong>Cash on Delivery</strong>
                                                <small>Pay upon receipt</small>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <!-- Optional Extra Charges Section -->
                                <div class="addons-box mb-3">
                                    <h6 class="addons-heading">
                                        <i class="fa-solid fa-wand-magic-sparkles text-[#691733] me-1"></i> Optional Add-ons & Extra Services
                                    </h6>
                                    
                                    <label class="addon-checkbox-label">
                                        <input
                                            type="checkbox"
                                            v-model="form.add_gift_wrap"
                                            class="addon-checkbox"
                                        />
                                        <span>🎁 Premium Luxury Gift Wrapping & Card (+ ₹40.00)</span>
                                    </label>

                                    <label class="addon-checkbox-label">
                                        <input
                                            type="checkbox"
                                            v-model="form.add_express_service"
                                            class="addon-checkbox"
                                        />
                                        <span>⚡ Express Priority Handling & Delivery (+ ₹60.00)</span>
                                    </label>
                                </div>

                                <!-- Delivery Notes -->
                                <div class="form-group">
                                    <label class="checkout-form-label">Delivery Notes (Optional)</label>
                                    <input
                                        v-model="form.notes"
                                        type="text"
                                        placeholder="Special delivery instructions or landmark..."
                                        class="checkout-input"
                                    />
                                </div>

                            </div>

                            <!-- Modal Footer -->
                            <div class="checkout-modal-footer">
                                <button
                                    type="button"
                                    class="btn-modal-cancel"
                                    @click="showCheckoutModal = false"
                                >
                                    Cancel
                                </button>
                                <button
                                    type="submit"
                                    :disabled="isCheckingOut"
                                    class="btn-modal-submit"
                                >
                                    <i :class="isCheckingOut ? 'fa-solid fa-spinner fa-spin' : (form.payment_method === 'razorpay' ? 'fa-solid fa-lock' : 'fa-solid fa-check')"></i>
                                    <span>
                                        {{ isCheckingOut ? 'Processing Order...' : (form.payment_method === 'razorpay' ? `Pay with Razorpay (${totalPayableFormatted})` : `Confirm Cash on Delivery (${totalPayableFormatted})`) }}
                                    </span>
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </transition>
        </Teleport>
    </StoreLayout>
</template>

<style scoped>
.cart-page-wrapper {
    padding: 28px 0 60px;
    background-color: #fafbfc;
    min-height: calc(100vh - 280px);
}

.container-max {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 16px;
}

/* Hero Header */
.hero-banner-cart {
    background: linear-gradient(135deg, rgba(74, 18, 35, 0.92) 0%, rgba(105, 23, 51, 0.92) 50%, rgba(138, 38, 74, 0.92) 100%),
        url('https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=1600&q=80');
    background-size: cover;
    background-position: center;
    border-radius: 22px;
    border: 1px solid rgba(255, 255, 255, 0.18);
    box-shadow: 0 12px 30px rgba(105, 23, 51, 0.18);
    padding: 34px 42px;
    margin-bottom: 28px;
    color: #ffffff;
}

.hero-banner-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 24px;
}

.hero-banner-text {
    flex: 1;
    max-width: 720px;
}

.cart-badge {
    background: rgba(255, 255, 255, 0.15);
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.25);
    padding: 5px 13px;
    border-radius: 50px;
    display: inline-block;
    font-weight: 500;
    font-size: 0.76rem;
    margin-bottom: 10px;
    letter-spacing: 0.04em;
    text-transform: uppercase;
}

.cart-hero-title {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 2.35rem;
    font-weight: 600;
    color: #ffffff;
    margin: 0 0 6px 0;
    line-height: 1.22;
    letter-spacing: -0.015em;
}

.cart-hero-subtitle {
    color: rgba(255, 255, 255, 0.88);
    font-size: 0.94rem;
    margin: 0;
    font-weight: 400;
    line-height: 1.5;
}

.btn-add-more {
    background: #ffffff;
    color: #691733;
    font-weight: 600;
    font-size: 0.84rem;
    padding: 9px 22px;
    border-radius: 50px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    display: inline-flex;
    align-items: center;
    text-decoration: none;
    white-space: nowrap;
    transition: all 0.2s ease;
    border: 1px solid rgba(255, 255, 255, 0.5);
    letter-spacing: 0.01em;
}

.btn-add-more:hover {
    background: #fdf2f5;
    transform: translateY(-1px);
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.12);
}

/* 2-Column Grid Layout */
.cart-grid-layout {
    display: grid;
    grid-template-columns: 1fr 370px;
    gap: 26px;
    align-items: start;
}

/* Cart Items Card */
.cart-card-luxury {
    background: #ffffff;
    border: 1px solid #eef2f6;
    border-radius: 20px;
    padding: 24px 28px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.025);
}

.cart-item-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    padding: 18px 0;
    border-bottom: 1px solid #f1f5f9;
}

.cart-item-row:first-child {
    padding-top: 0;
}

.item-left-info {
    display: flex;
    align-items: center;
    gap: 16px;
    flex: 1;
    min-width: 0;
}

.cart-item-img {
    width: 82px;
    height: 82px;
    border-radius: 12px;
    object-fit: cover;
    border: 1px solid #edf1f7;
    flex-shrink: 0;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.04);
}

.category-badge {
    background: #fdf2f5;
    color: #691733;
    font-size: 0.68rem;
    font-weight: 600;
    padding: 2.5px 8px;
    border-radius: 50px;
    display: inline-block;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 4px;
    border: 1px solid #fae1e8;
}

.item-title {
    font-size: 0.98rem;
    font-weight: 600;
    color: #1e293b;
    margin: 0 0 3px 0;
    line-height: 1.35;
    letter-spacing: -0.01em;
}

.item-title a {
    color: inherit;
    text-decoration: none;
    transition: color 0.2s ease;
}

.item-title a:hover {
    color: #691733;
}

.custom-note-text {
    font-size: 0.78rem;
    color: #691733;
    font-weight: 500;
    margin-bottom: 3px;
}

.unit-price-text {
    font-size: 0.8rem;
    color: #64748b;
    font-weight: 400;
}

.item-right-actions {
    display: flex;
    align-items: center;
    gap: 16px;
    flex-shrink: 0;
}

.qty-stepper {
    display: flex;
    align-items: center;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 1px;
}

.qty-btn {
    width: 26px;
    height: 26px;
    background: transparent;
    border: none;
    font-size: 0.95rem;
    font-weight: 500;
    color: #475569;
    cursor: pointer;
    border-radius: 7px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.15s ease;
}

.qty-btn:hover {
    background: #f1f5f9;
}

.qty-display {
    width: 32px;
    text-align: center;
    font-weight: 600;
    font-size: 0.85rem;
    color: #0f172a;
}

.item-subtotal {
    font-weight: 600;
    font-size: 1.05rem;
    color: #691733;
    min-width: 84px;
    text-align: right;
    letter-spacing: -0.01em;
}

.btn-remove-item {
    background: transparent;
    border: none;
    color: #94a3b8;
    font-size: 0.95rem;
    cursor: pointer;
    padding: 6px;
    border-radius: 8px;
    transition: all 0.2s ease;
}

.btn-remove-item:hover {
    background: #fff1f2;
    color: #e11d48;
}

.cart-card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 18px;
    margin-top: 8px;
}

.continue-shopping-link {
    color: #64748b;
    font-size: 0.82rem;
    font-weight: 500;
    text-decoration: none;
    transition: color 0.2s ease;
}

.continue-shopping-link:hover {
    color: #691733;
}

.btn-clear-cart {
    background: transparent;
    border: 1px solid #fecdd3;
    color: #e11d48;
    border-radius: 50px;
    padding: 5px 14px;
    font-size: 0.78rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
}

.btn-clear-cart:hover {
    background: #e11d48;
    color: #ffffff;
    border-color: #e11d48;
}

/* Summary Card */
.summary-card-luxury {
    background: #ffffff;
    border: 1px solid #eef2f6;
    border-radius: 20px;
    padding: 24px 24px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.025);
}

.summary-title {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 1.25rem;
    font-weight: 600;
    color: #0f172a;
    margin: 0 0 16px 0;
    padding-bottom: 10px;
    border-bottom: 1px solid #f1f5f9;
    letter-spacing: -0.01em;
}

.coupon-box {
    background: #fafbfc;
    border: 1px solid #eef2f6;
    border-radius: 12px;
    padding: 12px 14px;
    margin-bottom: 18px;
}

.coupon-label {
    display: block;
    font-weight: 500;
    font-size: 0.78rem;
    color: #475569;
    margin-bottom: 7px;
}

.coupon-applied-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    padding: 6px 10px;
    border-radius: 8px;
}

.coupon-code-badge {
    background: #059669;
    color: #ffffff;
    padding: 2px 7px;
    border-radius: 5px;
    font-weight: 700;
    font-size: 0.72rem;
    text-transform: uppercase;
    font-family: monospace;
}

.coupon-discount-text {
    color: #065f46;
    font-weight: 600;
    font-size: 0.8rem;
    margin-left: 6px;
}

.btn-remove-coupon {
    background: transparent;
    border: none;
    color: #ef4444;
    cursor: pointer;
    font-size: 0.85rem;
}

.coupon-form {
    display: flex;
    gap: 7px;
}

.coupon-input {
    flex: 1;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    padding: 7px 11px;
    font-size: 0.8rem;
    font-weight: 500;
    text-transform: uppercase;
    color: #0f172a;
    letter-spacing: 0.04em;
    transition: all 0.2s ease;
}

.coupon-input:focus {
    outline: none;
    border-color: #691733;
    box-shadow: 0 0 0 2px rgba(105, 23, 51, 0.08);
}

.btn-apply-coupon {
    background: #5c1830;
    color: #ffffff;
    border: none;
    border-radius: 8px;
    padding: 7px 16px;
    font-size: 0.8rem;
    font-weight: 600;
    cursor: pointer;
    letter-spacing: 0.02em;
    transition: background 0.2s ease;
}

.btn-apply-coupon:hover {
    background: #451022;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    font-size: 0.85rem;
    font-weight: 400;
    color: #64748b;
    margin-bottom: 9px;
}

.summary-val-dark {
    font-weight: 500;
    color: #1e293b;
}

.summary-val-green {
    font-weight: 600;
    color: #059669;
}

.summary-divider {
    border: 0;
    border-top: 1px solid #f1f5f9;
    margin: 14px 0;
}

.summary-total-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 18px;
}

.total-label {
    font-size: 1.05rem;
    font-weight: 600;
    color: #0f172a;
    letter-spacing: -0.01em;
}

.total-amount {
    font-size: 1.45rem;
    font-weight: 700;
    color: #691733;
    letter-spacing: -0.02em;
}

.btn-proceed-checkout {
    width: 100%;
    background: linear-gradient(135deg, #691733 0%, #8e2a4e 100%);
    color: #ffffff;
    border: none;
    border-radius: 50px;
    padding: 12px 20px;
    font-weight: 600;
    font-size: 0.9rem;
    cursor: pointer;
    box-shadow: 0 4px 14px rgba(105, 23, 51, 0.2);
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 9px;
    letter-spacing: 0.02em;
}

.btn-proceed-checkout:hover {
    background: linear-gradient(135deg, #7e1c3e 0%, #a3325b 100%);
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(105, 23, 51, 0.3);
}

.btn-continue-shopping {
    display: block;
    width: 100%;
    text-align: center;
    border: 1px solid #691733;
    color: #691733;
    background: #ffffff;
    border-radius: 50px;
    padding: 9px 20px;
    font-weight: 500;
    font-size: 0.84rem;
    text-decoration: none;
    transition: all 0.2s ease;
    letter-spacing: 0.01em;
}

.btn-continue-shopping:hover {
    background: #fdf2f5;
}

/* Empty Cart State */
.empty-cart-card {
    background: #ffffff;
    border: 1px solid #eef2f6;
    border-radius: 20px;
    padding: 55px 20px;
    text-align: center;
}

.empty-cart-icon-circle {
    width: 72px;
    height: 72px;
    border-radius: 50%;
    background: #fdf2f5;
    color: #691733;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    margin: 0 auto 14px;
    border: 1px solid #fae1e8;
}

.empty-cart-title {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 1.5rem;
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 6px;
}

.empty-cart-desc {
    color: #64748b;
    font-size: 0.92rem;
    margin-bottom: 22px;
    font-weight: 400;
}

.btn-start-shopping {
    background: linear-gradient(135deg, #691733 0%, #8e2a4e 100%);
    color: #ffffff;
    border-radius: 50px;
    padding: 11px 28px;
    font-weight: 600;
    font-size: 0.9rem;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    box-shadow: 0 3px 12px rgba(105, 23, 51, 0.2);
}

/* ======================================================== */
/* Checkout Modal (Teleported, Crisp, Sharp & Beautiful)    */
/* ======================================================== */
.checkout-modal-backdrop {
    position: fixed;
    inset: 0;
    z-index: 999999;
    background-color: rgba(15, 23, 42, 0.7);
    backdrop-filter: blur(4px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    overflow-y: auto;
}

.checkout-modal-dialog {
    background: #ffffff;
    border-radius: 18px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    box-shadow: 0 20px 45px -10px rgba(0, 0, 0, 0.35);
    max-width: 560px;
    width: 100%;
    overflow: hidden;
    max-height: 90vh;
    display: flex;
    flex-direction: column;
}

.checkout-modal-header {
    background: linear-gradient(135deg, #430d1e 0%, #691733 50%, #8e2a4e 100%);
    padding: 15px 22px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-shrink: 0;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.modal-title-luxury {
    color: #ffffff;
    font-family: 'Playfair Display', Georgia, serif;
    font-weight: 600;
    font-size: 1.15rem;
    margin: 0;
    display: flex;
    align-items: center;
    letter-spacing: 0.01em;
}

.modal-close-btn {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.18);
    color: #ffffff;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 0.88rem;
    transition: all 0.2s ease;
}

.modal-close-btn:hover {
    background: rgba(255, 255, 255, 0.22);
    transform: scale(1.05);
}

.checkout-modal-form {
    display: flex;
    flex-direction: column;
    overflow: hidden;
    flex: 1;
}

.modal-body-scrollable {
    padding: 20px 22px;
    overflow-y: auto;
    flex: 1;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.checkout-form-label {
    font-size: 0.78rem;
    font-weight: 500;
    color: #334155;
    margin-bottom: 4px;
    letter-spacing: 0.01em;
}

.checkout-input {
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 9px;
    padding: 8px 12px;
    font-size: 0.85rem;
    font-weight: 400;
    color: #0f172a;
    transition: all 0.2s ease;
    width: 100%;
}

.checkout-input:focus {
    outline: none;
    border-color: #691733;
    background: #ffffff;
    box-shadow: 0 0 0 2px rgba(105, 23, 51, 0.08);
}

.form-grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

/* Payment Methods Grid */
.payment-methods-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
}

.payment-method-card {
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    padding: 10px 12px;
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    transition: all 0.2s ease;
    background: #ffffff;
}

.payment-method-card:hover {
    border-color: #f472b6;
    background: #fff5f8;
}

.payment-method-card.selected {
    border-color: #691733;
    background: #fdf2f5;
    box-shadow: 0 1px 6px rgba(105, 23, 51, 0.06);
}

.hidden-radio {
    display: none;
}

.payment-icon-wrap {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: #fdf2f5;
    color: #691733;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    flex-shrink: 0;
    border: 1px solid #fae1e8;
}

.payment-method-card.selected .payment-icon-wrap {
    background: #691733;
    color: #ffffff;
    border-color: #691733;
}

.payment-text strong {
    display: block;
    font-size: 0.8rem;
    font-weight: 600;
    color: #0f172a;
    line-height: 1.25;
}

.payment-text small {
    display: block;
    font-size: 0.7rem;
    font-weight: 400;
    color: #64748b;
}

/* Addons Box */
.addons-box {
    background: #fafbfc;
    border: 1px solid #eef2f6;
    border-radius: 10px;
    padding: 11px 13px;
}

.addons-heading {
    font-size: 0.72rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #475569;
    margin: 0 0 7px 0;
}

.addon-checkbox-label {
    display: flex;
    align-items: center;
    gap: 9px;
    font-size: 0.78rem;
    font-weight: 400;
    color: #334155;
    cursor: pointer;
    margin-bottom: 6px;
}

.addon-checkbox-label:last-child {
    margin-bottom: 0;
}

.addon-checkbox {
    width: 15px;
    height: 15px;
    accent-color: #691733;
    cursor: pointer;
}

/* Modal Footer */
.checkout-modal-footer {
    padding: 12px 22px;
    background: #f8fafc;
    border-top: 1px solid #eef2f6;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-shrink: 0;
}

.btn-modal-cancel {
    background: #ffffff;
    border: 1px solid #cbd5e1;
    color: #475569;
    border-radius: 50px;
    padding: 7px 18px;
    font-size: 0.82rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
}

.btn-modal-cancel:hover {
    background: #f1f5f9;
    color: #1e293b;
}

.btn-modal-submit {
    background: linear-gradient(135deg, #691733 0%, #8e2a4e 100%);
    color: #ffffff;
    border: none;
    border-radius: 50px;
    padding: 9px 22px;
    font-size: 0.85rem;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    box-shadow: 0 3px 12px rgba(105, 23, 51, 0.22);
    transition: all 0.2s ease;
    letter-spacing: 0.01em;
}

.btn-modal-submit:hover {
    background: linear-gradient(135deg, #7e1c3e 0%, #a3325b 100%);
    transform: translateY(-1px);
    box-shadow: 0 5px 16px rgba(105, 23, 51, 0.32);
}

/* Responsive */
@media (max-width: 991px) {
    .cart-grid-layout {
        grid-template-columns: 1fr;
    }
    .hero-banner-content {
        flex-direction: column;
        align-items: flex-start;
    }
    .hero-banner-cart {
        padding: 26px 22px;
    }
}

@media (max-width: 768px) {
    .cart-hero-title {
        font-size: 1.9rem;
    }
    .cart-item-row {
        flex-direction: column;
        align-items: flex-start;
    }
    .item-right-actions {
        width: 100%;
        justify-content: space-between;
    }
    .form-grid-2,
    .payment-methods-grid {
        grid-template-columns: 1fr;
    }
}
</style>
