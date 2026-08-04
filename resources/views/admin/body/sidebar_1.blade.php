<style>

/* ===============================
   SIDEBAR BASE
================================ */

.sidebar {
    background:#111827 !important;
}


.sidebar .sidebar-wrapper {
    overflow-x:hidden;
}



/* ===============================
   LOGO HEADER
================================ */

.sidebar-logo .logo-header {

    height:75px !important;

    padding:0 18px;

    display:flex;

    align-items:center;

    justify-content:space-between;

}



.sidebar-logo .logo {

    display:flex;

    align-items:center;

    justify-content:center;

    width:150px;

}



/* Logo Image */

.sidebar-logo img {

    width:140px !important;

    height:55px !important;

    object-fit:contain;

    background:#fff;

    padding:5px 8px;

    border-radius:8px;

}





/* ===============================
   REMOVE HOVER EFFECT
================================ */


.sidebar a,
.sidebar a:hover,
.sidebar a:focus {

    text-decoration:none !important;

    transform:none !important;

}



.sidebar .nav-item > a:hover {

    background:transparent !important;

}



/* ===============================
   MENU DESIGN
================================ */


.sidebar .nav > .nav-item {

    margin:5px 12px;

}



.sidebar .nav > .nav-item > a {

    height:46px;

    padding:0 15px;

    display:flex;

    align-items:center;

    border-radius:10px;

    color:#cbd5e1 !important;

}



.sidebar .nav-item i {

    width:26px;

    font-size:16px;

    color:#94a3b8;

}



.sidebar .nav-item p {

    margin:0;

    margin-left:8px;

    font-size:14px;

    font-weight:500;

    color:#cbd5e1;

}





/* ===============================
   ACTIVE MENU
================================ */


.sidebar .nav-item.active > a {

    background:#2563eb !important;

}



.sidebar .nav-item.active i,
.sidebar .nav-item.active p {

    color:#ffffff !important;

}





/* ===============================
   SECTION TITLE
================================ */


.sidebar .nav-section {

    margin-top:28px;

    margin-bottom:8px;

    padding-left:15px;

}



.sidebar .text-section {

    font-size:11px;

    font-weight:600;

    letter-spacing:1px;

    color:#64748b;

}





/* ===============================
   TOGGLE BUTTON
================================ */


.nav-toggle button,
.topbar-toggler {

    color:#fff !important;

}





/* ===============================
   MOBILE RESPONSIVE
================================ */


@media(max-width:991px){


    .sidebar-logo .logo-header {

        height:65px !important;

        padding:0 12px;

    }


    .sidebar-logo img {

        width:110px !important;

        height:45px !important;

    }



    .sidebar .nav > .nav-item {

        margin:4px 10px;

    }



    .sidebar .nav > .nav-item > a {

        height:42px;

    }


}



@media(max-width:576px){


    .sidebar-logo img {

        width:95px !important;

        height:40px !important;

    }



    .sidebar .nav-item p {

        font-size:13px;

    }


}


</style>


<!-- Sidebar -->
<div class="sidebar" data-background-color="dark">


    <div class="sidebar-logo">

        <div class="logo-header" data-background-color="dark">


            <a href="{{ route('admin.dashboard') }}" class="logo">


                <img src="{{ asset('assets/images/logo.png') }}"
                     alt="Gifts & Wraps"
                     class="navbar-brand">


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


            <button type="button"
                    class="topbar-toggler more">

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



                {{-- Catalog --}}

                <li class="nav-section">

                    <h4 class="text-section">
                        Catalog Management
                    </h4>

                </li>



                {{-- Categories --}}

                <li class="nav-item {{ request()->routeIs('categories.*','category.*') ? 'active':'' }}">

                    <a href="{{ route('categories.view') }}">

                        <i class="fas fa-layer-group"></i>

                        <p>Categories</p>

                    </a>

                </li>




                {{-- Products --}}

                <li class="nav-item {{ request()->routeIs('product.*') ? 'active':'' }}">

                    <a href="{{ route('product.view') }}">

                        <i class="fas fa-gift"></i>

                        <p>Products</p>

                    </a>

                </li>




                {{-- Sales --}}

                <li class="nav-section">

                    <h4 class="text-section">
                        Sales Management
                    </h4>

                </li>




                <li class="nav-item {{ request()->routeIs('admin.orders.*') ? 'active':'' }}">

                    <a href="{{ route('admin.orders.index') }}">

                        <i class="fas fa-shopping-bag"></i>

                        <p>Orders</p>

                    </a>

                </li>



                <li class="nav-item {{ request()->routeIs('admin.reports.*') ? 'active':'' }}">

                    <a href="{{ route('admin.reports.index') }}">

                        <i class="fas fa-chart-line"></i>

                        <p>Reports</p>

                    </a>

                </li>


            </ul>


        </div>


    </div>


</div>