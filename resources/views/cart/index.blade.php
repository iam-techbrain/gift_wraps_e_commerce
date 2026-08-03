<!doctype html>
<html>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <meta name="description" content="Review your Gifts and Wraps shopping cart" />
    <title>Cart | Gifts and Wraps</title>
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

        .cart-item {
            display: flex;
            gap: 16px;
            align-items: center;
            padding: 16px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .cart-item img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 12px;
        }

        .cart-item-info {
            flex-grow: 1;
        }

        .cart-item-price {
            text-align: right;
        }

        .remove-btn {
            background: transparent;
            border: none;
            color: #ef4444;
            font-size: 0.85rem;
            cursor: pointer;
            padding: 4px 0;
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
                <div class="eyebrow">Your selections</div>
                <h1 class="page-title">Shopping cart</h1>
            </div>
        </section>

        <section class="page-wrap">
            <div class="container-max cart-grid">
                <!-- Cart Items List Panel -->
                <div class="panel" id="cart-list">
                    @if($cartItems->count() > 0)
                        <h2 style="margin-bottom:20px" class="text-light fw-bold">Your gifts</h2>
                        @foreach($cartItems as $item)
                            <div class="cart-item">
                                <a href="{{ route('products.show', $item->product->slug ?? $item->product_id) }}">
                                    @if($item->product && $item->product->image)
                                        <img src="{{ $item->product->image }}" alt="{{ $item->product->name }}" />
                                    @else
                                        <img src="https://via.placeholder.com/900" alt="Product" />
                                    @endif
                                </a>

                                <div class="cart-item-info ms-3">
                                    <a href="{{ route('products.show', $item->product->slug ?? $item->product_id) }}" class="text-light fw-bold text-decoration-none">
                                        {{ $item->product->name ?? 'Gift Product' }}
                                    </a>
                                    <p class="text-muted small mb-2">
                                        @if($item->custom_note)
                                            Personalization: <span class="text-pink-400">{{ $item->custom_note }}</span>
                                        @else
                                            Category: {{ $item->product->category->name ?? 'Gift' }}
                                        @endif
                                    </p>

                                    <!-- Quantity Update Controls -->
                                    <div class="d-flex align-items-center gap-2">
                                        <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-inline-flex align-items-center">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="quantity" value="{{ max(1, $item->quantity - 1) }}">
                                            <button type="submit" class="btn btn-sm btn-outline-secondary py-0 px-2 text-light" {{ $item->quantity <= 1 ? 'disabled' : '' }}>−</button>
                                        </form>

                                        <span class="text-light fw-bold px-2">{{ $item->quantity }}</span>

                                        <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-inline-flex align-items-center">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="quantity" value="{{ $item->quantity + 1 }}">
                                            <button type="submit" class="btn btn-sm btn-outline-secondary py-0 px-2 text-light">+</button>
                                        </form>
                                    </div>
                                </div>

                                <div class="cart-item-price">
                                    <b class="text-pink-400 fs-5">₹{{ number_format($item->subtotal, 2) }}</b>
                                    <div>
                                        <form action="{{ route('cart.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Remove item from cart?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="remove-btn">
                                                <i class="fa-solid fa-trash me-1"></i> Remove
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <div class="mt-4 text-end">
                            <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Clear entire cart?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    <i class="fa-solid fa-trash-can me-1"></i> Clear Cart
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="empty-state text-center py-5">
                            <span class="fs-1">🛍️</span>
                            <h2 class="text-light mt-3">Your cart is empty</h2>
                            <p class="text-muted mb-4">Discover something thoughtful for someone special.</p>
                            <a class="btn btn-primary px-4 py-2" href="{{ route('products.index') }}">Start Shopping</a>
                        </div>
                    @endif
                </div>

                <!-- Order Summary Sidebar -->
                <aside class="panel" id="summary">
                    <h2 class="text-light fw-bold mb-4">Order summary</h2>
                    @if($cartItems->count() > 0)
                        @php
                            $subtotal = $total;
                            $shipping = $subtotal >= 999 ? 0 : 99;
                            $grandTotal = $subtotal + $shipping;
                        @endphp
                        <div class="summary-line d-flex justify-content-between text-slate-300 mb-2">
                            <span>Subtotal</span>
                            <b>₹{{ number_format($subtotal, 2) }}</b>
                        </div>
                        <div class="summary-line d-flex justify-content-between text-slate-300 mb-2">
                            <span>Shipping</span>
                            <b>{{ $shipping == 0 ? 'FREE' : '₹' . number_format($shipping, 2) }}</b>
                        </div>
                        <div class="summary-line d-flex justify-content-between text-slate-300 mb-3">
                            <span>Gift wrap</span>
                            <b class="text-emerald-400">Complimentary</b>
                        </div>
                        <hr class="border-secondary opacity-25">
                        <div class="summary-line summary-total d-flex justify-content-between align-items-center mb-4">
                            <span class="fs-5 text-light fw-bold">Total</span>
                            <b class="fs-4 text-pink-400">₹{{ number_format($grandTotal, 2) }}</b>
                        </div>

                        <!-- Place Order / Checkout Modal Form -->
                        <button type="button" class="btn btn-primary w-100 mb-2 py-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#checkoutModal">
                            Proceed to Checkout <i class="fa-solid fa-credit-card ms-1"></i>
                        </button>
                        <a class="btn btn-outline-custom w-100 py-2 text-center" href="{{ route('products.index') }}">
                            Continue Shopping
                        </a>
                    @else
                        <p style="color:var(--muted)">Add a gift to see your total.</p>
                        <a class="btn btn-primary w-100 mt-3 py-2" href="{{ route('products.index') }}">Browse Gifts</a>
                    @endif
                </aside>
            </div>
        </section>
    </main>

    <!-- Checkout Modal -->
    @if($cartItems->count() > 0)
        <div class="modal fade" id="checkoutModal" tabindex="-1" aria-labelledby="checkoutModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content bg-dark text-light border border-secondary">
                    <div class="modal-header border-secondary">
                        <h5 class="modal-title fw-bold" id="checkoutModalLabel"><i class="fa-solid fa-bag-shopping text-pink-400 me-2"></i> Place Your Order</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('orders.store') }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label small text-muted">Full Name</label>
                                <input type="text" name="customer_name" value="{{ auth()->user()?->name ?? '' }}" required class="form-control bg-white text-dark border-0 shadow-sm" style="border-radius: 8px;">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small text-muted">Email Address</label>
                                <input type="email" name="customer_email" value="{{ auth()->user()?->email ?? '' }}" required class="form-control bg-white text-dark border-0 shadow-sm" style="border-radius: 8px;">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small text-muted">Phone Number</label>
                                <input type="text" name="customer_phone" required placeholder="e.g. 9876543210" class="form-control bg-white text-dark border-0 shadow-sm" style="border-radius: 8px;">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small text-muted">Shipping Address</label>
                                <textarea name="shipping_address" required rows="3" placeholder="Enter complete delivery address with PIN code" class="form-control bg-white text-dark border-0 shadow-sm" style="border-radius: 8px;"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small text-muted">Payment Method</label>
                                <select name="payment_method" class="form-select bg-white text-dark border-0 shadow-sm" required style="border-radius: 8px;">
                                    <option value="cod">Cash on Delivery (COD)</option>
                                    <option value="stripe">Online Card Payment (Stripe)</option>
                                    <option value="razorpay">UPI / Razorpay</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small text-muted">Order Notes (Optional)</label>
                                <input type="text" name="notes" placeholder="Special delivery instructions" class="form-control bg-white text-dark border-0 shadow-sm" style="border-radius: 8px;">
                            </div>
                        </div>
                        <div class="modal-footer border-secondary">
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-gradient btn-sm px-4">Confirm & Place Order</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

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
