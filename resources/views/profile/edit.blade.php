@extends('layouts.store')

@section('title', 'My Profile & Shipping Address | Gifts and Wraps')

@push('styles')
<style>
    .profile-card-luxury {
        background: #ffffff !important;
        color: #0f172a !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 24px !important;
        padding: 32px !important;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05) !important;
    }

    .hero-banner-profile {
        background: linear-gradient(135deg, rgba(92, 24, 48, 0.88) 0%, rgba(142, 42, 78, 0.88) 100%), url('https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=1600&q=80');
        background-size: cover;
        background-position: center;
        border-radius: 28px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 15px 35px rgba(142, 42, 78, 0.25);
    }

    .form-control-luxury {
        background: #ffffff !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 14px !important;
        padding: 12px 16px !important;
        font-weight: 600 !important;
        color: #0f172a !important;
        transition: all 0.2s ease;
    }

    .form-control-luxury:focus {
        border-color: #8e2a4e !important;
        box-shadow: 0 0 0 4px rgba(142, 42, 78, 0.15) !important;
    }
</style>
@endpush

@section('content')
<section class="page-wrap py-5">
    <div class="container-max">
        <!-- Hero Header -->
        <div class="hero-banner-profile p-4 p-md-5 mb-5 text-white">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="badge bg-white/20 text-white border border-white/30 px-3.5 py-2 rounded-pill mb-3 inline-block font-bold">
                        <i class="fa-solid fa-user-gear text-amber-300 me-1"></i> Account Settings
                    </span>
                    <h1 class="text-4xl lg:text-5xl font-extrabold text-white mb-2 leading-tight" style="font-family: 'Playfair Display', Georgia, serif;">
                        Manage Profile & Address
                    </h1>
                    <p class="text-slate-100 text-lg mb-0 font-medium max-w-2xl">
                        Update your contact details, primary shipping address, and security credentials for seamless gift ordering.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                    <div class="d-inline-flex align-items-center gap-3">
                        @if(auth()->user()->profile_photo)
                            <img src="{{ Str::startsWith(auth()->user()->profile_photo, 'uploads/') ? asset(auth()->user()->profile_photo) : asset('storage/' . auth()->user()->profile_photo) }}" alt="{{ auth()->user()->name }}" class="rounded-circle border-2 border-white shadow-lg" style="width: 64px; height: 64px; object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-amber-400 text-slate-900 font-extrabold d-flex align-items-center justify-content-center shadow-lg" style="width: 64px; height: 64px; font-size: 24px;">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        @endif
                        <div class="d-flex flex-column align-items-start text-start">
                            <span class="text-2xl font-black text-amber-300 mb-1">{{ Str::limit(auth()->user()->name, 18) }}</span>
                            <span class="text-slate-200 text-sm font-semibold uppercase tracking-wider">{{ auth()->user()->email }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Success Toast Alert -->
        @if (session('status') === 'profile-updated')
            <div class="alert alert-success border-0 shadow-sm rounded-2xl p-4 mb-4 d-flex align-items-center gap-3" style="background: #ecfdf5; border-left: 5px solid #10b981 !important;">
                <i class="fa-solid fa-circle-check text-emerald-600 fs-4"></i>
                <div>
                    <h6 class="text-emerald-900 font-extrabold mb-0">Profile Updated Successfully!</h6>
                    <p class="text-emerald-700 small mb-0 font-medium">Your profile photo, contact phone, and delivery details have been saved.</p>
                </div>
            </div>
        @endif

        @if (session('status') === 'password-updated')
            <div class="alert alert-success border-0 shadow-sm rounded-2xl p-4 mb-4 d-flex align-items-center gap-3" style="background: #ecfdf5; border-left: 5px solid #10b981 !important;">
                <i class="fa-solid fa-key text-emerald-600 fs-4"></i>
                <div>
                    <h6 class="text-emerald-900 font-extrabold mb-0">Password Changed Successfully!</h6>
                    <p class="text-emerald-700 small mb-0 font-medium">Your security password has been updated.</p>
                </div>
            </div>
        @endif

        <div class="row g-4 lg:g-5">
            <!-- Left Column: Personal Info & Shipping Address Form -->
            <div class="col-lg-7">
                <div class="profile-card-luxury">
                    <h3 class="text-2xl font-extrabold text-slate-900 mb-1">
                        <i class="fa-solid fa-id-card text-pink-700 me-2"></i> Personal Details & Address
                    </h3>
                    <p class="text-slate-500 small mb-4 font-medium">This information will automatically pre-fill your gift checkout forms.</p>

                    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('patch')

                        <div class="row g-3">
                            <!-- Profile Photo Upload -->
                            <div class="col-12">
                                <label class="form-label font-extrabold text-slate-800 small">Profile Picture <span class="text-slate-500 font-normal">(Optional)</span></label>
                                <div class="d-flex align-items-center gap-3 p-3 rounded-2xl bg-slate-50 border border-slate-200">
                                    @if($user->profile_photo)
                                        <img src="{{ Str::startsWith($user->profile_photo, 'uploads/') ? asset($user->profile_photo) : asset('storage/' . $user->profile_photo) }}" alt="{{ $user->name }}" class="rounded-circle border shadow-sm flex-shrink-0" style="width: 56px; height: 56px; object-fit: cover;">
                                    @else
                                        <div class="rounded-circle bg-pink-700 text-white font-extrabold d-flex align-items-center justify-content-center flex-shrink-0" style="width: 56px; height: 56px; font-size: 20px;">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div class="flex-grow-1">
                                        <input type="file" name="profile_photo" class="form-control form-control-luxury text-sm" accept="image/*">
                                        <small class="text-slate-500 font-medium d-block mt-1"><i class="fa-solid fa-info-circle me-1 text-pink-600"></i>Stored in storage/app/public/users. Formats: JPG, PNG, WEBP, GIF (Max 2MB)</small>
                                    </div>
                                </div>
                                @error('profile_photo')
                                    <span class="text-rose-600 small font-semibold mt-1 d-block">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Full Name -->
                            <div class="col-md-6">
                                <label class="form-label font-extrabold text-slate-800 small">Full Name <span class="text-rose-600">*</span></label>
                                <input type="text" name="name" class="form-control form-control-luxury" placeholder="Enter Your Full Name" value="{{ old('name', $user->name) }}" required>
                                @error('name')
                                    <span class="text-rose-600 small font-semibold mt-1 d-block">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Phone Number -->
                            <div class="col-md-6">
                                <label class="form-label font-extrabold text-slate-800 small">Phone / Mobile Number</label>
                                <input type="text" name="phone" class="form-control form-control-luxury" placeholder="Enter Your Mobile Number" value="{{ old('phone', $user->phone) }}">
                                @error('phone')
                                    <span class="text-rose-600 small font-semibold mt-1 d-block">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Email Address -->
                            <div class="col-12">
                                <label class="form-label font-extrabold text-slate-800 small">Email Address <span class="text-rose-600">*</span></label>
                                <input type="email" name="email" class="form-control form-control-luxury" placeholder="Enter Your Email Address" value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                    <span class="text-rose-600 small font-semibold mt-1 d-block">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Delivery Address -->
                            <div class="col-12">
                                <label class="form-label font-extrabold text-slate-800 small">Default Delivery Street Address</label>
                                <textarea name="address" rows="3" class="form-control form-control-luxury" placeholder="House no, Apartment/Building, Street, Landmark...">{{ old('address', $user->address) }}</textarea>
                                @error('address')
                                    <span class="text-rose-600 small font-semibold mt-1 d-block">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- City -->
                            <div class="col-md-5">
                                <label class="form-label font-extrabold text-slate-800 small">City / District</label>
                                <input type="text" name="city" class="form-control form-control-luxury" placeholder="Enter Your City / District" value="{{ old('city', $user->city) }}">
                                @error('city')
                                    <span class="text-rose-600 small font-semibold mt-1 d-block">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- State -->
                            <div class="col-md-4">
                                <label class="form-label font-extrabold text-slate-800 small">State</label>
                                <input type="text" name="state" class="form-control form-control-luxury" placeholder="Enter Your State" value="{{ old('state', $user->state) }}">
                                @error('state')
                                    <span class="text-rose-600 small font-semibold mt-1 d-block">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Pincode -->
                            <div class="col-md-3">
                                <label class="form-label font-extrabold text-slate-800 small">Pincode</label>
                                <input type="text" name="pincode" class="form-control form-control-luxury" placeholder="Enter Your Pincode" maxlength="10" value="{{ old('pincode', $user->pincode) }}">
                                @error('pincode')
                                    <span class="text-rose-600 small font-semibold mt-1 d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top border-slate-200">
                            <button type="submit" class="btn btn-gradient px-5 py-3 rounded-full font-bold shadow-md">
                                <i class="fa-solid fa-floppy-disk me-2"></i> Save Profile Details
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Right Column: Change Password -->
            <div class="col-lg-5">
                <div class="profile-card-luxury">
                    <h3 class="text-2xl font-extrabold text-slate-900 mb-1">
                        <i class="fa-solid fa-lock text-pink-700 me-2"></i> Update Password
                    </h3>
                    <p class="text-slate-500 small mb-4 font-medium">Ensure your account is using a long, random password to stay secure.</p>

                    <form method="post" action="{{ route('password.update') }}">
                        @csrf
                        @method('put')

                        <div class="mb-3">
                            <label class="form-label font-extrabold text-slate-800 small">Current Password</label>
                            <input type="password" name="current_password" class="form-control form-control-luxury" required autocomplete="current-password">
                            @error('current_password', 'updatePassword')
                                <span class="text-rose-600 small font-semibold mt-1 d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label font-extrabold text-slate-800 small">New Password</label>
                            <input type="password" name="password" class="form-control form-control-luxury" required autocomplete="new-password">
                            @error('password', 'updatePassword')
                                <span class="text-rose-600 small font-semibold mt-1 d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label font-extrabold text-slate-800 small">Confirm New Password</label>
                            <input type="password" name="password_confirmation" class="form-control form-control-luxury" required autocomplete="new-password">
                            @error('password_confirmation', 'updatePassword')
                                <span class="text-rose-600 small font-semibold mt-1 d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="btn btn-outline-custom w-100 py-3 rounded-full font-bold">
                                <i class="fa-solid fa-shield-halved me-2"></i> Update Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
