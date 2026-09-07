@extends('admin.admin_master')

@section('title', 'Category Management - Admin Panel')

@section('admin')
<div class="container">
    <div class="page-inner">

        {{-- Page Header --}}
        <div class="d-flex align-items-center justify-content-between flex-column flex-md-row pt-2 pb-4">
            <div>
                <h3 class="fw-bold mb-1">Category Management</h3>
                <p class="text-muted mb-0 small">
                    Organize gift items into categories, manage active status, and upload category thumbnails.
                </p>
            </div>
            <div class="mt-3 mt-md-0 d-flex gap-2">
                <a href="{{ route('categories.add') }}" class="btn btn-primary btn-round">
                    <i class="fas fa-plus me-1"></i> Add Category
                </a>
            </div>
        </div>

        {{-- System Notifications --}}
        @if(Session::has('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> <strong>Success:</strong> {{ Session::get('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(Session::has('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i> <strong>Error:</strong> {{ Session::get('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(Session::has('message') && !Session::has('success') && !Session::has('error'))
            @php
                $alertType = Session::get('alert-type', 'info');
                $bsClass = $alertType === 'error' ? 'danger' : ($alertType === 'success' ? 'success' : 'info');
                $iconClass = $alertType === 'error' ? 'fa-exclamation-triangle' : 'fa-check-circle';
            @endphp
            <div class="alert alert-{{ $bsClass }} alert-dismissible fade show" role="alert">
                <i class="fas {{ $iconClass }} me-2"></i> <strong>{{ ucfirst($alertType) }}:</strong> {{ Session::get('message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Category Table Card --}}
        <div class="card card-round shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0 fw-bold">
                    <i class="fas fa-layer-group text-primary me-2"></i> Category Catalog
                </h5>
                <span class="badge bg-light text-dark border">Total: {{ count($allData) }}</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table id="category-table" class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">SL</th>
                                <th>Category Image</th>
                                <th>Category Name</th>
                                <th>Slug</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($allData as $key => $category)
                                <tr>
                                    <td class="ps-4 fw-bold text-muted">{{ $key + 1 }}</td>
                                    <td>
                                        @if($category->image)
                                            @php
                                                $imageUrl = \Illuminate\Support\Str::startsWith($category->image, ['http://', 'https://'])
                                                    ? $category->image
                                                    : asset($category->image);
                                            @endphp
                                            <img src="{{ $imageUrl }}" alt="{{ $category->name }}" width="45" height="45" class="rounded-circle border shadow-sm" style="object-fit: cover;">
                                        @else
                                            <div class="avatar avatar-sm bg-light text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 45px; height: 45px;">
                                                <i class="fas fa-gift"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="fw-bold text-dark d-block">{{ $category->name }}</span>
                                        <small class="text-muted">{{ $category->products_count ?? $category->products()->count() }} products</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border font-mono">{{ $category->slug }}</span>
                                    </td>
                                    <td>
                                        <span class="text-muted small">{{ \Illuminate\Support\Str::limit($category->description, 60) ?: 'No description provided' }}</span>
                                    </td>
                                    <td>
                                        @if($category->is_active == 1)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex justify-content-end gap-1">
                                            <a href="{{ route('category.edit', $category->id) }}" class="btn btn-sm btn-outline-primary btn-round" title="Edit Category">
                                                <i class="fas fa-edit me-1"></i> Edit
                                            </a>
                                            @if($category->is_active == 1)
                                                <a href="{{ route('category.toggle-status', $category->id) }}" class="btn btn-sm btn-outline-warning btn-round toggle-category-status" title="Deactivate Category">
                                                    <i class="fas fa-eye-slash me-1"></i> Deactivate
                                                </a>
                                            @else
                                                <a href="{{ route('category.toggle-status', $category->id) }}" class="btn btn-sm btn-outline-success btn-round toggle-category-status" title="Activate Category">
                                                    <i class="fas fa-check-circle me-1"></i> Activate
                                                </a>
                                            @endif
                                            <a href="{{ route('category.delete', $category->id) }}" class="btn btn-sm btn-outline-danger btn-round delete-category" title="Delete Category">
                                                <i class="fas fa-trash me-1"></i> Delete
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">No categories found. Click "Add Category" to create one.</td>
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
    $(document).ready(function () {
        $('#category-table').DataTable({
            pageLength: 10,
            responsive: true,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search categories...",
            }
        });

        $(document).on('click', '.toggle-category-status', function (event) {
            event.preventDefault();
            const targetUrl = $(this).attr('href');
            swal({
                title: 'Toggle Category Status?',
                text: 'Do you want to change the active/inactive status of this category?',
                icon: 'info',
                buttons: {
                    cancel: { visible: true, text: 'Cancel', className: 'btn btn-secondary btn-round' },
                    confirm: { text: 'Yes, change status', className: 'btn btn-primary btn-round' }
                }
            }).then((confirmed) => {
                if (confirmed) {
                    window.location.href = targetUrl;
                }
            });
        });

        $(document).on('click', '.delete-category', function (event) {
            event.preventDefault();
            const targetUrl = $(this).attr('href');
            swal({
                title: 'Delete Category?',
                text: 'Are you sure you want to permanently delete this category? This action cannot be undone.',
                icon: 'warning',
                buttons: {
                    cancel: { visible: true, text: 'Cancel', className: 'btn btn-secondary btn-round' },
                    confirm: { text: 'Yes, Delete', className: 'btn btn-danger btn-round' }
                },
                dangerMode: true,
            }).then((confirmed) => {
                if (confirmed) {
                    window.location.href = targetUrl;
                }
            });
        });
    });
</script>
@endpush