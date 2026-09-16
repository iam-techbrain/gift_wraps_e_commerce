<script setup>
import { ref, watch } from 'vue';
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
</script>

<template>
    <StoreLayout>
        <Head title="Browse Luxury Gifts & Hampers | Gifts and Wraps" />

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            
            <!-- Page Header -->
            <div class="bg-gradient-to-r from-[#5c1830] to-[#8e2a4e] rounded-3xl p-6 sm:p-10 text-white shadow-xl mb-8">
                <span class="text-xs font-bold uppercase tracking-widest text-pink-200">Catalog</span>
                <h1 class="text-2xl sm:text-4xl font-serif font-extrabold mt-1">Discover Luxury Gifts & Hampers</h1>
                <p class="text-xs sm:text-sm text-pink-100 max-w-2xl mt-1">
                    Carefully curated with artisanal chocolates, gourmet goodies, scented candles, and signature gift wrapping.
                </p>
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

                <!-- Category Quick Pills -->
                <div v-if="categories.length > 0" class="flex items-center gap-2 overflow-x-auto no-scrollbar pt-2 border-t border-slate-100">
                    <button
                        @click="categoryId = ''; applyFilters();"
                        class="px-3 py-1 text-xs font-bold rounded-full transition shrink-0"
                        :class="!categoryId ? 'bg-[#8e2a4e] text-white' : 'bg-slate-100 text-slate-600 hover:bg-pink-50'"
                    >
                        All
                    </button>
                    <button
                        v-for="cat in categories"
                        :key="cat.id"
                        @click="categoryId = cat.id; applyFilters();"
                        class="px-3 py-1 text-xs font-bold rounded-full transition shrink-0"
                        :class="categoryId == cat.id ? 'bg-[#8e2a4e] text-white' : 'bg-slate-100 text-slate-600 hover:bg-pink-50'"
                    >
                        {{ cat.name }}
                    </button>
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
