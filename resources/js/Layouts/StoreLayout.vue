<script setup>
import { ref, computed, watch, onMounted } from 'vue';
import { Link, usePage, router } from '@inertiajs/vue3';

const page = usePage();

const searchQuery = ref('');
const showUserDropdown = ref(false);
const showMobileNav = ref(false);

const user = computed(() => page.props.auth?.user);
const isAdmin = computed(() => page.props.auth?.user?.is_admin);
const cartCount = computed(() => page.props.cart_count || 0);
const wishlistCount = computed(() => page.props.wishlist_count || 0);
const announcement = computed(() => page.props.top_announcement || '🎁 Thoughtful Gifts, Return Gifts & Toys | Free Delivery on Orders Above ₹500');
const siteLogo = computed(() => page.props.site_logo || '/assets/users/images/gifts-and-wraps-logo.png');

// Toast notifications
const toast = ref({
    show: false,
    title: '',
    message: '',
    type: 'success',
});

const triggerToast = (title, message = '', type = 'success') => {
    toast.value = { show: true, title, message, type };
    setTimeout(() => {
        toast.value.show = false;
    }, 3500);
};

if (typeof window !== 'undefined') {
    window.showLuxuryToast = triggerToast;
}

watch(
    () => page.props.flash,
    (flash) => {
        if (flash?.success) {
            triggerToast('Success', flash.success, 'success');
        } else if (flash?.error) {
            triggerToast('Notice', flash.error, 'error');
        }
    },
    { immediate: true, deep: true }
);

const handleSearch = () => {
    if (searchQuery.value.trim()) {
        router.get('/products', { search: searchQuery.value.trim() });
    } else {
        router.get('/products');
    }
};

const handleLogout = () => {
    showUserDropdown.value = false;
    router.post('/logout');
};

const currentPath = computed(() => {
    const raw = page.url || '';
    return raw.split('?')[0].split('#')[0] || '/';
});

const isRouteActive = (route) => {
    const path = currentPath.value;
    if (route === 'home') {
        return path === '/' || path === '';
    }
    if (route === 'products') {
        return path.startsWith('/products');
    }
    if (route === 'categories') {
        return path.startsWith('/categories');
    }
    if (route === 'services') {
        return path.startsWith('/services');
    }
    if (route === 'account') {
        return path.startsWith('/profile') || path.startsWith('/dashboard') || path.startsWith('/orders');
    }
    return false;
};

onMounted(() => {
    document.addEventListener('click', (e) => {
        if (!e.target.closest('#user-menu-btn') && !e.target.closest('#user-dropdown-menu')) {
            showUserDropdown.value = false;
        }
    });
});
</script>

<template>
    <div class="site-wrapper">
        <!-- Floating Luxury Toast -->
        <transition
            enter-active-class="transform ease-out duration-300 transition"
            enter-from-class="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-4"
            enter-to-class="translate-y-0 opacity-100 sm:translate-x-0"
            leave-active-class="transition ease-in duration-200"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0 translate-x-4"
        >
            <div
                v-if="toast.show"
                class="fixed top-5 right-5 z-[99999] max-w-sm w-full bg-white rounded-2xl shadow-2xl border border-slate-100 border-l-4 p-4 flex items-center gap-3.5"
                :class="toast.type === 'error' ? 'border-l-rose-600' : 'border-l-[#8e2a4e]'"
            >
                <div
                    class="w-10 h-10 rounded-full flex items-center justify-center shrink-0"
                    :class="toast.type === 'error' ? 'bg-rose-50 text-rose-600' : 'bg-pink-50 text-[#8e2a4e]'"
                >
                    <i :class="toast.type === 'error' ? 'fa-solid fa-triangle-exclamation' : 'fa-solid fa-bag-shopping'" class="text-lg"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-bold text-sm text-slate-900 leading-snug">{{ toast.title }}</p>
                    <p v-if="toast.message" class="text-xs text-slate-500 truncate mt-0.5">{{ toast.message }}</p>
                </div>
                <button @click="toast.show = false" class="text-slate-400 hover:text-slate-600 p-1 text-sm">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </transition>

        <!-- Offer Bar -->
        <div class="offer-bar">
            <div class="container-max d-flex justify-content-between align-items-center">
                <span>{{ announcement }}</span>
                <Link href="/orders" class="text-white text-decoration-none">Track Order</Link>
            </div>
        </div>

        <!-- Site Header -->
        <header class="site-header">
            <div class="container-max header-row">
                <Link href="/" class="brand image-brand" aria-label="Gifts and Wraps home">
                    <img :src="siteLogo" alt="Gifts and Wraps" />
                </Link>

                <form class="search-form" @submit.prevent="handleSearch">
                    <input
                        v-model="searchQuery"
                        name="q"
                        aria-label="Search gifts"
                        placeholder="Search gifts, hampers, flowers..."
                    />
                    <button type="submit" aria-label="Search">
                        <i class="fa-solid fa-magnifying-glass" style="font-size: 13px;"></i>
                    </button>
                </form>

                <div class="header-actions">
                    <template v-if="user">
                        <div class="dropdown position-relative">
                            <button
                                id="user-menu-btn"
                                @click="showUserDropdown = !showUserDropdown"
                                class="header-user-btn"
                                type="button"
                            >
                                <img
                                    v-if="user.profile_photo_url"
                                    :src="user.profile_photo_url"
                                    :alt="user.name"
                                    class="rounded-circle"
                                    style="width: 22px; height: 22px; object-fit: cover;"
                                />
                                <i v-else class="fa-solid fa-circle-user" style="font-size: 15px;"></i>
                                <span class="text-capitalize">{{ user.name.length > 12 ? user.name.slice(0, 12) + '...' : user.name }}</span>
                                <i class="fa-solid fa-chevron-down ms-0.5" style="font-size: 10px; opacity: 0.7;"></i>
                            </button>

                            <ul
                                v-if="showUserDropdown"
                                id="user-dropdown-menu"
                                class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2 show position-absolute end-0"
                                style="z-index: 1000;"
                            >
                                <li v-if="isAdmin">
                                    <a class="dropdown-item py-2" href="/admin-dashboard">
                                        <i class="fa-solid fa-gauge me-2 text-primary"></i>Dashboard
                                    </a>
                                </li>
                                <li>
                                    <Link class="dropdown-item py-2" href="/dashboard" @click="showUserDropdown = false">
                                        <i class="fa-solid fa-house-user me-2 text-success"></i>My Dashboard
                                    </Link>
                                </li>
                                <li>
                                    <Link class="dropdown-item py-2" href="/orders" @click="showUserDropdown = false">
                                        <i class="fa-solid fa-boxes-packing me-2 text-warning"></i>My Orders
                                    </Link>
                                </li>
                                <li>
                                    <Link class="dropdown-item py-2" href="/profile" @click="showUserDropdown = false">
                                        <i class="fa-solid fa-user-gear me-2 text-info"></i>Account Settings
                                    </Link>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <button @click="handleLogout" type="button" class="dropdown-item py-2 text-danger">
                                        <i class="fa-solid fa-power-off me-2"></i>Logout
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </template>
                    <template v-else>
                        <a href="/login" class="header-login-btn">
                            <i class="fa-solid fa-right-to-bracket"></i>
                            <span>Login</span>
                        </a>
                    </template>

                    <!-- Wishlist Link -->
                    <Link href="/wishlist" class="header-icon-btn" title="My Wishlist">
                        <i class="fa-regular fa-heart"></i>
                        <span v-if="wishlistCount > 0" class="action-count-badge">
                            {{ wishlistCount }}
                        </span>
                    </Link>

                    <!-- Cart Link -->
                    <Link href="/cart" class="header-icon-btn" title="Shopping Cart">
                        <i class="fa-solid fa-bag-shopping"></i>
                        <span v-if="cartCount > 0" class="action-count-badge">
                            {{ cartCount }}
                        </span>
                    </Link>

                    <button class="menu-btn d-md-none" type="button" @click="showMobileNav = !showMobileNav">☰</button>
                </div>
            </div>

            <!-- Main Navigation Bar with Active Highlights -->
            <nav class="main-nav" :class="{ 'd-block': showMobileNav, 'open': showMobileNav }">
                <div class="container-max nav-items-container">
                    <Link
                        class="nav-pill-link"
                        :class="{ 'active': isRouteActive('home') }"
                        href="/"
                    >
                        <i class="fa-solid fa-house nav-pill-icon"></i>
                        <span>Home</span>
                    </Link>
                    <Link
                        class="nav-pill-link"
                        :class="{ 'active': isRouteActive('products') }"
                        href="/products"
                    >
                        <i class="fa-solid fa-gift nav-pill-icon"></i>
                        <span>Products</span>
                    </Link>
                    <Link
                        class="nav-pill-link"
                        :class="{ 'active': isRouteActive('categories') }"
                        href="/categories"
                    >
                        <i class="fa-solid fa-shapes nav-pill-icon"></i>
                        <span>Categories</span>
                    </Link>
                    <Link
                        class="nav-pill-link"
                        :class="{ 'active': isRouteActive('services') }"
                        href="/services"
                    >
                        <i class="fa-solid fa-wand-magic-sparkles nav-pill-icon"></i>
                        <span>Our Services</span>
                    </Link>
                    <Link
                        class="nav-pill-link"
                        :class="{ 'active': isRouteActive('account') }"
                        :href="user ? '/dashboard' : '/profile'"
                    >
                        <i class="fa-solid fa-circle-user nav-pill-icon"></i>
                        <span>My Account</span>
                    </Link>
                </div>
            </nav>
        </header>

        <!-- Main Body -->
        <main>
            <slot />
        </main>

        <!-- Master Luxury Footer -->
        <footer class="footer-luxury text-white pt-5 pb-4 position-relative overflow-hidden" style="background: linear-gradient(180deg, #11070e 0%, #080206 100%); border-top: 3px solid #8e2a4e;">
            <div class="container-max position-relative" style="z-index: 2;">
                <div class="row g-4 lg:g-5 pb-5 border-bottom border-white/10">
                    <!-- Brand Column -->
                    <div class="col-lg-4 col-md-6">
                        <Link class="d-inline-block mb-3 p-2.5 bg-white/10 rounded-2xl border border-white/20 shadow-sm text-decoration-none" href="/">
                            <img :src="siteLogo" alt="Gifts and Wraps" style="height: 48px; width: auto; object-fit: contain;" />
                        </Link>
                        <p class="text-slate-300 font-medium text-sm mb-4 max-w-sm leading-relaxed">
                            Curating thoughtful, affordable gifts, return gifts, kids’ toys, and custom gift wrapping delivered across India in 3–7 business days.
                        </p>
                        <div class="d-flex align-items-center gap-2">
                            <a href="https://www.facebook.com/profile.php?id=61592352167932" class="social-icon-btn rounded-circle d-flex align-items-center justify-content-center text-white text-decoration-none" title="Facebook">
                                <i class="fa-brands fa-facebook-f fs-6"></i>
                            </a>
                            <a href="https://www.instagram.com/giftsandwraps26/" class="social-icon-btn rounded-circle d-flex align-items-center justify-content-center text-white text-decoration-none" title="Instagram">
                                <i class="fa-brands fa-instagram fs-6"></i>
                            </a>
                            <a href="https://wa.me/918847764659?text=Hello%20I%20want%20more%20details" target="_blank" class="social-icon-btn rounded-circle d-flex align-items-center justify-content-center text-white text-decoration-none" title="WhatsApp">
                                <i class="fa-brands fa-whatsapp fs-6"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Quick Links -->
                    <div class="col-lg-2 col-md-6 col-6">
                        <h5 class="text-white font-extrabold mb-3.5 fs-6 uppercase tracking-wider text-amber-300">
                            Explore
                        </h5>
                        <ul class="list-unstyled footer-links mb-0 d-flex flex-column gap-2.5 text-sm font-medium">
                            <li><Link href="/products" class="text-slate-300 hover:text-white text-decoration-none transition-all">All Gifts & Toys</Link></li>
                            <li><Link href="/categories" class="text-slate-300 hover:text-white text-decoration-none transition-all">Gift Categories</Link></li>
                            <li><Link href="/products?featured=1" class="text-slate-300 hover:text-white text-decoration-none transition-all">Featured Gifts</Link></li>
                            <li><Link href="/services" class="text-slate-300 hover:text-white text-decoration-none transition-all">Custom Wrapping</Link></li>
                            <li><Link href="/about" class="text-slate-300 hover:text-white text-decoration-none transition-all">About Us</Link></li>
                        </ul>
                    </div>

                    <!-- Customer Care -->
                    <div class="col-lg-3 col-md-6 col-6">
                        <h5 class="text-white font-extrabold mb-3.5 fs-6 uppercase tracking-wider text-amber-300">
                            Customer Care
                        </h5>
                        <ul class="list-unstyled footer-links mb-0 d-flex flex-column gap-2.5 text-sm font-medium">
                            <li><Link href="/orders" class="text-slate-300 hover:text-white text-decoration-none transition-all"><i class="fa-solid fa-box-archive me-1.5 text-rose-400"></i> My Orders</Link></li>
                            <li><Link href="/returns" class="text-slate-300 hover:text-white text-decoration-none transition-all"><i class="fa-solid fa-rotate-left me-1.5 text-rose-400"></i> Returns & Refunds</Link></li>
                            <li><Link href="/faqs" class="text-slate-300 hover:text-white text-decoration-none transition-all"><i class="fa-solid fa-circle-question me-1.5 text-rose-400"></i> FAQs</Link></li>
                            <li><Link href="/contact" class="text-slate-300 hover:text-white text-decoration-none transition-all"><i class="fa-solid fa-headset me-1.5 text-rose-400"></i> Contact Us</Link></li>
                            <li><Link href="/privacy-policy" class="text-slate-300 hover:text-white text-decoration-none transition-all"><i class="fa-solid fa-shield-halved me-1.5 text-rose-400"></i> Privacy Policy</Link></li>
                            <li><Link href="/terms-and-conditions" class="text-slate-300 hover:text-white text-decoration-none transition-all"><i class="fa-solid fa-file-contract me-1.5 text-rose-400"></i> Terms & Conditions</Link></li>
                        </ul>
                    </div>

                    <!-- Newsletter & Support -->
                    <div class="col-lg-3 col-md-6">
                        <h5 class="text-white font-extrabold mb-3.5 fs-6 uppercase tracking-wider text-amber-300">
                            Stay Connected
                        </h5>
                        <p class="text-slate-300 font-medium text-sm mb-3">
                            Subscribe for exclusive offers, new hampers & gift inspiration.
                        </p>
                        <form id="footer-newsletter-form" class="mb-3" @submit.prevent="triggerToast('Newsletter Subscribed! 💌', 'Thank you for joining Gifts & Wraps club.', 'success')">
                            <div class="input-group">
                                <input type="email" class="form-control bg-white/10 border-white/20 text-white rounded-start-pill px-3.5 py-2 text-sm placeholder:text-slate-400 focus:bg-white/20 focus:border-pink-500" placeholder="Enter your email" required>
                                <button class="btn btn-gradient rounded-end-pill px-4 font-bold text-xs" type="submit">
                                    JOIN
                                </button>
                            </div>
                        </form>
                        <div class="text-slate-400 text-xs font-semibold d-flex flex-column gap-1.5">
                            <div><i class="fa-solid fa-phone me-1.5 text-rose-400"></i> Support: +91 99342 89023</div>
                            <div><i class="fa-solid fa-envelope me-1.5 text-rose-400"></i> Email: giftsandwraps26@gmail.com</div>
                        </div>
                    </div>
                </div>

                <!-- Bottom Bar -->
                <div class="d-flex flex-column flex-md-row align-items-center justify-content-between pt-4 gap-3 text-xs text-slate-400 font-semibold border-top border-white/10">
                    <div class="d-flex flex-wrap align-items-center gap-2 justify-content-center justify-content-md-start">
                        <span>© {{ new Date().getFullYear() }} Gifts & Wraps. All rights reserved.</span>
                        <span class="text-slate-600">•</span>
                        <Link href="/about" class="text-slate-400 hover:text-amber-300 text-decoration-none transition-colors">About</Link>
                        <span class="text-slate-600">•</span>
                        <Link href="/contact" class="text-slate-400 hover:text-amber-300 text-decoration-none transition-colors">Contact</Link>
                        <span class="text-slate-600">•</span>
                        <Link href="/returns" class="text-slate-400 hover:text-amber-300 text-decoration-none transition-colors">Returns</Link>
                        <span class="text-slate-600">•</span>
                        <Link href="/faqs" class="text-slate-400 hover:text-amber-300 text-decoration-none transition-colors">FAQs</Link>
                        <span class="text-slate-600">•</span>
                        <Link href="/privacy-policy" class="text-slate-400 hover:text-amber-300 text-decoration-none transition-colors">Privacy Policy</Link>
                        <span class="text-slate-600">•</span>
                        <Link href="/terms-and-conditions" class="text-slate-400 hover:text-amber-300 text-decoration-none transition-colors">Terms & Conditions</Link>
                    </div>
                    <div>
                        Design by <a href="https://www.digiritual.com/" target="_blank" rel="noopener noreferrer" class="text-amber-300 text-decoration-none hover:text-white transition-all">Digi Ritual</a>
                    </div>
                    <div class="d-flex align-items-center gap-3 fs-5 text-slate-300">
                        <i class="fa-brands fa-cc-visa" title="Visa"></i>
                        <i class="fa-brands fa-cc-mastercard" title="Mastercard"></i>
                        <i class="fa-solid fa-credit-card" title="Razorpay / Cards"></i>
                        <i class="fa-solid fa-wallet" title="UPI & Wallet"></i>
                        <i class="fa-solid fa-truck-fast" title="Cash on Delivery"></i>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</template>

<style scoped>
.social-icon-btn {
    width: 36px;
    height: 36px;
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.15);
    transition: all 0.3s ease;
}
.social-icon-btn:hover {
    background: #8e2a4e;
    border-color: #8e2a4e;
    transform: translateY(-2px);
}

/* Unified, Balanced & Luxury Header Actions */
.header-actions {
    display: flex;
    align-items: center;
    gap: 12px;
}

.header-login-btn,
.header-user-btn {
    height: 38px;
    padding: 0 16px;
    border-radius: 9999px;
    border: 1.5px solid #8e2a4e;
    background: #ffffff;
    color: #8e2a4e;
    font-size: 13.5px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    text-decoration: none;
    transition: all 0.25s cubic-bezier(0.165, 0.84, 0.44, 1);
    box-shadow: 0 2px 6px rgba(142, 42, 78, 0.08);
    cursor: pointer;
}

.header-login-btn:hover {
    background: linear-gradient(135deg, #8e2a4e 0%, #5c1830 100%);
    color: #ffffff;
    border-color: transparent;
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(142, 42, 78, 0.25);
}

.header-user-btn:hover {
    background: #fff5f8;
    border-color: #8e2a4e;
    color: #8e2a4e;
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(142, 42, 78, 0.16);
}

.header-icon-btn {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    border: 1.5px solid #f1d3de;
    background: #ffffff;
    color: #8e2a4e;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    position: relative;
    text-decoration: none;
    font-size: 15px;
    transition: all 0.25s cubic-bezier(0.165, 0.84, 0.44, 1);
    box-shadow: 0 2px 6px rgba(142, 42, 78, 0.06);
}

.header-icon-btn:hover {
    background: #fff5f8;
    border-color: #8e2a4e;
    color: #8e2a4e;
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(142, 42, 78, 0.16);
}

.action-count-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    min-width: 18px;
    height: 18px;
    padding: 0 4px;
    border-radius: 9999px;
    background: linear-gradient(135deg, #8e2a4e 0%, #be2055 100%);
    color: #ffffff;
    font-size: 10px;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid #ffffff;
    box-shadow: 0 2px 6px rgba(142, 42, 78, 0.35);
    line-height: 1;
}

/* Navigation Pill Styling & Prominent Active Highlighting */
.nav-items-container {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    padding: 6px 12px;
}

.nav-pill-link {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 18px !important;
    border-radius: 9999px !important;
    font-size: 13.5px !important;
    font-weight: 600 !important;
    color: #475569 !important;
    text-decoration: none !important;
    transition: all 0.25s cubic-bezier(0.165, 0.84, 0.44, 1) !important;
    border: 1.5px solid transparent !important;
    white-space: nowrap;
}

.nav-pill-icon {
    font-size: 12px;
    opacity: 0.8;
    transition: transform 0.2s ease, opacity 0.2s ease;
}

.nav-pill-link:hover {
    color: #8e2a4e !important;
    background-color: #fff1f5 !important;
    border-color: #fce7ef !important;
    transform: translateY(-1px);
}

.nav-pill-link:hover .nav-pill-icon {
    transform: scale(1.15);
    opacity: 1;
}

/* Prominent Active State Highlighting */
.nav-pill-link.active {
    color: #ffffff !important;
    background: linear-gradient(135deg, #8e2a4e 0%, #691733 100%) !important;
    font-weight: 700 !important;
    box-shadow: 0 4px 14px rgba(142, 42, 78, 0.28) !important;
    border-color: rgba(142, 42, 78, 0.3) !important;
    transform: translateY(-1px);
}

.nav-pill-link.active .nav-pill-icon {
    opacity: 1;
    color: #ffd7e4 !important;
    transform: scale(1.1);
}

@media (max-width: 900px) {
    .nav-items-container {
        flex-direction: column;
        align-items: stretch;
        gap: 6px;
        padding: 12px 16px;
    }
    .nav-pill-link {
        width: 100%;
        justify-content: flex-start;
        padding: 10px 18px !important;
        font-size: 14px !important;
    }
}
</style>
