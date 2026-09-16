<script setup>
import { ref, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({
    product: {
        type: Object,
        required: true,
    },
});

const isAdding = ref(false);
const isTogglingWishlist = ref(false);
const imageLoaded = ref(false);

const imageUrl = computed(() => {
    if (!props.product.image) {
        return 'https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=600&q=80';
    }
    if (props.product.image.startsWith('http://') || props.product.image.startsWith('https://')) {
        return props.product.image;
    }
    if (props.product.image.startsWith('uploads/') || props.product.image.startsWith('storage/')) {
        return `/${props.product.image}`;
    }
    return `/storage/${props.product.image}`;
});

const effectivePrice = computed(() => {
    return props.product.effective_price || props.product.sale_price || props.product.price;
});

const discountPercentage = computed(() => {
    if (props.product.price && props.product.sale_price && props.product.sale_price < props.product.price) {
        return Math.round(((props.product.price - props.product.sale_price) / props.product.price) * 100);
    }
    if (props.product.price && props.product.discount_price && props.product.discount_price < props.product.price) {
        return Math.round(((props.product.price - props.product.discount_price) / props.product.price) * 100);
    }
    return 0;
});

const addToCart = () => {
    if (isAdding.value) return;
    isAdding.value = true;

    router.post('/cart', {
        product_id: props.product.id,
        quantity: 1,
    }, {
        preserveScroll: true,
        onSuccess: () => {
            if (typeof window !== 'undefined' && window.showLuxuryToast) {
                window.showLuxuryToast('Added to Shopping Bag! 🛍️', props.product.name, 'success');
            }
        },
        onFinish: () => {
            isAdding.value = false;
        },
    });
};

const toggleWishlist = () => {
    if (isTogglingWishlist.value) return;
    isTogglingWishlist.value = true;

    router.post('/wishlist/toggle', {
        product_id: props.product.id,
    }, {
        preserveScroll: true,
        onSuccess: () => {
            if (typeof window !== 'undefined' && window.showLuxuryToast) {
                window.showLuxuryToast('Wishlist Updated ❤️', props.product.name, 'info');
            }
        },
        onFinish: () => {
            isTogglingWishlist.value = false;
        },
    });
};
</script>

<template>
    <div class="product-card-luxury d-flex flex-column h-100 position-relative">
        <!-- Image Box with Skeleton Loader -->
        <div class="img-wrap-box position-relative" style="height: 200px; overflow: hidden; background: #f8fafc;">
            <!-- Skeleton Shimmer Placeholder -->
            <div
                v-if="!imageLoaded"
                class="skeleton-shimmer position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center"
                style="z-index: 1;"
            >
                <i class="fa-regular fa-image text-slate-300 fs-3"></i>
            </div>

            <Link :href="`/products/${product.id}`" class="d-block w-100 h-100">
                <img
                    loading="lazy"
                    :src="imageUrl"
                    :alt="product.name"
                    @load="imageLoaded = true"
                    :class="{ 'opacity-0': !imageLoaded, 'opacity-100': imageLoaded }"
                    style="width: 100%; height: 100%; object-fit: contain; padding: 8px; transition: opacity 0.4s ease, transform 0.5s ease;"
                    onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=600&q=80';"
                />
            </Link>

            <!-- Badges -->
            <span
                v-if="discountPercentage > 0"
                class="position-absolute top-3 start-3 badge bg-rose-600 text-white px-2.5 py-1 rounded-full font-bold shadow-sm"
                style="font-size: 10px;"
            >
                SAVE {{ discountPercentage }}%
            </span>
            <span
                v-else-if="product.is_featured"
                class="position-absolute top-3 start-3 badge bg-amber-500 text-white px-2.5 py-1 rounded-full font-bold shadow-sm"
                style="font-size: 10px;"
            >
                ★ FEATURED
            </span>

            <!-- Wishlist Button -->
            <button
                @click.prevent="toggleWishlist"
                :disabled="isTogglingWishlist"
                class="btn btn-sm btn-light position-absolute top-3 end-3 rounded-full p-2 px-2.5 shadow-sm wish-btn"
                type="button"
                title="Wishlist"
            >
                <i :class="isTogglingWishlist ? 'fa-solid fa-spinner fa-spin text-danger' : 'fa-regular fa-heart text-danger'"></i>
            </button>
        </div>

        <!-- Product Details -->
        <div class="p-3 p-lg-3.5 d-flex flex-column flex-grow-1" style="background: #ffffff;">
            <span class="text-xs font-extrabold uppercase mb-1" style="color: #8e2a4e; letter-spacing: 0.5px; font-size: 10px;">
                {{ product.category?.name || 'Luxury Gift' }}
            </span>

            <Link :href="`/products/${product.id}`" class="text-decoration-none mb-2">
                <h3
                    class="product-title-dark text-slate-900 font-bold mb-0 hover:text-rose-700 transition-colors"
                    style="font-size: 13px; line-height: 1.35; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; height: 35px;"
                >
                    {{ product.name }}
                </h3>
            </Link>
            
            <div v-if="product.rating" class="d-flex align-items-center gap-1 text-amber-500 small font-bold mb-2.5" style="font-size: 11px;">
                ★ {{ product.rating }} 
                <span class="text-slate-400 font-normal">({{ product.reviews_count || 'Customer Rating' }})</span>
                <small class="ms-auto text-emerald-600 fw-semibold" style="font-size: 10px;">🚚 Doorstep Delivery</small>
            </div>
            <div v-else class="d-flex align-items-center gap-1 mb-2.5" style="font-size: 11px;">
                <span class="d-inline-flex align-items-center gap-1 text-emerald-700 font-semibold">
                    <span class="text-emerald-600 font-bold">✓</span> Quality Assured
                </span>
                <small class="ms-auto text-emerald-600 fw-semibold" style="font-size: 10px;">🚚 Doorstep Delivery</small>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-auto pt-2.5 border-top border-slate-100">
                <div>
                    <span class="fw-black" style="color: #8e2a4e; font-size: 15px;">
                        ₹{{ Number(effectivePrice).toLocaleString('en-IN') }}
                    </span>
                    <del
                        v-if="product.price && effectivePrice < product.price"
                        class="small text-slate-400 ms-1 font-semibold"
                        style="font-size: 11px;"
                    >
                        ₹{{ Number(product.price).toLocaleString('en-IN') }}
                    </del>
                </div>

                <div class="d-flex gap-1.5 align-items-center">
                    <button
                        @click.prevent="addToCart"
                        :disabled="isAdding"
                        class="btn btn-outline-custom btn-sm px-2.5 py-1 rounded-full font-bold"
                        type="button"
                        style="font-size: 11px;"
                    >
                        <i :class="isAdding ? 'fa-solid fa-spinner fa-spin' : 'fa-solid fa-cart-plus me-1'"></i>
                        {{ isAdding ? 'Adding' : 'Add' }}
                    </button>
                    <Link
                        :href="`/products/${product.id}`"
                        class="btn btn-gradient btn-sm px-3 py-1 rounded-full font-bold shadow-sm text-decoration-none"
                        style="font-size: 11px;"
                    >
                        Buy
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.product-card-luxury {
    background: #ffffff !important;
    border: 1px solid #e2e8f0 !important;
    border-radius: 16px !important;
    overflow: hidden;
    transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1) !important;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04) !important;
    opacity: 1 !important;
    transform: none !important;
}

.product-card-luxury:hover {
    transform: translateY(-5px) !important;
    box-shadow: 0 12px 28px rgba(142, 42, 78, 0.12) !important;
    border-color: #f1b0c6 !important;
}

.product-card-luxury:hover .img-wrap-box img {
    transform: scale(1.05);
}

.wish-btn {
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>
