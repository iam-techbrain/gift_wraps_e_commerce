<script setup>
import { ref, watch, onMounted, onUnmounted, nextTick } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import StoreLayout from '@/Layouts/StoreLayout.vue';
import ProductCard from '@/Components/ProductCard.vue';
import ProductSkeletonCard from '@/Components/ProductSkeletonCard.vue';
import Pagination from '@/Components/Pagination.vue';

const props = defineProps({
    products: {
        type: Object,
        required: true,
    },
    categories: {
        type: Array,
        default: () => [],
    },
    filters: {
        type: Object,
        default: () => ({}),
    },
});

const isFiltering = ref(false);
const search = ref(props.filters?.search || '');
const categoryId = ref(props.filters?.category_id || '');
const sortBy = ref(props.filters?.sort_by || 'created_at');
const sortOrder = ref(props.filters?.sort_order || 'desc');
const featuredOnly = ref(props.filters?.featured ? true : false);

const applyFilters = () => {
    isFiltering.value = true;
    router.get('/products', {
        search: search.value || undefined,
        category_id: categoryId.value || undefined,
        sort_by: sortBy.value || undefined,
        sort_order: sortOrder.value || undefined,
        featured: featuredOnly.value ? 1 : undefined,
    }, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
        onFinish: () => {
            isFiltering.value = false;
        },
    });
};

const handleSortChange = (e) => {
    const val = e.target.value;
    if (val === 'price_asc') {
        sortBy.value = 'price';
        sortOrder.value = 'asc';
    } else if (val === 'price_desc') {
        sortBy.value = 'price';
        sortOrder.value = 'desc';
    } else if (val === 'featured') {
        sortBy.value = 'is_featured';
        sortOrder.value = 'desc';
    } else {
        sortBy.value = 'created_at';
        sortOrder.value = 'desc';
    }
    applyFilters();
};

const resetFilters = () => {
    search.value = '';
    categoryId.value = '';
    sortBy.value = 'created_at';
    sortOrder.value = 'desc';
    featuredOnly.value = false;
    isFiltering.value = true;
    router.get('/products', {}, {
        preserveState: false,
        onFinish: () => {
            isFiltering.value = false;
        },
    });
};

// Category Horizontal Scroll State & Logic
const categoryScrollRef = ref(null);
const canScrollLeft = ref(false);
const canScrollRight = ref(false);

const updateScrollButtons = () => {
    if (!categoryScrollRef.value) return;
    const el = categoryScrollRef.value;
    canScrollLeft.value = el.scrollLeft > 6;
    canScrollRight.value = el.scrollLeft + el.clientWidth < el.scrollWidth - 6;
};

const scrollCategories = (direction) => {
    if (!categoryScrollRef.value) return;
    const scrollDistance = Math.max(200, Math.round(categoryScrollRef.value.clientWidth * 0.6));
    categoryScrollRef.value.scrollBy({
        left: direction === 'left' ? -scrollDistance : scrollDistance,
        behavior: 'smooth',
    });
    setTimeout(updateScrollButtons, 350);
};

onMounted(() => {
    nextTick(() => {
        updateScrollButtons();
    });
    window.addEventListener('resize', updateScrollButtons);
});

onUnmounted(() => {
    window.removeEventListener('resize', updateScrollButtons);
});

watch(() => props.categories, () => {
    nextTick(() => {
        updateScrollButtons();
    });
}, { deep: true });
</script>

<template>
    <StoreLayout>
        <Head title="Browse Luxury Gifts & Hampers | Gifts and Wraps" />

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            
            <!-- Page Header -->
            <div class="catalog-hero-banner rounded-3xl p-6 sm:p-10 text-white shadow-xl mb-8 relative overflow-hidden">
                <div class="relative z-10">
                    <span class="text-xs font-bold uppercase tracking-widest text-pink-200">Catalog</span>
                    <h1 class="text-2xl sm:text-4xl font-serif font-extrabold mt-1">Discover Luxury Gifts & Hampers</h1>
                    <p class="text-xs sm:text-sm text-pink-100 max-w-2xl mt-1">
                        Carefully curated with artisanal chocolates, gourmet goodies, scented candles, and signature gift wrapping.
                    </p>
                </div>
            </div>

            <!-- Filter Controls Bar -->
            <div class="bg-white rounded-2xl border border-slate-100 p-4 shadow-sm mb-8 space-y-4">
                <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                    
                    <!-- Search Input -->
                    <div class="relative w-full md:w-80">
                        <input
                            v-model="search"
                            @keyup.enter="applyFilters"
                            type="text"
                            placeholder="Search in catalog..."
                            class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm focus:outline-none focus:border-[#8e2a4e]"
                        />
                        <div class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </div>
                    </div>

                    <!-- Filter Options -->
                    <div class="flex flex-wrap items-center gap-3 w-full md:w-auto justify-end">
                        
                        <!-- Category Dropdown -->
                        <select
                            v-model="categoryId"
                            @change="applyFilters"
                            class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:outline-none focus:border-[#8e2a4e]"
                        >
                            <option value="">All Categories</option>
                            <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                                {{ cat.name }}
                            </option>
                        </select>

                        <!-- Sort Dropdown -->
                        <select
                            @change="handleSortChange"
                            class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:outline-none focus:border-[#8e2a4e]"
                        >
                            <option value="newest">Sort: Newest First</option>
                            <option value="price_asc">Price: Low to High</option>
                            <option value="price_desc">Price: High to Low</option>
                            <option value="featured">Featured First</option>
                        </select>

                        <!-- Reset Button -->
                        <button
                            v-if="search || categoryId || featuredOnly"
                            @click="resetFilters"
                            class="px-3 py-2 text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 rounded-xl transition flex items-center gap-1"
                        >
                            <i class="fa-solid fa-rotate-left"></i> Reset
                        </button>
                    </div>

                </div>

                <!-- Category Quick Pills Slider with Nav Arrows & Sleek Scrollbar -->
                <div v-if="categories.length > 0" class="relative pt-2.5 border-t border-slate-100 group">
                    
                    <!-- Left Arrow Button with soft gradient fade -->
                    <div
                        v-show="canScrollLeft"
                        class="absolute left-0 top-2.5 bottom-0 z-10 flex items-center pr-3 bg-gradient-to-r from-white via-white/95 to-transparent transition-opacity duration-200"
                    >
                        <button
                            type="button"
                            @click="scrollCategories('left')"
                            class="w-7 h-7 flex items-center justify-center rounded-full bg-white shadow-md border border-slate-200 text-slate-700 hover:text-white hover:bg-[#8e2a4e] hover:border-[#8e2a4e] transition-all duration-200 focus:outline-none active:scale-90 cursor-pointer"
                            title="Previous categories"
                            aria-label="Previous categories"
                        >
                            <i class="fa-solid fa-chevron-left text-[10px]"></i>
                        </button>
                    </div>

                    <!-- Category Pills List (Smooth + Thin Scrollbar) -->
                    <div
                        ref="categoryScrollRef"
                        @scroll.passive="updateScrollButtons"
                        class="flex items-center gap-2 overflow-x-auto custom-slim-scrollbar pb-2 pt-0.5 px-0.5 scroll-smooth"
                    >
                        <button
                            @click="categoryId = ''; applyFilters();"
                            class="px-3.5 py-1 text-xs font-bold rounded-full transition-all shrink-0 whitespace-nowrap"
                            :class="!categoryId ? 'bg-[#8e2a4e] text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-pink-50 hover:text-[#8e2a4e]'"
                        >
                            All
                        </button>
                        <button
                            v-for="cat in categories"
                            :key="cat.id"
                            @click="categoryId = cat.id; applyFilters();"
                            class="px-3.5 py-1 text-xs font-bold rounded-full transition-all shrink-0 whitespace-nowrap"
                            :class="categoryId == cat.id ? 'bg-[#8e2a4e] text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-pink-50 hover:text-[#8e2a4e]'"
                        >
                            {{ cat.name }}
                        </button>
                    </div>

                    <!-- Right Arrow Button with soft gradient fade -->
                    <div
                        v-show="canScrollRight"
                        class="absolute right-0 top-2.5 bottom-0 z-10 flex items-center pl-3 bg-gradient-to-l from-white via-white/95 to-transparent transition-opacity duration-200"
                    >
                        <button
                            type="button"
                            @click="scrollCategories('right')"
                            class="w-7 h-7 flex items-center justify-center rounded-full bg-white shadow-md border border-slate-200 text-slate-700 hover:text-white hover:bg-[#8e2a4e] hover:border-[#8e2a4e] transition-all duration-200 focus:outline-none active:scale-90 cursor-pointer"
                            title="Next categories"
                            aria-label="Next categories"
                        >
                            <i class="fa-solid fa-chevron-right text-[10px]"></i>
                        </button>
                    </div>

                </div>
            </div>

            <!-- Skeleton Grid while filtering -->
            <div v-if="isFiltering" class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
                <ProductSkeletonCard v-for="n in 8" :key="n" />
            </div>

            <!-- Product Grid -->
            <div v-else-if="products.data && products.data.length > 0">
                <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
                    <ProductCard
                        v-for="product in products.data"
                        :key="product.id"
                        :product="product"
                    />
                </div>

                <!-- Pagination -->
                <Pagination :links="products.links" />
            </div>

            <!-- Empty State -->
            <div v-else class="text-center py-16 bg-white rounded-3xl border border-slate-100 shadow-sm">
                <div class="w-16 h-16 rounded-full bg-pink-50 text-[#8e2a4e] flex items-center justify-center mx-auto text-2xl mb-4">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-800">No gifts found</h3>
                <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto">
                    We couldn't find any products matching your search or filters. Try adjusting your filters or search keywords.
                </p>
                <button
                    @click="resetFilters"
                    class="mt-4 px-5 py-2 bg-[#8e2a4e] text-white text-xs font-bold rounded-full shadow hover:bg-[#721e3d] transition"
                >
                    Clear All Filters
                </button>
            </div>

        </div>
    </StoreLayout>
</template>

<style scoped>
.catalog-hero-banner {
    position: relative;
    background: linear-gradient(to right, rgba(24, 6, 13, 0.88) 0%, rgba(45, 11, 25, 0.70) 55%, rgba(0, 0, 0, 0.30) 100%),
        url('/assets/images/catalog_banner.jpg');
    background-size: cover;
    background-position: center;
    border: 1px solid rgba(255, 255, 255, 0.18);
    box-shadow: 0 16px 36px -10px rgba(88, 14, 38, 0.28), 0 8px 16px -6px rgba(0, 0, 0, 0.12);
}

.custom-slim-scrollbar {
    scrollbar-width: thin;
    scrollbar-color: #cbd5e1 transparent;
}
.custom-slim-scrollbar::-webkit-scrollbar {
    height: 4px;
}
.custom-slim-scrollbar::-webkit-scrollbar-track {
    background: #f8fafc;
    border-radius: 9999px;
}
.custom-slim-scrollbar::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 9999px;
    transition: background-color 0.2s ease;
}
.custom-slim-scrollbar::-webkit-scrollbar-thumb:hover {
    background: #8e2a4e;
}
</style>
