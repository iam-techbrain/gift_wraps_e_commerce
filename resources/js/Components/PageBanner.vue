<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { pageBanners, defaultBannerConfig } from '@/config/banners';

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
    bgColor: {
        type: String,
        default: null,
    },
    overlayColor: {
        type: String,
        default: null,
    },
    overlayOpacity: {
        type: [Number, String],
        default: null,
    },
    minHeight: {
        type: String,
        default: null,
    },
    height: {
        type: String,
        default: null,
    },
    width: {
        type: String,
        default: null,
    },
    maxWidth: {
        type: String,
        default: null,
    },
    borderRadius: {
        type: String,
        default: null,
    },
    backgroundPosition: {
        type: String,
        default: null,
    },
    backgroundSize: {
        type: String,
        default: null,
    },
    padding: {
        type: String,
        default: null,
    },
    textMaxWidth: {
        type: String,
        default: null,
    },
    glassCard: {
        type: Boolean,
        default: null,
    },
    textBelowImage: {
        type: Boolean,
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
    const fallback = defaultBannerConfig || {};

    return {
        badge: props.badge ?? config.badge ?? '',
        badgeIcon: props.badgeIcon ?? config.badgeIcon ?? '',
        title: props.title ?? config.title ?? '',
        subtitle: props.subtitle ?? config.subtitle ?? '',
        hasImage: props.hasImage ?? config.hasImage ?? fallback.hasImage ?? false,
        image: props.image ?? config.image ?? fallback.image ?? '',
        bgColor: props.bgColor ?? config.bgColor ?? fallback.bgColor ?? 'linear-gradient(135deg, #5c1830 0%, #8e2a4e 100%)',
        overlayColor: props.overlayColor ?? config.overlayColor ?? fallback.overlayColor ?? 'linear-gradient(90deg, rgba(22, 4, 11, 0.88) 0%, rgba(22, 4, 11, 0.65) 45%, rgba(22, 4, 11, 0.1) 75%, transparent 100%)',
        overlayOpacity: props.overlayOpacity ?? config.overlayOpacity ?? fallback.overlayOpacity ?? 1,
        minHeight: props.minHeight ?? config.minHeight ?? fallback.minHeight ?? '280px',
        height: props.height ?? config.height ?? fallback.height ?? 'auto',
        width: props.width ?? config.width ?? fallback.width ?? '100%',
        maxWidth: props.maxWidth ?? config.maxWidth ?? fallback.maxWidth ?? '100%',
        borderRadius: props.borderRadius ?? config.borderRadius ?? fallback.borderRadius ?? '28px',
        backgroundPosition: props.backgroundPosition ?? config.backgroundPosition ?? fallback.backgroundPosition ?? 'center',
        backgroundSize: props.backgroundSize ?? config.backgroundSize ?? fallback.backgroundSize ?? 'cover',
        padding: props.padding ?? config.padding ?? fallback.padding ?? '40px 48px',
        textMaxWidth: props.textMaxWidth ?? config.textMaxWidth ?? fallback.textMaxWidth ?? '540px',
        glassCard: props.glassCard ?? config.glassCard ?? fallback.glassCard ?? false,
        textBelowImage: props.textBelowImage ?? config.textBelowImage ?? fallback.textBelowImage ?? false,
        buttonText: props.buttonText ?? config.buttonText ?? '',
        buttonLink: props.buttonLink ?? config.buttonLink ?? '',
        buttonIcon: props.buttonIcon ?? config.buttonIcon ?? '',
    };
});

// Outer Wrapper Styles
const wrapperStyle = computed(() => {
    return {
        width: banner.value.width,
        maxWidth: banner.value.maxWidth,
        minHeight: banner.value.textBelowImage ? 'auto' : banner.value.minHeight,
        height: banner.value.height,
        borderRadius: banner.value.borderRadius,
        background: banner.value.hasImage ? (banner.value.bgColor || '#5c1830') : banner.value.bgColor,
        flexDirection: banner.value.textBelowImage ? 'column' : 'row',
        alignItems: banner.value.textBelowImage ? 'stretch' : 'center',
    };
});

// Background Image Layer Styles
const bgImageStyle = computed(() => {
    return {
        backgroundImage: `url('${banner.value.image}')`,
        backgroundSize: banner.value.backgroundSize,
        backgroundPosition: banner.value.backgroundPosition,
        backgroundRepeat: 'no-repeat',
    };
});

// Color Overlay Layer Styles (Opacity & Color controlled from banners.js)
const overlayStyle = computed(() => {
    return {
        background: banner.value.overlayColor,
        opacity: Number(banner.value.overlayOpacity),
    };
});

// Content Container Padding Styles
const contentStyle = computed(() => {
    return {
        padding: banner.value.padding,
    };
});
</script>

<template>
    <div class="hero-page-banner mb-5 text-white position-relative overflow-hidden" :style="wrapperStyle">
        <!-- 🖼️ Top Image Layer (Jab textBelowImage: true ho - image 100% clear dikhegi) -->
        <div
            v-if="banner.textBelowImage && banner.hasImage && banner.image"
            class="banner-top-image-wrap"
        >
            <img
                :src="banner.image"
                :alt="banner.title || 'Banner'"
                class="banner-top-image"
            />
        </div>

        <!-- 🖼️ Background Image Layer (Jab hasImage: true aur textBelowImage: false ho) -->
        <div
            v-if="!banner.textBelowImage && banner.hasImage && banner.image"
            class="banner-bg-layer"
            :style="bgImageStyle"
            aria-hidden="true"
        ></div>

        <!-- 🎨 Directional Scrim / Overlay Layer (Smooth transition) -->
        <div
            v-if="!banner.textBelowImage && banner.hasImage && banner.image && Number(banner.overlayOpacity) > 0"
            class="banner-overlay-layer"
            :style="overlayStyle"
            aria-hidden="true"
        ></div>

        <!-- ✨ Ambient Gold Glass Rim Highlight -->
        <div v-if="!banner.textBelowImage" class="banner-glass-highlight" aria-hidden="true"></div>

        <!-- 📝 Banner Content (Text, Badge & Actions) -->
        <div
            v-if="banner.badge || banner.title || banner.subtitle || banner.buttonText || $slots.action"
            class="banner-content-container w-100 position-relative"
            :class="{ 'banner-content-below': banner.textBelowImage }"
            :style="contentStyle"
        >
            <div class="row align-items-center justify-content-between" :class="banner.textBelowImage ? 'g-0' : 'g-4'">
                <!-- Left Text Section (Cleanly constrained so it NEVER collides with graphics) -->
                <div :class="banner.textBelowImage ? (banner.buttonText || $slots.action ? 'col-lg-8 col-12' : 'col-12') : (banner.buttonText || $slots.action ? 'col-lg-7 col-xl-6' : 'col-lg-7 col-xl-6 col-md-8 col-12')">
                    <div
                        class="banner-text-block"
                        :class="{ 'banner-glass-card': banner.glassCard, 'banner-text-below': banner.textBelowImage }"
                        :style="{ maxWidth: banner.textBelowImage ? '100%' : banner.textMaxWidth }"
                    >
                        <span v-if="banner.badge" class="banner-badge-pill mb-3 d-inline-flex align-items-center gap-1.5 font-bold">
                            <i v-if="banner.badgeIcon" :class="[banner.badgeIcon, 'text-amber-300']"></i>
                            <span>{{ banner.badge }}</span>
                        </span>
                        
                        <h1 v-if="banner.title" class="banner-title-text text-white leading-tight" :class="banner.subtitle ? 'mb-2' : 'mb-0'">
                            {{ banner.title }}
                        </h1>
                        
                        <p v-if="banner.subtitle" class="banner-subtitle-text text-slate-100 mb-0 font-medium leading-relaxed">
                            {{ banner.subtitle }}
                        </p>
                    </div>
                </div>

                <!-- Right Action Button Section (Optional) -->
                <div v-if="banner.buttonText || $slots.action" class="col-lg-5 col-xl-4 text-lg-end">
                    <slot name="action">
                        <Link
                            v-if="banner.buttonLink"
                            :href="banner.buttonLink"
                            class="btn btn-luxury-banner rounded-pill px-4 py-3 font-bold shadow-lg d-inline-flex align-items-center gap-2 text-sm hover:scale-105 transition"
                        >
                            <i v-if="banner.buttonIcon" :class="[banner.buttonIcon, 'text-amber-400']"></i>
                            <span>{{ banner.buttonText }}</span>
                        </Link>
                    </slot>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.hero-page-banner {
    border: 1.5px solid rgba(214, 164, 72, 0.4);
    box-shadow: 0 24px 60px -15px rgba(88, 14, 38, 0.35), 
                0 10px 25px -5px rgba(0, 0, 0, 0.15),
                0 0 0 1px rgba(255, 255, 255, 0.25) inset;
    display: flex;
    align-items: center;
    margin-left: auto;
    margin-right: auto;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.hero-page-banner:hover {
    box-shadow: 0 28px 70px -15px rgba(88, 14, 38, 0.42), 
                0 14px 30px -5px rgba(214, 164, 72, 0.25),
                0 0 0 1px rgba(255, 255, 255, 0.4) inset;
}

.banner-top-image-wrap {
    width: 100%;
    overflow: hidden;
    line-height: 0;
}

.banner-top-image {
    width: 100%;
    height: auto;
    display: block;
    object-fit: cover;
}

.banner-bg-layer {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    z-index: 1;
}

.banner-overlay-layer {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    z-index: 2;
    pointer-events: none;
    transition: opacity 0.3s ease;
}

.banner-glass-highlight {
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.15) 0%, rgba(255, 255, 255, 0.02) 40%, transparent 70%);
    pointer-events: none;
    z-index: 3;
}

.banner-content-container {
    z-index: 4;
}

.banner-text-block {
    position: relative;
    z-index: 5;
}

/* Optional Glassmorphism Card (adds frosted glass frame behind text) */
.banner-glass-card {
    background: rgba(26, 6, 15, 0.65);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    border: 1px solid rgba(255, 255, 255, 0.22);
    border-radius: 22px;
    padding: 24px 28px;
    box-shadow: 0 14px 35px -8px rgba(0, 0, 0, 0.35), 0 0 0 1px rgba(214, 164, 72, 0.2) inset;
}

.banner-badge-pill {
    background: rgba(255, 255, 255, 0.18);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(214, 164, 72, 0.45);
    padding: 6px 16px;
    border-radius: 9999px;
    font-size: 11px;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.2);
}

.banner-title-text {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 2.25rem;
    font-weight: 800;
    text-shadow: 0 3px 14px rgba(0, 0, 0, 0.6), 0 1px 3px rgba(0, 0, 0, 0.4);
    letter-spacing: -0.3px;
}

.banner-subtitle-text {
    font-size: 0.95rem;
    text-shadow: 0 2px 8px rgba(0, 0, 0, 0.5);
    max-width: 500px;
}

.banner-content-below {
    border-top: 1px solid rgba(214, 164, 72, 0.4);
    background: linear-gradient(90deg, rgba(72, 16, 36, 0.96) 0%, rgba(118, 28, 60, 0.98) 50%, rgba(72, 16, 36, 0.96) 100%);
}

.banner-text-below .banner-title-text {
    font-size: 1.05rem;
    font-weight: 600;
    letter-spacing: 0.5px;
    text-align: center;
    color: #fffaf2 !important;
    text-shadow: 0 1px 6px rgba(0, 0, 0, 0.35);
}

.banner-text-below .banner-title-text {
    font-size: 1.05rem;
    font-weight: 600;
    letter-spacing: 0.5px;
    text-align: center;
    color: #fffaf2 !important;
    text-shadow: 0 1px 6px rgba(0, 0, 0, 0.35);
}

.banner-text-below .banner-subtitle-text {
    max-width: 720px;
}

.btn-luxury-banner {
    background: #ffffff;
    color: #68162f;
    border: 1.5px solid rgba(214, 164, 72, 0.45);
    letter-spacing: 0.3px;
}

.btn-luxury-banner:hover {
    background: linear-gradient(135deg, #68162f 0%, #8e2a4e 100%);
    color: #ffffff;
    border-color: rgba(255, 255, 255, 0.6);
}

@media (max-width: 992px) {
    .banner-title-text {
        font-size: 1.85rem;
    }
}

@media (max-width: 768px) {
    .hero-page-banner {
        border-radius: 20px !important;
        margin-bottom: 24px !important;
        min-height: auto !important;
    }

    .banner-content-container {
        padding: 26px 20px !important;
    }

    .banner-content-container.banner-content-below {
        padding: 10px 16px !important;
    }

    .banner-title-text {
        font-size: 1.5rem;
    }

    .banner-text-below .banner-title-text {
        font-size: 0.92rem;
    }

    .banner-subtitle-text {
        font-size: 0.88rem;
    }

    .banner-text-block {
        max-width: 100% !important;
    }

    .banner-glass-card {
        padding: 18px 20px;
        border-radius: 16px;
    }
}
</style>
