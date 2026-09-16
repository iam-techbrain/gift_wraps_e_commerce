<script setup>
import { ref, computed } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import StoreLayout from '@/Layouts/StoreLayout.vue';
import ProductCard from '@/Components/ProductCard.vue';

const props = defineProps({
    product: {
        type: Object,
        required: true,
    },
    relatedProducts: {
        type: Array,
        default: () => [],
    },
});

const quantity = ref(1);
const customNote = ref('');
const isSubmitting = ref(false);
const activeImageIndex = ref(0);

const images = computed(() => {
    const list = [];
    if (props.product.image) list.push(props.product.image);
    if (props.product.gallery && Array.isArray(props.product.gallery)) {
        list.push(...props.product.gallery);
    }
    if (list.length === 0) {
        list.push('https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=800&q=80');
    }
    return list;
});

const resolveUrl = (img) => {
    if (!img) return '';
    if (img.startsWith('http://') || img.startsWith('https://')) return img;
    if (img.startsWith('uploads/')) return `/${img}`;
    return `/storage/${img}`;
};

const effectivePrice = computed(() => {
    return props.product.effective_price || props.product.discount_price || props.product.price;
});

const discountPercentage = computed(() => {
    if (props.product.price && props.product.discount_price && props.product.discount_price < props.product.price) {
        return Math.round(((props.product.price - props.product.discount_price) / props.product.price) * 100);
    }
    return 0;
});

const incrementQty = () => {
    quantity.value++;
};

const decrementQty = () => {
    if (quantity.value > 1) quantity.value--;
};

const addToCart = (buyNow = false) => {
    if (isSubmitting.value) return;
    isSubmitting.value = true;

    router.post('/cart', {
        product_id: props.product.id,
        quantity: quantity.value,
        custom_note: customNote.value || undefined,
    }, {
        preserveScroll: true,
        onSuccess: () => {
            if (typeof window !== 'undefined' && window.showLuxuryToast) {
                window.showLuxuryToast('Added to Shopping Bag! 🛍️', props.product.name, 'success');
            }
            if (buyNow) {
                router.visit('/cart');
            }
        },
        onFinish: () => {
            isSubmitting.value = false;
        },
    });
};

const toggleWishlist = () => {
    router.post('/wishlist/toggle', {
        product_id: props.product.id,
    }, {
        preserveScroll: true,
        onSuccess: () => {
            if (typeof window !== 'undefined' && window.showLuxuryToast) {
                window.showLuxuryToast('Wishlist Updated ❤️', props.product.name, 'info');
            }
        },
    });
};
</script>

<template>
    <StoreLayout>
        <Head :title="`${product.name} | Luxury Gifts & Hampers`" />

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            
            <!-- Breadcrumbs -->
            <nav class="flex items-center gap-2 text-xs text-slate-500 mb-6">
                <Link href="/" class="hover:text-[#8e2a4e] transition">Home</Link>
                <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
                <Link href="/products" class="hover:text-[#8e2a4e] transition">Gifts</Link>
                <template v-if="product.category">
                    <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
                    <Link :href="`/products?category_id=${product.category.id}`" class="hover:text-[#8e2a4e] transition">
                        {{ product.category.name }}
                    </Link>
                </template>
                <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
                <span class="text-slate-800 font-bold truncate max-w-xs">{{ product.name }}</span>
            </nav>

            <!-- Product Main Showcase Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 bg-white rounded-3xl p-6 sm:p-10 border border-slate-100 shadow-sm">
                
                <!-- Left: Image Gallery -->
                <div class="space-y-4">
                    <div class="relative aspect-square rounded-2xl overflow-hidden bg-slate-50 border border-slate-100 group">
                        <img
                            :src="resolveUrl(images[activeImageIndex])"
                            :alt="product.name"
                            class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500"
                        />
                        <button
                            @click="toggleWishlist"
                            class="absolute top-4 right-4 w-10 h-10 rounded-full bg-white/90 backdrop-blur-md text-slate-700 hover:text-[#8e2a4e] shadow-md flex items-center justify-center transition active:scale-95"
                            title="Save to Wishlist"
                        >
                            <i class="fa-regular fa-heart text-base"></i>
                        </button>
                    </div>

                    <!-- Gallery Thumbnails -->
                    <div v-if="images.length > 1" class="flex items-center gap-3 overflow-x-auto no-scrollbar pb-2">
                        <button
                            v-for="(img, idx) in images"
                            :key="idx"
                            @click="activeImageIndex = idx"
                            class="w-16 h-16 rounded-xl overflow-hidden border-2 transition shrink-0"
                            :class="activeImageIndex === idx ? 'border-[#8e2a4e] scale-105' : 'border-slate-200 opacity-70 hover:opacity-100'"
                        >
                            <img :src="resolveUrl(img)" class="w-full h-full object-cover" />
                        </button>
                    </div>
                </div>

                <!-- Right: Product Information & Action -->
                <div class="flex flex-col justify-between space-y-6">
                    <div class="space-y-4">
                        <div class="flex items-center gap-2">
                            <span v-if="product.category" class="px-3 py-1 bg-pink-50 text-[#8e2a4e] rounded-full text-xs font-bold uppercase tracking-wider">
                                {{ product.category.name }}
                            </span>
                            <span v-if="product.is_active" class="px-3 py-1 bg-emerald-50 text-emerald-700 rounded-full text-xs font-bold flex items-center gap-1">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> In Stock & Ready to Ship
                            </span>
                        </div>

                        <h1 class="text-2xl sm:text-3xl font-serif font-extrabold text-slate-900 leading-tight">
                            {{ product.name }}
                        </h1>

                        <!-- Pricing Breakdown -->
                        <div class="flex items-baseline gap-3 pt-2">
                            <span class="text-2xl sm:text-3xl font-black text-slate-900">
                                ₹{{ Number(effectivePrice).toLocaleString('en-IN') }}
                            </span>
                            <span
                                v-if="product.discount_price && product.discount_price < product.price"
                                class="text-base text-slate-400 line-through"
                            >
                                ₹{{ Number(product.price).toLocaleString('en-IN') }}
                            </span>
                            <span
                                v-if="discountPercentage > 0"
                                class="px-2.5 py-0.5 bg-rose-100 text-rose-700 text-xs font-black rounded-full"
                            >
                                Save {{ discountPercentage }}%
                            </span>
                        </div>
                        <p class="text-[11px] text-slate-500 font-medium">Inclusive of all taxes. Free shipping on orders above ₹500.</p>

                        <!-- Custom Note for Gift Card -->
                        <div class="pt-4 border-t border-slate-100 space-y-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                                <i class="fa-solid fa-pen-nib text-[#8e2a4e] me-1"></i> Complimentary Gift Note (Optional)
                            </label>
                            <textarea
                                v-model="customNote"
                                rows="2"
                                placeholder="Add a handwritten message to be printed inside the greeting card..."
                                class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-[#8e2a4e]"
                            ></textarea>
                        </div>

                        <!-- Quantity Selector & Actions -->
                        <div class="pt-4 space-y-4">
                            <div class="flex items-center gap-4">
                                <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">Quantity:</span>
                                <div class="flex items-center border border-slate-200 rounded-xl overflow-hidden bg-slate-50">
                                    <button
                                        @click="decrementQty"
                                        class="px-3.5 py-1.5 text-slate-600 hover:bg-slate-200 transition font-bold"
                                    >-</button>
                                    <span class="px-4 py-1.5 text-xs font-black text-slate-900 select-none">
                                        {{ quantity }}
                                    </span>
                                    <button
                                        @click="incrementQty"
                                        class="px-3.5 py-1.5 text-slate-600 hover:bg-slate-200 transition font-bold"
                                    >+</button>
                                </div>
                            </div>

                            <!-- Buttons -->
                            <div class="flex flex-col sm:flex-row gap-3 pt-2">
                                <button
                                    @click="addToCart(false)"
                                    :disabled="isSubmitting"
                                    class="flex-1 py-3.5 px-6 bg-gradient-to-r from-[#8e2a4e] to-[#5c1830] text-white text-xs sm:text-sm font-extrabold rounded-2xl shadow-lg hover:shadow-pink-900/30 transition flex items-center justify-center gap-2 active:scale-98"
                                >
                                    <i :class="isSubmitting ? 'fa-solid fa-spinner fa-spin' : 'fa-solid fa-bag-shopping'"></i>
                                    <span>{{ isSubmitting ? 'Adding...' : 'Add to Shopping Bag' }}</span>
                                </button>
                                <button
                                    @click="addToCart(true)"
                                    :disabled="isSubmitting"
                                    class="py-3.5 px-6 border-2 border-[#8e2a4e] text-[#8e2a4e] hover:bg-[#8e2a4e] hover:text-white text-xs sm:text-sm font-extrabold rounded-2xl transition flex items-center justify-center gap-2 active:scale-98"
                                >
                                    <i class="fa-solid fa-bolt"></i> Buy Now
                                </button>
                            </div>
                        </div>

                        <!-- Description & Features Tabs -->
                        <div class="pt-6 border-t border-slate-100 space-y-3">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-800">Gift Details & Description</h4>
                            <div 
                                v-if="product.description"
                                class="text-xs sm:text-sm text-slate-600 leading-relaxed product-description-html"
                                v-html="product.description"
                            ></div>
                            <div v-else class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                Artisanal gift handcrafted with premium ingredients, custom ribbon styling, and signature gift presentation box.
                            </div>
                        </div>

                    </div>
                </div>

            </div>

            <!-- Related Products Section -->
            <div v-if="relatedProducts.length > 0" class="mt-16">
                <h3 class="text-xl sm:text-2xl font-serif font-extrabold text-slate-900 mb-6">You May Also Adore</h3>
                <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
                    <ProductCard
                        v-for="rel in relatedProducts"
                        :key="rel.id"
                        :product="rel"
                    />
                </div>
            </div>

        </div>
    </StoreLayout>
</template>

<style>
.product-description-html p {
    margin-bottom: 0.75rem;
    line-height: 1.6;
}
.product-description-html p:last-child {
    margin-bottom: 0;
}
.product-description-html strong,
.product-description-html b {
    font-weight: 700;
    color: #1e293b;
}
.product-description-html ul,
.product-description-html ol {
    margin: 0.5rem 0 0.75rem 1.25rem;
    list-style-type: disc;
}
.product-description-html li {
    margin-bottom: 0.25rem;
}
</style>
