<script setup>
import { ref, computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    category: {
        type: Object,
        required: true,
    },
});

const imageLoaded = ref(false);

const imageUrl = computed(() => {
    if (!props.category.image) {
        return 'https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=600&q=80';
    }
    if (props.category.image.startsWith('http://') || props.category.image.startsWith('https://')) {
        return props.category.image;
    }
    if (props.category.image.startsWith('uploads/') || props.category.image.startsWith('storage/')) {
        return `/${props.category.image}`;
    }
    return `/storage/${props.category.image}`;
});
</script>

<template>
    <div class="category-card-premium d-flex flex-column h-100">
        <div class="img-wrapper position-relative" style="height: 220px; overflow: hidden; background: #f8fafc;">
            <!-- Skeleton Shimmer Placeholder -->
            <div
                v-if="!imageLoaded"
                class="skeleton-shimmer position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center"
                style="z-index: 1;"
            >
                <i class="fa-regular fa-image text-slate-300 fs-2"></i>
            </div>

            <Link :href="`/products?category_id=${category.id}`">
                <img
                    :src="imageUrl"
                    :alt="category.name"
                    @load="imageLoaded = true"
                    :class="{ 'opacity-0': !imageLoaded, 'opacity-100': imageLoaded }"
                    style="width: 100%; height: 100%; object-fit: cover; transition: opacity 0.4s ease, transform 0.6s ease;"
                    loading="lazy"
                    onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=600&q=80';"
                />
            </Link>

            <span class="item-badge position-absolute top-3 end-3 badge bg-dark/80 backdrop-blur-md text-white px-3 py-1.5 rounded-full font-bold shadow-sm" style="font-size: 11px;">
                {{ category.products_count !== undefined ? `${category.products_count} gifts` : 'Explore' }}
            </span>
        </div>

        <div class="p-4 d-flex flex-column flex-grow-1 justify-content-between" style="background: #ffffff;">
            <div>
                <h3 class="font-bold text-slate-900 mb-1" style="font-size: 18px;">
                    <Link :href="`/products?category_id=${category.id}`" class="text-slate-900 text-decoration-none hover:text-[#8e2a4e]">
                        {{ category.name }}
                    </Link>
                </h3>
                <p class="text-slate-500 text-xs line-clamp-2 mb-3">
                    {{ category.description || 'Explore curated gift hampers, bespoke floral boxes, and personalized gifts.' }}
                </p>
            </div>

            <div class="pt-2 border-top border-slate-100">
                <Link
                    :href="`/products?category_id=${category.id}`"
                    class="btn btn-outline-custom btn-sm w-100 rounded-pill py-2 font-bold d-flex align-items-center justify-content-center gap-1.5"
                    style="font-size: 12px;"
                >
                    <span>Explore Collection</span>
                    <i class="fa-solid fa-arrow-right fs-xs"></i>
                </Link>
            </div>
        </div>
    </div>
</template>

<style scoped>
.category-card-premium {
    background: #ffffff !important;
    border: 1px solid #e2e8f0 !important;
    border-radius: 20px !important;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
    transition: all 0.35s ease;
}

.category-card-premium:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(142, 42, 78, 0.12);
    border-color: #cbd5e1;
}

.category-card-premium:hover img {
    transform: scale(1.06);
}
</style>
