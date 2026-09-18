@extends('admin.admin_master')

@section('title', 'User & Permission Management - Admin Panel')

@section('admin')
<div class="container">
    <div class="page-inner">

        {{-- Page Header --}}
        <div class="d-flex align-items-center justify-content-between flex-column flex-md-row pt-2 pb-4">
            <div>
                <h3 class="fw-bold mb-1">User & Permission Management</h3>
                <p class="text-muted mb-0 small">
                    Assign Super Admin, Manager, and Staff roles or customize module-wise permissions (Banners, Products, Orders, Reports).
                </p>
            </div>
            <div class="mt-3 mt-md-0 d-flex gap-2">
                <button type="button" class="btn btn-primary btn-round shadow-sm" data-bs-toggle="modal" data-bs-target="#createUserModal">
                    <i class="fas fa-user-plus me-1"></i> Add User
                </button>
                <button type="button" class="btn btn-outline-primary btn-round shadow-sm" data-bs-toggle="modal" data-bs-target="#createRoleModal">
                    <i class="fas fa-user-shield me-1"></i> Add Role
                </button>
                <button type="button" class="btn btn-outline-secondary btn-round shadow-sm" data-bs-toggle="modal" data-bs-target="#createPermissionModal">
                    <i class="fas fa-key me-1"></i> Add Permission
                </button>
            </div>
        </div>

        {{-- System Notifications --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                <i class="fas fa-check-circle me-2 fs-5"></i> <strong>Success:</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                <i class="fas fa-exclamation-triangle me-2 fs-5"></i> <strong>Error:</strong> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row g-4">
            {{-- Left Side: Configured Roles Card --}}
            <div class="col-lg-4">
                <div class="card card-round shadow-sm h-100 border-0">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 fw-bold text-dark">
                            <i class="fas fa-shield-alt text-primary me-2"></i> Configured Roles
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex flex-column gap-3">
                            @foreach($roles as $role)
                                <div class="p-3 rounded border bg-light shadow-sm">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge {{ in_array($role->name, ['admin', 'super-admin']) ? 'bg-danger' : ($role->name == 'manager' ? 'bg-info text-dark' : 'bg-primary') }} text-uppercase px-2.5 py-1.5">
                                            <i class="fas {{ in_array($role->name, ['admin', 'super-admin']) ? 'fa-crown' : 'fa-user-shield' }} me-1"></i> {{ $role->name }}
                                        </span>
                                        <span class="badge bg-white text-muted border fw-bold">{{ $role->permissions->count() }} Perms</span>
                                    </div>
                                    <div class="d-flex flex-wrap gap-1 mt-2">
                                        @forelse($role->permissions->take(8) as $perm)
                                            <span class="badge bg-white text-dark border small py-1">{{ $perm->name }}</span>
                                        @empty
                                            <span class="text-muted small italic">No specific permissions attached</span>
                                        @endforelse
                                        @if($role->permissions->count() > 8)
                                            <span class="badge bg-secondary text-white small">+{{ $role->permissions->count() - 8 }} more</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Side: Registered Accounts Listing --}}
            <div class="col-lg-8">
                <div class="card card-round shadow-sm h-100 border-0">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="card-title mb-0 fw-bold text-dark">
                            <i class="fas fa-users text-primary me-2"></i> User Accounts & Access Controls ({{ $users->total() }})
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light small text-uppercase">
                                    <tr>
                                        <th class="ps-4">User Details</th>
                                        <th>Assigned Roles</th>
                                        <th>Direct Permissions</th>
                                        <th class="text-end pe-4">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($users as $u)
                                        <tr>
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center gap-3">
                                                    @if($u->profile_photo)
                                                        @php
                                                            $photoUrl = \Illuminate\Support\Str::startsWith($u->profile_photo, ['http://', 'https://']) 
                                                                ? $u->profile_photo 
                                                                : (\Illuminate\Support\Str::startsWith($u->profile_photo, 'uploads/') 
                                                                    ? asset($u->profile_photo) 
                                                                    : asset('storage/' . $u->profile_photo));
                                                        @endphp
                                                        <img src="{{ $photoUrl }}" alt="{{ $u->name }}" class="rounded-circle border shadow-sm" style="width: 42px; height: 42px; object-fit: cover;">
                                                    @else
                                                        <div class="avatar avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm" style="width: 42px; height: 42px; font-size: 16px;">
                                                            {{ strtoupper(substr($u->name, 0, 1)) }}
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <span class="fw-bold text-dark d-block">{{ $u->name }}</span>
                                                        <small class="text-muted">{{ $u->email }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @forelse($u->roles as $r)
                                                    <span class="badge {{ in_array($r->name, ['admin', 'super-admin']) ? 'bg-danger' : ($r->name == 'manager' ? 'bg-info text-dark' : 'bg-primary') }} text-uppercase mb-1">
                                                        {{ strtoupper($r->name) }}
                                                    </span>
                                                @empty
                                                    <span class="badge bg-secondary">CUSTOMER</span>
                                                @endforelse
                                            </td>
                                            <td>
                                                @forelse($u->permissions->take(3) as $p)
                                                    <span class="badge bg-light text-dark border me-1 mb-1">{{ $p->name }}</span>
                                                @empty
                                                    <span class="text-muted small">Inherited from Role</span>
                                                @endforelse
                                                @if($u->permissions->count() > 3)
                                                    <span class="badge bg-secondary text-white small">+{{ $u->permissions->count() - 3 }}</span>
                                                @endif
                                            </td>
                                            <td class="text-end pe-4">
                                                <div class="d-flex justify-content-end gap-1">
                                                    <button type="button" class="btn btn-sm btn-outline-primary btn-round" data-bs-toggle="modal" data-bs-target="#editUserRolesModal{{ $u->id }}" title="Assign Roles & Permissions">
                                                        <i class="fas fa-user-shield me-1"></i> Permissions
                                                    </button>
                                                    @if(auth()->id() !== $u->id)
                                                        <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Delete user account {{ $u->name }}?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-outline-danger btn-round" title="Delete User">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-4 text-muted">No system users found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if($users->hasPages())
                            <div class="p-3 d-flex justify-content-center border-top">
                                {{ $users->links('pagination::bootstrap-5') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- Modals --}}

{{-- Edit User Roles & Permissions Modal --}}
@foreach($users as $u)
    <div class="modal fade" id="editUserRolesModal{{ $u->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold">
                        <i class="fas fa-user-shield me-2"></i> Manage Permissions & Role: {{ $u->name }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.users.update-roles', $u->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="modal-body p-4">
                        <label class="form-label fw-bold mb-2 text-dark">Assign Role:</label>
                        <div class="row g-2 mb-4 p-3 bg-light rounded border">
                            @foreach($roles as $r)
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="roles[]" value="{{ $r->name }}" id="role_{{ $u->id }}_{{ $r->id }}" {{ $u->hasRole($r->name) ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold" for="role_{{ $u->id }}_{{ $r->id }}">
                                            <span class="badge {{ in_array($r->name, ['admin', 'super-admin']) ? 'bg-danger' : ($r->name == 'manager' ? 'bg-info text-dark' : 'bg-primary') }}">{{ strtoupper($r->name) }}</span>
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <label class="form-label fw-bold mb-2 text-dark">Direct Permissions (Module Wise Access):</label>
                        <div class="row g-3 p-3 bg-light rounded border" style="max-height: 350px; overflow-y: auto;">
                            @foreach($permissions as $p)
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $p->name }}" id="perm_{{ $u->id }}_{{ $p->id }}" {{ $u->hasDirectPermission($p->name) ? 'checked' : '' }}>
                                        <label class="form-check-label small text-capitalize fw-semibold text-dark" for="perm_{{ $u->id }}_{{ $p->id }}">
                                            <i class="fas fa-check-circle text-success me-1"></i> {{ $p->name }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary btn-round" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-round px-4 fw-bold">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

{{-- Create User Modal --}}
<div class="modal fade" id="createUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-user-plus me-2"></i> Add New User Account
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small mb-1">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" required placeholder="Enter your full name" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small mb-1">Email Address <span class="text-danger">*</span></label>
                        <input type="email" name="email" required placeholder="Enter your email address" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small mb-1">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" required placeholder="Enter your 8 characters password" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small mb-1">Profile Photo</label>
                        <input type="file" name="profile_photo" class="form-control" accept="image/*">
                        <small class="text-muted d-block mt-1">Saved to <code>public/uploads/users/</code>.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small mb-1">Assign Initial Role</label>
                        <select name="role" class="form-select fw-bold">
                            @foreach($roles as $r)
                                <option value="{{ $r->name }}" {{ $r->name == 'manager' ? 'selected' : '' }}>{{ strtoupper($r->name) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-round" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-round px-4 fw-bold">Create User</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Create Role Modal --}}
<div class="modal fade" id="createRoleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-user-shield me-2"></i> Create New Role
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.roles.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small mb-1">Role Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" required placeholder="e.g. manager, editor, banner_manager" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small mb-2">Select Included Permissions:</label>
                        <div class="row g-3 p-3 bg-light rounded border" style="max-height: 320px; overflow-y: auto;">
                            @foreach($permissions as $p)
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $p->name }}" id="new_role_perm_{{ $p->id }}">
                                        <label class="form-check-label small text-capitalize fw-semibold text-dark" for="new_role_perm_{{ $p->id }}">
                                            <i class="fas fa-key text-warning me-1"></i> {{ $p->name }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-round" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-round px-4 fw-bold">Create Role</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Create Permission Modal --}}
<div class="modal fade" id="createPermissionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-key me-2"></i> Create New Custom Permission
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.permissions.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small mb-1">Permission Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" required placeholder="e.g. manage discounts, view logs" class="form-control">
                        <small class="text-muted d-block mt-1">Use lowercase descriptive names (e.g., <code>edit banner</code>).</small>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-round" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-round px-4 fw-bold">Create Permission</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
