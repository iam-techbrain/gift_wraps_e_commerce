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

        <form action="{{ route('settings.update') }}" method="POST">
            @csrf

            <div class="row g-4">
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
@endsection
