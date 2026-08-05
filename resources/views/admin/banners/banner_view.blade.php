@extends('admin.admin_master')

@section('title', 'Banner Management - Admin Panel')

@section('admin')
<div class="container">
    <div class="page-inner">

        {{-- Page Header --}}
        <div class="d-flex align-items-center justify-content-between flex-column flex-md-row pt-2 pb-4">
            <div>
                <h3 class="fw-bold mb-1">Banner Management</h3>
                <p class="text-muted mb-0 small">
                    Manage home page carousel banners, dynamic offer slides, title overlays, and promotional links.
                </p>
            </div>
            <div class="mt-3 mt-md-0 d-flex gap-2">
                <a href="{{ route('banners.add') }}" class="btn btn-primary btn-round">
                    <i class="fas fa-plus me-1"></i> Add New Banner
                </a>
            </div>
        </div>

        {{-- System Notifications --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> <strong>Success:</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Banners Table Card --}}
        <div class="card card-round shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0 fw-bold">
                    <i class="fas fa-images text-primary me-2"></i> Active Storefront Banners
                </h5>
                <span class="badge bg-light text-dark border">Total: {{ count($banners) }}</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Preview</th>
                                <th>Banner Title & Subtitle</th>
                                <th>Call To Action</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($banners as $banner)
                                <tr>
                                    <td class="ps-4">
                                        @php
                                            $bannerImg = Str::startsWith($banner->image, ['http://', 'https://']) 
                                                ? $banner->image 
                                                : asset($banner->image);
                                        @endphp
                                        <img src="{{ $bannerImg }}" alt="Banner" class="rounded-3 border shadow-sm" style="width: 140px; height: 70px; object-fit: cover;">
                                    </td>
                                    <td>
                                        <span class="fw-bold text-dark d-block">{{ $banner->title ?? 'Untitled Banner' }}</span>
                                        <small class="text-muted text-truncate d-block" style="max-width: 300px;">{{ $banner->subtitle ?? 'No subtitle provided' }}</small>
                                    </td>
                                    <td>
                                        @if($banner->button_link)
                                            <span class="badge bg-light text-dark border font-mono">{{ $banner->button_text ?? 'Link' }}: {{ $banner->button_link }}</span>
                                        @else
                                            <span class="text-muted small">No Action Link</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($banner->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex justify-content-end gap-1">
                                            <a href="{{ route('banners.edit', $banner->id) }}" class="btn btn-sm btn-outline-primary btn-round" title="Edit Banner">
                                                <i class="fas fa-edit me-1"></i> Edit
                                            </a>
                                            <a href="{{ route('banners.delete', $banner->id) }}" class="btn btn-sm btn-outline-danger btn-round delete-banner" title="Delete Banner">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">No banners found. Click "Add New Banner" to create one.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.delete-banner').forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const targetUrl = this.getAttribute('href');
                swal({
                    title: "Delete Banner?",
                    text: "Are you sure you want to remove this banner?",
                    icon: "warning",
                    buttons: {
                        cancel: { visible: true, text: 'Cancel', className: 'btn btn-secondary btn-round' },
                        confirm: { text: 'Yes, delete it', className: 'btn btn-danger btn-round' }
                    }
                }).then((willDelete) => {
                    if (willDelete) {
                        window.location.href = targetUrl;
                    }
                });
            });
        });
    });
</script>
@endpush
