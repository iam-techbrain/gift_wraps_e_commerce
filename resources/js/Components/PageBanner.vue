<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { pageBanners } from '@/config/banners';

const props = defineProps({
    name: {
        type: String,
        default: '',
    },
    badge: {
        type: String,
        default: null,
    },
    badgeIcon: {
        type: String,
        default: null,
    },
    title: {
        type: String,
        default: null,
    },
    subtitle: {
        type: String,
        default: null,
    },
    hasImage: {
        type: Boolean,
        default: null,
    },
    image: {
        type: String,
        default: null,
    },
    buttonText: {
        type: String,
        default: null,
    },
    buttonLink: {
        type: String,
        default: null,
    },
    buttonIcon: {
        type: String,
        default: null,
    },
});

const banner = computed(() => {
    const config = (props.name && pageBanners[props.name]) ? pageBanners[props.name] : {};
    return {
        badge: props.badge ?? config.badge ?? '',
        badgeIcon: props.badgeIcon ?? config.badgeIcon ?? '',
        title: props.title ?? config.title ?? '',
        subtitle: props.subtitle ?? config.subtitle ?? '',
        hasImage: props.hasImage ?? config.hasImage ?? false,
        image: props.image ?? config.image ?? '',
        buttonText: props.buttonText ?? config.buttonText ?? '',
        buttonLink: props.buttonLink ?? config.buttonLink ?? '',
        buttonIcon: props.buttonIcon ?? config.buttonIcon ?? '',
    };
});

const bannerStyle = computed(() => {
    if (banner.value.hasImage && banner.value.image) {
        return {
            background: `linear-gradient(135deg, rgba(92, 24, 48, 0.92) 0%, rgba(142, 42, 78, 0.92) 100%), url('${banner.value.image}')`,
            backgroundSize: 'cover',
            backgroundPosition: 'center',
        };
    }
    return {
        background: 'linear-gradient(135deg, #5c1830 0%, #8e2a4e 100%)',
    };
});
</script>

<template>
    <div class="hero-page-banner p-4 p-md-5 mb-5 text-white position-relative overflow-hidden" :style="bannerStyle">
        <div class="row align-items-center position-relative" style="z-index: 2;">
            <div :class="banner.buttonText || $slots.action ? 'col-lg-8' : 'col-12'">
                <span v-if="banner.badge" class="banner-badge-pill mb-3 d-inline-flex align-items-center gap-1.5 font-bold">
                    <i v-if="banner.badgeIcon" :class="[banner.badgeIcon, 'text-amber-300']"></i>
                    <span>{{ banner.badge }}</span>
                </span>
                
                <h1 v-if="banner.title" class="banner-title-text text-white mb-2 leading-tight">
                    {{ banner.title }}
                </h1>
                
                <p v-if="banner.subtitle" class="text-slate-200 text-sm sm:text-base mb-0 font-medium max-w-2xl leading-relaxed">
                    {{ banner.subtitle }}
                </p>
            </div>

            <div v-if="banner.buttonText || $slots.action" class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                <slot name="action">
                    <Link
                        v-if="banner.buttonLink"
                        :href="banner.buttonLink"
                        class="btn btn-light rounded-pill px-4 py-2.5 font-bold shadow-md d-inline-flex align-items-center gap-2 text-sm text-[#8e2a4e] hover:scale-105 transition"
                    >
                        <i v-if="banner.buttonIcon" :class="[banner.buttonIcon, 'text-[#8e2a4e]']"></i>
                        <span>{{ banner.buttonText }}</span>
                    </Link>
                </slot>
            </div>
        </div>
    </div>
</template>

<style scoped>
.hero-page-banner {
    border-radius: 28px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 15px 35px rgba(142, 42, 78, 0.22);
}

.banner-badge-pill {
    background: rgba(255, 255, 255, 0.2);
    border: 1px solid rgba(255, 255, 255, 0.3);
    padding: 6px 14px;
    border-radius: 9999px;
    font-size: 11px;
}

.banner-title-text {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 2.2rem;
    font-weight: 800;
}

@media (max-width: 768px) {
    .hero-page-banner {
        border-radius: 20px;
        padding: 24px 20px !important;
        margin-bottom: 24px !important;
    }

    .banner-title-text {
        font-size: 1.6rem;
    }
}
</style>

