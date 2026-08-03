<!doctype html>
<html>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>My Wishlist | Gifts and Wraps</title>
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
                <input name="q" aria-label="Search gifts" value="{{ request('q') }}"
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

                <a href="{{ route('wishlist.index') }}" class="counter-wrap" title="My Wishlist">♡
                    <b>
                        @php
                            $wishCount = 0;
                            if (auth()->check()) {
                                $wishCount = \App\Models\Wishlist::where('user_id', auth()->id())->count();
                            } else {
                                $wishCount = \App\Models\Wishlist::where('session_id', session()->getId())->count();
                            }
                        @endphp
                        @if ($wishCount > 0)
                            <span class="badge-cart" data-wish-count>{{ $wishCount }}</span>
                        @endif
                    </b>
                </a>
                <a href="{{ route('cart.index') }}" class="counter-wrap" title="Shopping Cart">🛍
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
                <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">Users & Permissions</a>
            </div>
        </nav>
    </header>
    {{-- End Header --}}

    <main>
        <section class="page-hero">
            <div class="container-max">
                <div class="eyebrow">Saved Favorites</div>
                <h1 class="page-title">My Wishlist</h1>
            </div>
        </section>

        <section class="page-wrap">
            <div class="container-max">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if($wishlists->count() > 0)
                    <div class="row g-4">
                        @foreach($wishlists as $item)
                            @if($item->product)
                                <div class="col-md-6 col-lg-4">
                                    <div class="product-card reveal h-100 d-flex flex-column justify-content-between p-3" style="background: rgba(30,30,40,0.6); border-radius: 16px; border: 1px solid rgba(255,255,255,0.1);">
                                        <div>
                                            <div class="position-relative overflow-hidden rounded-3 mb-3" style="height: 220px;">
                                                <a href="{{ route('products.show', $item->product->id) }}">
                                                    @if($item->product->image)
                                                        <img src="{{ Str::startsWith($item->product->image, 'http') ? $item->product->image : asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-100 h-100 object-cover">
                                                    @else
                                                        <img src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=600&q=80" alt="{{ $item->product->name }}" class="w-100 h-100 object-cover">
                                                    @endif
                                                </a>
                                                <form action="{{ route('wishlist.destroy', $item->id) }}" method="POST" class="position-absolute top-2 right-2">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-dark rounded-circle text-pink-400 p-2 shadow" title="Remove from Wishlist">
                                                        <i class="fa-solid fa-xmark"></i>
                                                    </button>
                                                </form>
                                            </div>
                                            <p class="text-xs text-pink-400 text-uppercase mb-1 fw-bold">{{ $item->product->category->name ?? 'Gift' }}</p>
                                            <h5 class="fw-bold text-light mb-2">
                                                <a href="{{ route('products.show', $item->product->id) }}" class="text-light text-decoration-none">
                                                    {{ $item->product->name }}
                                                </a>
                                            </h5>
                                            <div class="d-flex align-items-center gap-2 mb-3">
                                                <span class="fs-5 fw-bold text-light">₹{{ number_format($item->product->effective_price) }}</span>
                                                @if($item->product->sale_price)
                                                    <del class="text-muted small">₹{{ number_format($item->product->price) }}</del>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="d-flex gap-2 mt-2">
                                            <form action="{{ route('cart.store') }}" method="POST" class="flex-grow-1">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $item->product->id }}">
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" class="btn btn-gradient btn-sm w-100 rounded-pill py-2">
                                                    <i class="fa-solid fa-bag-shopping me-1"></i> Add to Cart
                                                </button>
                                            </form>
                                            <a href="{{ route('products.show', $item->product->id) }}" class="btn btn-outline-custom btn-sm rounded-pill px-3 d-flex align-items-center">
                                                View
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @else
                    <div class="panel text-center py-5">
                        <div class="mb-3 text-pink-400 fs-1">
                            <i class="fa-regular fa-heart"></i>
                        </div>
                        <h4 class="text-light fw-bold">Your Wishlist is Empty</h4>
                        <p class="text-muted mb-4">Save your favorite gifts and luxury hampers here to order anytime.</p>
                        <a href="{{ route('products.index') }}" class="btn btn-gradient px-4 py-2 rounded-pill">
                            Explore Products
                        </a>
                    </div>
                @endif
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
        <div class="copyright text-center py-3">© 2026 Gifts and Wraps. All rights reserved.</div>
    </footer>
    {{-- End Footer --}}

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/users/js/app.js') }}"></script>
</body>

</html>
