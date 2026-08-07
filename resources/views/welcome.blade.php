@extends('layouts.store')

@section('title', 'Gifts and Wraps | Luxury Gifts & Hampers')

@push('styles')
<style>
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
        transform: scale(1.02);
        transition: transform 6s ease-out;
    }

    .banner-showcase-card .carousel-item.active .banner-img {
        transform: scale(1.08);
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

    .banner-btn i {
        transition: transform 0.3s ease;
    }

    .banner-btn:hover i {
        transform: translateX(4px);
    }

    /* Sleek Floating Glass Navigation Widget at Bottom-Right */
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

    /* Expanding Pill Indicators */
    .banner-showcase-card .carousel-indicators {
        margin-bottom: 18px !important;
        gap: 8px;
        justify-content: flex-start !important;
        left: 40px !important;
        right: auto !important;
    }

    .banner-showcase-card .carousel-indicators [data-bs-target] {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background-color: rgba(255, 255, 255, 0.45);
        border: none;
        transition: all 0.4s ease;
        margin: 0;
    }

    .banner-showcase-card .carousel-indicators .active {
        width: 28px;
        border-radius: 20px;
        background-color: #ffffff;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.4);
    }

    @media (max-width: 768px) {
        .banner-showcase-card .carousel-caption {
            padding: 20px 20px !important;
        }

        .banner-title {
            font-size: 1.5rem !important;
        }

        .banner-showcase-card .carousel-item {
            min-height: 220px;
            max-height: 260px;
        }

        .banner-showcase-card .banner-img {
            height: 260px;
        }

        .banner-controls-widget {
            bottom: 14px;
            right: 14px;
            padding: 4px 6px;
        }

        .banner-nav-btn {
            width: 30px !important;
            height: 30px !important;
            font-size: 10px;
        }

        .banner-showcase-card .carousel-indicators {
            left: 20px !important;
            margin-bottom: 14px !important;
        }
    }
   
    /* =================================
    PRODUCT GRID MOBILE RESPONSIVE
    ================================= */
        @media(max-width:768px){

            .product-grid{
                grid-template-columns:repeat(2,1fr);
                gap:12px;
            }


            .product-card{
                border-radius:16px;
            }


            .product-image{
                height:190px;
            }


            .product-info{
                padding:12px;
            }


            .product-cat{
                font-size:10px;
            }


            .product-name{
                font-size:14px;
                line-height:1.3;
                min-height:auto;
                display:-webkit-box;
                -webkit-line-clamp:2;
                -webkit-box-orient:vertical;
                overflow:hidden;
            }


            .rating{
                font-size:11px;
                margin-top:6px;
            }


            .price{
                margin-top:8px;
                gap:5px;
                flex-wrap:wrap;
            }


            .price b{
                font-size:16px;
            }


            .price del{
                font-size:11px;
            }


            .price em{
                font-size:10px;
            }


            /* Buttons */

            .product-info .d-flex{
                flex-direction:column;
                gap:8px !important;
                margin-top:12px !important;
            }


            .product-info .btn{
                width:100%;
                justify-content:center;
                font-size:12px;
                padding:9px 8px;
            }


            /* Wishlist */

            .wish-btn{
                width:34px;
                height:34px;
                font-size:18px;
                top:8px;
                right:8px;
            }

        }




        /* Small Mobile */

        @media(max-width:420px){

            .product-grid{
                grid-template-columns:1fr 1fr;
                gap:10px;
            }


            .product-image{
                height:160px;
            }


            .product-info{
                padding:10px;
            }


            .product-name{
                font-size:13px;
            }


            .price b{
                font-size:15px;
            }


            .product-info .btn{
                font-size:11px;
            }

    /* 7 Categories Per Row on Desktop */
    @media (min-width: 1201px) {
        .category-grid {
            grid-template-columns: repeat(7, 1fr) !important;
            gap: 12px !important;
        }
    }

    /* Ultra Premium Product Grid Showcase */
    .product-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr) !important;
        gap: 20px !important;
    }

    @media (max-width: 1400px) {
        .product-grid {
            grid-template-columns: repeat(4, 1fr) !important;
            gap: 18px !important;
        }
    }

    @media (max-width: 992px) {
        .product-grid {
            grid-template-columns: repeat(3, 1fr) !important;
            gap: 14px !important;
        }
    }

    @media (max-width: 768px) {
        .product-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 12px !important;
        }
    }

    @media (max-width: 440px) {
        .product-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 10px !important;
        }
    }

    /* Flipkart Professional E-Commerce Product Card Design */
    .product-card {
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 12px !important;
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1) !important;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04) !important;
        display: flex;
        flex-direction: column;
        height: 100%;
        position: relative;
    }

    .product-card:hover {
        transform: translateY(-5px) !important;
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.12) !important;
        border-color: #cbd5e1 !important;
    }

    .product-image {
        height: 210px !important;
        position: relative;
        background: #ffffff !important;
        padding: 10px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 8px;
        transition: transform 0.4s ease !important;
    }

    .product-card:hover .product-image img {
        transform: scale(1.05) !important;
    }

    .product-badge-sale {
        position: absolute;
        top: 10px;
        left: 10px;
        background: #26a541;
        color: #ffffff;
        font-size: 10.5px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 4px;
        letter-spacing: 0.3px;
        text-transform: uppercase;
        z-index: 2;
    }

    .product-badge-featured {
        position: absolute;
        top: 10px;
        left: 10px;
        background: #fb641b;
        color: #ffffff;
        font-size: 10.5px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 4px;
        letter-spacing: 0.3px;
        text-transform: uppercase;
        z-index: 2;
    }

    .wish-btn {
        position: absolute;
        top: 10px;
        right: 10px;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: #94a3b8;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.08);
        transition: all 0.2s ease;
        z-index: 2;
        cursor: pointer;
    }

    .wish-btn:hover, .wish-btn.active {
        background: #ffffff;
        color: #e11d48;
        border-color: #fca5a5;
        box-shadow: 0 4px 12px rgba(225, 29, 72, 0.2);
    }

    .product-info {
        padding: 14px !important;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
        justify-content: space-between;
        background: #ffffff;
        border-top: 1px solid #f1f5f9;
    }

    .product-cat {
        font-size: 10.5px !important;
        font-weight: 600 !important;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        color: #64748b !important;
        margin-bottom: 3px !important;
    }

    .product-name {
        font-size: 14px !important;
        font-weight: 600 !important;
        line-height: 1.35 !important;
        color: #0f172a !important;
        text-decoration: none;
        margin-bottom: 6px !important;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 38px;
        transition: color 0.2s ease;
    }

    .product-name:hover {
        color: #2874f0 !important;
    }

    .rating-row {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        margin-bottom: 8px;
    }

    .rating-badge {
        background: #388e3c;
        color: #ffffff;
        font-weight: 700;
        font-size: 11px;
        padding: 2px 6px;
        border-radius: 4px;
        display: inline-flex;
        align-items: center;
        gap: 2px;
    }

    .review-count {
        color: #878787;
        font-size: 11px;
        font-weight: 500;
    }

    .price-row {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-top: 2px;
        margin-bottom: 10px;
        flex-wrap: wrap;
    }

    .price-current {
        font-size: 17px !important;
        font-weight: 800 !important;
        color: #0f172a !important;
        font-family: 'DM Sans', sans-serif;
    }

    .price-old {
        font-size: 12px !important;
        color: #878787 !important;
        text-decoration: line-through;
    }

    .discount-pill {
        color: #388e3c;
        font-size: 12px;
        font-weight: 700;
        background: transparent;
        border: none;
        padding: 0;
    }

    /* Flipkart Dual Action Buttons Bar */
    .product-actions-row {
        display: flex;
        gap: 8px;
        align-items: center;
        width: 100%;
        margin-top: 4px;
    }

    .btn-add-cart {
        background: #ff9f00 !important;
        color: #111111 !important;
        border: none !important;
        padding: 9px 8px !important;
        font-size: 11.5px !important;
        font-weight: 800 !important;
        border-radius: 8px !important;
        transition: all 0.2s ease !important;
        box-shadow: 0 2px 6px rgba(255, 159, 0, 0.25) !important;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        flex: 1;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .btn-add-cart:hover {
        background: #f39700 !important;
        color: #000000 !important;
        box-shadow: 0 4px 12px rgba(255, 159, 0, 0.4) !important;
    }

    .btn-buy-now {
        background: #fb641b !important;
        color: #ffffff !important;
        border: none !important;
        padding: 9px 8px !important;
        font-size: 11.5px !important;
        font-weight: 800 !important;
        border-radius: 8px !important;
        transition: all 0.2s ease !important;
        box-shadow: 0 2px 6px rgba(251, 100, 27, 0.25) !important;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        flex: 1;
        text-decoration: none;
        white-space: nowrap;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .btn-buy-now:hover {
        background: #e8550d !important;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(251, 100, 27, 0.4) !important;
    }
</style>
@endpush

@section('content')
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
                <a class="btn btn-primary px-4 py-2" href="{{ route('products.index') }}">Shop all gifts</a>
                <a class="btn btn-light px-4 py-2" href="#occasions">Explore occasions</a>
            </div>
            <div class="trust-row">
                <span>✓ Secure checkout</span><span>✓ Premium packaging</span><span>✓ Live order tracking</span>
            </div>
        </div>
        <div class="hero-stage">
            <div class="video-card" id="heroMotion">
                <video autoplay muted loop playsinline
                    poster="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=1200&q=90">
                    <source src="https://cdn.coverr.co/videos/coverr-wrapping-a-gift-1570/1080p.mp4"
                        type="video/mp4" />
                    <img src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=1200&q=90"
                        alt="Luxury gifts" />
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

<div class="motion-strip">
    <div class="motion-track">
        <span>PERSONALIZED GIFTS ✦</span><span>LUXURY HAMPERS ✦</span><span>FLOWERS & CHOCOLATES ✦</span><span>SAME-DAY SURPRISES ✦</span><span>PERSONALIZED GIFTS ✦</span><span>LUXURY HAMPERS ✦</span><span>FLOWERS & CHOCOLATES ✦</span><span>SAME-DAY SURPRISES ✦</span>
    </div>
</div>

<section class="section py-4 reveal">
    <div class="container-max">
        <div class="section-head mb-3">
            <div>
                <div class="eyebrow">Find the perfect surprise</div>
                <h2 class="section-title fs-3">Shop by Category</h2>
            </div>
            <a class="view-link text-sm" href="{{ route('categories.index') }}">View all →</a>
        </div>
        <div class="category-grid">
            @forelse($categories as $category)
                <a class="category-card" href="{{ route('categories.show', $category->slug ?? $category->id) }}">
                    <div class="cat-img-ring">
                        @if ($category->image)
                            @php
                                $catImgUrl = Str::startsWith($category->image, ['http://', 'https://'])
                                    ? $category->image
                                    : (Str::startsWith($category->image, ['uploads/', 'storage/'])
                                        ? asset($category->image)
                                        : asset('storage/' . $category->image));
                            @endphp
                            <img src="{{ $catImgUrl }}" alt="{{ $category->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center text-pink-500 bg-pink-50 fs-4">
                                <i class="fa-solid fa-gift"></i>
                            </div>
                        @endif
                    </div>
                    <b class="text-truncate d-block">{{ $category->name }}</b>
                    <small>{{ $category->products_count ?? $category->products()->count() }} items</small>
                </a>
            @empty
                <div class="col-12 text-center py-3">
                    <p class="text-muted mb-0 small">No categories found yet.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- Dynamic Storefront Banner Showcase --}}
@if(isset($banners) && count($banners) > 0)
<section class="banner-showcase-section">
    <div class="container-max">
        <div id="homeHeroCarousel" class="carousel slide carousel-fade banner-showcase-card" data-bs-ride="carousel" data-bs-interval="4500">
            <div class="carousel-indicators">
                @foreach($banners as $index => $b)
                    <button type="button" data-bs-target="#homeHeroCarousel" data-bs-slide-to="{{ $index }}" class="{{ $index === 0 ? 'active' : '' }}" aria-current="{{ $index === 0 ? 'true' : 'false' }}" aria-label="Slide {{ $index + 1 }}"></button>
                @endforeach
            </div>
            <div class="carousel-inner">
                @foreach($banners as $index => $b)
                    @php
                        $bImgUrl = Str::startsWith($b->image, ['http://', 'https://']) ? $b->image : asset($b->image);
                    @endphp
                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                        <img src="{{ $bImgUrl }}" class="banner-img" alt="{{ $b->title ?? 'Banner' }}">
                        <div class="carousel-caption">
                            @if($b->title)
                                <div class="banner-tag-badge">
                                    <i class="fa-solid fa-sparkles text-amber-300"></i> SPECIAL PROMOTION
                                </div>
                                <h2 class="banner-title">
                                    {{ $b->title }}
                                </h2>
                            @endif
                            @if($b->subtitle)
                                <p class="banner-subtitle d-none d-md-block">
                                    {{ $b->subtitle }}
                                </p>
                            @endif
                            @if($b->button_text || $b->button_link)
                                <div>
                                    <a href="{{ $b->button_link ?? route('products.index') }}" class="banner-btn">
                                        <span>{{ $b->button_text ?? 'Explore Now' }}</span>
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
            @if(count($banners) > 1)
                <div class="banner-controls-widget">
                    <button class="banner-nav-btn" type="button" data-bs-target="#homeHeroCarousel" data-bs-slide="prev" aria-label="Previous Slide">
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>
                    <button class="banner-nav-btn" type="button" data-bs-target="#homeHeroCarousel" data-bs-slide="next" aria-label="Next Slide">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>
                </div>
            @endif
        </div>
    </div>
</section>
@endif

<section class="section section-soft reveal">
    <div class="container-max">
        <div class="section-head align-items-end mb-4">
            <div>
                <div class="eyebrow"><i class="fa-solid fa-fire text-rose-500 me-1"></i> Loved right now</div>
                <h2 class="section-title fw-bold">Trending Gifts & Hampers</h2>
            </div>
            <a class="view-link fw-bold" href="{{ route('products.index') }}">See all collections →</a>
        </div>
        <div class="product-grid">
            @forelse($featuredProducts as $product)
                @php
                    $isWishlisted = false;
                    if (auth()->check()) {
                        $isWishlisted = \App\Models\Wishlist::where('user_id', auth()->id())->where('product_id', $product->id)->exists();
                    } else {
                        $isWishlisted = \App\Models\Wishlist::where('session_id', session()->getId())->where('product_id', $product->id)->exists();
                    }

                    $discountPercent = 0;
                    if ($product->sale_price && $product->price > $product->sale_price) {
                        $discountPercent = round((($product->price - $product->sale_price) / $product->price) * 100);
                    }
                @endphp
                <article class="product-card reveal" data-id="{{ $product->id }}">
                    <div class="product-image">
                        <a href="{{ route('products.show', $product->id) }}">
                            @if ($product->image)
                                @php
                                    $prodImgUrl = Str::startsWith($product->image, ['http://', 'https://'])
                                        ? $product->image
                                        : (Str::startsWith($product->image, ['uploads/', 'storage/'])
                                            ? asset($product->image)
                                            : asset('storage/' . $product->image));
                                @endphp
                                <img loading="lazy" src="{{ $prodImgUrl }}" alt="{{ $product->name }}">
                            @else
                                <img loading="lazy" src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=600&q=80" alt="{{ $product->name }}">
                            @endif
                        </a>

                        @if ($product->sale_price)
                            <span class="product-badge-sale">SAVE {{ $discountPercent }}%</span>
                        @elseif($product->is_featured)
                            <span class="product-badge-featured">★ FEATURED</span>
                        @endif

                        <button class="wish-btn {{ $isWishlisted ? 'active' : '' }}" type="button" data-action="wishlist" data-product-id="{{ $product->id }}" aria-label="Save {{ $product->name }}">
                            <i class="fa-solid fa-heart" style="color: #e11d48;"></i>
                        </button>
                    </div>

                    <div class="product-info" style="padding: 12px !important; display: flex !important; flex-direction: column !important; flex-grow: 1 !important; justify-content: space-between !important; background: #ffffff !important;">
                        <div>
                            <p class="product-cat" style="font-size: 10.5px !important; font-weight: 700 !important; color: #8e2a4e !important; text-transform: uppercase !important; margin-bottom: 4px !important; letter-spacing: 0.5px !important;">{{ $product->category->name ?? 'Gift Pack' }}</p>
                            <a href="{{ route('products.show', $product->id) }}" class="product-name" style="font-size: 13.5px !important; font-weight: 600 !important; color: #0f172a !important; text-decoration: none !important; display: -webkit-box !important; -webkit-line-clamp: 2 !important; -webkit-box-orient: vertical !important; overflow: hidden !important; min-height: 38px !important; line-height: 1.35 !important; margin-bottom: 8px !important;" title="{{ $product->name }}">{{ $product->name }}</a>

                            <div class="rating-row" style="display: flex !important; align-items: center !important; gap: 6px !important; font-size: 11px !important; margin-bottom: 6px !important;">
                                <span class="rating-badge" style="background: #8e2a4e !important; color: #ffffff !important; font-weight: 700 !important; font-size: 10.5px !important; padding: 2px 6px !important; border-radius: 4px !important; display: inline-flex !important; align-items: center !important; gap: 2px !important;">★ {{ $product->rating ?? '4.5' }}</span>
                                <span class="review-count" style="color: #878787 !important; font-size: 11px !important;">({{ $product->reviews_count ?? rand(15, 95) }})</span>
                                <small class="ms-auto text-success fw-semibold" style="font-size: 10.5px !important; color: #26a541 !important;">⚡ Free Delivery</small>
                            </div>

                            <div class="price-row" style="display: flex !important; align-items: center !important; gap: 6px !important; margin-bottom: 4px !important;">
                                <span class="price-current" style="font-size: 16.5px !important; font-weight: 800 !important; color: #8e2a4e !important;">₹{{ number_format($product->effective_price) }}</span>
                                @if ($product->sale_price)
                                    <span class="price-old" style="font-size: 12px !important; color: #878787 !important; text-decoration: line-through !important;">₹{{ number_format($product->price) }}</span>
                                    <span class="discount-pill" style="color: #059669 !important; font-size: 11.5px !important; font-weight: 700 !important;">{{ $discountPercent }}% off</span>
                                @endif
                            </div>
                        </div>

                        <div class="product-actions-row" style="display: flex !important; flex-direction: row !important; gap: 6px !important; align-items: center !important; width: 100% !important; margin-top: 10px !important;">
                            <form action="{{ route('cart.store') }}" method="POST" class="ajax-cart-form" style="flex: 1 !important; margin: 0 !important; padding: 0 !important;">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button class="btn-add-cart" type="submit" style="width: 100% !important; background: linear-gradient(135deg, #8e2a4e 0%, #691733 100%) !important; color: #ffffff !important; border: none !important; padding: 8px 4px !important; font-size: 11px !important; font-weight: 800 !important; border-radius: 6px !important; display: flex !important; align-items: center !important; justify-content: center !important; gap: 3px !important; cursor: pointer !important; text-transform: uppercase !important; box-shadow: 0 3px 10px rgba(142,42,78,0.3) !important;">
                                    <i class="fa-solid fa-cart-shopping me-1"></i> Add
                                </button>
                            </form>
                            <a href="{{ route('products.show', $product->id) }}" class="btn-buy-now" title="Buy Now" style="flex: 1 !important; background: linear-gradient(135deg, #8e2a4e 0%, #691733 100%) !important; color: #ffffff !important; border: none !important; padding: 8px 4px !important; font-size: 11px !important; font-weight: 800 !important; border-radius: 6px !important; display: flex !important; align-items: center !important; justify-content: center !important; gap: 3px !important; text-decoration: none !important; text-transform: uppercase !important; box-shadow: 0 3px 10px rgba(142,42,78,0.3) !important;">
                                <i class="fa-solid fa-bolt me-1"></i> Buy
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted fs-5">No trending products available right now.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<section id="occasions" class="section reveal">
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
                <a href="{{ route('products.index', ['q' => 'Birthday']) }}">Birthday</a>
                <a href="{{ route('products.index', ['q' => 'Anniversary']) }}">Anniversary</a>
                <a href="{{ route('products.index', ['q' => 'Wedding']) }}">Wedding</a>
                <a href="{{ route('products.index', ['q' => 'Romantic']) }}">Romantic</a>
                <a href="{{ route('products.index', ['q' => 'Housewarming']) }}">Housewarming</a>
                <a href="{{ route('products.index', ['q' => 'Festival']) }}">Festival</a>
            </div>
        </div>
    </div>
</section>

<section class="section section-soft reveal">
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
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.addEventListener('click', function(e) {
            const wishBtn = e.target.closest('[data-action="wishlist"]');
            if (wishBtn) {
                e.preventDefault();
                const productId = wishBtn.dataset.productId;
                if (!productId) return;

                fetch("{{ route('wishlist.toggle') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ product_id: productId })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'added') {
                        wishBtn.innerHTML = '♥';
                        wishBtn.classList.add('text-pink-400', 'active');
                    } else {
                        wishBtn.innerHTML = '♡';
                        wishBtn.classList.remove('text-pink-400', 'active');
                    }
                    const countEl = document.querySelector('[data-wish-count]');
                    if (countEl) {
                        countEl.textContent = data.count;
                    }
                })
                .catch(err => console.error(err));
            }
        // AJAX Add to Cart (No Page Refresh)
        document.addEventListener('submit', function(e) {
            const form = e.target.closest('.ajax-cart-form');
            if (!form) return;
            e.preventDefault();

            const btn = form.querySelector('button[type="submit"]');
            const originalHtml = btn.innerHTML;

            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i>';

            const formData = new FormData(form);

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    btn.innerHTML = '<i class="fa-solid fa-check me-1"></i> Added';
                    btn.style.background = 'linear-gradient(135deg, #10b981 0%, #059669 100%)';

                    // Update header cart counters dynamically without page reload
                    document.querySelectorAll('[data-cart-count]').forEach(el => {
                        el.textContent = data.cart_count;
                        el.classList.remove('d-none');
                    });

                    // Optional Toast notification using SweetAlert if present
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: 'Added to cart successfully!',
                            showConfirmButton: false,
                            timer: 2000,
                            timerProgressBar: true
                        });
                    }

                    setTimeout(() => {
                        btn.disabled = false;
                        btn.innerHTML = originalHtml;
                        btn.style.background = '';
                    }, 1800);
                } else {
                    btn.disabled = false;
                    btn.innerHTML = originalHtml;
                    alert(data.message || 'Error adding item to cart.');
                }
            })
            .catch(err => {
                console.error(err);
                btn.disabled = false;
                btn.innerHTML = originalHtml;
                form.submit();
            });
        });
    });
</script>
@endpush
