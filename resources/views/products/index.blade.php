<!doctype html>
<html>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Shop Gifts | Gifts and Wraps</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="assets/users/css/style.css" />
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
        <section class="page-hero">
            <div class="container-max">
                <div class="eyebrow" id="collection-label">Curated collections</div>
                <h1 class="page-title" id="collection-title">
                    Find a gift they’ll remember
                </h1>
                <p style="color: var(--muted)">
                    Search, filter and sort premium gifts for every person and occasion.
                </p>
            </div>
        </section>
        <section class="page-wrap">
            <div class="container-max">
                <div class="toolbar">
                    <div class="filters" id="filters">
                        <button type="button" class="chip" data-filter-cat="All">
                            All</button><button type="button" class="chip" data-filter-cat="Chocolates">
                            Chocolates</button><button type="button" class="chip" data-filter-cat="Corporate">
                            Corporate</button><button type="button" class="chip" data-filter-cat="Cushions">
                            Cushions</button><button type="button" class="chip" data-filter-cat="Flowers">
                            Flowers</button><button type="button" class="chip" data-filter-cat="For Him">
                            For Him</button><button type="button" class="chip" data-filter-cat="Hampers">
                            Hampers</button><button type="button" class="chip" data-filter-cat="Home Decor">
                            Home Decor</button><button type="button" class="chip" data-filter-cat="Jewellery">
                            Jewellery</button><button type="button" class="chip" data-filter-cat="Personalized">
                            Personalized</button><button type="button" class="chip"
                            data-filter-cat="Surprise Gifts">
                            Surprise Gifts</button><button type="button" class="chip" data-filter-cat="Wellness">
                            Wellness
                        </button>
                    </div>
                    <select id="sort" class="form-control" style="max-width: 220px">
                        <option value="recommended">Recommended</option>
                        <option value="low">Price: Low to High</option>
                        <option value="high">Price: High to Low</option>
                        <option value="rating">Highest Rated</option>
                        <option value="discount">Maximum Discount</option>
                    </select>
                </div>

                <form action="{{ route('products.index') }}" method="GET" class="d-flex justify-content-md-end gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control bg-dark border-secondary text-light" placeholder="Search product name..." style="max-width: 280px;">
                    <button type="submit" class="btn btn-gradient">Filter</button>
                </form>

                <p id="result-count" class="result-count"></p>
                <div id="product-grid" class="product-grid">
                    

                    @forelse($products as $product)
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
                                    <img loading="lazy" src="https://via.placeholder.com/900" alt="{{ $product->name }}">
                                @endif
                                {{-- </a> --}}
                                @if ($product->sale_price)
                                    <span class="product-badge">Sale</span>
                                @endif
                                @if($product->category)
                                    <span class="position-absolute top-0 end-0 m-3 badge-custom">{{ $product->category->name }}</span>
                                @endif
                                <button class="wish-btn" type="button" data-action="wishlist" aria-label="Save {{ $product->name }}">♡</button>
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
                                    <h5 class="text-light fw-bold mb-2">
                                        <a href="{{ route('products.show', $product->slug) }}" class="text-light text-decoration-none hover-pink">{{ $product->name }}</a>
                                    </h5>
                                    <p class="text-muted small mb-3 flex-grow-1">{{ Str::limit($product->description, 80) }}</p>

                                    <span class="price-text">₹{{ number_format($product->effective_price, 2) }}</span>
                                    @if($product->sale_price)
                                        <span class="price-sale">₹{{ number_format($product->price, 2) }}</span>
                                    @endif

                                    <h1 class="text-light fw-bold mb-2">{{ $product->name }}</h1>
                                    <a href="{{ route('products.show', $product->slug) }}" class="btn btn-outline-custom btn-sm">Details</a>
                                    <form action="{{ route('cart.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn btn-gradient btn-sm">
                                            <i class="fa-solid fa-cart-plus me-1"></i> Add
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="text-center">No Products Found</div>
                    @endforelse
                </div>

                <!-- Pagination -->
                <div class="mt-5 d-flex justify-content-center">
                    {{ $products->withQueryString()->links() }}
                </div>

                <div id="no-results" class="empty-state" hidden>
                    <span>🎁</span>
                    <h2>No gifts found</h2>
                    <p>Try another search or category.</p>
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

    <script src="assets/users/js/app.js"></script>
    <script src="assets/users/js/catalog.js"></script>
</body>

</html>
