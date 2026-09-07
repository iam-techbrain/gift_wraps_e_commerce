@extends('admin.admin_master')

@section('title', 'Product Import Staging & Image Selection - Admin Panel')

@section('admin')
<style>
    .tr-ready {
        background-color: #e8f5e9 !important;
        border-left: 5px solid #2e7d32 !important;
    }
    .tr-pending {
        background-color: #ffffff;
        border-left: 5px solid #ffa000;
    }
    .sticky-top-bar {
        position: sticky;
        top: 60px;
        z-index: 99;
        background: #ffffff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        border-radius: 10px;
    }
</style>

<div class="container-fluid">
    <div class="page-inner">

        {{-- Page Header --}}
        <div class="d-flex align-items-center justify-content-between flex-column flex-md-row pt-2 pb-3">
            <div>
                <h3 class="fw-bold mb-1">
                    <i class="fas fa-images text-primary me-2"></i> Step 2: Assign Images & Review Products
                </h3>
                <p class="text-muted mb-0 small">
                    Select a <strong>Primary Main Image</strong> (Required) for each product below. Selected rows will highlight in <span class="badge bg-success">Ready (Green)</span>.
                </p>
            </div>
            <div class="mt-3 mt-md-0">
                <a href="{{ route('product.import.index') }}" class="btn btn-outline-secondary btn-round">
                    <i class="fas fa-arrow-left me-1"></i> Re-upload Excel File
                </a>
            </div>
        </div>

        {{-- Notifications --}}
        @if(Session::has('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i> <strong>Error:</strong> {{ Session::get('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form action="{{ route('product.import.process') }}" method="POST" enctype="multipart/form-data" id="importForm">
            @csrf

            {{-- Sticky Action Header Bar --}}
            <div class="card p-3 mb-4 sticky-top-bar">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <span class="badge bg-primary fs-6 px-3 py-2">
                            Total Staged: <span id="total-count">{{ count($stagedProducts) }}</span>
                        </span>
                        <span class="badge bg-success fs-6 px-3 py-2">
                            <i class="fas fa-check-circle me-1"></i> Ready: <span id="ready-count">0</span>
                        </span>
                        <span class="badge bg-warning text-dark fs-6 px-3 py-2">
                            <i class="fas fa-exclamation-circle me-1"></i> Pending Image: <span id="pending-count">{{ count($stagedProducts) }}</span>
                        </span>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-success btn-lg px-4 shadow-sm" id="submit-btn">
                            <i class="fas fa-cloud-upload-alt me-2"></i> Save All Ready Products
                        </button>
                    </div>
                </div>
            </div>

            {{-- Products Staging Table --}}
            <div class="card card-round shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 fw-bold">
                        <i class="fas fa-list-check text-success me-2"></i> Imported Excel Products
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="staging-table">
                            <thead class="table-dark">
                                <tr>
                                    <th style="width: 50px;">#</th>
                                    <th style="width: 120px;">Status</th>
                                    <th style="width: 250px;">Product Info</th>
                                    <th style="width: 140px;">Category & SKU</th>
                                    <th style="width: 140px;">Pricing & Stock</th>
                                    <th style="width: 260px;"><span class="text-warning">*</span> Primary Main Image</th>
                                    <th style="width: 240px;">Gallery Images (Optional)</th>
                                    <th style="width: 60px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($stagedProducts as $index => $item)
                                    @php
                                        // Category matching
                                        $matchedCategoryId = null;
                                        if (!empty($item['category'])) {
                                            $catName = strtolower(trim($item['category']));
                                            foreach ($categories as $cat) {
                                                if (strtolower($cat->name) === $catName || (string)$cat->id === $catName) {
                                                    $matchedCategoryId = $cat->id;
                                                    break;
                                                }
                                            }
                                        }
                                        if (!$matchedCategoryId && count($categories) > 0) {
                                            $matchedCategoryId = $categories->first()->id;
                                        }
                                    @endphp
                                    <tr id="row-{{ $index }}" class="tr-pending transition-row">
                                        <td class="fw-bold text-center">{{ $loop->iteration }}</td>
                                        
                                        {{-- Status Badge --}}
                                        <td class="text-center">
                                            <span class="badge bg-warning text-dark status-badge">
                                                <i class="fas fa-clock me-1"></i> Image Required
                                            </span>
                                        </td>

                                        {{-- Product Details --}}
                                        <td>
                                            <input type="text" 
                                                   name="products[{{ $index }}][name]" 
                                                   value="{{ $item['name'] }}" 
                                                   class="form-control form-control-sm fw-bold mb-1" 
                                                   required>
                                            <textarea name="products[{{ $index }}][description]" 
                                                      class="form-control form-control-sm text-muted" 
                                                      rows="2" 
                                                      placeholder="Description...">{{ $item['description'] }}</textarea>
                                        </td>

                                        {{-- Category & SKU --}}
                                        <td>
                                            <label class="form-label small mb-0 text-muted">Category:</label>
                                            <select name="products[{{ $index }}][category_id]" class="form-select form-select-sm mb-2">
                                                @foreach($categories as $cat)
                                                    <option value="{{ $cat->id }}" {{ $matchedCategoryId == $cat->id ? 'selected' : '' }}>
                                                        {{ $cat->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <label class="form-label small mb-0 text-muted">SKU:</label>
                                            <input type="text" 
                                                   name="products[{{ $index }}][sku]" 
                                                   value="{{ $item['sku'] }}" 
                                                   class="form-control form-control-sm" 
                                                   placeholder="Auto-generated if empty">
                                        </td>

                                        {{-- Price & Stock --}}
                                        <td>
                                            <div class="input-group input-group-sm mb-1">
                                                <span class="input-group-text">₹</span>
                                                <input type="number" 
                                                       step="0.01" 
                                                       name="products[{{ $index }}][price]" 
                                                       value="{{ $item['price'] }}" 
                                                       class="form-control" 
                                                       placeholder="Price" 
                                                       required>
                                            </div>
                                            <div class="input-group input-group-sm mb-1">
                                                <span class="input-group-text">Sale ₹</span>
                                                <input type="number" 
                                                       step="0.01" 
                                                       name="products[{{ $index }}][sale_price]" 
                                                       value="{{ $item['sale_price'] }}" 
                                                       class="form-control" 
                                                       placeholder="Sale Price">
                                            </div>
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text">Qty</span>
                                                <input type="number" 
                                                       name="products[{{ $index }}][stock_quantity]" 
                                                       value="{{ $item['stock_quantity'] }}" 
                                                       class="form-control" 
                                                       placeholder="Stock" 
                                                       required>
                                            </div>
                                            <input type="hidden" name="products[{{ $index }}][is_featured]" value="{{ $item['is_featured'] }}">
                                            <input type="hidden" name="products[{{ $index }}][is_active]" value="{{ $item['is_active'] }}">
                                        </td>

                                        {{-- Primary Main Image Selection --}}
                                        <td>
                                            <div class="d-flex flex-column gap-2">
                                                <input type="file" 
                                                       name="products[{{ $index }}][image]" 
                                                       class="form-control form-control-sm main-image-input" 
                                                       accept="image/png,image/jpeg,image/jpg,image/webp" 
                                                       data-row-id="row-{{ $index }}">
                                                <small class="text-muted" style="font-size: 11px;">
                                                    Max: 2.5 MB (Required for Ready status)
                                                </small>
                                                <div class="image-preview-container text-center d-none mt-1">
                                                    <img src="" class="main-preview-img rounded border shadow-sm" style="max-height: 80px; width: auto; object-fit: cover;">
                                                </div>
                                            </div>
                                        </td>

                                        {{-- Gallery Images Selection --}}
                                        <td>
                                            <div class="d-flex flex-column gap-2">
                                                <input type="file" 
                                                       name="products[{{ $index }}][gallery][]" 
                                                       class="form-control form-control-sm gallery-image-input" 
                                                       accept="image/png,image/jpeg,image/jpg,image/webp" 
                                                       multiple 
                                                       data-row-id="row-{{ $index }}">
                                                <small class="text-muted" style="font-size: 11px;">
                                                    Optional multiple images (Max 2.5MB each)
                                                </small>
                                                <div class="gallery-preview-container d-flex flex-wrap gap-1 mt-1"></div>
                                            </div>
                                        </td>

                                        {{-- Delete / Exclude Row --}}
                                        <td class="text-center">
                                            <button type="button" class="btn btn-outline-danger btn-sm remove-row-btn" title="Remove Product from Import">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white py-3 d-flex justify-content-between align-items-center">
                    <span class="text-muted small">
                        <i class="fas fa-info-circle me-1"></i> Products without a main image will be skipped during submit.
                    </span>
                    <button type="submit" class="btn btn-success btn-lg px-4 shadow-sm">
                        <i class="fas fa-cloud-upload-alt me-2"></i> Save All Ready Products
                    </button>
                </div>
            </div>
        </form>

    </div>
</div>

{{-- jQuery Script for Real-time Status Badge & Light Green Row Highlighting --}}
@push('scripts')
<script>
$(document).ready(function() {
    const maxSize = 2.5 * 1024 * 1024; // 2.5 MB

    function updateCounts() {
        const totalRows = $('#staging-table tbody tr').length;
        const readyRows = $('#staging-table tbody tr.tr-ready').length;
        const pendingRows = totalRows - readyRows;

        $('#total-count').text(totalRows);
        $('#ready-count').text(readyRows);
        $('#pending-count').text(pendingRows);
    }

    // Main Image Change Listener
    $(document).on('change', '.main-image-input', function() {
        const input = this;
        const rowId = $(this).data('row-id');
        const $row = $('#' + rowId);
        const $previewContainer = $row.find('.image-preview-container');
        const $previewImg = $row.find('.main-preview-img');
        const $badge = $row.find('.status-badge');

        if (input.files && input.files[0]) {
            const file = input.files[0];

            if (file.size > maxSize) {
                alert('Main image size exceeds 2.5 MB! Please select a smaller file.');
                $(input).val('');
                $previewContainer.addClass('d-none');
                $row.removeClass('tr-ready').addClass('tr-pending');
                $badge.removeClass('bg-success').addClass('bg-warning text-dark').html('<i class="fas fa-clock me-1"></i> Image Required');
                updateCounts();
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                $previewImg.attr('src', e.target.result);
                $previewContainer.removeClass('d-none');
                
                // Highlight row in light green & update status badge to READY
                $row.removeClass('tr-pending').addClass('tr-ready');
                $badge.removeClass('bg-warning text-dark').addClass('bg-success text-white').html('<i class="fas fa-check-circle me-1"></i> Ready');
                updateCounts();
            };
            reader.readAsDataURL(file);
        } else {
            $previewContainer.addClass('d-none');
            $row.removeClass('tr-ready').addClass('tr-pending');
            $badge.removeClass('bg-success text-white').addClass('bg-warning text-dark').html('<i class="fas fa-clock me-1"></i> Image Required');
            updateCounts();
        }
    });

    // Gallery Images Preview
    $(document).on('change', '.gallery-image-input', function() {
        const input = this;
        const rowId = $(this).data('row-id');
        const $row = $('#' + rowId);
        const $galleryContainer = $row.find('.gallery-preview-container');
        $galleryContainer.empty();

        if (input.files && input.files.length) {
            let hasOversized = false;
            Array.from(input.files).forEach(file => {
                if (file.size > maxSize) {
                    hasOversized = true;
                    return;
                }
                const reader = new FileReader();
                reader.onload = function(e) {
                    $galleryContainer.append(`
                        <img src="${e.target.result}" class="rounded border" style="width: 40px; height: 40px; object-fit: cover;">
                    `);
                };
                reader.readAsDataURL(file);
            });

            if (hasOversized) {
                alert('One or more gallery images exceed 2.5 MB and were skipped.');
            }
        }
    });

    // Remove row button
    $(document).on('click', '.remove-row-btn', function() {
        if (confirm('Are you sure you want to remove this product from the import list?')) {
            $(this).closest('tr').remove();
            updateCounts();
        }
    });

    // Form Submit Validation
    $('#importForm').on('submit', function(e) {
        const readyCount = $('#staging-table tbody tr.tr-ready').length;
        if (readyCount === 0) {
            e.preventDefault();
            alert('Please select a Primary Main Image for at least 1 product before submitting.');
            return false;
        }
    });

    updateCounts();
});
</script>
@endpush
@endsection
