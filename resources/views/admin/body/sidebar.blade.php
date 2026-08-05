<!-- Sidebar -->
<div class="sidebar" data-background-color="dark">
    <div class="sidebar-logo">
        <!-- Logo Header -->
        <div class="logo-header" data-background-color="dark">
            <a href="{{ route('admin.dashboard') }}" class="logo">
                {{-- <img src="assets/img/kaiadmin/logo_light.svg" alt="navbar brand" class="navbar-brand" height="20" /> --}}
                {{-- <img src="{{ asset('assets/admin/img/kaiadmin/logo_light.svg') }}" alt="navbar brand" class="navbar-brand" height="20" /> --}}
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
                        {{-- <span class="badge badge-success">4</span> --}}
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.orders.index') }}">
                        <i class="fas fa-boxes"></i>
                        <p>Manage Orders</p>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.reports.index') }}">
                        <i class="fas fa-chart-bar"></i>
                        <p>Sales & Reports</p>
                    </a>
                </li>
                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">Inventory & Catalog</h4>
                </li>

                <li class="nav-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    <a href="{{ route('categories.view') }}">
                        <i class="fas fa-layer-group"></i>
                        <p>Category Management</p>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('product.*') ? 'active' : '' }}">
                    <a href="{{ route('product.view') }}">
                        <i class="fas fa-gift"></i>
                        <p>Product Management</p>
                    </a>
                </li>

                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">Storefront & Customization</h4>
                </li>
                <li class="nav-item {{ request()->routeIs('banners.*') ? 'active' : '' }}">
                    <a href="{{ route('banners.view') }}">
                        <i class="fas fa-images"></i>
                        <p>Banner Management</p>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('services.*') ? 'active' : '' }}">
                    <a href="{{ route('services.view') }}">
                        <i class="fas fa-concierge-bell"></i>
                        <p>Services Management</p>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                    <a href="{{ route('settings.view') }}">
                        <i class="fas fa-sliders-h"></i>
                        <p>Header Notice & Settings</p>
                    </a>
                </li>

                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">Administration & Access</h4>
                </li>
                <li class="nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.users.index') }}">
                        <i class="fas fa-user-shield"></i>
                        <p>Users & Permissions</p>
                    </a>
                </li>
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
