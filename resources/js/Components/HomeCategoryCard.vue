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
        return 'https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=300&q=80';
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
    <Link
        :href="`/products?category_id=${category.id}`"
        class="category-card text-decoration-none"
    >
        <div class="cat-img-ring position-relative overflow-hidden">
            <!-- Skeleton Circular Shimmer Placeholder -->
            <div
                v-if="!imageLoaded"
                class="skeleton-shimmer position-absolute top-0 start-0 w-100 h-100 rounded-circle"
                style="z-index: 1;"
            ></div>

            <img
                :src="imageUrl"
                :alt="category.name"
                @load="imageLoaded = true"
                :class="{ 'opacity-0': !imageLoaded, 'opacity-100': imageLoaded }"
                style="width: 100%; height: 100%; object-fit: cover; transition: opacity 0.3s ease;"
                loading="lazy"
                onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=300&q=80';"
            />
        </div>
        <b class="text-truncate d-block">{{ category.name }}</b>
        <small>{{ category.products_count !== undefined ? `${category.products_count} items` : 'Explore' }}</small>
    </Link>
</template>
