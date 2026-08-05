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
                    Manage admin accounts, staff roles, customer permissions, and security controls.
                </p>
            </div>
            <div class="mt-3 mt-md-0 d-flex gap-2">
                <button type="button" class="btn btn-primary btn-round" data-bs-toggle="modal" data-bs-target="#createUserModal">
                    <i class="fas fa-user-plus me-1"></i> Add User
                </button>
                <button type="button" class="btn btn-outline-primary btn-round" data-bs-toggle="modal" data-bs-target="#createRoleModal">
                    <i class="fas fa-user-shield me-1"></i> Add Role
                </button>
                <button type="button" class="btn btn-outline-secondary btn-round" data-bs-toggle="modal" data-bs-target="#createPermissionModal">
                    <i class="fas fa-key me-1"></i> Add Permission
                </button>
            </div>
        </div>

        {{-- System Notifications --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> <strong>Success:</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i> <strong>Error:</strong> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row">
            {{-- Left Side: Configured Roles Card --}}
            <div class="col-lg-4 mb-4">
                <div class="card card-round shadow-sm h-100">
                    <div class="card-header bg-white py-3">
                        <h5 class="card-title mb-0 fw-bold">
                            <i class="fas fa-shield-alt text-primary me-2"></i> Configured Roles
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex flex-column gap-3">
                            @foreach($roles as $role)
                                <div class="p-3 rounded border bg-light">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge {{ $role->name == 'admin' ? 'bg-danger' : 'bg-primary' }} text-uppercase">
                                            {{ $role->name }}
                                        </span>
                                        <small class="text-muted fw-bold">{{ $role->permissions->count() }} Perms</small>
                                    </div>
                                    <div class="d-flex flex-wrap gap-1 mt-2">
                                        @forelse($role->permissions as $perm)
                                            <span class="badge bg-white text-dark border">{{ $perm->name }}</span>
                                        @empty
                                            <span class="text-muted small italic">No permissions assigned</span>
                                        @endforelse
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Side: Registered Accounts Listing --}}
            <div class="col-lg-8 mb-4">
                <div class="card card-round shadow-sm h-100">
                    <div class="card-header bg-white py-3">
                        <h5 class="card-title mb-0 fw-bold">
                            <i class="fas fa-users text-primary me-2"></i> Registered Accounts ({{ $users->total() }})
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>User Info</th>
                                        <th>Role</th>
                                        <th>Permissions</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($users as $u)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    @if($u->profile_photo)
                                                        <img src="{{ asset('storage/' . $u->profile_photo) }}" alt="{{ $u->name }}" class="rounded-circle border shadow-sm" style="width: 42px; height: 42px; object-fit: cover;">
                                                    @else
                                                        <div class="avatar avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 42px; height: 42px; font-size: 16px;">
                                                            {{ strtoupper(substr($u->name, 0, 1)) }}
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <span class="fw-bold text-dark d-block">{{ $u->name }}</span>
                                                        <small class="text-muted">{{ $u->email }}</small>
                                                        @if($u->phone)
                                                            <small class="text-muted d-block"><i class="fas fa-phone me-1"></i>{{ $u->phone }}</small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @forelse($u->roles as $r)
                                                    <span class="badge {{ $r->name == 'admin' ? 'bg-danger' : 'bg-primary' }}">
                                                        {{ strtoupper($r->name) }}
                                                    </span>
                                                @empty
                                                    <span class="badge bg-secondary">No Role</span>
                                                @endforelse
                                            </td>
                                            <td>
                                                @forelse($u->permissions as $p)
                                                    <span class="badge bg-light text-dark border me-1 mb-1">{{ $p->name }}</span>
                                                @empty
                                                    <span class="text-muted small">-</span>
                                                @endforelse
                                            </td>
                                            <td class="text-end">
                                                <div class="d-flex justify-content-end gap-1">
                                                    <button type="button" class="btn btn-sm btn-outline-primary btn-round" data-bs-toggle="modal" data-bs-target="#editUserRolesModal{{ $u->id }}">
                                                        <i class="fas fa-user-edit me-1"></i> Assign
                                                    </button>
                                                    @if(auth()->id() !== $u->id)
                                                        <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Delete user {{ $u->name }}?')">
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
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold">
                        <i class="fas fa-user-shield me-2"></i> Manage Access: {{ $u->name }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.users.update-roles', $u->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="modal-body">
                        <label class="form-label fw-bold mb-2">Assign System Roles:</label>
                        <div class="d-flex flex-column gap-2 mb-4 p-3 bg-light rounded border">
                            @foreach($roles as $r)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="roles[]" value="{{ $r->name }}" id="role_{{ $u->id }}_{{ $r->id }}" {{ $u->hasRole($r->name) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-bold" for="role_{{ $u->id }}_{{ $r->id }}">
                                        <span class="badge {{ $r->name == 'admin' ? 'bg-danger' : 'bg-primary' }}">{{ strtoupper($r->name) }}</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>

                        <label class="form-label fw-bold mb-2">Direct Security Permissions:</label>
                        <div class="d-flex flex-column gap-2 mb-3 p-3 bg-light rounded border">
                            @foreach($permissions as $p)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $p->name }}" id="perm_{{ $u->id }}_{{ $p->id }}" {{ $u->hasDirectPermission($p->name) ? 'checked' : '' }}>
                                    <label class="form-check-label small" for="perm_{{ $u->id }}_{{ $p->id }}">
                                        {{ $p->name }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary btn-round" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-round">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

{{-- Create User Modal --}}
<div class="modal fade" id="createUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-user-plus me-2"></i> Add New User Account
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold small mb-1">Full Name</label>
                        <input type="text" name="name" required placeholder="John Doe" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small mb-1">Email Address</label>
                        <input type="email" name="email" required placeholder="user@example.com" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small mb-1">Password</label>
                        <input type="password" name="password" required placeholder="Minimum 8 characters" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small mb-1">Profile Photo <span class="text-muted font-weight-normal">(Optional)</span></label>
                        <input type="file" name="profile_photo" class="form-control" accept="image/*">
                        <small class="text-muted d-block mt-1"><i class="fas fa-info-circle me-1"></i>Saved to storage/app/public/users. Allowed: JPG, PNG, WEBP, GIF (Max 2MB)</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small mb-1">Assign Initial Role</label>
                        <select name="role" class="form-select">
                            @foreach($roles as $r)
                                <option value="{{ $r->name }}">{{ strtoupper($r->name) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-round" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-round">Create User</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Create Role Modal --}}
<div class="modal fade" id="createRoleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-user-shield me-2"></i> Create New Role
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.roles.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold small mb-1">Role Name</label>
                        <input type="text" name="name" required placeholder="e.g. manager, editor" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small mb-1">Assign Initial Permissions</label>
                        <div class="d-flex flex-column gap-2 p-3 bg-light rounded border">
                            @foreach($permissions as $p)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $p->name }}" id="new_role_perm_{{ $p->id }}">
                                    <label class="form-check-label small" for="new_role_perm_{{ $p->id }}">
                                        {{ $p->name }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-round" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-round">Create Role</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Create Permission Modal --}}
<div class="modal fade" id="createPermissionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-key me-2"></i> Create New Permission
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.permissions.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold small mb-1">Permission Name</label>
                        <input type="text" name="name" required placeholder="e.g. create products" class="form-control">
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-round" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-round">Create Permission</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
