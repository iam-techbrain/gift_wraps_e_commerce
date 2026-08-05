@extends('admin.admin_master')

@section('title', 'Header Announcement & Settings - Admin Panel')

@section('admin')
<div class="container">
    <div class="page-inner">

        {{-- Page Header --}}
        <div class="d-flex align-items-center justify-content-between flex-column flex-md-row pt-2 pb-4">
            <div>
                <h3 class="fw-bold mb-1">Header Announcement Notice</h3>
                <p class="text-muted mb-0 small">
                    Manage the top promotional notice banner visible across all customer storefront pages.
                </p>
            </div>
        </div>

        {{-- System Notifications --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> <strong>Success:</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Settings Card --}}
        <div class="row">
            <div class="col-lg-12 mx-auto">
                <div class="card card-round shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="card-title mb-0 fw-bold">
                            <i class="fas fa-bullhorn text-primary me-2"></i> Customer Top Bar Announcement
                        </h5>
                    </div>

                    <div class="card-body p-4">
                        <form action="{{ route('settings.update') }}" method="POST">
                            @csrf

                            <div class="mb-4">
                                <label class="form-label fw-bold small text-dark">Header Top Bar Notice Text <span class="text-danger">*</span></label>
                                <textarea name="top_announcement" class="form-control @error('top_announcement') is-invalid @enderror" rows="3" placeholder="Enter notice text shown at top header bar">{{ old('top_announcement', $topAnnouncement) }}</textarea>
                                <small class="text-muted d-block mt-2">
                                    <i class="fas fa-info-circle me-1"></i> This text appears right at the very top header bar on all customer storefront pages.
                                </small>
                                @error('top_announcement')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="p-3 bg-light rounded border mb-4">
                                <span class="text-xs font-uppercase fw-bold text-muted d-block mb-2">Live Storefront Header Preview:</span>
                                <div class="text-white rounded-pill px-3 py-2 small fw-bold d-flex justify-content-between align-items-center" style="background: linear-gradient(90deg, #68162f, #9b3157) !important;">
                                    <span>{{ old('top_announcement', $topAnnouncement) }}</span>
                                    <span class="badge bg-white text-dark rounded-pill px-2">Order Now</span>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2 border-top pt-3">
                                <button type="submit" class="btn btn-primary btn-round px-4">
                                    <i class="fas fa-save me-1"></i> Save Header Announcement
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
