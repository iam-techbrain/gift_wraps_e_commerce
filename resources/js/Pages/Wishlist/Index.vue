<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import StoreLayout from '@/Layouts/StoreLayout.vue';

const props = defineProps({
    wishlists: {
        type: Array,
        default: () => [],
    },
});

const resolveUrl = (img) => {
    if (!img) return 'https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=300&q=80';
    if (img.startsWith('http://') || img.startsWith('https://')) return img;
    if (img.startsWith('uploads/')) return `/${img}`;
    return `/storage/${img}`;
};

const removeFromWishlist = (wishlistId) => {
    router.delete(`/wishlist/${wishlistId}`, {
        preserveScroll: true,
        onSuccess: () => {
            if (typeof window !== 'undefined' && window.showLuxuryToast) {
                window.showLuxuryToast('Removed from Wishlist', '', 'info');
            }
        },
    });
};

const moveToBag = (wishlistItem) => {
    router.post('/cart', {
        product_id: wishlistItem.product_id,
        quantity: 1,
    }, {
        preserveScroll: true,
        onSuccess: () => {
            if (typeof window !== 'undefined' && window.showLuxuryToast) {
                window.showLuxuryToast('Moved to Shopping Bag! 🛍️', wishlistItem.product?.name, 'success');
            }
            // remove from wishlist
            router.delete(`/wishlist/${wishlistItem.id}`, { preserveScroll: true });
        },
    });
};
</script>

<template>
    <StoreLayout>
        <Head title="My Saved Wishlist | Gifts and Wraps" />

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            
            <div class="bg-gradient-to-r from-[#5c1830] to-[#8e2a4e] rounded-3xl p-6 sm:p-10 text-white shadow-xl mb-8">
                <span class="text-xs font-bold uppercase tracking-widest text-pink-200">Favorites</span>
                <h1 class="text-2xl sm:text-4xl font-serif font-extrabold mt-1">My Curated Wishlist</h1>
                <p class="text-xs sm:text-sm text-pink-100 mt-1">
                    Your saved luxury gifts, bespoke hampers, and floral keepsakes ready for whenever you want to celebrate.
                </p>
            </div>

            <!-- Wishlist Items Grid -->
            <div v-if="wishlists.length > 0" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                <div
                    v-for="item in wishlists"
                    :key="item.id"
                    class="bg-white rounded-3xl overflow-hidden border border-slate-100 shadow-sm hover:shadow-md transition flex flex-col justify-between"
                >
                    <div class="relative aspect-square bg-slate-50">
                        <Link :href="`/products/${item.product?.id}`">
                            <img
                                :src="resolveUrl(item.product?.image)"
                                :alt="item.product?.name"
                                class="w-full h-full object-cover"
                            />
                        </Link>
                        <button
                            @click="removeFromWishlist(item.id)"
                            class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white/90 text-rose-600 hover:bg-rose-50 flex items-center justify-center shadow transition"
                            title="Remove from wishlist"
                        >
                            <i class="fa-solid fa-xmark text-xs"></i>
                        </button>
                    </div>

                    <div class="p-4 space-y-3 flex-grow flex flex-col justify-between">
                        <div>
                            <p v-if="item.product?.category" class="text-[10px] font-bold text-[#8e2a4e] uppercase tracking-wider">
                                {{ item.product.category.name }}
                            </p>
                            <Link :href="`/products/${item.product?.id}`" class="font-bold text-sm text-slate-900 hover:text-[#8e2a4e] transition line-clamp-2">
                                {{ item.product?.name }}
                            </Link>
                            <p class="text-sm font-black text-slate-900 mt-1">
                                ₹{{ Number(item.product?.effective_price || item.product?.price || 0).toLocaleString('en-IN') }}
                            </p>
                        </div>

                        <button
                            @click="moveToBag(item)"
                            class="w-full py-2.5 px-4 bg-[#8e2a4e] hover:bg-[#721e3d] text-white text-xs font-bold rounded-2xl shadow transition flex items-center justify-center gap-2 active:scale-95"
                        >
                            <i class="fa-solid fa-bag-shopping"></i> Move to Bag
                        </button>
                    </div>
                </div>
            </div>

            <!-- Empty Wishlist -->
            <div v-else class="text-center py-20 bg-white rounded-3xl border border-slate-100 shadow-sm">
                <div class="w-20 h-20 rounded-full bg-pink-50 text-[#8e2a4e] flex items-center justify-center mx-auto text-3xl mb-4">
                    <i class="fa-regular fa-heart"></i>
                </div>
                <h2 class="text-xl font-serif font-extrabold text-slate-800">Your Wishlist is Empty</h2>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                    Click the heart icon on any gift or luxury hamper to save it for your next celebration.
                </p>
                <Link
                    href="/products"
                    class="mt-6 inline-flex items-center gap-2 px-6 py-3 bg-[#8e2a4e] text-white text-xs font-extrabold rounded-full shadow hover:bg-[#721e3d] transition"
                >
                    Explore Catalog <i class="fa-solid fa-arrow-right"></i>
                </Link>
            </div>

        </div>
    </StoreLayout>
</template>
