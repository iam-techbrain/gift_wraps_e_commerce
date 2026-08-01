<!doctype html>
<html>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <meta name="description" content="Gifts and Wraps premium gift ecommerce demo" />
    <title>Gifts and Wraps | Premium Gifts</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="assets/users/css/style.css" />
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
</head>

<body>

    {{-- Start Header --}}
    {{-- <div id="site-header"></div> --}}
    <div class="offer-bar">
        <div class="container-max flex justify-between">
            <span>Complimentary gift wrap on orders above ₹999</span><a href="pages/track.html">Track
                Order</a>
        </div>
    </div>
    <header class="site-header">
        <div class="container-max header-row">
            <a href="index.html" class="brand image-brand" aria-label="Gifts and Wraps home"><img
                    src="assets/users/images/gifts-and-wraps-logo.png" alt="Gifts and Wraps" /></a>
            <form class="search-form" action="pages/products.html">
                <input name="q" aria-label="Search gifts"
                    placeholder="Search gifts, hampers, flowers..." /><button aria-label="Search">⌕</button>
            </form>
            <div class="header-actions">
                @auth
                    <div class="dropdown">
                        <button class="btn btn-outline-custom dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fa-solid fa-user me-1"></i> {{ auth()->user()->name }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end shadow">
                            <li><a class="dropdown-item" href="{{ route('dashboard') }}"><i class="fa-solid fa-gauge me-2"></i> Dashboard</a></li>
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="fa-solid fa-id-card me-2"></i> Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" data-account-link>♙<small>Login</small></a>
                    <a href="{{ route('register') }}" data-account-link>♙<small>Register</small></a>
                @endauth

                <a href="pages/wishlist.html" class="counter-wrap">♡<b data-wish-count>0</b></a>
                <a href="pages/cart.html" class="counter-wrap">🛍<b data-cart-count>0</b></a>
                <button class="menu-btn" type="button" data-menu-toggle>☰</button>
            </div>
        </div>
        <nav class="main-nav">
            <div class="container-max">
                <a href="pages/products.html">All Gifts</a><a
                    href="pages/products.html?occasion=Birthday">Birthday</a><a
                    href="pages/products.html?occasion=Anniversary">Anniversary</a><a
                    href="pages/products.html?cat=Personalized">Personalized</a><a
                    href="pages/products.html?cat=Hampers">Hampers</a><a
                    href="pages/products.html?cat=Flowers">Flowers</a><a
                    href="pages/products.html?cat=Corporate">Corporate</a><a class="sale"
                    href="pages/products.html?deal=1">Offers</a><a href="pages/contact.html">Contact</a>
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
                    <a class="category-card"
                        href="pages/products.html?cat=Personalized"><span>✨</span><b>Personalized</b></a><a
                        class="category-card" href="pages/products.html?cat=Hampers"><span>🧺</span><b>Hampers</b></a><a
                        class="category-card" href="pages/products.html?cat=Flowers"><span>💐</span><b>Flowers</b></a><a
                        class="category-card"
                        href="pages/products.html?cat=Chocolates"><span>🍫</span><b>Chocolates</b></a><a
                        class="category-card"
                        href="pages/products.html?cat=Corporate"><span>💼</span><b>Corporate</b></a><a
                        class="category-card" href="pages/products.html?cat=Home Decor"><span>🏠</span><b>Home
                            Decor</b></a>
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
                    <article class="product-card reveal" data-id="1" data-name="Personalized Memory Photo Lamp"
                        data-price="1299" data-mrp="1899" data-stock="18"
                        data-image="https://images.unsplash.com/photo-1513506003901-1e6a229e2d15?auto=format&amp;fit=crop&amp;w=900&amp;q=85"
                        data-category="Personalized" data-occasion="Anniversary" data-relation="Couple"
                        data-rating="4.8">
                        <div class="product-image">
                            <a href="pages/products/product-1.html"><img loading="lazy"
                                    src="https://images.unsplash.com/photo-1513506003901-1e6a229e2d15?auto=format&fit=crop&w=900&q=85"
                                    alt="Personalized Memory Photo Lamp" /></a><span
                                class="product-badge">Bestseller</span><button class="wish-btn" type="button"
                                data-action="wishlist" aria-label="Save Personalized Memory Photo Lamp">
                                ♡
                            </button>
                        </div>
                        <div class="product-info">
                            <p class="product-cat">Personalized · Anniversary</p>
                            <a href="pages/products/product-1.html" class="product-name">Personalized Memory Photo
                                Lamp</a>
                            <div class="rating">★ 4.8 <span>(312)</span></div>
                            <div class="price">
                                <b>₹1,299</b><del>₹1,899</del><em>32% off</em>
                            </div>
                            <div class="product-actions">
                                <button class="btn btn-light add-cart-btn" type="button" data-action="add-cart">
                                    Add to cart</button><button class="btn btn-primary buy-btn" type="button"
                                    data-action="buy-now">
                                    Buy now
                                </button>
                            </div>
                        </div>
                    </article>
                    <article class="product-card reveal" data-id="2" data-name="Royal Celebration Gift Hamper"
                        data-price="1899" data-mrp="2699" data-stock="12"
                        data-image="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&amp;fit=crop&amp;w=900&amp;q=85"
                        data-category="Hampers" data-occasion="Birthday" data-relation="Her" data-rating="4.7">
                        <div class="product-image">
                            <a href="pages/products/product-2.html"><img loading="lazy"
                                    src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=900&q=85"
                                    alt="Royal Celebration Gift Hamper" /></a><span
                                class="product-badge">Premium</span><button class="wish-btn" type="button"
                                data-action="wishlist" aria-label="Save Royal Celebration Gift Hamper">
                                ♡
                            </button>
                        </div>
                        <div class="product-info">
                            <p class="product-cat">Hampers · Birthday</p>
                            <a href="pages/products/product-2.html" class="product-name">Royal Celebration Gift
                                Hamper</a>
                            <div class="rating">★ 4.7 <span>(221)</span></div>
                            <div class="price">
                                <b>₹1,899</b><del>₹2,699</del><em>30% off</em>
                            </div>
                            <div class="product-actions">
                                <button class="btn btn-light add-cart-btn" type="button" data-action="add-cart">
                                    Add to cart</button><button class="btn btn-primary buy-btn" type="button"
                                    data-action="buy-now">
                                    Buy now
                                </button>
                            </div>
                        </div>
                    </article>
                    <article class="product-card reveal" data-id="3" data-name="Love Story Photo Frame"
                        data-price="899" data-mrp="1299" data-stock="25"
                        data-image="https://images.unsplash.com/photo-1602173574767-37ac01994b2a?auto=format&amp;fit=crop&amp;w=900&amp;q=85"
                        data-category="Personalized" data-occasion="Romantic" data-relation="Couple"
                        data-rating="4.6">
                        <div class="product-image">
                            <a href="pages/products/product-3.html"><img loading="lazy"
                                    src="https://images.unsplash.com/photo-1602173574767-37ac01994b2a?auto=format&fit=crop&w=900&q=85"
                                    alt="Love Story Photo Frame" /></a><span
                                class="product-badge">Personalize</span><button class="wish-btn" type="button"
                                data-action="wishlist" aria-label="Save Love Story Photo Frame">
                                ♡
                            </button>
                        </div>
                        <div class="product-info">
                            <p class="product-cat">Personalized · Romantic</p>
                            <a href="pages/products/product-3.html" class="product-name">Love Story Photo Frame</a>
                            <div class="rating">★ 4.6 <span>(178)</span></div>
                            <div class="price">
                                <b>₹899</b><del>₹1,299</del><em>31% off</em>
                            </div>
                            <div class="product-actions">
                                <button class="btn btn-light add-cart-btn" type="button" data-action="add-cart">
                                    Add to cart</button><button class="btn btn-primary buy-btn" type="button"
                                    data-action="buy-now">
                                    Buy now
                                </button>
                            </div>
                        </div>
                    </article>
                    <article class="product-card reveal" data-id="4" data-name="Artisan Chocolate Celebration Box"
                        data-price="749" data-mrp="999" data-stock="40"
                        data-image="https://images.unsplash.com/photo-1549007994-cb92caebd54b?auto=format&amp;fit=crop&amp;w=900&amp;q=85"
                        data-category="Chocolates" data-occasion="Congratulations" data-relation="Friend"
                        data-rating="4.5">
                        <div class="product-image">
                            <a href="pages/products/product-4.html"><img loading="lazy"
                                    src="https://images.unsplash.com/photo-1549007994-cb92caebd54b?auto=format&fit=crop&w=900&q=85"
                                    alt="Artisan Chocolate Celebration Box" /></a><span class="product-badge">Sweet
                                Deal</span><button class="wish-btn" type="button" data-action="wishlist"
                                aria-label="Save Artisan Chocolate Celebration Box">
                                ♡
                            </button>
                        </div>
                        <div class="product-info">
                            <p class="product-cat">Chocolates · Congratulations</p>
                            <a href="pages/products/product-4.html" class="product-name">Artisan Chocolate Celebration
                                Box</a>
                            <div class="rating">★ 4.5 <span>(142)</span></div>
                            <div class="price">
                                <b>₹749</b><del>₹999</del><em>25% off</em>
                            </div>
                            <div class="product-actions">
                                <button class="btn btn-light add-cart-btn" type="button" data-action="add-cart">
                                    Add to cart</button><button class="btn btn-primary buy-btn" type="button"
                                    data-action="buy-now">
                                    Buy now
                                </button>
                            </div>
                        </div>
                    </article>
                    <article class="product-card reveal" data-id="5" data-name="Custom Spotify Acrylic Plaque"
                        data-price="999" data-mrp="1499" data-stock="20"
                        data-image="https://images.unsplash.com/photo-1516280440614-37939bbacd81?auto=format&amp;fit=crop&amp;w=900&amp;q=85"
                        data-category="Personalized" data-occasion="Anniversary" data-relation="Couple"
                        data-rating="4.9">
                        <div class="product-image">
                            <a href="pages/products/product-5.html"><img loading="lazy"
                                    src="https://images.unsplash.com/photo-1516280440614-37939bbacd81?auto=format&fit=crop&w=900&q=85"
                                    alt="Custom Spotify Acrylic Plaque" /></a><span
                                class="product-badge">Trending</span><button class="wish-btn" type="button"
                                data-action="wishlist" aria-label="Save Custom Spotify Acrylic Plaque">
                                ♡
                            </button>
                        </div>
                        <div class="product-info">
                            <p class="product-cat">Personalized · Anniversary</p>
                            <a href="pages/products/product-5.html" class="product-name">Custom Spotify Acrylic
                                Plaque</a>
                            <div class="rating">★ 4.9 <span>(421)</span></div>
                            <div class="price">
                                <b>₹999</b><del>₹1,499</del><em>33% off</em>
                            </div>
                            <div class="product-actions">
                                <button class="btn btn-light add-cart-btn" type="button" data-action="add-cart">
                                    Add to cart</button><button class="btn btn-primary buy-btn" type="button"
                                    data-action="buy-now">
                                    Buy now
                                </button>
                            </div>
                        </div>
                    </article>
                    <article class="product-card reveal" data-id="6" data-name="Relax &amp; Rejuvenate Spa Hamper"
                        data-price="1399" data-mrp="1999" data-stock="15"
                        data-image="https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&amp;fit=crop&amp;w=900&amp;q=85"
                        data-category="Wellness" data-occasion="Thank You" data-relation="Her" data-rating="4.7">
                        <div class="product-image">
                            <a href="pages/products/product-6.html"><img loading="lazy"
                                    src="https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=900&q=85"
                                    alt="Relax &amp; Rejuvenate Spa Hamper" /></a><span class="product-badge">Self
                                Care</span><button class="wish-btn" type="button" data-action="wishlist"
                                aria-label="Save Relax &amp; Rejuvenate Spa Hamper">
                                ♡
                            </button>
                        </div>
                        <div class="product-info">
                            <p class="product-cat">Wellness · Thank You</p>
                            <a href="pages/products/product-6.html" class="product-name">Relax & Rejuvenate Spa
                                Hamper</a>
                            <div class="rating">★ 4.7 <span>(97)</span></div>
                            <div class="price">
                                <b>₹1,399</b><del>₹1,999</del><em>30% off</em>
                            </div>
                            <div class="product-actions">
                                <button class="btn btn-light add-cart-btn" type="button" data-action="add-cart">
                                    Add to cart</button><button class="btn btn-primary buy-btn" type="button"
                                    data-action="buy-now">
                                    Buy now
                                </button>
                            </div>
                        </div>
                    </article>
                    <article class="product-card reveal" data-id="7" data-name="Minimal Golden Desk Clock"
                        data-price="1199" data-mrp="1699" data-stock="11"
                        data-image="https://images.unsplash.com/photo-1507646227500-4d389b0012be?auto=format&amp;fit=crop&amp;w=900&amp;q=85"
                        data-category="Home Decor" data-occasion="Housewarming" data-relation="Colleague"
                        data-rating="4.4">
                        <div class="product-image">
                            <a href="pages/products/product-7.html"><img loading="lazy"
                                    src="https://images.unsplash.com/photo-1507646227500-4d389b0012be?auto=format&fit=crop&w=900&q=85"
                                    alt="Minimal Golden Desk Clock" /></a><span
                                class="product-badge">New</span><button class="wish-btn" type="button"
                                data-action="wishlist" aria-label="Save Minimal Golden Desk Clock">
                                ♡
                            </button>
                        </div>
                        <div class="product-info">
                            <p class="product-cat">Home Decor · Housewarming</p>
                            <a href="pages/products/product-7.html" class="product-name">Minimal Golden Desk Clock</a>
                            <div class="rating">★ 4.4 <span>(86)</span></div>
                            <div class="price">
                                <b>₹1,199</b><del>₹1,699</del><em>29% off</em>
                            </div>
                            <div class="product-actions">
                                <button class="btn btn-light add-cart-btn" type="button" data-action="add-cart">
                                    Add to cart</button><button class="btn btn-primary buy-btn" type="button"
                                    data-action="buy-now">
                                    Buy now
                                </button>
                            </div>
                        </div>
                    </article>
                    <article class="product-card reveal" data-id="8" data-name="Forever Bloom Flower Box"
                        data-price="1099" data-mrp="1599" data-stock="14"
                        data-image="https://images.unsplash.com/photo-1518895949257-7621c3c786d7?auto=format&amp;fit=crop&amp;w=900&amp;q=85"
                        data-category="Flowers" data-occasion="Romantic" data-relation="Her" data-rating="4.6">
                        <div class="product-image">
                            <a href="pages/products/product-8.html"><img loading="lazy"
                                    src="https://images.unsplash.com/photo-1518895949257-7621c3c786d7?auto=format&fit=crop&w=900&q=85"
                                    alt="Forever Bloom Flower Box" /></a><span
                                class="product-badge">Romantic</span><button class="wish-btn" type="button"
                                data-action="wishlist" aria-label="Save Forever Bloom Flower Box">
                                ♡
                            </button>
                        </div>
                        <div class="product-info">
                            <p class="product-cat">Flowers · Romantic</p>
                            <a href="pages/products/product-8.html" class="product-name">Forever Bloom Flower Box</a>
                            <div class="rating">★ 4.6 <span>(133)</span></div>
                            <div class="price">
                                <b>₹1,099</b><del>₹1,599</del><em>35% off</em>
                            </div>
                            <div class="product-actions">
                                <button class="btn btn-light add-cart-btn" type="button" data-action="add-cart">
                                    Add to cart</button><button class="btn btn-primary buy-btn" type="button"
                                    data-action="buy-now">
                                    Buy now
                                </button>
                            </div>
                        </div>
                    </article>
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
        <div class="copyright">© 2026 Gifts and Wraps. All rights reserved.</div>
    </footer>
    {{-- End Footer --}}
    <script src="assets/users/js/app.js"></script>
</body>

</html>
