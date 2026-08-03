<!doctype html>
<html>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <meta name="description" content="Gifts and Wraps order details" />
    <title>Order #{{ $order->order_number }} | Gifts and Wraps</title>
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
                    <a href="{{ route('orders.index') }}" class="text-pink-400 text-decoration-none small fw-semibold">
                        <i class="fa-solid fa-arrow-left me-1"></i> Back to My Orders
                    </a>
                </div>
                <div class="eyebrow">Order Summary</div>
                <h1 class="page-title">Order #{{ $order->order_number }}</h1>
            </div>
        </section>

        <section class="page-wrap">
            <div class="container-max">
                <div class="panel mb-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 border-bottom border-secondary border-opacity-25 pb-4 mb-4">
                        <div>
                            <span class="badge-custom mb-2 d-inline-block">Official Receipt</span>
                            <h3 class="fw-bold text-light mb-1">{{ $order->order_number }}</h3>
                            <p class="text-muted small mb-0">Date: {{ $order->created_at->format('F d, Y - h:i A') }}</p>
                        </div>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <span class="badge bg-{{ $order->order_status == 'delivered' ? 'success' : ($order->order_status == 'cancelled' ? 'danger' : 'warning') }} px-3 py-2 fs-6">
                                Status: {{ ucfirst($order->order_status) }}
                            </span>
                            <span class="badge bg-secondary px-3 py-2 fs-6">
                                Payment: {{ strtoupper($order->payment_status) }} ({{ strtoupper($order->payment_method) }})
                            </span>
                        </div>
                    </div>

                    <div class="row g-4 mb-4">
                        <!-- Customer Info -->
                        <div class="col-md-6">
                            <div class="p-4 rounded-3 bg-dark border border-secondary border-opacity-25 h-100">
                                <h5 class="text-light fw-bold mb-3"><i class="fa-solid fa-user me-2 text-pink-400"></i> Customer & Shipping Details</h5>
                                <p class="text-muted small mb-2"><strong class="text-light">Name:</strong> {{ $order->customer_name }}</p>
                                <p class="text-muted small mb-2"><strong class="text-light">Email:</strong> {{ $order->customer_email }}</p>
                                <p class="text-muted small mb-2"><strong class="text-light">Phone:</strong> {{ $order->customer_phone }}</p>
                                <p class="text-muted small mb-0"><strong class="text-light">Shipping Address:</strong><br>{{ $order->shipping_address }}</p>
                                @if($order->notes)
                                    <p class="text-warning small mt-2 mb-0"><i class="fa-solid fa-circle-info me-1"></i> Note: {{ $order->notes }}</p>
                                @endif
                            </div>
                        </div>

                        <!-- Price Breakdown -->
                        <div class="col-md-6">
                            <div class="p-4 rounded-3 bg-dark border border-secondary border-opacity-25 h-100">
                                <h5 class="text-light fw-bold mb-3"><i class="fa-solid fa-calculator me-2 text-purple-400"></i> Payment Breakdown</h5>
                                <div class="d-flex justify-content-between text-muted mb-2">
                                    <span>Subtotal</span>
                                    <span class="text-light">₹{{ number_format($order->subtotal, 2) }}</span>
                                </div>
                                <div class="d-flex justify-content-between text-muted mb-2">
                                    <span>Tax (5%)</span>
                                    <span class="text-light">₹{{ number_format($order->tax, 2) }}</span>
                                </div>
                                <div class="d-flex justify-content-between text-muted mb-3">
                                    <span>Shipping</span>
                                    <span class="text-light">₹{{ number_format($order->shipping_cost, 2) }}</span>
                                </div>
                                <hr class="border-secondary opacity-25">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold text-light fs-5">Total Paid</span>
                                    <span class="fw-bold text-pink-400 fs-4">₹{{ number_format($order->total_amount, 2) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Items Table -->
                    <h5 class="fw-bold text-light mb-3">Purchased Gift Items</h5>
                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle mb-0">
                            <thead class="table-secondary">
                                <tr>
                                    <th>Item Name</th>
                                    <th class="text-center">Unit Price</th>
                                    <th class="text-center">Quantity</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                    <tr>
                                        <td>
                                            <strong class="text-light">{{ $item->product_name }}</strong>
                                        </td>
                                        <td class="text-center text-muted">₹{{ number_format($item->unit_price, 2) }}</td>
                                        <td class="text-center text-light font-semibold">{{ $item->quantity }}</td>
                                        <td class="text-end text-pink-400 fw-bold">₹{{ number_format($item->subtotal, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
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
