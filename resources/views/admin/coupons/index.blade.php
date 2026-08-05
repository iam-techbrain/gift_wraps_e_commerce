@extends('admin.admin_master')

@section('title', 'Coupon Code Management - Admin Panel')

@section('admin')
<div class="container">
    <div class="page-inner">

        {{-- Page Header --}}
        <div class="d-flex align-items-center justify-content-between flex-column flex-md-row pt-2 pb-4">
            <div>
                <h3 class="fw-bold mb-1">Coupon Code Management</h3>
                <p class="text-muted mb-0 small">
                    Create discount coupons (percentage or fixed amount) to boost customer sales on cart checkout.
                </p>
            </div>
            <div class="mt-3 mt-md-0">
                <button type="button" class="btn btn-primary btn-round shadow-sm" data-bs-toggle="modal" data-bs-target="#createCouponModal">
                    <i class="fas fa-plus me-1"></i> Create New Coupon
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
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                <i class="fas fa-exclamation-triangle me-2 fs-5"></i> <strong>Error:</strong> {{ $errors->first() }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Coupons Table Card --}}
        <div class="card card-round shadow-sm border-0">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="card-title mb-0 fw-bold text-dark">
                    <i class="fas fa-ticket-alt text-primary me-2"></i> All Promotional Coupons
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-uppercase">
                            <tr>
                                <th class="ps-4">Coupon Code</th>
                                <th>Discount Details</th>
                                <th>Min. Order Amount</th>
                                <th>Expiry Date</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($coupons as $c)
                                <tr>
                                    <td class="ps-4">
                                        <span class="badge bg-primary text-white font-mono px-3 py-2 fs-6 shadow-sm">
                                            <i class="fas fa-tag me-1"></i> {{ $c->code }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($c->discount_type == 'percent')
                                            <span class="fw-bold text-success fs-6">{{ (float)$c->discount_amount }}% OFF</span>
                                        @else
                                            <span class="fw-bold text-success fs-6">₹{{ number_format($c->discount_amount, 2) }} OFF</span>
                                        @endif
                                        <small class="text-muted d-block text-capitalize">Type: {{ $c->discount_type }}</small>
                                    </td>
                                    <td class="fw-bold text-dark">
                                        ₹{{ number_format($c->min_order_amount, 2) }}
                                    </td>
                                    <td>
                                        @if($c->valid_until)
                                            <span class="{{ $c->valid_until->isPast() ? 'text-danger fw-bold' : 'text-dark' }}">
                                                {{ $c->valid_until->format('M d, Y') }}
                                                @if($c->valid_until->isPast())
                                                    <small class="badge bg-danger d-inline ms-1">EXPIRED</small>
                                                @endif
                                            </span>
                                        @else
                                            <span class="text-muted italic">No Expiry (Lifetime)</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($c->status)
                                            <span class="badge bg-success px-2.5 py-1.5"><i class="fas fa-check-circle me-1"></i> Active</span>
                                        @else
                                            <span class="badge bg-secondary px-2.5 py-1.5"><i class="fas fa-ban me-1"></i> Inactive</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex justify-content-end gap-1">
                                            <a href="{{ route('admin.coupons.toggle', $c->id) }}" class="btn btn-sm {{ $c->status ? 'btn-outline-warning' : 'btn-outline-success' }} btn-round" title="Toggle Status">
                                                <i class="fas {{ $c->status ? 'fa-eye-slash' : 'fa-eye' }} me-1"></i> {{ $c->status ? 'Deactivate' : 'Activate' }}
                                            </a>
                                            <form action="{{ route('admin.coupons.destroy', $c->id) }}" method="POST" onsubmit="return confirm('Delete coupon {{ $c->code }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger btn-round" title="Delete Coupon">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">No coupons created yet. Click 'Create New Coupon' to add one.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- Create Coupon Modal --}}
<div class="modal fade" id="createCouponModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-ticket-alt me-2"></i> Create New Coupon Code
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.coupons.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-dark">Coupon Code <span class="text-danger">*</span></label>
                        <input type="text" name="code" required placeholder="e.g. FESTIVE20, WELCOME100" class="form-control text-uppercase font-mono fw-bold">
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-dark">Discount Type</label>
                            <select name="discount_type" class="form-select fw-bold">
                                <option value="fixed">Fixed Amount (₹)</option>
                                <option value="percent">Percentage (%)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-dark">Discount Value <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="discount_amount" required placeholder="e.g. 100 or 15" class="form-control fw-bold">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-dark">Min. Order Amount (₹)</label>
                            <input type="number" step="1" name="min_order_amount" value="0" placeholder="0 for no minimum" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-dark">Expiry Date (Optional)</label>
                            <input type="date" name="valid_until" class="form-control">
                        </div>
                    </div>

                    <div class="form-check form-switch pt-2">
                        <input class="form-check-input" type="checkbox" name="status" value="1" id="couponStatusToggle" checked>
                        <label class="form-check-label fw-bold text-dark" for="couponStatusToggle">Activate Coupon Immediately</label>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-round" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-round px-4 fw-bold">Save Coupon</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
