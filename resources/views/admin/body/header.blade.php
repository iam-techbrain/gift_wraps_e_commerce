<!-- Navbar Header -->
<nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">
    <div class="container-fluid">
        <nav class="navbar navbar-header-left navbar-expand-lg navbar-form nav-search p-0 d-none d-lg-flex">
            <div class="input-group">
                <div class="input-group-prepend">
                    <button type="submit" class="btn btn-search pe-1">
                        <i class="fa fa-search search-icon"></i>
                    </button>
                </div>
                <input type="text" placeholder="Search ..." class="form-control" />
            </div>
        </nav>

        <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
            <li class="nav-item me-2 d-none d-sm-block">
                <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-outline-primary btn-round">
                    <i class="fas fa-store me-1"></i> Customer Website <i class="fas fa-external-link-alt ms-1 small"></i>
                </a>
            </li>
            <li class="nav-item topbar-icon dropdown hidden-caret d-flex d-lg-none">
                <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button"
                    aria-expanded="false" aria-haspopup="true">
                    <i class="fa fa-search"></i>
                </a>
                <ul class="dropdown-menu dropdown-search animated fadeIn">
                    <form class="navbar-left navbar-form nav-search">
                        <div class="input-group">
                            <input type="text" placeholder="Search ..." class="form-control" />
                        </div>
                    </form>
                </ul>
            </li>
            <li class="nav-item topbar-icon dropdown hidden-caret">
                <a class="nav-link dropdown-toggle" href="#" id="messageDropdown" role="button"
                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-envelope"></i>
                </a>
                <ul class="dropdown-menu messages-notif-box animated fadeIn" aria-labelledby="messageDropdown">
                    <li>
                        <div class="dropdown-title d-flex justify-content-between align-items-center">
                            Messages
                            <a href="#" class="small">Mark all as read</a>
                        </div>
                    </li>
                    <li>
                        <div class="message-notif-scroll scrollbar-outer">
                            <div class="notif-center">
                                <a href="#">
                                    <div class="notif-img">
                                        <img src="assets/img/jm_denis.jpg" alt="Img Profile" />
                                    </div>
                                    <div class="notif-content">
                                        <span class="subject">Jimmy Denis</span>
                                        <span class="block"> How are you ? </span>
                                        <span class="time">5 minutes ago</span>
                                    </div>
                                </a>
                                <a href="#">
                                    <div class="notif-img">
                                        <img src="assets/img/chadengle.jpg" alt="Img Profile" />
                                    </div>
                                    <div class="notif-content">
                                        <span class="subject">Chad</span>
                                        <span class="block"> Ok, Thanks ! </span>
                                        <span class="time">12 minutes ago</span>
                                    </div>
                                </a>
                                <a href="#">
                                    <div class="notif-img">
                                        <img src="assets/img/mlane.jpg" alt="Img Profile" />
                                    </div>
                                    <div class="notif-content">
                                        <span class="subject">Jhon Doe</span>
                                        <span class="block">
                                            Ready for the meeting today...
                                        </span>
                                        <span class="time">12 minutes ago</span>
                                    </div>
                                </a>
                                <a href="#">
                                    <div class="notif-img">
                                        <img src="assets/img/talha.jpg" alt="Img Profile" />
                                    </div>
                                    <div class="notif-content">
                                        <span class="subject">Talha</span>
                                        <span class="block"> Hi, Apa Kabar ? </span>
                                        <span class="time">17 minutes ago</span>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </li>
                    <li>
                        <a class="see-all" href="javascript:void(0);">See all messages<i class="fa fa-angle-right"></i>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="nav-item topbar-icon dropdown hidden-caret">
                <a class="nav-link dropdown-toggle" href="#" id="notifDropdown" role="button"
                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-bell"></i>
                    <span class="notification">4</span>
                </a>
                <ul class="dropdown-menu notif-box animated fadeIn" aria-labelledby="notifDropdown">
                    <li>
                        <div class="dropdown-title">
                            You have 4 new notification
                        </div>
                    </li>
                    <li>
                        <div class="notif-scroll scrollbar-outer">
                            <div class="notif-center">
                                <a href="#">
                                    <div class="notif-icon notif-primary">
                                        <i class="fa fa-user-plus"></i>
                                    </div>
                                    <div class="notif-content">
                                        <span class="block"> New user registered </span>
                                        <span class="time">5 minutes ago</span>
                                    </div>
                                </a>
                                <a href="#">
                                    <div class="notif-icon notif-success">
                                        <i class="fa fa-comment"></i>
                                    </div>
                                    <div class="notif-content">
                                        <span class="block">
                                            Rahmad commented on Admin
                                        </span>
                                        <span class="time">12 minutes ago</span>
                                    </div>
                                </a>
                                <a href="#">
                                    <div class="notif-img">
                                        <img src="assets/img/profile2.jpg" alt="Img Profile" />
                                    </div>
                                    <div class="notif-content">
                                        <span class="block">
                                            Reza send messages to you
                                        </span>
                                        <span class="time">12 minutes ago</span>
                                    </div>
                                </a>
                                <a href="#">
                                    <div class="notif-icon notif-danger">
                                        <i class="fa fa-heart"></i>
                                    </div>
                                    <div class="notif-content">
                                        <span class="block"> Farrah liked Admin </span>
                                        <span class="time">17 minutes ago</span>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </li>
                    <li>
                        <a class="see-all" href="javascript:void(0);">See all notifications<i
                                class="fa fa-angle-right"></i>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="nav-item topbar-icon dropdown hidden-caret">
                <a class="nav-link" data-bs-toggle="dropdown" href="#" aria-expanded="false">
                    <i class="fas fa-layer-group"></i>
                </a>
                <div class="dropdown-menu quick-actions animated fadeIn">
                    <div class="quick-actions-header">
                        <span class="title mb-1">Quick Actions</span>
                        <span class="subtitle op-7">Shortcuts</span>
                    </div>
                    <div class="quick-actions-scroll scrollbar-outer">
                        <div class="quick-actions-items">
                            <div class="row m-0">
                                <a class="col-6 col-md-4 p-0" href="#">
                                    <div class="quick-actions-item">
                                        <div class="avatar-item bg-danger rounded-circle">
                                            <i class="far fa-calendar-alt"></i>
                                        </div>
                                        <span class="text">Calendar</span>
                                    </div>
                                </a>
                                <a class="col-6 col-md-4 p-0" href="#">
                                    <div class="quick-actions-item">
                                        <div class="avatar-item bg-warning rounded-circle">
                                            <i class="fas fa-map"></i>
                                        </div>
                                        <span class="text">Maps</span>
                                    </div>
                                </a>
                                <a class="col-6 col-md-4 p-0" href="#">
                                    <div class="quick-actions-item">
                                        <div class="avatar-item bg-info rounded-circle">
                                            <i class="fas fa-file-excel"></i>
                                        </div>
                                        <span class="text">Reports</span>
                                    </div>
                                </a>
                                <a class="col-6 col-md-4 p-0" href="#">
                                    <div class="quick-actions-item">
                                        <div class="avatar-item bg-success rounded-circle">
                                            <i class="fas fa-envelope"></i>
                                        </div>
                                        <span class="text">Emails</span>
                                    </div>
                                </a>
                                <a class="col-6 col-md-4 p-0" href="#">
                                    <div class="quick-actions-item">
                                        <div class="avatar-item bg-primary rounded-circle">
                                            <i class="fas fa-file-invoice-dollar"></i>
                                        </div>
                                        <span class="text">Invoice</span>
                                    </div>
                                </a>
                                <a class="col-6 col-md-4 p-0" href="#">
                                    <div class="quick-actions-item">
                                        <div class="avatar-item bg-secondary rounded-circle">
                                            <i class="fas fa-credit-card"></i>
                                        </div>
                                        <span class="text">Payments</span>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </li>

            <li class="nav-item topbar-user dropdown hidden-caret">
                <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#"
                    aria-expanded="false">
                    <div class="avatar-sm">
                        <img src="assets/img/profile.jpg" alt="..." class="avatar-img rounded-circle" />
                    </div>
                    <span class="profile-username">
                        <span class="op-7">Hi,</span>
                        <span class="fw-bold">Hizrian</span>
                    </span>
                </a>
                <ul class="dropdown-menu dropdown-user animated fadeIn">
                    <div class="dropdown-user-scroll scrollbar-outer">
                        <li>
                            <div class="user-box">
                                <div class="avatar-lg">
                                    <img src="assets/img/profile.jpg" alt="image profile"
                                        class="avatar-img rounded" />
                                </div>
                                <div class="u-text">
                                    <h4>Hizrian</h4>
                                    <p class="text-muted">hello@example.com</p>
                                    <a href="profile.html" class="btn btn-xs btn-secondary btn-sm">View Profile</a>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="#">My Profile</a>
                            <a class="dropdown-item" href="#">My Balance</a>
                            <a class="dropdown-item" href="#">Inbox</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="#">Account Setting</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="#">Logout</a>
                        </li>
                    </div>
                </ul>
            </li>
        </ul>
    </div>
</nav>
<!-- End Navbar -->
{{-- <style>
    .admin-header {
        width: 100%;
        min-height: 72px;
        margin: 0;
        padding: 0;
        background: #ffffff;
        border-bottom: 1px solid #e9edf3;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
    }

    .admin-topbar {
        width: 100%;
        min-height: 72px;
        margin: 0;
        padding: 0 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }

    .admin-topbar-left {
        flex: 1;
        min-width: 0;
        margin: 0;
        padding: 0;
    }

    .admin-page-title {
        margin: 0;
        padding: 0;
        color: #1f2937;
        font-size: 19px;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .admin-page-subtitle {
        margin: 4px 0 0;
        padding: 0;
        color: #8b93a1;
        font-size: 12px;
        line-height: 1.3;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .admin-topbar-right {
        margin: 0;
        padding: 0;
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
    }

    .admin-home-link {
        width: 40px;
        height: 40px;
        margin: 0;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        color: #667085;
        background: #f6f8fb;
        text-decoration: none;
        transition: background-color 0.2s ease, color 0.2s ease;
    }

    .admin-home-link:hover {
        color: #177dff;
        background: rgba(23, 125, 255, 0.08);
    }

    .admin-profile-trigger {
        margin: 0;
        padding: 6px 10px 6px 7px;
        display: flex;
        align-items: center;
        gap: 10px;
        border-radius: 12px;
        color: #344054;
        text-decoration: none;
        transition: background-color 0.2s ease;
    }

    .admin-profile-trigger:hover,
    .admin-profile-trigger:focus {
        color: #344054;
        background: #f7f8fb;
    }

    .admin-profile-trigger::after {
        display: none;
    }

    .admin-avatar {
        width: 40px;
        height: 40px;
        margin: 0;
        padding: 0;
        flex: 0 0 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        overflow: hidden;
        background: linear-gradient(135deg, #177dff, #6c5ce7);
        color: #ffffff;
        font-size: 14px;
        font-weight: 700;
    }

    .admin-user-info {
        margin: 0;
        padding: 0;
        min-width: 0;
        line-height: 1.2;
    }

    .admin-user-name {
        display: block;
        max-width: 140px;
        margin: 0;
        padding: 0;
        color: #1f2937;
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .admin-user-role {
        display: block;
        margin: 3px 0 0;
        padding: 0;
        color: #8b93a1;
        font-size: 11px;
    }

    .admin-profile-menu {
        width: 230px;
        margin-top: 10px !important;
        padding: 8px;
        border: 0;
        border-radius: 14px;
        box-shadow: 0 14px 35px rgba(15, 23, 42, 0.14);
    }

    .admin-profile-menu .dropdown-item {
        margin: 2px 0;
        padding: 10px 12px;
        display: flex;
        align-items: center;
        gap: 10px;
        border-radius: 9px;
        font-size: 13px;
    }

    .admin-profile-menu .dropdown-divider {
        margin: 6px 0;
    }

    .admin-profile-menu .logout-item {
        color: #dc3545;
    }

    @media (max-width: 991.98px) {
        .admin-header,
        .admin-topbar {
            min-height: 66px;
        }

        .admin-topbar {
            padding: 0 18px;
            gap: 14px;
        }

        .admin-page-title {
            font-size: 17px;
        }
    }

    @media (max-width: 767.98px) {
        .admin-header,
        .admin-topbar {
            min-height: 60px;
        }

        .admin-topbar {
            padding: 0 14px;
            gap: 10px;
        }

        .admin-page-title {
            font-size: 15px;
        }

        .admin-page-subtitle,
        .admin-user-info {
            display: none;
        }

        .admin-home-link {
            width: 36px;
            height: 36px;
        }

        .admin-profile-trigger {
            padding: 3px;
        }

        .admin-avatar {
            width: 36px;
            height: 36px;
            flex-basis: 36px;
        }
    }

    @media (max-width: 420px) {
        .admin-topbar {
            padding: 0 10px;
        }

        .admin-page-title {
            max-width: 150px;
            font-size: 14px;
        }

        .admin-home-link {
            display: none;
        }
    }
</style>
<nav class="navbar navbar-header navbar-header-transparent p-0 admin-header">

    <div class="container-fluid admin-topbar">

        <div class="admin-topbar-left">

            <h2 class="admin-page-title">
                @yield('title', 'Dashboard')
            </h2>

            <div class="admin-page-subtitle">
                Gifts and Wraps Admin Panel
            </div>

        </div>

        <div class="admin-topbar-right">

            <a href="{{ route('admin.dashboard') }}"
               class="admin-home-link"
               title="Dashboard">

                <i class="fas fa-home"></i>

            </a>

            <div class="dropdown">

                <a href="#"
                   class="admin-profile-trigger dropdown-toggle"
                   data-bs-toggle="dropdown"
                   aria-expanded="false">

                    <div class="admin-avatar">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                    </div>

                    <div class="admin-user-info">

                        <span class="admin-user-name">
                            {{ Auth::user()->name ?? 'Admin' }}
                        </span>

                        <span class="admin-user-role">
                            Administrator
                        </span>

                    </div>

                    <i class="fas fa-chevron-down"
                       style="font-size: 10px; color: #98a2b3;"></i>

                </a>

                <ul class="dropdown-menu dropdown-menu-end admin-profile-menu">

                    <li class="px-3 py-2">

                        <div class="fw-bold text-dark text-truncate">
                            {{ Auth::user()->name ?? 'Admin' }}
                        </div>

                        <div class="small text-muted text-truncate">
                            {{ Auth::user()->email ?? '' }}
                        </div>

                    </li>

                    <li>
                        <hr class="dropdown-divider">
                    </li>

                    <li>
                        <a href="{{ route('profile.edit') }}"
                           class="dropdown-item">

                            <i class="fas fa-user"></i>
                            My Profile

                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.dashboard') }}"
                           class="dropdown-item">

                            <i class="fas fa-home"></i>
                            Dashboard

                        </a>
                    </li>

                    <li>
                        <hr class="dropdown-divider">
                    </li>

                    <li>

                        <form method="POST"
                              action="{{ route('logout') }}">

                            @csrf

                            <button type="submit"
                                    class="dropdown-item logout-item">

                                <i class="fas fa-sign-out-alt"></i>
                                Logout

                            </button>

                        </form>

                    </li>

                </ul>

            </div>

        </div>

    </div>

</nav> --}}
