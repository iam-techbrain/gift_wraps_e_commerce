@extends('admin.admin_master')

@section('title', 'Admin Profile Settings - Kaiadmin Panel')

@section('admin')
<div class="container">
    <div class="page-inner">

        {{-- Page Header --}}
        <div class="d-flex align-items-center justify-content-between flex-column flex-md-row pt-2 pb-4">
            <div>
                <h3 class="fw-bold mb-1">Admin Profile Settings</h3>
                <p class="text-muted mb-0 small">
                    Manage your administrator credentials, personal details, avatar photo, and security password.
                </p>
            </div>
            <div class="mt-3 mt-md-0">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-round">
                    <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
                </a>
            </div>
        </div>

        {{-- Notifications --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-left: 5px solid #10b981 !important;">
                <i class="fas fa-check-circle me-2 fs-5"></i> <strong>Success!</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-left: 5px solid #ef4444 !important;">
                <i class="fas fa-exclamation-triangle me-2 fs-5"></i> <strong>Error!</strong> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i> <strong>Please check errors below:</strong>
                <ul class="mb-0 mt-2 ps-3 small">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Statistics Row --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="card card-stats card-round shadow-sm border-0">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-primary bubble-shadow-small">
                                    <i class="fas fa-shopping-bag"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category">Total Orders</p>
                                    <h4 class="card-title">{{ number_format($totalOrders) }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card card-stats card-round shadow-sm border-0">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-info bubble-shadow-small">
                                    <i class="fas fa-boxes"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category">Products</p>
                                    <h4 class="card-title">{{ number_format($totalProducts) }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card card-stats card-round shadow-sm border-0">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-secondary bubble-shadow-small">
                                    <i class="fas fa-th-large"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category">Categories</p>
                                    <h4 class="card-title">{{ number_format($totalCategories) }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card card-stats card-round shadow-sm border-0">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-success bubble-shadow-small">
                                    <i class="fas fa-user-shield"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category">Account Role</p>
                                    <h4 class="card-title text-capitalize">{{ $user->roles->first()?->name ?? 'Admin' }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Main Profile Content --}}
        <div class="row g-4">

            {{-- Left Column: Admin Profile Card --}}
            <div class="col-lg-4">
                <div class="card card-round shadow-sm border-0 text-center">
                    <div class="card-body p-4">
                        <div class="position-relative d-inline-block mb-3">
                            @if($user->profile_photo)
                                @php
                                    $photoUrl = \Illuminate\Support\Str::startsWith($user->profile_photo, ['http://', 'https://']) 
                                        ? $user->profile_photo 
                                        : (\Illuminate\Support\Str::startsWith($user->profile_photo, 'uploads/') 
                                            ? asset($user->profile_photo) 
                                            : asset('storage/' . $user->profile_photo));
                                @endphp
                                <img src="{{ $photoUrl }}" alt="{{ $user->name }}" class="rounded-circle border border-3 border-primary shadow" style="width: 120px; height: 120px; object-fit: cover;">
                            @else
                                <div class="rounded-circle bg-primary text-white font-black d-flex align-items-center justify-content-center mx-auto shadow" style="width: 120px; height: 120px; font-size: 42px;">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                            @endif
                            <span class="position-absolute bottom-0 end-0 bg-success border border-2 border-white rounded-circle p-2" title="Active Admin"></span>
                        </div>

                        <h4 class="fw-bold mb-1 text-dark">{{ $user->name }}</h4>
                        <p class="text-muted mb-2 small">{{ $user->email }}</p>

                        <div class="d-flex justify-content-center gap-1 mb-3">
                            <span class="badge bg-primary px-3 py-1.5 rounded-pill text-uppercase">
                                <i class="fas fa-crown me-1"></i> {{ $user->roles->first()?->name ?? 'Administrator' }}
                            </span>
                        </div>

                        <hr class="my-3">

                        <div class="text-start small">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted"><i class="fas fa-phone me-2 text-primary"></i> Phone:</span>
                                <span class="fw-bold text-dark">{{ $user->phone ?? 'Not provided' }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted"><i class="fas fa-calendar-alt me-2 text-primary"></i> Member Since:</span>
                                <span class="fw-bold text-dark">{{ $user->created_at ? $user->created_at->format('M d, Y') : 'N/A' }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-0">
                                <span class="text-muted"><i class="fas fa-shield-alt me-2 text-primary"></i> Status:</span>
                                <span class="badge bg-success">Verified Active</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Security Quick Note Card --}}
                <div class="card card-round shadow-sm border-0 mt-4">
                    <div class="card-header bg-light">
                        <div class="card-title text-dark fw-bold fs-6">
                            <i class="fas fa-lock text-primary me-2"></i> Security Best Practices
                        </div>
                    </div>
                    <div class="card-body small text-muted">
                        <ul class="ps-3 mb-0">
                            <li class="mb-2">Use a strong password combining uppercase, lowercase, numbers, and symbols.</li>
                            <li class="mb-2">Ensure your email address is active for critical admin recovery codes.</li>
                            <li class="mb-0">Always logout when accessing the admin panel on shared devices.</li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Right Column: Admin Profile Edit Forms --}}
            <div class="col-lg-8">

                {{-- Card 1: Personal Details Form --}}
                <div class="card card-round shadow-sm border-0 mb-4">
                    <div class="card-header bg-white border-bottom py-3">
                        <div class="card-title text-dark fw-bold fs-5">
                            <i class="fas fa-user-edit text-primary me-2"></i> Edit Account Details
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data">
                            @csrf

                            <div class="row g-3">
                                {{-- Full Name --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-dark">Full Name <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fas fa-user text-muted"></i></span>
                                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required placeholder="Enter full name">
                                    </div>
                                </div>

                                {{-- Email Address --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-dark">Email Address <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fas fa-envelope text-muted"></i></span>
                                        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required placeholder="Enter email address">
                                    </div>
                                </div>

                                {{-- Phone Number --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-dark">Phone / WhatsApp Number</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fas fa-phone text-muted"></i></span>
                                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" placeholder="+91 98765 43210">
                                    </div>
                                </div>

                                {{-- Profile Picture Upload --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-dark">Profile Picture</label>
                                    <input type="file" name="profile_photo" class="form-control" accept="image/*">
                                    <small class="text-muted d-block mt-1">Saved to <code>public/uploads/users/</code>. Max: 3MB.</small>
                                </div>

                                <div class="col-12 pt-2 text-end">
                                    <button type="submit" class="btn btn-primary btn-round px-4 font-bold shadow-sm">
                                        <i class="fas fa-save me-1"></i> Save Changes
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Card 2: Security & Password Update Form --}}
                <div class="card card-round shadow-sm border-0">
                    <div class="card-header bg-white border-bottom py-3">
                        <div class="card-title text-dark fw-bold fs-5">
                            <i class="fas fa-key text-warning me-2"></i> Security Password Update
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('admin.profile.password') }}">
                            @csrf

                            <div class="row g-3">
                                {{-- Current Password --}}
                                <div class="col-12">
                                    <label class="form-label fw-bold text-dark">Current Password <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fas fa-lock text-muted"></i></span>
                                        <input type="password" name="current_password" class="form-control" required placeholder="Enter current security password">
                                    </div>
                                </div>

                                {{-- New Password --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-dark">New Password <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fas fa-key text-muted"></i></span>
                                        <input type="password" name="password" class="form-control" required placeholder="Min 8 characters">
                                    </div>
                                </div>

                                {{-- Confirm Password --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-dark">Confirm New Password <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fas fa-check-double text-muted"></i></span>
                                        <input type="password" name="password_confirmation" class="form-control" required placeholder="Repeat new password">
                                    </div>
                                </div>

                                <div class="col-12 pt-2 text-end">
                                    <button type="submit" class="btn btn-warning btn-round px-4 font-bold shadow-sm text-dark">
                                        <i class="fas fa-shield-alt me-1"></i> Change Password
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection
