@extends('layouts.store')

@section('title', 'User & Permission Management | Admin - Gifts and Wraps')

@push('styles')
<style>
    .admin-card-luxury {
        background: #ffffff !important;
        color: #0f172a !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 24px !important;
        padding: 28px !important;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05) !important;
    }

    .hero-banner-admin {
        background: linear-gradient(135deg, rgba(92, 24, 48, 0.88) 0%, rgba(142, 42, 78, 0.88) 100%), url('https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=1600&q=80');
        background-size: cover;
        background-position: center;
        border-radius: 28px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 15px 35px rgba(142, 42, 78, 0.25);
    }

    .badge-role-admin {
        background: linear-gradient(135deg, #8e2a4e 0%, #5c1830 100%) !important;
        color: #ffffff !important;
        font-weight: 700 !important;
        padding: 5px 12px !important;
        border-radius: 9999px !important;
    }

    .badge-role-customer {
        background: #3b82f6 !important;
        color: #ffffff !important;
        font-weight: 700 !important;
        padding: 5px 12px !important;
        border-radius: 9999px !important;
    }

    .badge-permission-pill {
        background: #f1f5f9 !important;
        color: #475569 !important;
        border: 1px solid #cbd5e1 !important;
        font-weight: 600 !important;
        font-size: 0.78rem !important;
        padding: 4px 10px !important;
        border-radius: 9999px !important;
    }

    .admin-table-light th {
        background: #f8fafc !important;
        color: #475569 !important;
        font-weight: 700 !important;
        border-bottom: 2px solid #e2e8f0 !important;
        padding: 14px 16px !important;
    }

    .admin-table-light td {
        color: #0f172a !important;
        padding: 16px !important;
        border-bottom: 1px solid #f1f5f9 !important;
    }

    .avatar-initials {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: linear-gradient(135deg, #8e2a4e 0%, #5c1830 100%);
        color: #ffffff;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
    }
</style>
@endpush

@section('content')
<section class="page-wrap py-5">
    <div class="container-max">
        <!-- Hero Banner Header -->
        <div class="hero-banner-admin p-4 p-md-5 mb-5 text-white">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="badge bg-white/20 text-white border border-white/30 px-3.5 py-2 rounded-pill mb-3 inline-block font-bold">
                        <i class="fa-solid fa-user-shield text-amber-300 me-1"></i> Admin Security Center
                    </span>
                    <h1 class="text-4xl lg:text-5xl font-extrabold text-white mb-2 leading-tight">
                        User & Permission Control
                    </h1>
                    <p class="text-slate-100 text-lg mb-0 font-medium max-w-2xl">
                        Manage store administrators, staff roles, customer access levels, and fine-grained system permissions.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                    <div class="d-inline-flex flex-column align-items-lg-end">
                        <span class="text-3xl font-black text-amber-300 mb-1">{{ $users->total() }}</span>
                        <span class="text-slate-200 text-sm font-semibold uppercase tracking-wider">Registered System Users</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- System Notifications -->
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-2xl p-4 mb-4 d-flex align-items-center gap-3" style="background: #ecfdf5; border-left: 5px solid #10b981 !important;">
                <i class="fa-solid fa-circle-check text-emerald-600 fs-4"></i>
                <span class="text-emerald-900 font-bold mb-0">{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger border-0 shadow-sm rounded-2xl p-4 mb-4 d-flex align-items-center gap-3" style="background: #fef2f2; border-left: 5px solid #ef4444 !important;">
                <i class="fa-solid fa-triangle-exclamation text-rose-600 fs-4"></i>
                <span class="text-rose-900 font-bold mb-0">{{ session('error') }}</span>
            </div>
        @endif

        <!-- Action Bar -->
        <div class="admin-card-luxury mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h4 class="text-slate-900 font-extrabold mb-1">
                    <i class="fa-solid fa-users-gear text-pink-700 me-2"></i> Access Management Console
                </h4>
                <p class="text-slate-500 small mb-0 font-medium">Add new store accounts, define new access roles, or create granular security permissions.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-gradient px-4 py-2.5 rounded-full font-bold shadow" data-bs-toggle="modal" data-bs-target="#createUserModal">
                    <i class="fa-solid fa-user-plus me-1.5"></i> Add New User
                </button>
                <button type="button" class="btn btn-outline-custom px-4 py-2.5 rounded-full font-bold" data-bs-toggle="modal" data-bs-target="#createRoleModal">
                    <i class="fa-solid fa-shield-halved me-1.5"></i> Add Role
                </button>
                <button type="button" class="btn btn-light border border-slate-300 text-slate-800 px-4 py-2.5 rounded-full font-bold" data-bs-toggle="modal" data-bs-target="#createPermissionModal">
                    <i class="fa-solid fa-key me-1.5"></i> Add Permission
                </button>
            </div>
        </div>

        <div class="row g-4 lg:g-5">
            <!-- Left Side: Roles Overview Card -->
            <div class="col-lg-4">
                <div class="admin-card-luxury h-100">
                    <h5 class="text-slate-900 font-extrabold mb-3 pb-2 border-bottom border-slate-200">
                        <i class="fa-solid fa-shield-halved text-pink-700 me-2"></i> Configured Roles
                    </h5>
                    <div class="d-flex flex-column gap-3">
                        @foreach($roles as $role)
                            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge {{ $role->name == 'admin' ? 'badge-role-admin' : 'badge-role-customer' }} uppercase">
                                        {{ $role->name }}
                                    </span>
                                    <span class="text-slate-500 font-bold small">{{ $role->permissions->count() }} Perms</span>
                                </div>
                                <div class="d-flex flex-wrap gap-1 mt-2">
                                    @forelse($role->permissions as $perm)
                                        <span class="badge badge-permission-pill">{{ $perm->name }}</span>
                                    @empty
                                        <span class="text-slate-400 small italic font-medium">No direct permissions assigned</span>
                                    @endforelse
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right Side: Registered Users Listing Table -->
            <div class="col-lg-8">
                <div class="admin-card-luxury h-100">
                    <h5 class="text-slate-900 font-extrabold mb-3 pb-2 border-bottom border-slate-200">
                        <i class="fa-solid fa-users text-pink-700 me-2"></i> All Registered Accounts
                    </h5>
                    <div class="table-responsive rounded-2xl overflow-hidden border border-slate-200">
                        <table class="table admin-table-light align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>User Profile</th>
                                    <th>Assigned Role</th>
                                    <th>Custom Permissions</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users as $u)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="avatar-initials">
                                                    {{ strtoupper(substr($u->name, 0, 1)) }}
                                                </div>
                                                <div>
                                                    <b class="text-slate-900 font-extrabold fs-6 d-block">{{ $u->name }}</b>
                                                    <span class="text-slate-500 small font-medium">{{ $u->email }}</span>
                                                    @if($u->phone)
                                                        <small class="text-slate-400 d-block"><i class="fa-solid fa-phone me-1"></i>{{ $u->phone }}</small>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @forelse($u->roles as $r)
                                                <span class="badge {{ $r->name == 'admin' ? 'badge-role-admin' : 'badge-role-customer' }}">
                                                    {{ strtoupper($r->name) }}
                                                </span>
                                            @empty
                                                <span class="badge bg-slate-200 text-slate-700 font-semibold">No Role</span>
                                            @endforelse
                                        </td>
                                        <td>
                                            @forelse($u->permissions as $p)
                                                <span class="badge badge-permission-pill me-1 mb-1">{{ $p->name }}</span>
                                            @empty
                                                <span class="text-slate-400 small font-medium">-</span>
                                            @endforelse
                                        </td>
                                        <td class="text-end">
                                            <div class="d-flex justify-content-end gap-2">
                                                <button type="button" class="btn btn-sm btn-outline-custom rounded-pill px-3 font-bold" data-bs-toggle="modal" data-bs-target="#editUserRolesModal{{ $u->id }}">
                                                    <i class="fa-solid fa-user-pen me-1"></i> Assign
                                                </button>
                                                @if(auth()->id() !== $u->id)
                                                    <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete user account {{ $u->name }}?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle p-2" title="Delete User">
                                                            <i class="fa-solid fa-trash-can"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-slate-400 font-medium">No system users found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($users->hasPages())
                        <div class="mt-4 d-flex justify-content-center">
                            {{ $users->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modals -->

<!-- Edit User Roles & Permissions Modals -->
@foreach($users as $u)
    <div class="modal fade" id="editUserRolesModal{{ $u->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-3xl border-0 shadow-2xl overflow-hidden" style="background: #ffffff; color: #0f172a;">
                <div class="modal-header border-bottom border-slate-200 p-4" style="background: linear-gradient(135deg, #5c1830 0%, #8e2a4e 100%);">
                    <h5 class="modal-title font-extrabold text-white fs-5">
                        <i class="fa-solid fa-user-shield me-2 text-amber-300"></i> Manage Access: {{ $u->name }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.users.update-roles', $u->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="modal-body p-4 text-start">
                        <label class="form-label text-slate-800 font-extrabold mb-2">Assign System Roles:</label>
                        <div class="d-flex flex-column gap-2 mb-4 p-3 rounded-2xl bg-slate-50 border border-slate-200">
                            @foreach($roles as $r)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="roles[]" value="{{ $r->name }}" id="role_{{ $u->id }}_{{ $r->id }}" {{ $u->hasRole($r->name) ? 'checked' : '' }}>
                                    <label class="form-check-label text-slate-800 font-bold" for="role_{{ $u->id }}_{{ $r->id }}">
                                        <span class="badge {{ $r->name == 'admin' ? 'badge-role-admin' : 'badge-role-customer' }}">{{ strtoupper($r->name) }}</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>

                        <label class="form-label text-slate-800 font-extrabold mb-2">Direct Security Permissions:</label>
                        <div class="d-flex flex-column gap-2 mb-3 p-3 rounded-2xl bg-slate-50 border border-slate-200">
                            @foreach($permissions as $p)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $p->name }}" id="perm_{{ $u->id }}_{{ $p->id }}" {{ $u->hasDirectPermission($p->name) ? 'checked' : '' }}>
                                    <label class="form-check-label text-slate-700 font-semibold small" for="perm_{{ $u->id }}_{{ $p->id }}">
                                        {{ $p->name }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="modal-footer border-top border-slate-200 p-3.5 bg-slate-50">
                        <button type="button" class="btn btn-light rounded-full px-4 font-bold" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-gradient rounded-full px-5 font-bold shadow-md">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

<!-- Create User Modal -->
<div class="modal fade" id="createUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-3xl border-0 shadow-2xl overflow-hidden" style="background: #ffffff; color: #0f172a;">
            <div class="modal-header border-bottom border-slate-200 p-4" style="background: linear-gradient(135deg, #5c1830 0%, #8e2a4e 100%);">
                <h5 class="modal-title font-extrabold text-white fs-5">
                    <i class="fa-solid fa-user-plus me-2 text-amber-300"></i> Add New User Account
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label font-bold text-slate-800 small mb-1">Full Name</label>
                        <input type="text" name="name" required placeholder="John Doe" class="form-control rounded-xl border-slate-300 p-2.5 font-semibold text-slate-900">
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-bold text-slate-800 small mb-1">Email Address</label>
                        <input type="email" name="email" required placeholder="user@example.com" class="form-control rounded-xl border-slate-300 p-2.5 font-semibold text-slate-900">
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-bold text-slate-800 small mb-1">Password</label>
                        <input type="password" name="password" required placeholder="Minimum 8 characters" class="form-control rounded-xl border-slate-300 p-2.5 font-semibold text-slate-900">
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-bold text-slate-800 small mb-1">Assign Initial Role</label>
                        <select name="role" class="form-select rounded-xl border-slate-300 p-2.5 font-bold text-slate-900">
                            @foreach($roles as $r)
                                <option value="{{ $r->name }}">{{ strtoupper($r->name) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top border-slate-200 p-3.5 bg-slate-50">
                    <button type="button" class="btn btn-light rounded-full px-4 font-bold" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-gradient rounded-full px-5 font-bold shadow-md">Create User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Create Role Modal -->
<div class="modal fade" id="createRoleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-3xl border-0 shadow-2xl overflow-hidden" style="background: #ffffff; color: #0f172a;">
            <div class="modal-header border-bottom border-slate-200 p-4" style="background: linear-gradient(135deg, #5c1830 0%, #8e2a4e 100%);">
                <h5 class="modal-title font-extrabold text-white fs-5">
                    <i class="fa-solid fa-shield-halved me-2 text-amber-300"></i> Create New Role
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.roles.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label font-bold text-slate-800 small mb-1">Role Name</label>
                        <input type="text" name="name" required placeholder="e.g. manager, editor" class="form-control rounded-xl border-slate-300 p-2.5 font-semibold text-slate-900">
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-bold text-slate-800 small mb-1">Assign Initial Permissions</label>
                        <div class="d-flex flex-column gap-2 p-3 rounded-2xl bg-slate-50 border border-slate-200">
                            @foreach($permissions as $p)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $p->name }}" id="new_role_perm_{{ $p->id }}">
                                    <label class="form-check-label text-slate-700 font-semibold small" for="new_role_perm_{{ $p->id }}">
                                        {{ $p->name }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top border-slate-200 p-3.5 bg-slate-50">
                    <button type="button" class="btn btn-light rounded-full px-4 font-bold" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-gradient rounded-full px-5 font-bold shadow-md">Create Role</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Create Permission Modal -->
<div class="modal fade" id="createPermissionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-3xl border-0 shadow-2xl overflow-hidden" style="background: #ffffff; color: #0f172a;">
            <div class="modal-header border-bottom border-slate-200 p-4" style="background: linear-gradient(135deg, #5c1830 0%, #8e2a4e 100%);">
                <h5 class="modal-title font-extrabold text-white fs-5">
                    <i class="fa-solid fa-key me-2 text-amber-300"></i> Create New Permission
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.permissions.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label font-bold text-slate-800 small mb-1">Permission Name</label>
                        <input type="text" name="name" required placeholder="e.g. create products, delete reviews" class="form-control rounded-xl border-slate-300 p-2.5 font-semibold text-slate-900">
                    </div>
                </div>
                <div class="modal-footer border-top border-slate-200 p-3.5 bg-slate-50">
                    <button type="button" class="btn btn-light rounded-full px-4 font-bold" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-gradient rounded-full px-5 font-bold shadow-md">Create Permission</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
