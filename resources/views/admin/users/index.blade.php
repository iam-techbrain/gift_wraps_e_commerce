<!doctype html>
<html>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>User & Permission Management | Admin - Gifts and Wraps</title>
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

        .badge-role-admin {
            background: #8e2a4e !important;
            color: #ffffff;
            font-weight: 600;
        }

        .badge-role-customer {
            background: #3b82f6 !important;
            color: #ffffff;
            font-weight: 500;
        }

        .badge-permission {
            background: rgba(255, 255, 255, 0.1) !important;
            color: #e2e8f0;
            border: 1px solid rgba(255, 255, 255, 0.15);
        }
    </style>
</head>

<body>
    {{-- Start Header --}}
    <div class="offer-bar">
        <div class="container-max flex justify-between">
            <span>Admin Console — Gifts & Wraps Control Center</span>
            <a href="{{ route('home') }}">Back to Storefront</a>
        </div>
    </div>
    <header class="site-header">
        <div class="container-max header-row">
            <a href="{{ route('home') }}" class="brand image-brand" aria-label="Gifts and Wraps home">
                <img src="{{ asset('assets/users/images/gifts-and-wraps-logo.png') }}" alt="Gifts and Wraps" />
            </a>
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
                @endauth
            </div>
        </div>
        <nav class="main-nav">
            <div class="container-max">
                <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Storefront</a>
                <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">Products</a>
                <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">Categories</a>
                <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">Manage Orders</a>
                <a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">Reports</a>
                <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">Users & Permissions</a>
            </div>
        </nav>
    </header>
    {{-- End Header --}}

    <main>
        <section class="page-hero">
            <div class="container-max">
                <div class="eyebrow">Access Control</div>
                <h1 class="page-title">User & Permission Management</h1>
            </div>
        </section>

        <section class="page-wrap">
            <div class="container-max">

                <!-- Notifications -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Top Action Bar -->
                <div class="panel mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <h4 class="text-light fw-bold mb-1"><i class="fa-solid fa-users-gear me-2 text-pink-400"></i> Users & Access Roles</h4>
                        <p class="text-muted small mb-0">Create users, assign roles (Admin/Customer), and grant custom permissions.</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createUserModal">
                            <i class="fa-solid fa-user-plus me-1"></i> Add New User
                        </button>
                        <button type="button" class="btn btn-outline-custom" data-bs-toggle="modal" data-bs-target="#createRoleModal">
                            <i class="fa-solid fa-shield-halved me-1"></i> Add Role
                        </button>
                        <button type="button" class="btn btn-outline-secondary text-light" data-bs-toggle="modal" data-bs-target="#createPermissionModal">
                            <i class="fa-solid fa-key me-1"></i> Add Permission
                        </button>
                    </div>
                </div>

                <div class="row g-4 mb-4">
                    <!-- Roles Overview Card -->
                    <div class="col-lg-4">
                        <div class="panel h-100">
                            <h5 class="text-light fw-bold mb-3"><i class="fa-solid fa-shield-halved text-pink-400 me-2"></i> System Roles</h5>
                            <div class="d-flex flex-column gap-3">
                                @foreach($roles as $role)
                                    <div style="background: rgba(255,255,255,0.05); padding: 14px; border-radius: 10px; border: 1px solid rgba(255,255,255,0.1);">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="badge {{ $role->name == 'admin' ? 'badge-role-admin' : 'badge-role-customer' }} px-3 py-1 text-uppercase">
                                                {{ $role->name }}
                                            </span>
                                            <small class="text-muted">{{ $role->permissions->count() }} permissions</small>
                                        </div>
                                        <div class="d-flex flex-wrap gap-1 mt-2">
                                            @forelse($role->permissions as $perm)
                                                <span class="badge badge-permission small">{{ $perm->name }}</span>
                                            @empty
                                                <span class="text-muted small italic">No specific permissions</span>
                                            @endforelse
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Users Listing Table -->
                    <div class="col-lg-8">
                        <div class="panel h-100">
                            <h5 class="text-light fw-bold mb-3"><i class="fa-solid fa-list-check text-pink-400 me-2"></i> All Registered Users</h5>
                            <div class="table-responsive">
                                <table class="table table-dark table-hover align-middle mb-0">
                                    <thead class="table-secondary">
                                        <tr>
                                            <th>User Details</th>
                                            <th>Assigned Roles</th>
                                            <th>Direct Permissions</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($users as $u)
                                            <tr>
                                                <td>
                                                    <b class="text-light d-block">{{ $u->name }}</b>
                                                    <small class="text-muted">{{ $u->email }}</small>
                                                </td>
                                                <td>
                                                    @forelse($u->roles as $r)
                                                        <span class="badge {{ $r->name == 'admin' ? 'badge-role-admin' : 'badge-role-customer' }} me-1">
                                                            {{ strtoupper($r->name) }}
                                                        </span>
                                                    @empty
                                                        <span class="badge bg-secondary">No Role</span>
                                                    @endforelse
                                                </td>
                                                <td>
                                                    @forelse($u->permissions as $p)
                                                        <span class="badge badge-permission me-1">{{ $p->name }}</span>
                                                    @empty
                                                        <span class="text-muted small">-</span>
                                                    @endforelse
                                                </td>
                                                <td class="text-end">
                                                    <div class="d-flex justify-content-end gap-2">
                                                        <button type="button" class="btn btn-sm btn-outline-custom" data-bs-toggle="modal" data-bs-target="#editUserRolesModal{{ $u->id }}">
                                                            <i class="fa-solid fa-user-pen"></i> Assign
                                                        </button>
                                                        @if(auth()->id() !== $u->id)
                                                            <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete user {{ $u->name }}?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                                    <i class="fa-solid fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center py-4 text-muted">No users found.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            @if($users->hasPages())
                                <div class="mt-3">
                                    {{ $users->links() }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </section>
    </main>

    <!-- Modals Section (Placed outside table for valid DOM structure) -->

    <!-- Edit User Roles & Permissions Modals -->
    @foreach($users as $u)
        <div class="modal fade" id="editUserRolesModal{{ $u->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content bg-dark text-light border border-secondary">
                    <div class="modal-header border-secondary">
                        <h5 class="modal-title fw-bold"><i class="fa-solid fa-user-shield me-2 text-pink-400"></i> Manage Access for {{ $u->name }}</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('admin.users.update-roles', $u->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="modal-body text-start">
                            <label class="form-label text-light fw-semibold mb-2">Assign Roles:</label>
                            <div class="d-flex flex-column gap-2 mb-4">
                                @foreach($roles as $r)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="roles[]" value="{{ $r->name }}" id="role_{{ $u->id }}_{{ $r->id }}" {{ $u->hasRole($r->name) ? 'checked' : '' }}>
                                        <label class="form-check-label text-light" for="role_{{ $u->id }}_{{ $r->id }}">
                                            <span class="badge {{ $r->name == 'admin' ? 'badge-role-admin' : 'badge-role-customer' }}">{{ strtoupper($r->name) }}</span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>

                            <label class="form-label text-light fw-semibold mb-2">Direct Custom Permissions:</label>
                            <div class="d-flex flex-column gap-2 mb-3">
                                @foreach($permissions as $p)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $p->name }}" id="perm_{{ $u->id }}_{{ $p->id }}" {{ $u->hasDirectPermission($p->name) ? 'checked' : '' }}>
                                        <label class="form-check-label text-slate-300 small" for="perm_{{ $u->id }}_{{ $p->id }}">
                                            {{ $p->name }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="modal-footer border-secondary">
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-gradient btn-sm px-4">Save Permissions</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    <!-- Create User Modal -->
    <div class="modal fade" id="createUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark text-light border border-secondary">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title fw-bold"><i class="fa-solid fa-user-plus me-2 text-pink-400"></i> Add New User</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.users.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small text-muted">Full Name</label>
                            <input type="text" name="name" required placeholder="John Doe" class="form-control bg-white text-dark border-0 shadow-sm">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted">Email Address</label>
                            <input type="email" name="email" required placeholder="user@example.com" class="form-control bg-white text-dark border-0 shadow-sm">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted">Password</label>
                            <input type="password" name="password" required placeholder="Minimum 8 characters" class="form-control bg-white text-dark border-0 shadow-sm">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted">Assign Initial Role</label>
                            <select name="role" class="form-select bg-white text-dark border-0 shadow-sm">
                                @foreach($roles as $r)
                                    <option value="{{ $r->name }}">{{ strtoupper($r->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-secondary">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-gradient btn-sm px-4">Create User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Create Role Modal -->
    <div class="modal fade" id="createRoleModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark text-light border border-secondary">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title fw-bold"><i class="fa-solid fa-shield-halved me-2 text-pink-400"></i> Create New Role</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.roles.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small text-muted">Role Name</label>
                            <input type="text" name="name" required placeholder="e.g. manager, editor" class="form-control bg-white text-dark border-0 shadow-sm">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted">Assign Initial Permissions</label>
                            <div class="d-flex flex-column gap-2">
                                @foreach($permissions as $p)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $p->name }}" id="new_role_perm_{{ $p->id }}">
                                        <label class="form-check-label text-slate-300 small" for="new_role_perm_{{ $p->id }}">
                                            {{ $p->name }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-secondary">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-gradient btn-sm px-4">Create Role</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Create Permission Modal -->
    <div class="modal fade" id="createPermissionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark text-light border border-secondary">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title fw-bold"><i class="fa-solid fa-key me-2 text-pink-400"></i> Create New Permission</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.permissions.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small text-muted">Permission Name</label>
                            <input type="text" name="name" required placeholder="e.g. create products, delete reviews" class="form-control bg-white text-dark border-0 shadow-sm">
                        </div>
                    </div>
                    <div class="modal-footer border-secondary">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-gradient btn-sm px-4">Create Permission</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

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
