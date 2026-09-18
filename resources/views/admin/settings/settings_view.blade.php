@extends('admin.admin_master')

@section('title', 'Store Settings & Charges - Admin Panel')

@section('admin')
<div class="container">
    <div class="page-inner">

        {{-- Page Header --}}
        <div class="d-flex align-items-center justify-content-between flex-column flex-md-row pt-2 pb-4">
            <div>
                <h3 class="fw-bold mb-1">Store Settings & Taxes / Charges</h3>
                <p class="text-muted mb-0 small">
                    Configure store-wide announcement, tax rates, shipping fees, gift packing charges, and service fees.
                </p>
            </div>
        </div>

        {{-- System Notifications --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                <i class="fas fa-check-circle me-2 fs-5"></i> <strong>Success:</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-4">
                {{-- Brand Identity: Logo & Favicon Upload --}}
                <div class="col-12">
                    <div class="card card-round shadow-sm border-0">
                        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <h5 class="card-title mb-0 fw-bold text-dark">
                                <i class="fas fa-palette text-primary me-2"></i> Brand Logo & Website Favicon
                            </h5>
                            <span class="badge bg-light text-muted border px-3 py-2 small">
                                <i class="fas fa-magic me-1 text-warning"></i> Updates Storefront Header, Footer, Preloader & Tab Icon
                            </span>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-4">
                                {{-- Site Logo --}}
                                <div class="col-lg-7">
                                    <label class="form-label fw-bold small text-dark">
                                        Website Main Brand Logo
                                    </label>
                                    <div class="p-3 bg-light rounded-3 border d-flex flex-column flex-sm-row align-items-center gap-3">
                                        <div class="logo-preview-box rounded-3 p-2 bg-white border text-center shadow-sm" style="min-width: 140px; min-height: 70px; display: flex; align-items: center; justify-content: center; background: #ffffff;">
                                            @php
                                                $currentLogo = !empty($settings['site_logo']) ? asset($settings['site_logo']) : asset('assets/users/images/gifts-and-wraps-logo.png');
                                            @endphp
                                            <img id="logo-preview" src="{{ $currentLogo }}" alt="Brand Logo" style="max-height: 55px; max-width: 180px; object-fit: contain;">
                                        </div>
                                        <div class="flex-grow-1 w-100">
                                            <input type="file" name="site_logo" id="site_logo_input" accept="image/png, image/jpeg, image/webp, image/svg+xml" class="form-control @error('site_logo') is-invalid @enderror">
                                            <small class="text-muted d-block mt-1">
                                                <i class="fas fa-info-circle me-1"></i> Recommended: Transparent PNG or WebP (Max 4MB).
                                            </small>
                                            @error('site_logo')
                                                <div class="text-danger small mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                {{-- Website Favicon --}}
                                <div class="col-lg-5">
                                    <label class="form-label fw-bold small text-dark">
                                        Browser Tab Favicon
                                    </label>
                                    <div class="p-3 bg-light rounded-3 border d-flex align-items-center gap-3">
                                        <div class="favicon-preview-box rounded-3 p-2 bg-white border text-center shadow-sm" style="width: 58px; height: 58px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; background: #ffffff;">
                                            @php
                                                $currentFavicon = !empty($settings['site_favicon']) ? asset($settings['site_favicon']) : asset('assets/users/images/user_favicon.png');
                                            @endphp
                                            <img id="favicon-preview" src="{{ $currentFavicon }}" alt="Favicon" style="max-height: 40px; max-width: 40px; object-fit: contain;">
                                        </div>
                                        <div class="flex-grow-1">
                                            <input type="file" name="site_favicon" id="site_favicon_input" accept=".ico, image/png, image/jpeg, image/webp, image/svg+xml" class="form-control @error('site_favicon') is-invalid @enderror">
                                            <small class="text-muted d-block mt-1">
                                                <i class="fas fa-info-circle me-1"></i> 32x32 / 64x64 px (.ico, .png).
                                            </small>
                                            @error('site_favicon')
                                                <div class="text-danger small mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Left Column: Header Announcement --}}
                <div class="col-lg-6">
                    <div class="card card-round shadow-sm h-100 border-0">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h5 class="card-title mb-0 fw-bold text-dark">
                                <i class="fas fa-bullhorn text-primary me-2"></i> Customer Header Announcement Bar
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="mb-4">
                                <label class="form-label fw-bold small text-dark">Header Notice Text <span class="text-danger">*</span></label>
                                <textarea name="top_announcement" class="form-control @error('top_announcement') is-invalid @enderror" rows="3" placeholder="Enter notice text shown at top header bar">{{ old('top_announcement', $settings['top_announcement'] ?? '') }}</textarea>
                                <small class="text-muted d-block mt-2">
                                    <i class="fas fa-info-circle me-1"></i> Appears at the very top header bar on all customer storefront pages.
                                </small>
                            </div>

                            <div class="p-3 bg-light rounded border">
                                <span class="text-xs font-uppercase fw-bold text-muted d-block mb-2">Live Storefront Preview:</span>
                                <div class="text-white rounded-pill px-3 py-2 small fw-bold d-flex justify-content-between align-items-center" style="background: linear-gradient(90deg, #68162f, #9b3157) !important;">
                                    <span>{{ old('top_announcement', $settings['top_announcement'] ?? '') }}</span>
                                    <span class="badge bg-white text-dark rounded-pill px-2">Order Now</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right Column: Dynamic Taxes & Extra Charges --}}
                <div class="col-lg-6">
                    <div class="card card-round shadow-sm h-100 border-0">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h5 class="card-title mb-0 fw-bold text-dark">
                                <i class="fas fa-calculator text-primary me-2"></i> Taxes, Delivery & Optional Charges
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-dark">Tax Rate (%)</label>
                                    <div class="input-group">
                                        <input type="number" step="0.1" name="tax_rate" class="form-control fw-bold" value="{{ old('tax_rate', $settings['tax_rate'] ?? 5) }}" required>
                                        <span class="input-group-text bg-light fw-bold">%</span>
                                    </div>
                                    <small class="text-muted d-block mt-1">Set 0 to disable tax calculation.</small>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-dark">Standard Delivery Charge (₹)</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light fw-bold">₹</span>
                                        <input type="number" step="1" name="shipping_fee" class="form-control fw-bold" value="{{ old('shipping_fee', $settings['shipping_fee'] ?? 50) }}" required>
                                    </div>
                                    <small class="text-muted d-block mt-1">Applied if order subtotal is below threshold.</small>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label fw-bold small text-dark">Free Delivery Minimum Threshold (₹)</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light fw-bold">₹</span>
                                        <input type="number" step="1" name="free_shipping_threshold" class="form-control fw-bold" value="{{ old('free_shipping_threshold', $settings['free_shipping_threshold'] ?? 500) }}" required>
                                    </div>
                                    <small class="text-muted d-block mt-1">Orders with subtotal above this get free delivery (Set 0 to disable free delivery).</small>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-dark">Gift Packing Charge (₹)</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light fw-bold">₹</span>
                                        <input type="number" step="1" name="gift_wrap_fee" class="form-control fw-bold" value="{{ old('gift_wrap_fee', $settings['gift_wrap_fee'] ?? 40) }}" required>
                                    </div>
                                    <small class="text-muted d-block mt-1">Charge when customer checks 'Add Premium Gift Wrap'.</small>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-dark">Express Service Charge (₹)</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light fw-bold">₹</span>
                                        <input type="number" step="1" name="service_fee" class="form-control fw-bold" value="{{ old('service_fee', $settings['service_fee'] ?? 60) }}" required>
                                    </div>
                                    <small class="text-muted d-block mt-1">Charge when customer checks 'Express Priority Service'.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-primary btn-round px-5 fw-bold shadow">
                        <i class="fas fa-save me-1"></i> Save Store Settings & Charges
                    </button>
                </div>
            </div>
        </form>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var logoInput = document.getElementById('site_logo_input');
        if (logoInput) {
            logoInput.addEventListener('change', function(e) {
                if (e.target.files && e.target.files[0]) {
                    var reader = new FileReader();
                    reader.onload = function(evt) {
                        document.getElementById('logo-preview').src = evt.target.result;
                    };
                    reader.readAsDataURL(e.target.files[0]);
                }
            });
        }

        var faviconInput = document.getElementById('site_favicon_input');
        if (faviconInput) {
            faviconInput.addEventListener('change', function(e) {
                if (e.target.files && e.target.files[0]) {
                    var reader = new FileReader();
                    reader.onload = function(evt) {
                        document.getElementById('favicon-preview').src = evt.target.result;
                    };
                    reader.readAsDataURL(e.target.files[0]);
                }
            });
        }
    });
</script>
@endsection
