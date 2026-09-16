<script setup>
import { computed } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import StoreLayout from '@/Layouts/StoreLayout.vue';

const page = usePage();

const props = defineProps({
    recentOrders: {
        type: Array,
        default: () => [],
    },
    ordersCount: {
        type: Number,
        default: 0,
    },
    wishCount: {
        type: Number,
        default: 0,
    },
    cartCount: {
        type: Number,
        default: 0,
    },
    serviceInquiries: {
        type: Array,
        default: () => [],
    },
});

const user = computed(() => page.props.auth?.user || {});

const avatarUrl = computed(() => {
    if (!user.value?.profile_photo) return null;
    if (user.value.profile_photo.startsWith('http')) return user.value.profile_photo;
    if (user.value.profile_photo.startsWith('uploads/')) return '/' + user.value.profile_photo;
    return '/storage/' + user.value.profile_photo;
});

const formatDate = (dateStr) => {
    if (!dateStr) return '';
    const d = new Date(dateStr);
    return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
};

const logout = () => {
    router.post('/logout');
};
</script>

<template>
    <StoreLayout>
        <Head title="My Account | Gifts and Wraps" />

        <div class="account-page-wrapper">
            <div class="container-max">
                
                <!-- Page Hero Banner -->
                <div class="account-banner">
                    <div class="account-banner-content">
                        <div class="account-banner-text">
                            <span class="dashboard-badge">
                                <i class="fa-solid fa-crown text-amber-300 me-1"></i> Your Gifting Dashboard
                            </span>
                            <h1 class="account-banner-title">
                                My Account
                            </h1>
                            <p class="account-banner-subtitle">
                                Welcome back, {{ user?.name }}! Manage orders, saved gifts, cart items, and account credentials.
                            </p>
                        </div>
                        <div class="account-banner-action">
                            <Link href="/profile/edit" class="btn-account-settings">
                                <i class="fa-solid fa-gear text-pink-700"></i> Account Settings
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Main 2-Column Grid Layout -->
                <div class="account-main-layout">
                    
                    <!-- Left Column: User Profile Sidebar Card -->
                    <div class="account-sidebar-col">
                        <div class="account-card">
                            <img
                                v-if="avatarUrl"
                                :src="avatarUrl"
                                :alt="user?.name"
                                class="user-avatar-lg"
                            />
                            <div v-else class="user-avatar-lg">
                                <i class="fa-solid fa-user"></i>
                            </div>

                            <h3 class="user-name-heading">{{ user?.name }}</h3>
                            <p class="user-email-text">{{ user?.email }}</p>

                            <p v-if="user?.phone" class="user-phone-text">
                                <i class="fa-solid fa-phone me-1 text-primary"></i> {{ user?.phone }}
                            </p>

                            <div class="sidebar-buttons-stack">
                                <Link href="/profile/edit" class="btn-edit-profile">
                                    <i class="fa-solid fa-user-pen me-1"></i> Edit Profile & Address
                                </Link>

                                <button @click="logout" type="button" class="btn-logout">
                                    <i class="fa-solid fa-power-off me-1"></i> Logout Account
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Stats, Shortcuts, Orders, Inquiries -->
                    <div class="account-content-col">
                        
                        <!-- Top 3 Quick Stats Row -->
                        <div class="stats-grid">
                            <Link class="stat-card-link" href="/orders">
                                <b>{{ ordersCount }}</b>
                                <span>My Orders</span>
                            </Link>
                            <Link class="stat-card-link" href="/wishlist">
                                <b>{{ wishCount }}</b>
                                <span>Saved Gifts</span>
                            </Link>
                            <Link class="stat-card-link" href="/cart">
                                <b>{{ cartCount }}</b>
                                <span>Cart Items</span>
                            </Link>
                        </div>

                        <!-- Account Shortcuts Panel -->
                        <div class="account-section-card">
                            <h4 class="section-title">
                                <i class="fa-solid fa-grip text-[#691733] me-2"></i> Account Shortcuts
                            </h4>
                            
                            <div class="shortcuts-grid">
                                <Link class="feature-shortcut-card" href="/orders">
                                    <div class="feature-shortcut-icon">
                                        <i class="fa-solid fa-box-open"></i>
                                    </div>
                                    <div class="feature-shortcut-content">
                                        <h5 class="feature-shortcut-title">My Orders</h5>
                                        <p class="feature-shortcut-desc">Review purchases and tracking status.</p>
                                    </div>
                                </Link>

                                <Link class="feature-shortcut-card" href="/orders">
                                    <div class="feature-shortcut-icon">
                                        <i class="fa-solid fa-truck-fast"></i>
                                    </div>
                                    <div class="feature-shortcut-content">
                                        <h5 class="feature-shortcut-title">Track an Order</h5>
                                        <p class="feature-shortcut-desc">See real-time delivery updates.</p>
                                    </div>
                                </Link>

                                <Link class="feature-shortcut-card" href="/wishlist">
                                    <div class="feature-shortcut-icon">
                                        <i class="fa-solid fa-heart"></i>
                                    </div>
                                    <div class="feature-shortcut-content">
                                        <h5 class="feature-shortcut-title">My Wishlist</h5>
                                        <p class="feature-shortcut-desc">Return to your saved favorite gifts.</p>
                                    </div>
                                </Link>

                                <Link class="feature-shortcut-card" href="/services">
                                    <div class="feature-shortcut-icon">
                                        <i class="fa-solid fa-headset"></i>
                                    </div>
                                    <div class="feature-shortcut-content">
                                        <h5 class="feature-shortcut-title">Customer Support</h5>
                                        <p class="feature-shortcut-desc">Get help with an order or service.</p>
                                    </div>
                                </Link>

                                <Link class="feature-shortcut-card" href="/cart">
                                    <div class="feature-shortcut-icon">
                                        <i class="fa-solid fa-bag-shopping"></i>
                                    </div>
                                    <div class="feature-shortcut-content">
                                        <h5 class="feature-shortcut-title">My Shopping Cart</h5>
                                        <p class="feature-shortcut-desc">View & checkout items in your cart.</p>
                                    </div>
                                </Link>

                                <Link class="feature-shortcut-card" href="/profile/edit">
                                    <div class="feature-shortcut-icon">
                                        <i class="fa-solid fa-gear"></i>
                                    </div>
                                    <div class="feature-shortcut-content">
                                        <h5 class="feature-shortcut-title">Profile & Security</h5>
                                        <p class="feature-shortcut-desc">Update name, photo & password.</p>
                                    </div>
                                </Link>
                            </div>
                        </div>

                        <!-- Recent Orders Preview -->
                        <div class="account-section-card">
                            <div class="section-header-flex">
                                <h4 class="section-title mb-0">
                                    <i class="fa-solid fa-clock-rotate-left text-[#691733] me-2"></i> Recent Orders
                                </h4>
                                <Link href="/orders" class="view-all-link">
                                    View All &rarr;
                                </Link>
                            </div>

                            <div v-if="recentOrders && recentOrders.length > 0" class="table-responsive">
                                <table class="account-table">
                                    <thead>
                                        <tr>
                                            <th>Order ID</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                            <th>Total</th>
                                            <th class="text-end">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="order in recentOrders" :key="order.id">
                                            <td class="order-id-cell">
                                                #{{ order.order_number || order.id }}
                                            </td>
                                            <td class="order-date-cell">
                                                {{ formatDate(order.created_at) }}
                                            </td>
                                            <td>
                                                <span v-if="order.status === 'completed' || order.status === 'delivered'" class="status-badge status-delivered">
                                                    Delivered
                                                </span>
                                                <span v-else-if="order.status === 'cancelled'" class="status-badge status-cancelled">
                                                    Cancelled
                                                </span>
                                                <span v-else class="status-badge status-processing">
                                                    {{ order.status ? order.status.charAt(0).toUpperCase() + order.status.slice(1) : 'Processing' }}
                                                </span>
                                            </td>
                                            <td class="order-total-cell">
                                                ₹{{ Number(order.total_amount || order.total_price || 0).toFixed(2) }}
                                            </td>
                                            <td class="text-end">
                                                <Link :href="'/orders/' + order.id" class="btn-view-order">
                                                    View
                                                </Link>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div v-else class="empty-state-block">
                                <i class="fa-solid fa-box-open empty-state-icon"></i>
                                <p class="empty-state-text">No recent orders found.</p>
                                <Link href="/products" class="btn-empty-action">Explore Our Gifts</Link>
                            </div>
                        </div>

                        <!-- Service Inquiries Section -->
                        <div class="account-section-card">
                            <div class="section-header-flex">
                                <h4 class="section-title mb-0">
                                    <i class="fa-solid fa-bell-concierge text-[#691733] me-2"></i> My Service Inquiries & Consultations
                                </h4>
                                <Link href="/services" class="btn-new-inquiry">
                                    <i class="fa-solid fa-plus me-1"></i> New Inquiry
                                </Link>
                            </div>

                            <div v-if="serviceInquiries && serviceInquiries.length > 0" class="table-responsive">
                                <table class="account-table">
                                    <thead>
                                        <tr>
                                            <th>Inquiry ID</th>
                                            <th>Service Title</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                            <th>Admin Response</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="inq in serviceInquiries" :key="inq.id">
                                            <td class="order-id-cell">
                                                #INQ-{{ String(inq.id).padStart(5, '0') }}
                                            </td>
                                            <td>
                                                <span class="font-semibold text-slate-800">{{ inq.service_title }}</span>
                                                <small v-if="inq.message" class="text-slate-500 block truncate" style="max-width: 240px;">{{ inq.message }}</small>
                                            </td>
                                            <td class="order-date-cell">
                                                {{ formatDate(inq.created_at) }}
                                            </td>
                                            <td>
                                                <span v-if="inq.status === 'pending'" class="status-badge status-processing">
                                                    <i class="fa-solid fa-clock me-1"></i> Pending
                                                </span>
                                                <span v-else-if="inq.status === 'replied'" class="status-badge status-delivered">
                                                    <i class="fa-solid fa-check-circle me-1"></i> Contacted / Replied
                                                </span>
                                                <span v-else class="status-badge bg-secondary text-white">
                                                    <i class="fa-solid fa-folder-closed me-1"></i> Closed
                                                </span>
                                            </td>
                                            <td>
                                                <div v-if="inq.admin_response" class="inquiry-response-box">
                                                    <strong class="text-[#691733] block mb-1"><i class="fa-solid fa-reply me-1"></i> Response:</strong>
                                                    <span class="response-text">{{ inq.admin_response }}</span>
                                                </div>
                                                <span v-else class="text-slate-400 text-xs italic">
                                                    Awaiting concierge response
                                                </span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div v-else class="empty-state-block">
                                <i class="fa-solid fa-envelope-open-text empty-state-icon"></i>
                                <p class="empty-state-text">You haven't submitted any service inquiries yet.</p>
                                <Link href="/services" class="btn-empty-action">
                                    Explore Our Gifting Services
                                </Link>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </StoreLayout>
</template>

<style scoped>
.account-page-wrapper {
    padding: 28px 0 60px;
    background-color: #f8fafc;
    min-height: calc(100vh - 300px);
}

.container-max {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 16px;
}

/* Hero Banner */
.account-banner {
    background: linear-gradient(135deg, rgba(92, 24, 48, 0.90) 0%, rgba(142, 42, 78, 0.90) 100%),
        url('https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=1600&q=80');
    background-size: cover;
    background-position: center;
    border-radius: 24px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 15px 35px rgba(142, 42, 78, 0.25);
    padding: 38px 44px;
    margin-bottom: 28px;
}

.account-banner-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 24px;
}

.account-banner-text {
    flex: 1;
    max-width: 720px;
}

.dashboard-badge {
    background: rgba(255, 255, 255, 0.2);
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.3);
    padding: 6px 14px;
    border-radius: 50px;
    display: inline-block;
    font-weight: 700;
    font-size: 0.85rem;
    margin-bottom: 12px;
}

.account-banner-title {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 2.75rem;
    font-weight: 800;
    color: #ffffff;
    margin: 0 0 8px 0;
    line-height: 1.2;
}

.account-banner-subtitle {
    color: rgba(255, 255, 255, 0.85);
    font-size: 1.05rem;
    margin: 0;
    font-weight: 500;
    line-height: 1.5;
}

.account-banner-action {
    flex-shrink: 0;
}

.btn-account-settings {
    background: #ffffff;
    color: #1e293b;
    font-weight: 700;
    font-size: 0.95rem;
    padding: 10px 24px;
    border-radius: 50px;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.12);
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    white-space: nowrap;
    transition: all 0.2s ease;
}

.btn-account-settings:hover {
    background: #fdf2f5;
    color: #691733;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.16);
}

/* Main 2-Column Layout */
.account-main-layout {
    display: grid;
    grid-template-columns: 310px minmax(0, 1fr);
    gap: 24px;
    align-items: start;
    width: 100%;
}

/* Left Sidebar Card */
.account-card {
    background: #ffffff;
    border-radius: 20px;
    border: 1px solid rgba(226, 232, 240, 0.85);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.04);
    padding: 34px 24px;
    text-align: center;
}

.user-avatar-lg {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #691733;
    box-shadow: 0 8px 20px rgba(105, 23, 51, 0.2);
    margin: 0 auto 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fdf2f5;
    color: #691733;
    font-size: 38px;
}

.user-name-heading {
    font-weight: 800;
    color: #1e293b;
    font-size: 1.25rem;
    margin: 0 0 4px 0;
}

.user-email-text {
    color: #64748b;
    font-size: 0.88rem;
    margin: 0 0 16px 0;
}

.user-phone-text {
    color: #64748b;
    font-size: 0.85rem;
    margin: 0 0 16px 0;
}

.sidebar-buttons-stack {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-top: 20px;
}

.btn-edit-profile {
    border: 1.5px solid #691733;
    color: #691733;
    background: transparent;
    border-radius: 50px;
    padding: 9px 18px;
    font-size: 0.88rem;
    font-weight: 700;
    text-decoration: none;
    display: block;
    width: 100%;
    transition: all 0.2s ease;
    text-align: center;
}

.btn-edit-profile:hover {
    background: #691733;
    color: #ffffff;
}

.btn-logout {
    background: #dc3545;
    color: #ffffff;
    border: none;
    border-radius: 50px;
    padding: 9px 18px;
    font-size: 0.88rem;
    font-weight: 700;
    display: block;
    width: 100%;
    cursor: pointer;
    transition: all 0.2s ease;
    text-align: center;
}

.btn-logout:hover {
    background: #bb2d3b;
}

/* Right Content Column */
.account-content-col {
    display: flex;
    flex-direction: column;
    gap: 20px;
    min-width: 0;
    max-width: 100%;
    width: 100%;
}

/* 3 Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
}

.stat-card-link {
    background: #ffffff;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    padding: 20px 16px;
    text-align: center;
    text-decoration: none;
    display: block;
    transition: all 0.25s ease;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
}

.stat-card-link:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 24px rgba(105, 23, 51, 0.12);
    border-color: #f9d5e0;
}

.stat-card-link b {
    font-size: 2rem;
    color: #691733;
    display: block;
    line-height: 1.2;
    font-weight: 800;
    margin-bottom: 2px;
}

.stat-card-link span {
    font-size: 0.9rem;
    color: #64748b;
    font-weight: 600;
}

/* Section Card */
.account-section-card {
    background: #ffffff;
    border-radius: 20px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.03);
    padding: 24px 26px;
    min-width: 0;
    max-width: 100%;
}

.section-title {
    font-weight: 800;
    color: #1e293b;
    font-size: 1.15rem;
    margin: 0 0 18px 0;
    display: flex;
    align-items: center;
}

.section-header-flex {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 18px;
}

.view-all-link {
    color: #0d6efd;
    font-weight: 700;
    font-size: 0.88rem;
    text-decoration: none;
}

.view-all-link:hover {
    text-decoration: underline;
}

/* Account Shortcuts (2 columns) */
.shortcuts-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
}

.feature-shortcut-card {
    background: #ffffff;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    padding: 18px 20px;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 16px;
    transition: all 0.25s ease;
}

.feature-shortcut-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);
    border-color: #a82855;
}

.feature-shortcut-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    background: #fdf2f5;
    color: #a82855;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
    border: 1px solid #f9d5e0;
}

.feature-shortcut-content {
    flex: 1;
    min-width: 0;
}

.feature-shortcut-title {
    font-weight: 700;
    color: #1e293b;
    font-size: 0.98rem;
    margin: 0 0 3px 0;
}

.feature-shortcut-desc {
    color: #64748b;
    font-size: 0.82rem;
    margin: 0;
    line-height: 1.35;
}

/* Table Styling */
.table-responsive {
    overflow-x: auto;
    width: 100%;
    max-width: 100%;
    -webkit-overflow-scrolling: touch;
}

.account-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
}

.account-table th {
    background: #f8fafc;
    color: #475569;
    font-size: 0.85rem;
    font-weight: 700;
    text-transform: capitalize;
    padding: 12px 16px;
    border-bottom: 1px solid #e2e8f0;
}

.account-table td {
    padding: 14px 16px;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
    font-size: 0.9rem;
}

.order-id-cell {
    font-weight: 800;
    color: #1e293b;
}

.order-date-cell {
    color: #64748b;
    font-size: 0.85rem;
}

.order-total-cell {
    font-weight: 800;
    color: #1e293b;
}

.status-badge {
    display: inline-block;
    padding: 5px 12px;
    font-size: 0.75rem;
    font-weight: 700;
    border-radius: 50px;
    line-height: 1;
}

.status-processing {
    background-color: #ffc107;
    color: #000000;
}

.status-delivered {
    background-color: #198754;
    color: #ffffff;
}

.status-cancelled {
    background-color: #dc3545;
    color: #ffffff;
}

.btn-view-order {
    border: 1.5px solid #691733;
    color: #691733;
    background: transparent;
    border-radius: 50px;
    padding: 5px 18px;
    font-size: 0.85rem;
    font-weight: 700;
    text-decoration: none;
    display: inline-block;
    transition: all 0.2s ease;
}

.btn-view-order:hover {
    background: #691733;
    color: #ffffff;
}

.btn-new-inquiry {
    border: 1.5px solid #691733;
    color: #691733;
    background: transparent;
    border-radius: 50px;
    padding: 6px 18px;
    font-size: 0.85rem;
    font-weight: 700;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    transition: all 0.2s ease;
}

.inquiry-response-box {
    padding: 8px 12px;
    background-color: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    font-size: 0.78rem;
    max-width: 280px;
    word-break: break-word;
    overflow-wrap: anywhere;
    white-space: normal;
}

.response-text {
    word-break: break-all;
    overflow-wrap: anywhere;
    color: #334155;
    line-height: 1.4;
    display: block;
}

.btn-new-inquiry:hover {
    background: #691733;
    color: #ffffff;
}

/* Empty State */
.empty-state-block {
    text-align: center;
    padding: 32px 16px;
}

.empty-state-icon {
    font-size: 2.5rem;
    color: #94a3b8;
    margin-bottom: 12px;
    display: block;
}

.empty-state-text {
    color: #64748b;
    font-size: 0.95rem;
    margin-bottom: 16px;
}

.btn-empty-action {
    border: 1.5px solid #691733;
    color: #691733;
    background: transparent;
    border-radius: 50px;
    padding: 7px 22px;
    font-size: 0.88rem;
    font-weight: 700;
    text-decoration: none;
    display: inline-block;
    transition: all 0.2s ease;
}

.btn-empty-action:hover {
    background: #691733;
    color: #ffffff;
}

/* Responsive Breakpoints */
@media (max-width: 991px) {
    .account-main-layout {
        grid-template-columns: 1fr;
    }
    .account-banner {
        padding: 28px 24px;
    }
    .account-banner-content {
        flex-direction: column;
        align-items: flex-start;
    }
}

@media (max-width: 768px) {
    .shortcuts-grid {
        grid-template-columns: 1fr;
    }
    .account-banner-title {
        font-size: 2.2rem;
    }
}

@media (max-width: 576px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
}
</style>
