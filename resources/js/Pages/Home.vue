<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import StoreLayout from '@/Layouts/StoreLayout.vue';
import HomeCategoryCard from '@/Components/HomeCategoryCard.vue';
import ProductCard from '@/Components/ProductCard.vue';
import Pagination from '@/Components/Pagination.vue';

const props = defineProps({
    featuredProducts: {
        type: [Object, Array],
        default: () => ({ data: [], links: [] }),
    },
    categories: {
        type: Array,
        default: () => [],
    },
    banners: {
        type: Array,
        default: () => [],
    },
});

// =========================================================================
// 🎁 HERO 3D CAROUSEL SLIDES (header_image_1.png & header_image_2.png)
// =========================================================================
const heroSlides = ref([
    {
        id: 1,
        image: '/assets/images/header_image_1.png',
        tag: 'NEW COLLECTION',
        title: 'Gifts that move hearts',
        badge: '🎀 Free premium wrap',
    },
    {
        id: 2,
        image: '/assets/images/header_image_2.png',
        tag: 'EXCLUSIVE HAMPERS',
        title: 'Curated with pure love',
        badge: '✨ Personalize in minutes',
    },
]);

const activeHeroIndex = ref(0);
let heroAutoPlayTimer = null;

const nextHeroSlide = () => {
    if (heroSlides.value.length > 0) {
        activeHeroIndex.value = (activeHeroIndex.value + 1) % heroSlides.value.length;
    }
};

const prevHeroSlide = () => {
    if (heroSlides.value.length > 0) {
        activeHeroIndex.value = (activeHeroIndex.value - 1 + heroSlides.value.length) % heroSlides.value.length;
    }
};

const goToHeroSlide = (index) => {
    activeHeroIndex.value = index;
};

const startHeroAutoPlay = () => {
    stopHeroAutoPlay();
    heroAutoPlayTimer = setInterval(() => {
        nextHeroSlide();
    }, 4500);
};

const stopHeroAutoPlay = () => {
    if (heroAutoPlayTimer) {
        clearInterval(heroAutoPlayTimer);
        heroAutoPlayTimer = null;
    }
};

// Touch swipe gestures for mobile
let touchStartX = 0;
let touchEndX = 0;

const onHeroTouchStart = (e) => {
    touchStartX = e.changedTouches[0].screenX;
};

const onHeroTouchEnd = (e) => {
    touchEndX = e.changedTouches[0].screenX;
    const diff = touchEndX - touchStartX;
    if (Math.abs(diff) > 40) {
        if (diff < 0) {
            nextHeroSlide();
        } else {
            prevHeroSlide();
        }
    }
};

onMounted(() => {
    startHeroAutoPlay();
});

onUnmounted(() => {
    stopHeroAutoPlay();
});

const activeBannerIndex = ref(0);

const nextBanner = () => {
    if (props.banners.length > 0) {
        activeBannerIndex.value = (activeBannerIndex.value + 1) % props.banners.length;
    }
};

const prevBanner = () => {
    if (props.banners.length > 0) {
        activeBannerIndex.value = (activeBannerIndex.value - 1 + props.banners.length) % props.banners.length;
    }
};

const getBannerImg = (banner) => {
    if (!banner.image) return 'https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=1400&q=80';
    if (banner.image.startsWith('http://') || banner.image.startsWith('https://')) return banner.image;
    if (banner.image.startsWith('uploads/') || banner.image.startsWith('storage/')) return `/${banner.image}`;
    return `/storage/${banner.image}`;
};

// Filter condition: ONLY products where is_featured is 1 / true
const displayedProducts = computed(() => {
    const list = Array.isArray(props.featuredProducts)
        ? props.featuredProducts
        : (props.featuredProducts?.data || []);
    
    // Condition: jisme future (featured) likha hoga woh hi rahega
    const featured = list.filter(p => p.is_featured == 1 || p.is_featured === true);
    return featured.length > 0 ? featured : list;
});

const paginationLinks = computed(() => {
    return Array.isArray(props.featuredProducts) ? [] : (props.featuredProducts?.links || []);
});
</script>

<template>
    <StoreLayout>
        <Head title="Gifts and Wraps | Luxury Gifts & Hampers" />

        <!-- 1. Hero 3D Section -->
        <section class="hero3d">
            <div class="container-max hero-grid">
                <!-- Left Hero Copy -->
                <div class="hero-copy">
                    <div class="hero-curated-badge">
                        <i class="fa-solid fa-sparkles text-amber-500"></i>
                        <span>A CINEMATIC GIFTING EXPERIENCE</span>
                    </div>
                    <h1 class="hero-heading">
                        Turn every feeling into a <span class="hero-gradient-text">beautiful gift.</span>
                    </h1>
                    <p class="hero-desc">
                        Explore personalized keepsakes, luxury hampers, flowers and
                        celebration-ready surprises through a smooth, immersive shopping
                        experience.
                    </p>
                    <div class="hero-actions">
                        <Link class="btn btn-luxury-primary" href="/products">
                            <span>Shop all gifts</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </Link>
                        <a class="btn btn-luxury-light" href="#occasions">
                            <span>Explore occasions</span>
                        </a>
                    </div>
                    <div class="trust-row">
                        <span class="trust-chip"><i class="fa-solid fa-shield-halved text-emerald-600"></i> Secure checkout</span>
                        <span class="trust-chip"><i class="fa-solid fa-gift text-rose-600"></i> Premium packaging</span>
                        <span class="trust-chip"><i class="fa-solid fa-truck-fast text-amber-600"></i> Live order tracking</span>
                    </div>
                </div>

                <!-- Right Hero Showcase Stage -->
                <div class="hero-stage hero-showcase-stage">
                    <!-- Ambient Glow Aura behind the frame -->
                    <div class="hero-ambient-glow" aria-hidden="true"></div>

                    <!-- Ambient Floating Luxury Sparkles -->
                    <span class="hero-spark hs1" aria-hidden="true">✦</span>
                    <span class="hero-spark hs2" aria-hidden="true">✧</span>
                    <span class="hero-spark hs3" aria-hidden="true">✦</span>

                    <!-- Floating Luxury Badges (Carefully positioned outside poster bounds) -->
                    <div class="hero-floating-pill pill-top-right">
                        <i class="fa-solid fa-crown text-amber-500"></i>
                        <span>Handcrafted Hampers</span>
                    </div>

                    <div class="hero-floating-pill pill-bottom-left">
                        <i class="fa-solid fa-gift text-rose-500"></i>
                        <span>Free Luxury Gift Wrap</span>
                    </div>

                    <div
                        class="hero-poster-showcase"
                        @mouseenter="stopHeroAutoPlay"
                        @mouseleave="startHeroAutoPlay"
                        @touchstart="onHeroTouchStart"
                        @touchend="onHeroTouchEnd"
                    >
                        <!-- Poster Frame (Clean, Uncut 1:1 Aspect Ratio with Gold Glass Trim) -->
                        <div class="hero-poster-frame">
                            <div class="hero-carousel-track">
                                <div
                                    v-for="(slide, index) in heroSlides"
                                    :key="slide.id || index"
                                    class="hero-slide-item"
                                    :class="{ 'active': activeHeroIndex === index }"
                                >
                                    <img :src="slide.image" :alt="slide.title || 'Gift Promo'" class="hero-slide-img" />
                                </div>
                            </div>

                            <!-- Glass Sheen Overlay for 3D depth -->
                            <div class="hero-glass-sheen" aria-hidden="true"></div>

                            <!-- Previous & Next Controls (Refined luxury glassmorphism) -->
                            <button
                                type="button"
                                class="hero-arrow-btn hero-arrow-prev"
                                @click.stop="prevHeroSlide"
                                aria-label="Previous Slide"
                            >
                                <i class="fa-solid fa-chevron-left"></i>
                            </button>
                            <button
                                type="button"
                                class="hero-arrow-btn hero-arrow-next"
                                @click.stop="nextHeroSlide"
                                aria-label="Next Slide"
                            >
                                <i class="fa-solid fa-chevron-right"></i>
                            </button>
                        </div>

                        <!-- Slide Indicators (Luxury capsule beneath the frame) -->
                        <div class="hero-dots-indicator">
                            <button
                                v-for="(_, index) in heroSlides"
                                :key="index"
                                type="button"
                                class="hero-dot"
                                :class="{ 'active': activeHeroIndex === index }"
                                @click.stop="goToHeroSlide(index)"
                                :aria-label="`Slide ${index + 1}`"
                            ></button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. Motion Strip Ribbon Marquee -->
        <div class="motion-strip">
            <div class="motion-track">
                <span>PERSONALIZED GIFTS ✦</span><span>LUXURY HAMPERS ✦</span><span>FLOWERS & CHOCOLATES ✦</span><span>SAME-DAY SURPRISES ✦</span><span>PERSONALIZED GIFTS ✦</span><span>LUXURY HAMPERS ✦</span><span>FLOWERS & CHOCOLATES ✦</span><span>SAME-DAY SURPRISES ✦</span>
            </div>
        </div>

        <!-- 3. Shop by Category (Dedicated Home Category Component) -->
        <section class="section py-4">
            <div class="container-max">
                <div class="section-head mb-3">
                    <div>
                        <div class="eyebrow">Find the perfect surprise</div>
                        <h2 class="section-title fs-3">Shop by Category</h2>
                    </div>
                    <Link class="view-link text-sm" href="/categories">View all →</Link>
                </div>
                <div class="category-grid">
                    <HomeCategoryCard
                        v-for="category in categories"
                        :key="category.id"
                        :category="category"
                    />
                </div>
            </div>
        </section>

        <!-- 4. Dynamic Storefront Banner Showcase -->
        <section v-if="banners && banners.length > 0" class="banner-showcase-section">
            <div class="container-max">
                <div id="homeHeroCarousel" class="carousel slide carousel-fade banner-showcase-card position-relative overflow-hidden">
                    <div class="carousel-indicators">
                        <button
                            v-for="(_, index) in banners"
                            :key="index"
                            type="button"
                            @click="activeBannerIndex = index"
                            :class="{ 'active': activeBannerIndex === index }"
                            :aria-label="`Slide ${index + 1}`"
                        ></button>
                    </div>

                    <div class="carousel-inner">
                        <div
                            v-for="(b, index) in banners"
                            :key="b.id"
                            class="carousel-item"
                            :class="{ 'active': activeBannerIndex === index }"
                        >
                            <img :src="getBannerImg(b)" class="banner-img" :alt="b.title || 'Banner'">
                            <div class="carousel-caption">
                                <div v-if="b.title" class="banner-tag-badge">
                                    <i class="fa-solid fa-sparkles text-amber-300"></i> SPECIAL PROMOTION
                                </div>
                                <h2 v-if="b.title" class="banner-title">
                                    {{ b.title }}
                                </h2>
                                <p v-if="b.subtitle" class="banner-subtitle d-none d-md-block">
                                    {{ b.subtitle }}
                                </p>
                                <div v-if="b.button_text || b.button_link" class="mt-2">
                                    <Link :href="b.button_link || '/products'" class="banner-btn">
                                        <span>{{ b.button_text || 'Explore Now' }}</span>
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div v-if="banners.length > 1" class="banner-controls-widget">
                        <button class="banner-nav-btn" type="button" @click="prevBanner" aria-label="Previous Slide">
                            <i class="fa-solid fa-chevron-left"></i>
                        </button>
                        <button class="banner-nav-btn" type="button" @click="nextBanner" aria-label="Next Slide">
                            <i class="fa-solid fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- 5. Trending Gifts & Hampers (Featured Products Component Grid & Pagination) -->
        <section class="section section-soft">
            <div class="container-max">
                <div class="section-head align-items-end mb-4">
                    <div>
                        <div class="eyebrow"><i class="fa-solid fa-fire text-rose-500 me-1"></i> Loved right now</div>
                        <h2 class="section-title fw-bold">Trending Gifts & Hampers</h2>
                    </div>
                    <Link class="view-link fw-bold" href="/products">See all collections →</Link>
                </div>

                <div v-if="displayedProducts.length > 0" class="product-grid">
                    <ProductCard
                        v-for="product in displayedProducts"
                        :key="product.id"
                        :product="product"
                    />
                </div>

                <div v-else class="text-center py-12 bg-white rounded-2xl border border-slate-100 shadow-sm">
                    <i class="fa-solid fa-gift text-3xl text-slate-300 mb-2"></i>
                    <p class="text-slate-500 text-sm font-semibold">No featured gifts available at the moment.</p>
                </div>

                <!-- Pagination for Featured Products on Home Page -->
                <Pagination
                    v-if="paginationLinks && paginationLinks.length > 3"
                    :links="paginationLinks"
                />
            </div>
        </section>

        <!-- 6. Occasion Banner Section -->
        <section id="occasions" class="section">
            <div class="container-max">
                <div class="occasion-banner">
                    <div>
                        <div class="eyebrow" style="color: #f3cbd8">
                            Celebrate every chapter
                        </div>
                        <h2>There is always a reason to gift.</h2>
                        <p style="color: #eadde1">
                            Choose an occasion and make someone’s day brighter.
                        </p>
                    </div>
                    <div class="occasion-chips">
                        <Link href="/products?search=Birthday">Birthday</Link>
                        <Link href="/products?search=Anniversary">Anniversary</Link>
                        <Link href="/products?search=Wedding">Wedding</Link>
                        <Link href="/products?search=Romantic">Romantic</Link>
                        <Link href="/products?search=Housewarming">Housewarming</Link>
                        <Link href="/products?search=Festival">Festival</Link>
                    </div>
                </div>
            </div>
        </section>

        <!-- 7. Features: Gifting Made Effortless -->
        <section class="section section-soft">
            <div class="container-max">
                <div class="section-head">
                    <div>
                        <div class="eyebrow">The Gifts and Wraps promise</div>
                        <h2 class="section-title">Gifting made effortless</h2>
                    </div>
                </div>
                <div class="features">
                    <div class="feature">
                        <span>✨</span>
                        <h3>Personalized beautifully</h3>
                        <p>
                            Add names, photos and messages to create a one-of-a-kind gift.
                        </p>
                    </div>
                    <div class="feature">
                        <span>🎀</span>
                        <h3>Premium presentation</h3>
                        <p>
                            Every order arrives celebration-ready with elegant packaging.
                        </p>
                    </div>
                    <div class="feature">
                        <span>🚚</span>
                        <h3>Reliable delivery</h3>
                        <p>Check delivery and follow every shipping stage clearly.</p>
                    </div>
                    <div class="feature">
                        <span>🔒</span>
                        <h3>Safe checkout</h3>
                        <p>Simple checkout with COD, UPI, card and net banking UI.</p>
                    </div>
                </div>
            </div>
        </section>

    </StoreLayout>
</template>

<style scoped>
/* Ultra-Luxury Hero Banner Slider */
.banner-showcase-section {
    position: relative;
    padding: 10px 0 25px;
}

.banner-showcase-card {
    border-radius: 20px !important;
    border: 1px solid rgba(255, 255, 255, 0.25);
    box-shadow: 0 16px 36px -10px rgba(88, 14, 38, 0.22), 0 8px 16px -6px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    position: relative;
    background: #1a080e;
}

.banner-showcase-card .carousel-inner {
    border-radius: 20px;
}

.banner-showcase-card .carousel-item {
    min-height: 250px;
    max-height: 300px;
    overflow: hidden;
}

.banner-showcase-card .banner-img {
    height: 300px;
    object-fit: cover;
    width: 100%;
}

.banner-showcase-card .carousel-caption {
    background: linear-gradient(105deg, rgba(22, 6, 12, 0.88) 0%, rgba(22, 6, 12, 0.55) 50%, rgba(10, 3, 6, 0.1) 100%) !important;
    top: 0;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 30px 40px !important;
    display: flex !important;
    flex-direction: column !important;
    justify-content: center !important;
    align-items: flex-start !important;
}

.banner-tag-badge {
    background: rgba(255, 255, 255, 0.15) !important;
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border: 1px solid rgba(255, 255, 255, 0.3) !important;
    color: #ffffff !important;
    letter-spacing: 1.5px;
    font-size: 10px;
    font-weight: 800;
    padding: 5px 14px;
    border-radius: 30px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    text-transform: uppercase;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 10px;
}

.banner-title {
    font-family: 'Playfair Display', Georgia, serif !important;
    font-size: 2.1rem !important;
    font-weight: 800 !important;
    line-height: 1.2 !important;
    color: #ffffff !important;
    text-shadow: 0 3px 15px rgba(0, 0, 0, 0.4);
    letter-spacing: -0.5px;
    max-width: 580px;
    margin-bottom: 8px !important;
}

.banner-subtitle {
    font-size: 0.95rem !important;
    color: rgba(255, 255, 255, 0.9) !important;
    font-weight: 400 !important;
    line-height: 1.5 !important;
    margin-bottom: 18px !important;
    max-width: 500px;
    text-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
}

.banner-btn {
    background: linear-gradient(135deg, #a82855 0%, #691733 100%) !important;
    color: #ffffff !important;
    border: 1px solid rgba(255, 255, 255, 0.28) !important;
    padding: 10px 24px !important;
    font-size: 13.5px;
    font-weight: 700;
    border-radius: 50px !important;
    box-shadow: 0 8px 22px rgba(105, 23, 51, 0.45);
    transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275) !important;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
}

.banner-btn:hover {
    transform: translateY(-2px) scale(1.02);
    box-shadow: 0 10px 28px rgba(168, 40, 85, 0.6);
    background: linear-gradient(135deg, #be2c5f 0%, #7d1b3d 100%) !important;
    color: #ffffff !important;
}

.banner-controls-widget {
    position: absolute;
    bottom: 18px;
    right: 24px;
    z-index: 10;
    display: flex;
    align-items: center;
    gap: 6px;
    background: rgba(0, 0, 0, 0.35);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    padding: 5px 8px;
    border-radius: 40px;
    border: 1px solid rgba(255, 255, 255, 0.25);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
}

.banner-nav-btn {
    width: 34px !important;
    height: 34px !important;
    border-radius: 50% !important;
    background: rgba(255, 255, 255, 0.15) !important;
    border: 1px solid rgba(255, 255, 255, 0.3) !important;
    color: #ffffff !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    transition: all 0.25s ease !important;
    cursor: pointer;
    font-size: 12px;
    padding: 0;
}

.banner-nav-btn:hover {
    background: #ffffff !important;
    color: #691733 !important;
    transform: scale(1.08) !important;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3) !important;
}

.banner-showcase-card .carousel-indicators {
    margin-bottom: 18px !important;
    gap: 8px;
    justify-content: flex-start !important;
    left: 40px !important;
    right: auto !important;
}

.banner-showcase-card .carousel-indicators button {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background-color: rgba(255, 255, 255, 0.45);
    border: none;
    transition: all 0.4s ease;
    margin: 0;
}

.banner-showcase-card .carousel-indicators button.active {
    width: 28px;
    border-radius: 20px;
    background-color: #ffffff;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.4);
}

/* Category Grid */
.category-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
    gap: 14px;
}

@media (min-width: 1201px) {
    .category-grid {
        grid-template-columns: repeat(7, 1fr) !important;
        gap: 12px !important;
    }
}

/* Product Grid */
.product-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}

@media (max-width: 1200px) {
    .product-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 768px) {
    .product-grid {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 12px !important;
    }
}

/* ========================================================= */
/* 🎁 HERO CINEMATIC LUXURY SHOWCASE STYLES                   */
/* ========================================================= */
.hero-curated-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 18px;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(214, 164, 72, 0.45);
    border-radius: 9999px;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2px;
    color: #68162f;
    text-transform: uppercase;
    box-shadow: 0 4px 16px rgba(104, 22, 47, 0.08);
    margin-bottom: 20px;
}

.hero-heading {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: clamp(2.3rem, 3.8vw, 3.6rem);
    font-weight: 800;
    line-height: 1.15;
    color: #1a060d;
    margin-bottom: 20px;
    letter-spacing: -0.02em;
}

.hero-gradient-text {
    background: linear-gradient(135deg, #68162f 0%, #a8244e 50%, #d6a448 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    display: inline-block;
}

.hero-desc {
    font-size: 1.05rem;
    line-height: 1.7;
    color: #5a3542;
    max-width: 520px;
    margin-bottom: 28px;
}

.btn-luxury-primary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 13px 28px;
    background: linear-gradient(135deg, #68162f 0%, #8e2348 100%);
    color: #ffffff !important;
    font-weight: 700;
    font-size: 0.92rem;
    border-radius: 9999px;
    border: 1px solid rgba(255, 255, 255, 0.25);
    box-shadow: 0 10px 25px rgba(104, 22, 47, 0.35);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.btn-luxury-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 14px 32px rgba(104, 22, 47, 0.45);
    background: linear-gradient(135deg, #7d1a38 0%, #a32954 100%);
}

.btn-luxury-primary i {
    transition: transform 0.25s ease;
}

.btn-luxury-primary:hover i {
    transform: translateX(4px);
}

.btn-luxury-light {
    display: inline-flex;
    align-items: center;
    padding: 13px 26px;
    background: rgba(255, 255, 255, 0.92);
    backdrop-filter: blur(10px);
    color: #68162f !important;
    font-weight: 700;
    font-size: 0.92rem;
    border-radius: 9999px;
    border: 1.5px solid rgba(104, 22, 47, 0.2);
    box-shadow: 0 4px 18px rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
}

.btn-luxury-light:hover {
    background: #ffffff;
    border-color: #68162f;
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(104, 22, 47, 0.15);
}

.trust-chip {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 15px;
    background: rgba(255, 255, 255, 0.75);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255, 255, 255, 0.95);
    border-radius: 9999px;
    font-size: 12.5px;
    font-weight: 600;
    color: #4a1d2c;
    box-shadow: 0 2px 10px rgba(104, 22, 47, 0.04);
}

/* Right Side Showcase Stage */
.hero-showcase-stage {
    position: relative !important;
    height: auto !important;
    min-height: 560px;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    perspective: none !important;
}

.hero-ambient-glow {
    position: absolute;
    width: 520px;
    height: 520px;
    background: radial-gradient(circle, rgba(214, 164, 72, 0.38) 0%, rgba(142, 35, 72, 0.22) 50%, transparent 70%);
    border-radius: 50%;
    filter: blur(55px);
    z-index: 1;
    animation: pulseAura 7s ease-in-out infinite alternate;
}

@keyframes pulseAura {
    0% { transform: scale(0.92); opacity: 0.7; }
    100% { transform: scale(1.08); opacity: 1; }
}

.hero-spark {
    position: absolute;
    color: #d6a448;
    filter: drop-shadow(0 0 8px rgba(214, 164, 72, 0.8));
    pointer-events: none;
    z-index: 4;
}

.hs1 { top: 20px; left: 10px; font-size: 22px; animation: twinkleStar 3.5s ease-in-out infinite; }
.hs2 { bottom: 60px; right: 20px; font-size: 28px; animation: twinkleStar 4.5s ease-in-out infinite 1.2s; }
.hs3 { top: 48%; right: -25px; font-size: 20px; animation: twinkleStar 3s ease-in-out infinite 0.7s; }

@keyframes twinkleStar {
    0%, 100% { opacity: 0.35; transform: scale(0.85) rotate(0deg); }
    50% { opacity: 1; transform: scale(1.2) rotate(15deg); }
}

.hero-floating-pill {
    position: absolute;
    z-index: 12;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    padding: 10px 18px;
    border-radius: 9999px;
    border: 1.5px solid rgba(214, 164, 72, 0.45);
    box-shadow: 0 12px 35px rgba(104, 22, 47, 0.16);
    font-size: 13px;
    font-weight: 700;
    color: #4a1122;
    display: flex;
    align-items: center;
    gap: 8px;
    white-space: nowrap;
    pointer-events: none;
    animation: pillFloat 4.8s ease-in-out infinite;
}

.pill-top-right {
    top: 15px;
    right: -20px;
    animation-delay: 0s;
}

.pill-bottom-left {
    bottom: 35px;
    left: -20px;
    animation-delay: 2.4s;
}

@keyframes pillFloat {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-7px); }
}

.hero-poster-showcase {
    position: relative;
    z-index: 5;
    width: 100%;
    max-width: 490px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 16px;
    user-select: none;
    cursor: grab;
}

.hero-poster-showcase:active {
    cursor: grabbing;
}

.hero-poster-frame {
    position: relative;
    width: 100%;
    aspect-ratio: 1 / 1;
    border-radius: 32px;
    overflow: hidden;
    background: #ffffff;
    border: 2px solid rgba(214, 164, 72, 0.45);
    box-shadow: 0 28px 75px -12px rgba(104, 22, 47, 0.32), 
                0 10px 30px -5px rgba(214, 164, 72, 0.22), 
                0 0 0 1px rgba(255, 255, 255, 0.95) inset;
    transition: transform 0.4s ease, box-shadow 0.4s ease;
}

.hero-poster-showcase:hover .hero-poster-frame {
    transform: translateY(-5px);
    box-shadow: 0 35px 85px -12px rgba(104, 22, 47, 0.4), 
                0 14px 35px -5px rgba(214, 164, 72, 0.3), 
                0 0 0 1px rgba(255, 255, 255, 1) inset;
}

.hero-glass-sheen {
    position: absolute;
    inset: 0;
    background: linear-gradient(130deg, rgba(255, 255, 255, 0.22) 0%, rgba(255, 255, 255, 0.04) 30%, transparent 60%);
    pointer-events: none;
    z-index: 5;
}

.hero-carousel-track {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
}

.hero-slide-item {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.75s cubic-bezier(0.4, 0, 0.2, 1), transform 0.75s cubic-bezier(0.4, 0, 0.2, 1);
    transform: scale(1.03);
    z-index: 1;
}

.hero-slide-item.active {
    opacity: 1;
    visibility: visible;
    transform: scale(1);
    z-index: 2;
}

.hero-slide-img {
    width: 100%;
    height: 100%;
    object-fit: cover; /* Exact square fill - zero blank borders */
    background: #ffffff;
    display: block;
}

/* Glassmorphism Prev / Next Arrows */
.hero-arrow-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 46px;
    height: 46px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.92);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border: 1.5px solid rgba(214, 164, 72, 0.4);
    color: #68162f;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    cursor: pointer;
    z-index: 10;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 8px 22px rgba(104, 22, 47, 0.18);
    opacity: 0;
}

.hero-poster-frame:hover .hero-arrow-btn {
    opacity: 1;
}

.hero-arrow-btn:hover {
    background: linear-gradient(135deg, #68162f 0%, #8e2348 100%);
    color: #ffffff;
    border-color: rgba(255, 255, 255, 0.6);
    transform: translateY(-50%) scale(1.1);
    box-shadow: 0 10px 28px rgba(104, 22, 47, 0.4);
}

.hero-arrow-prev {
    left: 16px;
}

.hero-arrow-next {
    right: 16px;
}

/* Slide Indicator Dots - Underneath the poster frame */
.hero-dots-indicator {
    display: flex;
    align-items: center;
    gap: 9px;
    background: rgba(255, 255, 255, 0.94);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    padding: 8px 22px;
    border-radius: 9999px;
    border: 1.5px solid rgba(214, 164, 72, 0.35);
    box-shadow: 0 8px 24px rgba(104, 22, 47, 0.12);
    z-index: 10;
}

.hero-dot {
    width: 9px;
    height: 9px;
    border-radius: 9999px;
    background: #e8cad3;
    border: none;
    padding: 0;
    cursor: pointer;
    transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
}

.hero-dot.active {
    width: 28px;
    border-radius: 12px;
    background: linear-gradient(90deg, #68162f, #d6a448);
    box-shadow: 0 2px 10px rgba(104, 22, 47, 0.4);
}

@media (max-width: 992px) {
    .hero-floating-pill {
        display: none !important;
    }
}

@media (max-width: 768px) {
    .hero-poster-showcase {
        max-width: 360px;
    }
    .hero-arrow-btn {
        opacity: 0.9 !important;
        width: 36px;
        height: 36px;
        font-size: 13px;
    }
    .hero-arrow-prev {
        left: 8px;
    }
    .hero-arrow-next {
        right: 8px;
    }
    .hero-dots-indicator {
        padding: 6px 16px;
    }
}
</style>
