<style>
    .sidebar .nav > .nav-item {
        margin: 4px 12px;
    }

    .sidebar .nav > .nav-item > a {
        border-radius: 10px;
        padding: 11px 14px;
        transition: all 0.2s ease;
    }

    .sidebar .nav > .nav-item > a:hover {
        background: rgba(255, 255, 255, 0.08);
        transform: translateX(3px);
    }

    .sidebar .nav > .nav-item.active > a {
        background: #177dff;
        box-shadow: 0 4px 12px rgba(23, 125, 255, 0.35);
    }

    .sidebar .nav > .nav-item.active > a i,
    .sidebar .nav > .nav-item.active > a p {
        color: #ffffff;
    }

    .sidebar .nav-section {
        margin-top: 18px;
        margin-bottom: 6px;
    }

    .sidebar .text-section {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        opacity: 0.7;
    }

    .sidebar .nav-item i {
        width: 24px;
        text-align: center;
        font-size: 16px;
    }

    .sidebar .nav-item p {
        font-weight: 500;
    }
</style>

<!-- Sidebar -->
<div class="sidebar" data-background-color="dark">

    <div class="sidebar-logo">

        <div class="logo-header" data-background-color="dark">

            <a href="{{ route('admin.dashboard') }}" class="logo">

                <img src="{{ asset('assets/images/logo1.png') }}"
                     alt="Admin Logo"
                     class="navbar-brand"
                     height="100">
            </a>

            <div class="nav-toggle">

                <button type="button"
                        class="btn btn-toggle toggle-sidebar">

                    <i class="gg-menu-right"></i>

                </button>

                <button type="button"
                        class="btn btn-toggle sidenav-toggler">

                    <i class="gg-menu-left"></i>

                </button>

            </div>

            <button type="button" class="topbar-toggler more">
                <i class="gg-more-vertical-alt"></i>
            </button>

        </div>

    </div>

    <div class="sidebar-wrapper scrollbar scrollbar-inner">

        <div class="sidebar-content">

            <ul class="nav nav-secondary">

                {{-- Dashboard --}}
                <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

                    <a href="{{ route('admin.dashboard') }}">

                        <i class="fas fa-home"></i>

                        <p>Dashboard</p>

                    </a>

                </li>

                {{-- Catalog Section --}}
                <li class="nav-section">

                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>

                    <h4 class="text-section">
                        Catalog Management
                    </h4>

                </li>

                {{-- Categories --}}
                <li class="nav-item
                    {{ request()->routeIs(
                        'categories.view',
                        'categories.add',
                        'category.store',
                        'category.edit',
                        'category.update'
                    ) ? 'active' : '' }}">

                    <a href="{{ route('categories.view') }}">

                        <i class="fas fa-layer-group"></i>

                        <p>Categories</p>

                    </a>

                </li>

                {{-- Products --}}
                <li class="nav-item
                    {{ request()->routeIs(
                        'product.view',
                        'product.add',
                        'product.store',
                        'product.edit',
                        'product.update'
                    ) ? 'active' : '' }}">

                    <a href="{{ route('product.view') }}">

                        <i class="fas fa-gift"></i>

                        <p>Products</p>

                    </a>

                </li>

                {{-- Order Section --}}
                <li class="nav-section">

                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>

                    <h4 class="text-section">
                        Sales Management
                    </h4>

                </li>

                {{-- Orders --}}
                <li class="nav-item
                    {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">

                    <a href="{{ route('admin.orders.index') }}">

                        <i class="fas fa-shopping-bag"></i>

                        <p>Manage Orders</p>

                    </a>

                </li>

                {{-- Reports --}}
                <li class="nav-item
                    {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">

                    <a href="{{ route('admin.reports.index') }}">

                        <i class="fas fa-chart-line"></i>

                        <p>Sales Reports</p>

                    </a>

                </li>

            </ul>

        </div>

    </div>

</div>