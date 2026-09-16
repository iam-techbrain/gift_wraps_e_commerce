<script setup>
import { Head, Link } from '@inertiajs/vue3';
import StoreLayout from '@/Layouts/StoreLayout.vue';
import CategoryCard from '@/Components/CategoryCard.vue';

defineProps({
    categories: {
        type: [Array, Object],
        required: true,
    },
});
</script>

<template>
    <StoreLayout>
        <Head title="Curated Gift Categories | Gifts and Wraps" />

        <div class="container-max py-5">
            <!-- Header Banner -->
            <div class="bg-gradient-to-r from-[#5c1830] to-[#8e2a4e] rounded-3xl p-6 sm:p-10 text-white shadow-xl mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-pink-200">Catalog Collections</span>
                    <h1 class="text-2xl sm:text-4xl font-serif font-extrabold mt-1">Shop by Category</h1>
                    <p class="text-xs sm:text-sm text-pink-100 max-w-xl mt-1">
                        Find the perfect present for birthdays, anniversaries, corporate celebrations, and festive moments.
                    </p>
                </div>
                <Link
                    href="/products"
                    class="btn btn-light rounded-pill px-4 py-2.5 font-bold shadow-sm text-xs shrink-0 self-start md:self-auto"
                >
                    <i class="fa-solid fa-gift text-pink-700 me-1"></i> Browse All Gifts
                </Link>
            </div>

            <!-- Category Cards Grid -->
            <div class="row g-4">
                <div
                    v-for="cat in (Array.isArray(categories) ? categories : categories.data)"
                    :key="cat.id"
                    class="col-12 col-sm-6 col-lg-4 col-xl-3"
                >
                    <CategoryCard :category="cat" />
                </div>
            </div>

            <!-- Empty State -->
            <div v-if="(Array.isArray(categories) ? categories.length : categories.data?.length) === 0" class="text-center py-16 bg-white rounded-3xl border border-slate-100">
                <i class="fa-solid fa-boxes-stacked text-4xl text-slate-300 mb-3"></i>
                <h3 class="text-base font-bold text-slate-800">No categories found</h3>
                <p class="text-xs text-slate-500 mt-1">Please check back soon.</p>
            </div>
        </div>
    </StoreLayout>
</template>
