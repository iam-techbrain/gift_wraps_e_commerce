<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-PPDCMHGJ');</script>
    <!-- End Google Tag Manager -->

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Gift Wraps | Premium Wrapping & Accessories')</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS CDN & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #ec4899;
            --primary-hover: #db2777;
            --secondary: #8b5cf6;
            --accent: #f59e0b;
            --dark-bg: #0f172a;
            --card-bg: #1e293b;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --glass-bg: rgba(30, 41, 59, 0.85);
            --border-glow: rgba(236, 72, 153, 0.25);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #0b0f19;
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        /* Glassmorphism Navbar */
        .navbar-custom {
            background: var(--glass-bg);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            background: linear-gradient(135deg, #ec4899, #8b5cf6, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-link {
            color: #cbd5e1 !important;
            font-weight: 500;
            margin: 0 6px;
            transition: all 0.3s ease;
        }

        .nav-link:hover, .nav-link.active {
            color: #ec4899 !important;
            transform: translateY(-1px);
        }

        /* Hero Banner */
        .hero-section {
            background: radial-gradient(circle at top right, rgba(236, 72, 153, 0.15), transparent 50%),
                        radial-gradient(circle at bottom left, rgba(139, 92, 246, 0.15), transparent 50%);
            padding: 80px 0 60px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        /* Custom Cards */
        .glass-card {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
        }

        .glass-card:hover {
            transform: translateY(-6px);
            border-color: rgba(236, 72, 153, 0.4);
            box-shadow: 0 12px 30px rgba(236, 72, 153, 0.15);
        }

        .btn-gradient {
            background: linear-gradient(135deg, #ec4899, #8b5cf6);
            color: #fff;
            border: none;
            font-weight: 600;
            border-radius: 12px;
            padding: 10px 24px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(236, 72, 153, 0.3);
        }

        .btn-gradient:hover {
            background: linear-gradient(135deg, #db2777, #7c3aed);
            color: #fff;
            box-shadow: 0 6px 20px rgba(236, 72, 153, 0.5);
            transform: translateY(-2px);
        }

        .btn-outline-custom {
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #f8fafc;
            border-radius: 12px;
            padding: 9px 20px;
            transition: all 0.3s ease;
        }

        .btn-outline-custom:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            border-color: rgba(255, 255, 255, 0.4);
        }

        .badge-custom {
            background: rgba(236, 72, 153, 0.2);
            color: #f472b6;
            border: 1px solid rgba(236, 72, 153, 0.3);
            border-radius: 20px;
            padding: 6px 14px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .badge-cart {
            position: absolute;
            top: -5px;
            right: -8px;
            background: #ec4899;
            color: white;
            border-radius: 50%;
            padding: 2px 7px;
            font-size: 0.75rem;
            font-weight: 700;
        }

        /* Footer */
        footer {
            margin-top: auto;
            background: #090d16;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            padding: 40px 0 20px 0;
        }

        .price-text {
            color: #f472b6;
            font-weight: 700;
            font-size: 1.25rem;
        }

        .price-sale {
            color: #94a3b8;
            text-decoration: line-through;
            font-size: 0.95rem;
            margin-left: 6px;
        }
    </style>
    @yield('styles')
</head>
<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PPDCMHGJ"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

    <!-- Header / Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top navbar-custom">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                <i class="fa-solid fa-gift text-pink-500"></i>
                <span>GiftWraps</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            <i class="fa-solid fa-house me-1"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                            <i class="fa-solid fa-boxes-stacked me-1"></i> Products
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">
                            <i class="fa-solid fa-layer-group me-1"></i> Categories
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('orders.*') && !request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('orders.index') }}">
                            <i class="fa-solid fa-receipt me-1"></i> My Orders
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">
                            <i class="fa-solid fa-boxes-packing me-1 text-purple-400"></i> Manage Orders
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">
                            <i class="fa-solid fa-chart-line me-1 text-pink-400"></i> Reports
                        </a>
                    </li>
                </ul>

                <!-- Search Bar -->
                <form action="{{ route('products.index') }}" method="GET" class="d-flex me-3">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control bg-dark border-secondary text-light" placeholder="Search wraps, ribbons..." value="{{ request('search') }}" style="border-radius: 10px 0 0 10px;">
                        <button class="btn btn-outline-secondary" type="submit" style="border-radius: 0 10px 10px 0;">
                            <i class="fa-solid fa-magnifying-glass text-light"></i>
                        </button>
                    </div>
                </form>

                <!-- Right Actions -->
                <div class="d-flex align-items-center gap-3">
                    @php
                        $cartCount = 0;
                        if (auth()->check()) {
                            $cartCount = \App\Models\CartItem::where('user_id', auth()->id())->sum('quantity');
                        } else {
                            $cartCount = \App\Models\CartItem::where('session_id', session()->getId())->sum('quantity');
                        }
                    @endphp
                    
                    <a href="{{ route('cart.index') }}" class="btn btn-outline-custom position-relative">
                        <i class="fa-solid fa-shopping-bag me-1"></i> Cart
                        @if($cartCount > 0)
                            <span class="badge-cart">{{ $cartCount }}</span>
                        @endif
                    </a>

                    @auth
                        <div class="dropdown">
                            <button class="btn btn-outline-custom dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="fa-solid fa-user me-1"></i> {{ auth()->user()->name }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end shadow">
                                <li><a class="dropdown-item" href="{{ route('admin.orders.index') }}"><i class="fa-solid fa-boxes-packing me-2 text-purple-400"></i> Manage Orders</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.reports.index') }}"><i class="fa-solid fa-chart-line me-2 text-pink-400"></i> Admin Reports</a></li>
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
                        <a href="{{ route('login') }}" class="btn btn-outline-custom">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-gradient">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    <div class="container mt-3">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show bg-emerald-900 border-emerald-600 text-emerald-200" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show bg-rose-900 border-rose-600 text-rose-200" role="alert">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <!-- Main Content Body -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row g-4 mb-4">
                <div class="col-lg-4">
                    <h5 class="navbar-brand mb-3">GiftWraps</h5>
                    <p class="text-muted">Transform every gift into an unforgettable masterpiece with our handcrafted luxury wrapping paper, personalized ribbons, and gift boxes.</p>
                </div>
                <div class="col-lg-2 col-6">
                    <h6 class="text-light mb-3 font-semibold">Quick Links</h6>
                    <ul class="list-unstyled text-muted">
                        <li class="mb-2"><a href="{{ route('home') }}" class="text-decoration-none text-muted">Home</a></li>
                        <li class="mb-2"><a href="{{ route('products.index') }}" class="text-decoration-none text-muted">Shop All</a></li>
                        <li class="mb-2"><a href="{{ route('categories.index') }}" class="text-decoration-none text-muted">Categories</a></li>
                        <li class="mb-2"><a href="{{ route('cart.index') }}" class="text-decoration-none text-muted">Cart</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-6">
                    <h6 class="text-light mb-3 font-semibold">Customer Support</h6>
                    <ul class="list-unstyled text-muted">
                        <li class="mb-2"><i class="fa-solid fa-truck me-2 text-pink-500"></i> Fast Shipping</li>
                        <li class="mb-2"><i class="fa-solid fa-headset me-2 text-purple-500"></i> 24/7 Support</li>
                        <li class="mb-2"><i class="fa-solid fa-shield-halved me-2 text-amber-500"></i> Secure Checkout</li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h6 class="text-light mb-3 font-semibold">Newsletter</h6>
                    <p class="text-muted small">Subscribe to get special discounts and gift wrap ideas.</p>
                    <div class="input-group">
                        <input type="email" class="form-control bg-dark border-secondary text-light" placeholder="Your email">
                        <button class="btn btn-gradient" type="button">Join</button>
                    </div>
                </div>
            </div>
            <hr class="border-secondary opacity-25">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center pt-2">
                <p class="text-muted small mb-0">&copy; {{ date('Y') }} GiftWraps E-Commerce. All rights reserved.</p>
                <div class="d-flex gap-3 text-muted">
                    <i class="fa-brands fa-cc-visa fa-xl"></i>
                    <i class="fa-brands fa-cc-mastercard fa-xl"></i>
                    <i class="fa-brands fa-cc-paypal fa-xl"></i>
                    <i class="fa-brands fa-stripe fa-xl"></i>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
