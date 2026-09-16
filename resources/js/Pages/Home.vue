<script setup>
import { ref, computed } from 'vue';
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
                <div class="hero-copy">
                    <div class="eyebrow">A cinematic gifting experience</div>
                    <h1>Turn every feeling into a <span>beautiful gift.</span></h1>
                    <p>
                        Explore personalized keepsakes, luxury hampers, flowers and
                        celebration-ready surprises through a smooth, immersive shopping
                        experience.
                    </p>
                    <div class="hero-actions">
                        <Link class="btn btn-primary px-4 py-2" href="/products">Shop all gifts</Link>
                        <a class="btn btn-light px-4 py-2" href="#occasions">Explore occasions</a>
                    </div>
                    <div class="trust-row">
                        <span>✓ Secure checkout</span><span>✓ Premium packaging</span><span>✓ Live order tracking</span>
                    </div>
                </div>
                <div class="hero-stage">
                    <div class="video-card" id="heroMotion">
                        <video
                            autoplay
                            muted
                            loop
                            playsinline
                            poster="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=1200&q=90"
                        >
                            <source src="https://cdn.coverr.co/videos/coverr-wrapping-a-gift-1570/1080p.mp4" type="video/mp4" />
                            <img src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=1200&q=90" alt="Luxury gifts" />
                        </video>
                        <div class="video-overlay">
                            <div>
                                <small>NEW COLLECTION</small>
                                <div class="video-label">Gifts that move hearts</div>
                            </div>
                        </div>
                    </div>
                    <div class="gift-cube">
                        <div class="cube-face cube-front"></div>
                        <div class="cube-face cube-back"></div>
                        <div class="cube-face cube-top"></div>
                        <i class="ribbon-v"></i><i class="ribbon-h"></i>
                    </div>
                    <div class="floating-note note-one">🎀 Free premium wrap</div>
                    <div class="floating-note note-two">✨ Personalize in minutes</div>
                    <i class="spark s1"></i><i class="spark s2"></i><i class="spark s3"></i>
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
</style>
