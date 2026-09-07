@extends('admin.admin_master')

@section('title', 'Product Management - Admin Panel')

@section('admin')
<div class="container">
    <div class="page-inner">

        {{-- Page Header --}}
        <div class="d-flex align-items-center justify-content-between flex-column flex-md-row pt-2 pb-4">
            <div>
                <h3 class="fw-bold mb-1">Product Management</h3>
                <p class="text-muted mb-0 small">
                    Manage store catalog, prices, inventory stocks, featured items, and gallery images.
                </p>
            </div>
            <div class="mt-3 mt-md-0 d-flex gap-2">
                <a href="{{ route('product.import.index') }}" class="btn btn-success btn-round">
                    <i class="fas fa-file-excel me-1"></i> Import Excel
                </a>
                <a href="{{ route('product.add') }}" class="btn btn-primary btn-round">
                    <i class="fas fa-plus me-1"></i> Add Product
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

        {{-- Product Table Card --}}
        <div class="card card-round shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0 fw-bold">
                    <i class="fas fa-gift text-primary me-2"></i> Product Catalog
                </h5>
                <span class="badge bg-light text-dark border">Total: {{ count($allData) }}</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table id="product-table" class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">SL</th>
                                <th>Product Image</th>
                                <th>Product Details</th>
                                <th>Category</th>
                                <th>SKU</th>
                                <th>Pricing</th>
                                <th>Stock</th>
                                <th>Featured</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($allData as $key => $product)
                                <tr>
                                    <td class="ps-4 fw-bold text-muted">{{ $key + 1 }}</td>
                                    <td>
                                        @if($product->image)
                                            @php
                                                $imageUrl = \Illuminate\Support\Str::startsWith($product->image, ['http://', 'https://'])
                                                    ? $product->image
                                                    : asset($product->image);
                                            @endphp
                                            <img src="{{ $imageUrl }}" alt="{{ $product->name }}" width="45" height="45" class="rounded-3 border shadow-sm" style="object-fit: cover;">
                                        @else
                                            <div class="avatar avatar-sm bg-light text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 45px; height: 45px;">
                                                <i class="fas fa-box"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="fw-bold text-dark d-block">{{ $product->name }}</span>
                                        <small class="text-muted font-mono">{{ $product->slug }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border">{{ $product['categorynew']['name'] ?? 'Uncategorized' }}</span>
                                    </td>
                                    <td>
                                        <code class="text-secondary small">{{ $product->sku }}</code>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark">₹{{ number_format($product->price, 2) }}</div>
                                        @if(!is_null($product->sale_price))
                                            <small class="text-danger">Sale: ₹{{ number_format($product->sale_price, 2) }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($product->stock_quantity > 10)
                                            <span class="badge bg-success">{{ $product->stock_quantity }} units</span>
                                        @elseif($product->stock_quantity > 0)
                                            <span class="badge bg-warning text-dark">{{ $product->stock_quantity }} low stock</span>
                                        @else
                                            <span class="badge bg-danger">Out of Stock</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($product->is_featured == 1)
                                            <span class="badge bg-primary"><i class="fas fa-star me-1"></i> Featured</span>
                                        @else
                                            <span class="badge bg-light text-muted border">Standard</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($product->is_active == 1)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex justify-content-end gap-1">
                                            <a href="{{ route('product.edit', $product->id) }}" class="btn btn-sm btn-outline-primary btn-round" title="Edit Product">
                                                <i class="fas fa-edit me-1"></i> Edit
                                            </a>
                                            @if($product->is_active == 1)
                                                <a href="{{ route('product.toggle-status', $product->id) }}" class="btn btn-sm btn-outline-warning btn-round toggle-product-status" title="Deactivate Product">
                                                    <i class="fas fa-eye-slash me-1"></i> Deactivate
                                                </a>
                                            @else
                                                <a href="{{ route('product.toggle-status', $product->id) }}" class="btn btn-sm btn-outline-success btn-round toggle-product-status" title="Activate Product">
                                                    <i class="fas fa-check-circle me-1"></i> Activate
                                                </a>
                                            @endif
                                            <a href="{{ route('product.delete', $product->id) }}" class="btn btn-sm btn-outline-danger btn-round delete-product" title="Delete Product">
                                                <i class="fas fa-trash me-1"></i> Delete
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center py-4 text-muted">No products found. Click "Add Product" to add a new product.</td>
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
        $('#product-table').DataTable({
            pageLength: 10,
            responsive: true,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search products...",
            }
        });

        $(document).on('click', '.toggle-product-status', function (event) {
            event.preventDefault();
            const targetUrl = $(this).attr('href');
            swal({
                title: 'Toggle Product Status?',
                text: 'Do you want to change the active/inactive status of this product?',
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

        $(document).on('click', '.delete-product', function (event) {
            event.preventDefault();
            const targetUrl = $(this).attr('href');
            swal({
                title: 'Delete Product?',
                text: 'Are you sure you want to permanently delete this product? This action cannot be undone.',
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