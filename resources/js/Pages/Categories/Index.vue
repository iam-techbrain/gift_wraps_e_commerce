<script setup>
import { Head, Link } from '@inertiajs/vue3';
import StoreLayout from '@/Layouts/StoreLayout.vue';
import CategoryCard from '@/Components/CategoryCard.vue';
import PageBanner from '@/Components/PageBanner.vue';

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
            <!-- Header Banner (Centralized Managed Banner) -->
            <PageBanner name="categories" />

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
