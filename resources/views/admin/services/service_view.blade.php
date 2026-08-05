@extends('admin.admin_master')

@section('title', 'Services Management - Admin Panel')

@section('admin')
<div class="container">
    <div class="page-inner">

        {{-- Page Header --}}
        <div class="d-flex align-items-center justify-content-between flex-column flex-md-row pt-2 pb-4">
            <div>
                <h3 class="fw-bold mb-1">Services Management</h3>
                <p class="text-muted mb-0 small">
                    Manage store services, gift wrapping options, bespoke hamper offerings, and corporate package details.
                </p>
            </div>
            <div class="mt-3 mt-md-0 d-flex gap-2">
                <a href="{{ route('services.add') }}" class="btn btn-primary btn-round">
                    <i class="fas fa-plus me-1"></i> Add New Service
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

        {{-- Services Table Card --}}
        <div class="card card-round shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0 fw-bold">
                    <i class="fas fa-concierge-bell text-primary me-2"></i> Active Services Catalog
                </h5>
                <span class="badge bg-light text-dark border">Total: {{ count($services) }}</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Icon & Cover</th>
                                <th>Service Title</th>
                                <th>Short Description</th>
                                <th>Sort Order</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($services as $service)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; font-size: 18px;">
                                                <i class="fas {{ Str::startsWith($service->icon, 'fa-') ? $service->icon : 'fa-' . ($service->icon ?? 'gift') }}"></i>
                                            </div>
                                            @if($service->image)
                                                @php
                                                    $srvImg = Str::startsWith($service->image, ['http://', 'https://']) 
                                                        ? $service->image 
                                                        : asset($service->image);
                                                @endphp
                                                <img src="{{ $srvImg }}" alt="Service Image" class="rounded-3 border shadow-sm" style="width: 60px; height: 44px; object-fit: cover;">
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <span class="fw-bold text-dark d-block">{{ $service->title }}</span>
                                        <small class="text-muted">Slug: {{ $service->slug }}</small>
                                    </td>
                                    <td>
                                        <small class="text-muted text-truncate d-block" style="max-width: 320px;">
                                            {{ $service->short_description ?? 'No short description' }}
                                        </small>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border font-mono">#{{ $service->sort_order }}</span>
                                    </td>
                                    <td>
                                        @if($service->status)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex justify-content-end gap-1">
                                            <a href="{{ route('services.edit', $service->id) }}" class="btn btn-sm btn-outline-primary btn-round" title="Edit Service">
                                                <i class="fas fa-edit me-1"></i> Edit
                                            </a>
                                            <a href="{{ route('services.delete', $service->id) }}" class="btn btn-sm btn-outline-danger btn-round delete-service" title="Delete Service">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">No services found. Click "Add New Service" to create one.</td>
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
        document.querySelectorAll('.delete-service').forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const targetUrl = this.getAttribute('href');
                swal({
                    title: "Delete Service?",
                    text: "Are you sure you want to remove this service from the store?",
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
