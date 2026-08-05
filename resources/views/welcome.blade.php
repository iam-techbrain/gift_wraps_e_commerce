@extends('layouts.store')

@section('title', 'Gifts and Wraps | Luxury Gifts & Hampers')

@push('styles')
<style>
    .motion-strip {
        width: 100%;
        overflow: hidden;
        background: #2c151d;
        color: #ffffff;
        padding: 18px 0;
    }

    .motion-track {
        display: flex;
        width: max-content;
        white-space: nowrap;
        gap: 55px;
        animation: moveMarquee 15s linear infinite;
        will-change: transform;
    }

    .motion-track span {
        display: inline-block;
        flex-shrink: 0;
        font-weight: 700;
    }

    @keyframes moveMarquee {
        from {
            transform: translateX(0);
        }

        to {
            transform: translateX(-50%);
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

<section class="section reveal">
    <div class="container-max">
        <div class="section-head">
            <div>
                <div class="eyebrow">Find the perfect surprise</div>
                <h2 class="section-title">Shop by category</h2>
            </div>
            <a class="view-link" href="{{ route('categories.index') }}">View all →</a>
        </div>
        <div class="category-grid">
            @forelse($categories as $category)
                <a class="category-card" href="{{ route('categories.show', $category->slug ?? $category->id) }}">
                    <span class="d-flex align-items-center justify-content-center mx-auto overflow-hidden rounded-circle mb-2" style="width: 75px; height: 75px; background: #fff5f8;">
                        @if ($category->image)
                            @php
                                $catImgUrl = Str::startsWith($category->image, ['http://', 'https://'])
                                    ? $category->image
                                    : (Str::startsWith($category->image, ['uploads/', 'storage/'])
                                        ? asset($category->image)
                                        : asset('storage/' . $category->image));
                            @endphp
                            <img src="{{ $catImgUrl }}" alt="{{ $category->name }}"
                                style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center text-pink-500 fs-2">
                                <i class="fa-solid fa-gift"></i>
                            </div>
                        @endif
                    </span>
                    <b>{{ $category->name }}</b>
                    <small class="text-muted d-block mt-1">{{ $category->products_count ?? $category->products()->count() }} items</small>
                </a>
            @empty
                <div class="col-12">
                    <div class="glass-card text-center p-4">
                        <p class="text-muted mb-0">No categories found yet.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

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
