<style>
    @media(max-width:768px){

    .header-row{
        display:flex;
        flex-wrap:wrap;
        align-items:center;
        justify-content:space-between;
        padding:8px 12px;
    }


    /* Logo + Actions same row */
    .image-brand{
        width:85px;
        flex-shrink:0;
    }

    .image-brand img{
        width:85px;
        height:auto;
    }


    .header-actions{
        display:flex;
        align-items:center;
        gap:5px;
        margin-left:auto;
    }


    /* Login Register small */
    .header-actions .btn{
        padding:5px 8px !important;
        font-size:12px;
        height:32px;
    }


    .header-actions .btn i{
        margin-right:2px!important;
    }


    /* Wishlist Cart */
    .counter-wrap{
        font-size:18px;
    }


    /* Menu */
    .menu-btn{
        display:block;
        font-size:22px;
        padding:0;
        background:none;
        border:0;
    }


    /* Search goes below */
    .search-form{
        order:10;
        width:100%;
        margin-top:8px;
    }


    .search-form input{
        width:100%;
        height:38px;
    }


}
</style>

{{-- Offer Bar --}}
<div class="offer-bar">
    <div class="container-max flex justify-between align-items-center">
        <span>{{ \App\Models\SiteSetting::get('top_announcement', '✨ Complimentary gift wrap on orders above ₹999 | Free Delivery across India') }}</span>
        <a href="{{ route('orders.index') }}">Track Order</a>
    </div>
</div>

{{-- Site Header --}}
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

                        @if(auth()->user()->profile_photo)
                            <img src="{{ Str::startsWith(auth()->user()->profile_photo, 'uploads/') ? asset(auth()->user()->profile_photo) : asset('storage/' . auth()->user()->profile_photo) }}" alt="{{ auth()->user()->name }}" class="rounded-circle" style="width: 24px; height: 24px; object-fit: cover;">
                        @else
                            <i class="fa-solid fa-circle-user"></i>
                        @endif
                        <span>{{ Str::limit(auth()->user()->name, 12) }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2">
                        @if(auth()->check() && auth()->user()->hasRole('admin'))
                        <li>
                            <a class="dropdown-item py-2" href="{{ route('admin.dashboard') }}">
                                <i class="fa-solid fa-gauge me-2 text-primary"></i>Dashboard
                            </a>
                        </li>
                        @endif
                        <li>
                            <a class="dropdown-item py-2" href="{{ route('profile.index') }}">
                                <i class="fa-solid fa-user-circle me-2 text-success"></i>My Profile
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
                            $wishCount = \App\Models\Wishlist::where('user_id', auth()->id())->whereHas('product')->count();
                        } else {
                            $wishCount = \App\Models\Wishlist::where('session_id', session()->getId())->whereHas('product')->count();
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
                            $cartCount = \App\Models\CartItem::where('user_id', auth()->id())->whereHas('product')->sum('quantity');
                        } else {
                            $cartCount = \App\Models\CartItem::where('session_id', session()->getId())->whereHas('product')->sum('quantity');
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
            <a class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}" href="{{ route('services.index') }}">Our Services</a>
            <a class="nav-link {{ request()->routeIs('profile.*') || request()->routeIs('orders.*') ? 'active' : '' }}" href="{{ route('profile.index') }}">My account</a>

            @if(auth()->check() && auth()->user()->hasRole('admin'))
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="fa-solid fa-user-shield me-1 text-amber-400"></i> Dashboard
                </a>
            @endif
        </div>
    </nav>

</header>
