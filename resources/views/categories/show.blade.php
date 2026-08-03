<!doctype html>
<html>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>{{ $category->name }} | Gifts and Wraps</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('assets/users/css/style.css') }}" />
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
    </style>
</head>

<body>
    {{-- Start Header --}}
    <div class="offer-bar">
        <div class="container-max flex justify-between">
            <span>Complimentary gift wrap on orders above ₹999</span>
            <a href="{{ route('orders.index') }}">Track Order</a>
        </div>
    </div>
    <header class="site-header">
        <div class="container-max header-row">
            <a href="{{ route('home') }}" class="brand image-brand" aria-label="Gifts and Wraps home">
                <img src="{{ asset('assets/users/images/gifts-and-wraps-logo.png') }}" alt="Gifts and Wraps" />
            </a>
            <form class="search-form" action="{{ route('products.index') }}" method="GET">
                <input name="search" aria-label="Search gifts" value="{{ request('search') }}"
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

                <a href="javascript:void(0);" class="counter-wrap">♡<b data-wish-count>0</b></a>
                <a href="{{ route('cart.index') }}" class="counter-wrap">🛍
                    <b>
                        @php
                            $cartCount = 0;
                            if (auth()->check()) {
                                $cartCount = \App\Models\CartItem::where('user_id', auth()->id())->sum('quantity');
                            } else {
                                $cartCount = \App\Models\CartItem::where('session_id', session()->getId())->sum('quantity');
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
                <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">Products</a>
                <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">Categories</a>
                <a class="nav-link {{ request()->routeIs('orders.*') && !request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('orders.index') }}">My Orders</a>
                <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">Manage Orders</a>
                <a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">Reports</a>
            </div>
        </nav>
    </header>
    {{-- End Header --}}

    <main>
        <section class="page-hero">
            <div class="container-max">
                <div class="mb-2">
                    <a href="{{ route('categories.index') }}" class="text-pink-400 text-decoration-none small fw-semibold">
                        <i class="fa-solid fa-arrow-left me-1"></i> Back to Categories
                    </a>
                </div>
                <div class="eyebrow" id="collection-label">Category Details</div>
                <h1 class="page-title" id="collection-title">
                    {{ $category->name }}
                </h1>
                <p style="color: var(--muted)">
                    {{ $category->description ?? 'Explore all handcrafted and premium products in this collection.' }}
                </p>
            </div>
        </section>

        <section class="page-wrap">
            <div class="container-max">
                <div class="product-grid">
                    @forelse($category->products as $product)
                        <article class="product-card reveal" data-id="{{ $product->id }}">
                            <div class="product-image">
                                <a href="{{ route('products.show', $product->slug ?? $product->id) }}">
                                    @if($product->image)
                                        <img loading="lazy" src="{{ $product->image }}" alt="{{ $product->name }}" />
                                    @else
                                        <img loading="lazy" src="https://via.placeholder.com/900" alt="{{ $product->name }}" />
                                    @endif
                                </a>
                                @if($product->sale_price)
                                    <span class="product-badge">Sale</span>
                                @endif
                                <button class="wish-btn" type="button" data-action="wishlist">♡</button>
                            </div>
                            <div class="product-info">
                                <p class="product-cat">{{ $category->name }}</p>
                                <a href="{{ route('products.show', $product->slug ?? $product->id) }}" class="product-name">
                                    {{ $product->name }}
                                </a>
                                <div class="rating">★ 4.8 <span>({{ $product->reviews->count() ?? 0 }})</span></div>
                                <div class="price">
                                    <b>₹{{ number_format($product->effective_price) }}</b>
                                    @if($product->sale_price)
                                        <del>₹{{ number_format($product->price) }}</del>
                                        <em>{{ round((($product->price - $product->sale_price) / $product->price) * 100) }}% off</em>
                                    @endif
                                </div>
                                <div class="product-actions d-flex gap-2 mt-3">
                                    <a href="{{ route('products.show', $product->slug ?? $product->id) }}" class="btn btn-outline-custom btn-sm flex-grow-1 text-center" style="text-decoration:none;">
                                        View Details
                                    </a>
                                    <form action="{{ route('cart.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn btn-gradient btn-sm">
                                            <i class="fa-solid fa-cart-plus"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="empty-state text-center w-100 py-5">
                            <span>🎁</span>
                            <h2>No products in {{ $category->name }}</h2>
                            <p>Check back soon for new arrivals!</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
    </main>

    {{-- Start Footer --}}
    <footer>
        <div class="container-max footer-grid">
            <div>
                <a class="brand image-brand footer-image-brand" href="{{ route('home') }}">
                    <img src="{{ asset('assets/users/images/gifts-and-wraps-logo.png') }}" alt="Gifts and Wraps" />
                </a>
                <p>Beautiful gifts for beautiful moments—curated, personalized and delivered with care.</p>
            </div>
            <div>
                <h4>Explore</h4>
                <a href="{{ route('products.index') }}">All Gifts</a>
                <a href="{{ route('categories.index') }}">Categories</a>
            </div>
            <div>
                <h4>Customer Care</h4>
                <a href="{{ route('orders.index') }}">My Orders</a>
            </div>
            <div>
                <h4>Stay in the loop</h4>
                <p>Get gift ideas and exclusive offers.</p>
                <form data-newsletter class="newsletter">
                    <input required type="email" placeholder="Email address" />
                    <button type="submit">Join</button>
                </form>
            </div>
        </div>
        <div class="copyright">© 2026 Gifts and Wraps. All rights reserved.</div>
    </footer>
    {{-- End Footer --}}

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/users/js/app.js') }}"></script>
</body>

</html>
