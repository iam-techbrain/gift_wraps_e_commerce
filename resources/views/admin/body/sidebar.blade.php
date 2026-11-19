<!-- Sidebar -->
<div class="sidebar" data-background-color="dark">
    <div class="sidebar-logo">
        <!-- Logo Header -->
        <div class="logo-header" data-background-color="dark">
            <a href="{{ route('admin.dashboard') }}" class="logo">
                <span style="font-size: 20px; font-weight: 700; color: #fefefe;">Gifts & Wraps</span>
            </a>
            <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar">
                    <i class="gg-menu-right"></i>
                </button>
                <button class="btn btn-toggle sidenav-toggler">
                    <i class="gg-menu-left"></i>
                </button>
            </div>
            <button class="topbar-toggler more">
                <i class="gg-more-vertical-alt"></i>
            </button>
        </div>
        <!-- End Logo Header -->
    </div>
    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <ul class="nav nav-secondary">
                <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                @canany(['manage orders', 'update order status'])
                    <li class="nav-item {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.orders.index') }}">
                            <i class="fas fa-boxes"></i>
                            <p>Manage Orders</p>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('admin.cart.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.cart.index') }}">
                            <i class="fas fa-shopping-bag"></i>
                            <p>Customer Carts</p>
                            @php
                                $liveCartBadge = \App\Models\CartItem::count();
                            @endphp
                            @if($liveCartBadge > 0)
                                <span class="badge badge-info">{{ $liveCartBadge }}</span>
                            @endif
                        </a>
                    </li>
                @endcanany

                @can('view sales reports')
                    <li class="nav-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.reports.index') }}">
                            <i class="fas fa-chart-bar"></i>
                            <p>Sales & Reports</p>
                        </a>
                    </li>
                @endcan

                @canany(['manage categories', 'create category', 'edit category', 'manage products', 'create product', 'edit product'])
                    <li class="nav-section">
                        <span class="sidebar-mini-icon">
                            <i class="fa fa-ellipsis-h"></i>
                        </span>
                        <h4 class="text-section">Inventory & Catalog</h4>
                    </li>
                @endcanany

                @canany(['manage categories', 'create category', 'edit category'])
                    <li class="nav-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                        <a href="{{ route('categories.view') }}">
                            <i class="fas fa-layer-group"></i>
                            <p>Category Management</p>
                        </a>
                    </li>
                @endcanany

                @canany(['manage products', 'create product', 'edit product'])
                    <li class="nav-item {{ request()->routeIs('product.*') ? 'active' : '' }}">
                        <a href="{{ route('product.view') }}">
                            <i class="fas fa-gift"></i>
                            <p>Product Management</p>
                        </a>
                    </li>
                @endcanany

                @canany(['manage banners', 'create banner', 'edit banner', 'manage services', 'create service', 'edit service', 'manage site settings'])
                    <li class="nav-section">
                        <span class="sidebar-mini-icon">
                            <i class="fa fa-ellipsis-h"></i>
                        </span>
                        <h4 class="text-section">Storefront & Customization</h4>
                    </li>
                @endcanany

                @canany(['manage banners', 'create banner', 'edit banner'])
                    <li class="nav-item {{ request()->routeIs('banners.*') ? 'active' : '' }}">
                        <a href="{{ route('banners.view') }}">
                            <i class="fas fa-images"></i>
                            <p>Banner Management</p>
                        </a>
                    </li>
                @endcanany

                @canany(['manage services', 'create service', 'edit service'])
                    <li class="nav-item {{ request()->routeIs('services.view') || request()->routeIs('services.add') || request()->routeIs('services.edit') ? 'active' : '' }}">
                        <a href="{{ route('services.view') }}">
                            <i class="fas fa-concierge-bell"></i>
                            <p>Services Catalog</p>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('services.inquiries.*') ? 'active' : '' }}">
                        <a href="{{ route('services.inquiries.index') }}">
                            <i class="fas fa-envelope-open-text"></i>
                            <p>Service Inquiries</p>
                            @php
                                $pendingInq = \App\Models\ServiceInquiry::where('status', 'pending')->count();
                            @endphp
                            @if($pendingInq > 0)
                                <span class="badge badge-warning text-dark">{{ $pendingInq }}</span>
                            @endif
                        </a>
                    </li>
                @endcanany
                @can('manage site settings')
                    <li class="nav-item {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.coupons.index') }}">
                            <i class="fas fa-ticket-alt"></i>
                            <p>Coupon Codes</p>
                        </a>
                    </li>
                @endcan

                @can('manage site settings')
                    <li class="nav-item {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                        <a href="{{ route('settings.view') }}">
                            <i class="fas fa-sliders-h"></i>
                            <p>Header Notice & Settings</p>
                        </a>
                    </li>
                @endcan

                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">Administration & Access</h4>
                </li>

                @canany(['manage users', 'manage roles', 'manage permissions'])
                    <li class="nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.users.index') }}">
                            <i class="fas fa-user-shield"></i>
                            <p>Users & Permissions</p>
                        </a>
                    </li>
                @endcanany

                <li class="nav-item {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.profile.view') }}">
                        <i class="fas fa-id-badge"></i>
                        <p>My Admin Profile</p>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
<!-- End Sidebar -->
