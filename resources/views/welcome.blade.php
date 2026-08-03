<!doctype html>
<html>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <meta name="description" content="Gifts and Wraps premium gift ecommerce demo" />
    <title>Gifts and Wraps | Premium Gifts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="assets/users/css/style.css" />
    <style>
        .btn-gradient,
        .btn-primary {
            background: #8e2a4e !important;
            background: linear-gradient(135deg, #8e2a4e 0%, #5c1830 100%) !important;
            color: #ffffff !important;
            border: none !important;
            transition: all 0.3s ease;
        }

        .btn-gradient:hover,
        .btn-primary:hover {
            background: #a3325b !important;
            opacity: 0.95;
            color: #ffffff !important;
            box-shadow: 0 4px 15px rgba(142, 42, 78, 0.5);
        }

        .btn-outline-custom {
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #ffffff !important;
            background: #8e2a4e;
            transition: all 0.3s ease;
        }

        .btn-outline-custom:hover {
            background: #a0344fff !important;
            color: #ffffff !important;
            border-color: #8e2a4e !important;
        }

        .badge-cart,
        .badge-custom {
            background: #8e2a4e !important;
            color: #fff !important;
            font-size: 0.75rem;
            padding: 2px 6px;
            border-radius: 9999px;
            margin-left: 4px;
        }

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
</head>

<body>

    {{-- Start Header --}}
    {{-- <div id="site-header"></div> --}}
    <div class="offer-bar">
        <div class="container-max flex justify-between">
            <span>Complimentary gift wrap on orders above ₹999</span><a href="{{ route('orders.index') }}">Track
                Order</a>
        </div>
    </div>
    <header class="site-header">
        <div class="container-max header-row">
            <a href="{{ route('home') }}" class="brand image-brand" aria-label="Gifts and Wraps home">
                <img src="assets/users/images/gifts-and-wraps-logo.png" alt="Gifts and Wraps" />
            </a>
            <form class="search-form" action="{{ route('products.index') }}" method="GET">
                <input name="q" aria-label="Search gifts" value="{{ request('search') }}"
                    placeholder="Search gifts, hampers, flowers..." />
                <button type="submit" aria-label="Search">⌕</button>
            </form>
            <div class="header-actions">
                @auth
                    <div class="dropdown">
                        <button
                            class="btn btn-sm btn-outline-custom rounded-pill px-3 dropdown-toggle d-flex align-items-center gap-2"
                            type="button" data-bs-toggle="dropdown" aria-expanded="false">

                            <i class="fa-solid fa-circle-user"></i>
                            <span>{{ Str::limit(auth()->user()->name, 12) }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2">
                            <li>
                                <a class="dropdown-item py-2" href="{{ route('dashboard') }}">
                                    <i class="fa-solid fa-gauge me-2 text-primary"></i>Dashboard
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item py-2" href="{{ route('profile.edit') }}">
                                    <i class="fa-solid fa-user-pen me-2 text-success"></i>Profile
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 text-danger">
                                        <i class="fa-solid fa-power-off me-2"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('login') }}" class="btn btn-sm btn-outline-custom rounded-pill px-3">
                            <i class="fa-solid fa-right-to-bracket me-1"></i>Login
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-sm btn-gradient rounded-pill px-3">
                            <i class="fa-solid fa-user-plus me-1"></i>Register
                        </a>
                    </div>
                @endauth

                <a href="javascript:void(0);pages/wishlist.html" class="counter-wrap">♡<b data-wish-count>0</b></a>
                <a href="{{ route('cart.index') }}" class="counter-wrap">🛍
                    <b>
                        @php
                            $cartCount = 0;
                            if (auth()->check()) {
                                $cartCount = \App\Models\CartItem::where('user_id', auth()->id())->sum('quantity');
                            } else {
                                $cartCount = \App\Models\CartItem::where('session_id', session()->getId())->sum(
                                    'quantity',
                                );
                            }
                        @endphp
                        @if ($cartCount > 0)
                            <span class="badge-cart">{{ $cartCount }}</span>
                        @endif
                    </b>
                </a>
                <button class="menu-btn" type="button" data-menu-toggle>☰</button>
            </div>
        </div>
        <nav class="main-nav">
            <div class="container-max">
                {{-- class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}" --}}
                <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                    href="{{ route('home') }}">Home</a>
                <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}"
                    href="{{ route('products.index') }}">Products</a>
                <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}"
                    href="{{ route('categories.index') }}">Categories</a>
                <a class="nav-link {{ request()->routeIs('orders.*') && !request()->routeIs('admin.*') ? 'active' : '' }}"
                    href="{{ route('orders.index') }}">My Orders</a>
                <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"
                    href="{{ route('admin.orders.index') }}">Manage Orders</a>
                <a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"
                    href="{{ route('admin.reports.index') }}">Reports</a>
                <a href="pages/products.html">All Gifts</a>
                <a href="pages/products.html?occasion=Birthday">Birthday</a>
                <a href="pages/products.html?occasion=Anniversary">Anniversary</a>
                <a href="pages/products.html?cat=Personalized">Personalized</a>
                <a href="pages/products.html?cat=Hampers">Hampers</a>
                <a href="pages/products.html?cat=Flowers">Flowers</a>
                <a href="pages/products.html?cat=Corporate">Corporate</a>
                <a href="pages/products.html?deal=1">Offers</a>
                <a href="pages/contact.html">Contact</a>
            </div>
        </nav>
    </header>
    {{-- End Header --}}

    <main>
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
                        <a class="btn btn-primary" href="pages/products.html">Shop all gifts</a><a class="btn btn-light"
                            href="#occasions">Explore occasions</a>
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
                <span>PERSONALIZED GIFTS ✦</span><span>LUXURY HAMPERS ✦</span><span>FLOWERS & CHOCOLATES
                    ✦</span><span>SAME-DAY SURPRISES ✦</span><span>PERSONALIZED GIFTS ✦</span><span>LUXURY HAMPERS
                    ✦</span><span>FLOWERS & CHOCOLATES ✦</span><span>SAME-DAY SURPRISES ✦</span>
            </div>
        </div>
        <section class="section reveal">
            <div class="container-max">
                <div class="section-head">
                    <div>
                        <div class="eyebrow">Find the perfect surprise</div>
                        <h2 class="section-title">Shop by category</h2>
                    </div>
                    <a class="view-link" href="pages/products.html">View all →</a>
                </div>
                <div class="category-grid">

                    @forelse($categories as $key => $category)
                        <a class="category-card" href="{{ route('categories.show', $category->slug) }}">
                            <span>
                                @if ($category->image)
                                    <img src="{{ $category->image }}" alt="{{ $category->name }}"
                                        class="w-100 h-100 object-cover">
                                @else
                                    <div
                                        class="w-100 h-100 d-flex align-items-center justify-content-center text-pink-400 fs-1">
                                        <i class="fa-solid fa-gift"></i>
                                    </div>
                                @endif
                            </span>
                            <b>{{ $category->name }}</b>
                            <small class="text-muted">{{ $category->products_count ?? 0 }} items</small>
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
                    <a class="view-link" href="pages/products.html">See collection →</a>
                </div>
                <div class="product-grid">
                    @forelse($featuredProducts as $product)
                        <article class="product-card reveal" data-id="{{ $product->id }}"
                            data-name="{{ $product->name }}" data-price="{{ $product->effective_price }}"
                            data-mrp="{{ $product->price }}" data-stock="{{ $product->stock ?? 0 }}"
                            data-image="{{ $product->image ? asset('storage/' . $product->image) : '' }}"
                            data-category="{{ $product->category->name ?? '' }}"
                            data-rating="{{ $product->rating ?? 0 }}">

                            <div class="product-image">
                                {{-- <a href="{{ route('product.show',$product->slug) }}"> --}}
                                @if ($product->image)
                                    {{-- <img loading="lazy" src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}"> --}}
                                    <img loading="lazy" src="{{ $product->image }}" alt="{{ $product->name }}">
                                @else
                                    <img loading="lazy" src="https://via.placeholder.com/900"
                                        alt="{{ $product->name }}">
                                @endif
                                {{-- </a> --}}
                                @if ($product->sale_price)
                                    <span class="product-badge">Sale 123</span>
                                @endif
                                <button class="wish-btn" type="button" data-action="wishlist"
                                    aria-label="Save {{ $product->name }}">♡</button>
                            </div>
                            <div class="product-info">
                                <p class="product-cat">{{ $product->category->name ?? 'Gift' }}</p>
                                <a href="{{-- route('product.show',$product->slug) --}}" class="product-name">{{ $product->name }}</a>
                                <div class="rating">
                                    ★ {{ $product->rating ?? '0' }}
                                    <span>({{ $product->reviews_count ?? 0 }})</span>
                                </div>
                                <div class="price">
                                    <b>₹{{ number_format($product->effective_price) }}</b>
                                    @if ($product->sale_price)
                                        <del>₹{{ number_format($product->price) }}</del>
                                        <em>{{ round((($product->price - $product->sale_price) / $product->price) * 100) }}%
                                            off</em>
                                    @endif
                                </div>
                                <div class="product-actions1">
                                    <h1 class="text-light fw-bold mb-2">{{ $product->name }}</h1>
                                    <form action="{{ route('cart.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button class="btn btn-light add-cart-btn"type="submit">Add to cart</button>
                                    </form>
                                    <button class="btn btn-primary buy-btn" type="button">Buy now</button>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="text-center">No Products Found</div>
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
                        <a href="pages/products.html?occasion=Birthday">Birthday</a><a
                            href="pages/products.html?occasion=Anniversary">Anniversary</a><a
                            href="pages/products.html?occasion=Wedding">Wedding</a><a
                            href="pages/products.html?occasion=Romantic">Romantic</a><a
                            href="pages/products.html?occasion=Housewarming">Housewarming</a><a
                            href="pages/products.html?occasion=Congratulations">Congratulations</a><a
                            href="pages/products.html?occasion=Festival">Festival</a>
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
    </main>

    {{-- Start Footer --}}
    {{-- <div id="site-footer"></div> --}}
    <footer>
        <div class="container-max footer-grid">
            <div>
                <a class="brand image-brand footer-image-brand" href="index.html"><img
                        src="assets/users/images/gifts-and-wraps-logo.png" alt="Gifts and Wraps" /></a>
                <p>
                    Beautiful gifts for beautiful moments—curated, personalized and
                    delivered with care.
                </p>
            </div>
            <div>
                <h4>Explore</h4>
                <a href="pages/products.html">All Gifts</a><a
                    href="pages/products.html?cat=Personalized">Personalized</a><a
                    href="pages/products.html?cat=Hampers">Hampers</a><a href="pages/about.html">About Us</a>
            </div>
            <div>
                <h4>Customer Care</h4>
                <a href="pages/track.html">Track Order</a><a href="pages/orders.html">My Orders</a><a
                    href="pages/contact.html">Contact Us</a><a href="pages/faq.html">FAQ</a><a
                    href="pages/policies.html">Policies</a>
            </div>
            <div>
                <h4>Stay in the loop</h4>
                <p>Get gift ideas and exclusive offers.</p>
                <form data-newsletter class="newsletter">
                    <input required type="email" placeholder="Email address" /><button>
                        Join
                    </button>
                </form>
            </div>
        </div>
    </footer>
    {{-- End Footer --}}

    <div class="scroll-top" data-scroll-top>↑</div>
           
    <div class="copyright">© 2026 Gifts and Wraps. All rights reserved.</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/users/js/app.js"></script>
</body>

</html>
