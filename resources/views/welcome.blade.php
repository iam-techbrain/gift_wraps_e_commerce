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
        <div class="section-head">
            <div>
                <div class="eyebrow">Loved right now</div>
                <h2 class="section-title">Trending gifts</h2>
            </div>
            <a class="view-link" href="{{ route('products.index') }}">See collection →</a>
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
                            <span class="product-badge">Sale</span>
                        @endif
                        <button class="wish-btn {{ $isWishlisted ? 'active text-pink-400' : '' }}" type="button" data-action="wishlist" data-product-id="{{ $product->id }}" aria-label="Save {{ $product->name }}">
                            {{ $isWishlisted ? '♥' : '♡' }}
                        </button>
                    </div>
                    <div class="product-info">
                        <p class="product-cat">{{ $product->category->name ?? 'Luxury Gift' }}</p>
                        <a href="{{ route('products.show', $product->id) }}" class="product-name fw-bold">{{ $product->name }}</a>
                        <div class="rating">
                            ★ {{ $product->rating ?? '4.8' }}
                            <span>({{ $product->reviews_count ?? 12 }})</span>
                        </div>
                        <div class="price">
                            <b>₹{{ number_format($product->effective_price) }}</b>
                            @if ($product->sale_price)
                                <del>₹{{ number_format($product->price) }}</del>
                                <em>{{ round((($product->price - $product->sale_price) / $product->price) * 100) }}% off</em>
                            @endif
                        </div>
                        <div class="d-flex gap-2 mt-3">
                            <form action="{{ route('cart.store') }}" method="POST" class="flex-grow-1">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button class="btn btn-outline-custom w-100 btn-sm rounded-pill" type="submit">
                                    <i class="fa-solid fa-cart-plus me-1"></i> Add to Cart
                                </button>
                            </form>
                            <a href="{{ route('products.show', $product->id) }}" class="btn btn-gradient btn-sm rounded-pill px-3 d-flex align-items-center">
                                View
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted">No trending products available right now.</p>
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
        });
    });
</script>
@endpush
