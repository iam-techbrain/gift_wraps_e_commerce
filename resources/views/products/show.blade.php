<!doctype html>
<html>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>{{ $product->name }} | Gifts and Wraps</title>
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
        <section class="page-wrap py-4">
            <div class="container-max">
                <!-- Product Detail HTML Section -->
                <div class="product-detail"
                    data-id="{{ $product->id }}"
                    data-name="{{ $product->name }}"
                    data-price="{{ $product->effective_price }}"
                    data-mrp="{{ $product->price }}"
                    data-stock="{{ $product->stock_quantity }}"
                    data-image="{{ $product->image }}"
                    data-category="{{ $product->category->name ?? '' }}">
                    
                    <div class="detail-image">
                        @if($product->image)
                            <img src="{{ $product->image }}" alt="{{ $product->name }}" />
                        @else
                            <img src="https://via.placeholder.com/900" alt="{{ $product->name }}" />
                        @endif
                    </div>

                    <div class="detail-info">
                        <div class="eyebrow">{{ $product->category->name ?? 'Gifts & Wraps' }}</div>
                        <h1>{{ $product->name }}</h1>
                        <div class="rating">★ {{ number_format($product->reviews->avg('rating') ?? 4.8, 1) }} <span>({{ $product->reviews->count() }} reviews)</span></div>
                        
                        <div class="price" style="margin: 20px 0">
                            <b style="font-size: 30px">₹{{ number_format($product->effective_price) }}</b>
                            @if($product->sale_price)
                                <del>₹{{ number_format($product->price) }}</del>
                                <em>{{ round((($product->price - $product->sale_price) / $product->price) * 100) }}% off</em>
                            @endif
                        </div>

                        <p>{{ $product->description ?? 'A creative layered surprise gift filled with memories and luxury packaging.' }}</p>

                        <!-- Pincode Delivery Check -->
                        <div class="panel" style="margin: 22px 0">
                            <b>🚚 Delivery check</b>
                            <div style="display: flex; gap: 10px; margin-top: 12px">
                                <input id="pin" class="form-control" maxlength="6" inputmode="numeric" placeholder="Enter PIN code" />
                                <button type="button" class="btn btn-light" id="check-pin">Check</button>
                            </div>
                            <div id="pin-status" class="small mt-2"></div>
                        </div>

                        <!-- Add to Cart Form -->
                        <form action="{{ route('cart.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            <label class="form-label" style="display: block; margin-top: 15px; color: #e2e8f0;">Personalization name or message</label>
                            <input id="personal" name="custom_note" class="form-control" maxlength="80" placeholder="Type name or special message" />

                            <div class="qty-row" style="margin: 20px 0;">
                                <div class="qty-box">
                                    <button type="button" id="btn-qty-minus">−</button>
                                    <input type="number" id="qty-val" name="quantity" value="1" min="1" max="{{ $product->stock_quantity > 0 ? $product->stock_quantity : 99 }}" style="width: 45px; text-align: center; background: transparent; color: white; border: none; font-weight: bold;" readonly />
                                    <button type="button" id="btn-qty-plus">+</button>
                                </div>
                                <span>{{ $product->stock_quantity }} in stock</span>
                            </div>

                            <div class="hero-actions">
                                <button type="submit" class="btn btn-light" id="detail-add">Add to cart</button>
                                <button type="submit" class="btn btn-primary" id="detail-buy">Buy now</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Related Gifts Section -->
                @if(isset($relatedProducts) && $relatedProducts->count() > 0)
                    <section class="section" style="padding-bottom: 0; margin-top: 50px;">
                        <div class="section-head">
                            <div>
                                <div class="eyebrow">You may also like</div>
                                <h2 class="section-title">Related gifts</h2>
                            </div>
                        </div>

                        <div class="product-grid">
                            @foreach($relatedProducts as $related)
                                <article class="product-card reveal" data-id="{{ $related->id }}">
                                    <div class="product-image">
                                        <a href="{{ route('products.show', $related->slug ?? $related->id) }}">
                                            @if($related->image)
                                                <img loading="lazy" src="{{ $related->image }}" alt="{{ $related->name }}" />
                                            @else
                                                <img loading="lazy" src="https://via.placeholder.com/900" alt="{{ $related->name }}" />
                                            @endif
                                        </a>
                                        @if($related->category)
                                            <span class="product-badge">{{ $related->category->name }}</span>
                                        @endif
                                        <button class="wish-btn" type="button" data-action="wishlist">♡</button>
                                    </div>
                                    <div class="product-info">
                                        <p class="product-cat">{{ $related->category->name ?? 'Gift' }}</p>
                                        <a href="{{ route('products.show', $related->slug ?? $related->id) }}" class="product-name">{{ $related->name }}</a>
                                        <div class="rating">★ 4.8</div>
                                        <div class="price">
                                            <b>₹{{ number_format($related->effective_price) }}</b>
                                            @if($related->sale_price)
                                                <del>₹{{ number_format($related->price) }}</del>
                                            @endif
                                        </div>
                                        <div class="product-actions">
                                            <a href="{{ route('products.show', $related->slug ?? $related->id) }}" class="btn btn-light add-cart-btn" style="text-decoration: none; text-align: center;">View Details</a>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endif

                <!-- Customer Reviews Section -->
                <section class="section" style="margin-top: 50px;">
                    <div class="section-head">
                        <div>
                            <div class="eyebrow">Feedback</div>
                            <h2 class="section-title">Customer Reviews</h2>
                        </div>
                    </div>

                    <div class="row g-4" style="margin-top: 10px;">
                        <div class="col-lg-5">
                            <form action="{{ route('reviews.store') }}" method="POST" style="background: rgba(255,255,255,0.05); padding: 25px; border-radius: 16px; border: 1px solid rgba(255,255,255,0.1);">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                
                                <h5 class="text-light mb-3">Write a Review</h5>
                                
                                <div class="mb-3">
                                    <label class="form-label text-muted small">Your Name</label>
                                    <input type="text" name="reviewer_name" value="{{ auth()->user()?->name ?? '' }}" required class="form-control bg-dark border-secondary text-light" placeholder="John Doe">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-muted small">Rating (1 to 5 Stars)</label>
                                    <select name="rating" class="form-select bg-dark border-secondary text-light" required>
                                        <option value="5">⭐⭐⭐⭐⭐ (5/5)</option>
                                        <option value="4">⭐⭐⭐⭐ (4/5)</option>
                                        <option value="3">⭐⭐⭐ (3/5)</option>
                                        <option value="2">⭐⭐ (2/5)</option>
                                        <option value="1">⭐ (1/5)</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-muted small">Your Review Comment</label>
                                    <textarea name="comment" rows="3" class="form-control bg-dark border-secondary text-light" placeholder="Share your experience..."></textarea>
                                </div>

                                <button type="submit" class="btn btn-primary w-100">Submit Review</button>
                            </form>
                        </div>

                        <div class="col-lg-7">
                            <div class="d-flex flex-column gap-3">
                                @forelse($product->reviews as $review)
                                    <div style="background: rgba(255,255,255,0.05); padding: 18px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.1);">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <h6 class="text-light fw-bold mb-0">{{ $review->reviewer_name }}</h6>
                                            <span class="text-warning small">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <i class="fa-{{ $i <= $review->rating ? 'solid' : 'regular' }} fa-star"></i>
                                                @endfor
                                            </span>
                                        </div>
                                        <small class="text-muted d-block mb-2">{{ $review->created_at->diffForHumans() }}</small>
                                        <p class="text-slate-300 small mb-0">{{ $review->comment ?? 'Great product!' }}</p>
                                    </div>
                                @empty
                                    <p class="text-muted mb-0">No reviews yet for this product. Be the first to leave a review!</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </section>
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
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const qtyInput = document.getElementById("qty-val");
            const btnMinus = document.getElementById("btn-qty-minus");
            const btnPlus = document.getElementById("btn-qty-plus");
            const maxStock = parseInt("{{ $product->stock_quantity > 0 ? $product->stock_quantity : 99 }}");

            if (btnMinus && qtyInput) {
                btnMinus.onclick = () => {
                    let current = parseInt(qtyInput.value) || 1;
                    if (current > 1) qtyInput.value = current - 1;
                };
            }
            if (btnPlus && qtyInput) {
                btnPlus.onclick = () => {
                    let current = parseInt(qtyInput.value) || 1;
                    if (current < maxStock) qtyInput.value = current + 1;
                };
            }

            const checkPin = document.getElementById("check-pin");
            const pinInput = document.getElementById("pin");
            const pinStatus = document.getElementById("pin-status");

            if (checkPin && pinInput && pinStatus) {
                checkPin.onclick = () => {
                    const val = pinInput.value.trim();
                    if (/^\d{6}$/.test(val)) {
                        pinStatus.className = "small mt-2 text-success";
                        pinStatus.textContent = "✓ Delivery available at PIN " + val + " in 3–5 days";
                    } else {
                        pinStatus.className = "small mt-2 text-danger";
                        pinStatus.textContent = "⚠ Enter a valid 6-digit PIN code";
                    }
                };
            }
        });
    </script>
</body>

</html>
