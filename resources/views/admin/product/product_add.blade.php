@extends('admin.admin_master')

@section('title', 'Add Product')

@section('admin')

<style>
    .product-form-page {
        padding-bottom: 24px;
    }

    .product-page-header {
        margin-bottom: 20px;
    }

    .product-page-header h3 {
        margin-bottom: 8px;
        color: #1f2937;
        font-size: 24px;
        font-weight: 700;
    }

    .product-page-header .breadcrumbs {
        margin: 0;
        padding: 0;
    }

    .product-form-card {
        overflow: hidden;
        border: 1px solid #e9edf3;
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 8px 28px rgba(15, 23, 42, 0.05);
    }

    .product-form-card .card-header {
        padding: 20px 24px;
        background: #ffffff;
        border-bottom: 1px solid #edf0f5;
    }

    .product-card-title {
        margin: 0;
        color: #1f2937;
        font-size: 18px;
        font-weight: 700;
    }

    .product-card-subtitle {
        margin-top: 5px;
        color: #8b93a1;
        font-size: 13px;
    }

    .product-form-card .card-body {
        padding: 26px 24px;
    }

    .product-section {
        margin-bottom: 26px;
        padding-bottom: 24px;
        border-bottom: 1px solid #edf0f5;
    }

    .product-section:last-of-type {
        margin-bottom: 0;
        padding-bottom: 0;
        border-bottom: 0;
    }

    .product-section-title {
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .product-section-icon {
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 10px;
        color: #177dff;
        background: rgba(23, 125, 255, 0.10);
        font-size: 14px;
    }

    .product-section-title h5 {
        margin: 0;
        color: #25324b;
        font-size: 15px;
        font-weight: 700;
    }

    .product-section-title p {
        margin: 2px 0 0;
        color: #98a2b3;
        font-size: 11px;
    }

    .product-form-card .form-label {
        margin-bottom: 8px;
        color: #344054;
        font-size: 13px;
        font-weight: 600;
    }

    .product-form-card .form-control,
    .product-form-card .form-select {
        min-height: 46px;
        padding: 10px 14px;
        border: 1px solid #dfe3e8;
        border-radius: 10px;
        background-color: #ffffff;
        color: #344054;
        font-size: 14px;
        box-shadow: none;
        transition:
            border-color 0.2s ease,
            box-shadow 0.2s ease;
    }

    .product-form-card textarea.form-control {
        min-height: 125px;
        resize: vertical;
    }

    .product-form-card .form-control:focus,
    .product-form-card .form-select:focus {
        border-color: #177dff;
        box-shadow: 0 0 0 3px rgba(23, 125, 255, 0.10);
    }

    .product-form-card .form-control::placeholder {
        color: #a0a7b2;
    }

    .product-form-card .form-text {
        display: block;
        margin-top: 7px;
        color: #8b93a1;
        font-size: 12px;
        line-height: 1.5;
    }

    .product-form-card .invalid-feedback {
        display: block;
        margin-top: 6px;
        font-size: 12px;
    }

    .product-upload-box {
        height: 100%;
        padding: 18px;
        border: 1px dashed #ccd3dc;
        border-radius: 14px;
        background: #fafbfc;
    }

    .product-upload-box:hover {
        border-color: rgba(23, 125, 255, 0.55);
        background: rgba(23, 125, 255, 0.02);
    }

    .product-upload-title {
        margin-bottom: 10px;
        color: #344054;
        font-size: 13px;
        font-weight: 600;
    }

    .product-main-preview {
        width: 160px;
        height: 115px;
        padding: 4px;
        border: 1px solid #e4e7ec;
        border-radius: 12px;
        background: #ffffff;
        object-fit: cover;
    }

    #galleryPreview img {
        width: 90px;
        height: 90px;
        padding: 3px;
        border: 1px solid #e4e7ec;
        border-radius: 10px;
        background: #ffffff;
        object-fit: cover;
    }

    .product-form-actions {
        margin-top: 26px;
        padding-top: 22px;
        border-top: 1px solid #edf0f5;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
    }

    .product-form-actions .btn,
    .product-header-actions .btn {
        min-height: 42px;
        padding: 9px 18px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 600;
    }

    .product-back-btn {
        border: 1px solid #dfe3e8;
        background: #ffffff;
        color: #475467;
    }

    .product-back-btn:hover {
        border-color: #cfd4dc;
        background: #f8f9fb;
        color: #344054;
    }

    .product-save-btn {
        border-color: #177dff;
        background: #177dff;
        color: #ffffff;
        box-shadow: 0 5px 14px rgba(23, 125, 255, 0.20);
    }

    .product-save-btn:hover {
        border-color: #126fdc;
        background: #126fdc;
        color: #ffffff;
    }

    .product-cancel-btn {
        border-color: #f3545d;
        background: #f3545d;
        color: #ffffff;
    }

    .product-cancel-btn:hover {
        border-color: #dc3545;
        background: #dc3545;
        color: #ffffff;
    }

    .product-success-alert {
        margin: 18px 24px 0;
        border: 0;
        border-radius: 10px;
        font-size: 13px;
    }

    @media (max-width: 991.98px) {
        .product-form-card .card-body {
            padding: 22px 20px;
        }
    }

    @media (max-width: 767.98px) {
        .product-page-header {
            margin-bottom: 16px;
        }

        .product-page-header h3 {
            font-size: 20px;
        }

        .product-form-card {
            border-radius: 13px;
        }

        .product-form-card .card-header {
            padding: 16px;
        }

        .product-form-card .card-body {
            padding: 18px 16px;
        }

        .product-header-wrapper {
            align-items: flex-start !important;
            gap: 12px;
        }

        .product-form-actions {
            justify-content: stretch;
        }

        .product-form-actions .btn {
            flex: 1;
        }

        .product-success-alert {
            margin: 14px 16px 0;
        }
    }

    @media (max-width: 575.98px) {
        .product-page-header h3 {
            font-size: 18px;
        }

        .product-form-card .card-header {
            padding: 14px;
        }

        .product-form-card .card-body {
            padding: 16px 14px;
        }

        .product-header-wrapper {
            flex-direction: column;
            align-items: stretch !important;
        }

        .product-header-actions {
            width: 100%;
        }

        .product-header-actions .btn {
            width: 100%;
        }

        .product-section {
            margin-bottom: 22px;
            padding-bottom: 20px;
        }

        .product-form-card .form-control,
        .product-form-card .form-select {
            min-height: 44px;
            font-size: 13px;
        }

        .product-upload-box {
            padding: 14px;
        }

        .product-main-preview {
            width: 140px;
            height: 100px;
        }

        .product-form-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .product-form-actions .btn {
            width: 100%;
        }
    }
</style>

<div class="product-form-page">

    {{-- Page Header --}}
    <div class="page-header product-page-header">

        <h3>Add Product</h3>

        <ul class="breadcrumbs">

            <li class="nav-home">
                <a href="{{ route('dashboard') }}">
                    <i class="icon-home"></i>
                </a>
            </li>

            <li class="separator">
                <i class="icon-arrow-right"></i>
            </li>

            <li class="nav-item">
                <a href="{{ route('product.view') }}">
                    Products
                </a>
            </li>

            <li class="separator">
                <i class="icon-arrow-right"></i>
            </li>

            <li class="nav-item">
                <a href="#">Add Product</a>
            </li>

        </ul>

    </div>

    <div class="row">

        <div class="col-12">

            <div class="card product-form-card">

                {{-- Card Header --}}
                <div class="card-header">

                    <div class="d-flex align-items-center justify-content-between product-header-wrapper">

                        <div>
                            <h4 class="product-card-title">
                                Add New Product
                            </h4>

                            <div class="product-card-subtitle">
                                Enter product details, pricing, stock and images.
                            </div>
                        </div>

                        <div class="product-header-actions">

                            <a href="{{ route('product.view') }}"
                               class="btn product-back-btn">

                                <i class="fa fa-arrow-left"></i>
                                Back

                            </a>

                        </div>

                    </div>

                </div>

                {{-- Success Message --}}
                @if(Session::has('success'))

                    <div class="alert alert-success alert-dismissible fade show product-success-alert"
                         role="alert">

                        <i class="fa fa-check-circle me-1"></i>
                        {{ Session::get('success') }}

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="alert"
                                aria-label="Close">
                        </button>

                    </div>

                @endif

                <div class="card-body">

                    <form method="POST"
                          action="{{ route('product.store') }}"
                          enctype="multipart/form-data">

                        @csrf

                        {{-- Basic Information --}}
                        <div class="product-section">

                            <div class="product-section-title">

                                <span class="product-section-icon">
                                    <i class="fas fa-box"></i>
                                </span>

                                <div>
                                    <h5>Basic Information</h5>
                                    <p>Product identity and category details.</p>
                                </div>

                            </div>

                            <div class="row g-3">

                                {{-- Category --}}
                                <div class="col-12 col-md-6">

                                    <label for="category_id" class="form-label">
                                        Category
                                        <span class="text-danger">*</span>
                                    </label>

                                    <select name="category_id"
                                            id="category_id"
                                            class="form-select @error('category_id') is-invalid @enderror"
                                            required>

                                        <option value="">Select Category</option>

                                        @foreach($allData as $category)

                                            <option value="{{ $category->id }}"
                                                {{ old('category_id') == $category->id ? 'selected' : '' }}>

                                                {{ $category->name }}

                                            </option>

                                        @endforeach

                                    </select>

                                    @error('category_id')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                                {{-- Product Name --}}
                                <div class="col-12 col-md-6">

                                    <label for="name" class="form-label">
                                        Product Name
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input type="text"
                                           name="name"
                                           id="name"
                                           value="{{ old('name') }}"
                                           class="form-control @error('name') is-invalid @enderror"
                                           placeholder="Enter product name"
                                           required>

                                    @error('name')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                                {{-- Slug --}}
                                <div class="col-12 col-md-6">

                                    <label for="slug" class="form-label">
                                        Slug
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input type="text"
                                           name="slug"
                                           id="slug"
                                           value="{{ old('slug') }}"
                                           class="form-control @error('slug') is-invalid @enderror"
                                           placeholder="golden-confetti-wrap"
                                           required>

                                    @error('slug')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                                {{-- SKU --}}
                                <div class="col-12 col-md-6">

                                    <label for="sku" class="form-label">
                                        SKU
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input type="text"
                                           name="sku"
                                           id="sku"
                                           value="{{ old('sku') }}"
                                           class="form-control @error('sku') is-invalid @enderror"
                                           placeholder="GIFT-BD-001"
                                           required>

                                    @error('sku')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                                {{-- Description --}}
                                <div class="col-12">

                                    <label for="description" class="form-label">
                                        Description
                                    </label>

                                    <textarea name="description"
                                              id="description"
                                              rows="4"
                                              class="form-control @error('description') is-invalid @enderror"
                                              placeholder="Enter product description">{{ old('description') }}</textarea>

                                    @error('description')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>

                        </div>

                        {{-- Pricing and Inventory --}}
                        <div class="product-section">

                            <div class="product-section-title">

                                <span class="product-section-icon">
                                    <i class="fas fa-tags"></i>
                                </span>

                                <div>
                                    <h5>Pricing and Inventory</h5>
                                    <p>Set price, discount and available stock.</p>
                                </div>

                            </div>

                            <div class="row g-3">

                                {{-- Price --}}
                                <div class="col-12 col-md-4">

                                    <label for="price" class="form-label">
                                        Price
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input type="number"
                                           name="price"
                                           id="price"
                                           value="{{ old('price') }}"
                                           class="form-control @error('price') is-invalid @enderror"
                                           placeholder="299"
                                           min="0"
                                           step="0.01"
                                           required>

                                    @error('price')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                                {{-- Sale Price --}}
                                <div class="col-12 col-md-4">

                                    <label for="sale_price" class="form-label">
                                        Sale Price
                                    </label>

                                    <input type="number"
                                           name="sale_price"
                                           id="sale_price"
                                           value="{{ old('sale_price') }}"
                                           class="form-control @error('sale_price') is-invalid @enderror"
                                           placeholder="249"
                                           min="0"
                                           step="0.01">

                                    @error('sale_price')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                                {{-- Stock Quantity --}}
                                <div class="col-12 col-md-4">

                                    <label for="stock_quantity" class="form-label">
                                        Stock Quantity
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input type="number"
                                           name="stock_quantity"
                                           id="stock_quantity"
                                           value="{{ old('stock_quantity', 0) }}"
                                           class="form-control @error('stock_quantity') is-invalid @enderror"
                                           placeholder="0"
                                           min="0"
                                           required>

                                    @error('stock_quantity')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>

                        </div>

                        {{-- Product Images --}}
                        <div class="product-section">

                            <div class="product-section-title">

                                <span class="product-section-icon">
                                    <i class="fas fa-images"></i>
                                </span>

                                <div>
                                    <h5>Product Images</h5>
                                    <p>Upload the main image and optional gallery images.</p>
                                </div>

                            </div>

                            <div class="row g-3">

                                {{-- Main Image --}}
                                <div class="col-12 col-lg-6">

                                    <div class="product-upload-box">

                                        <div class="product-upload-title">
                                            Main Product Image
                                        </div>

                                        <input type="file"
                                               name="image"
                                               id="image"
                                               class="form-control @error('image') is-invalid @enderror"
                                               accept="image/png,image/jpeg,image/jpg,image/webp">

                                        <small class="form-text">
                                            Allowed: JPG, JPEG, PNG, WEBP. Maximum size: 2 MB.
                                        </small>

                                        @error('image')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                        <div class="mt-3">

                                            <img id="imagePreview"
                                                 src=""
                                                 alt="Product image preview"
                                                 class="product-main-preview d-none">

                                        </div>

                                    </div>

                                </div>

                                {{-- Gallery --}}
                                <div class="col-12 col-lg-6">

                                    <div class="product-upload-box">

                                        <div class="product-upload-title">
                                            Product Gallery
                                        </div>

                                        <input type="file"
                                               name="gallery[]"
                                               id="gallery"
                                               class="form-control @error('gallery.*') is-invalid @enderror"
                                               accept="image/png,image/jpeg,image/jpg,image/webp"
                                               multiple>

                                        <small class="form-text">
                                            Multiple images select kar sakte hain.
                                        </small>

                                        @error('gallery.*')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                        <div id="galleryPreview"
                                             class="d-flex flex-wrap gap-2 mt-3">
                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                        {{-- Product Settings --}}
                        <div class="product-section">

                            <div class="product-section-title">

                                <span class="product-section-icon">
                                    <i class="fas fa-sliders-h"></i>
                                </span>

                                <div>
                                    <h5>Product Settings</h5>
                                    <p>Control product visibility and featured status.</p>
                                </div>

                            </div>

                            <div class="row g-3">

                                {{-- Featured --}}
                                <div class="col-12 col-md-6">

                                    <label for="is_featured" class="form-label">
                                        Featured Product
                                        <span class="text-danger">*</span>
                                    </label>

                                    <select name="is_featured"
                                            id="is_featured"
                                            class="form-select @error('is_featured') is-invalid @enderror"
                                            required>

                                        <option value="">Select Featured Status</option>

                                        <option value="1"
                                            {{ old('is_featured', '0') === '1' ? 'selected' : '' }}>
                                            Yes
                                        </option>

                                        <option value="0"
                                            {{ old('is_featured', '0') === '0' ? 'selected' : '' }}>
                                            No
                                        </option>

                                    </select>

                                    @error('is_featured')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                                {{-- Active --}}
                                <div class="col-12 col-md-6">

                                    <label for="is_active" class="form-label">
                                        Status
                                        <span class="text-danger">*</span>
                                    </label>

                                    <select name="is_active"
                                            id="is_active"
                                            class="form-select @error('is_active') is-invalid @enderror"
                                            required>

                                        <option value="">Select Status</option>

                                        <option value="1"
                                            {{ old('is_active', '1') === '1' ? 'selected' : '' }}>
                                            Active
                                        </option>

                                        <option value="0"
                                            {{ old('is_active') === '0' ? 'selected' : '' }}>
                                            Inactive
                                        </option>

                                    </select>

                                    @error('is_active')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>

                        </div>

                        {{-- Actions --}}
                        <div class="product-form-actions">

                            <a href="{{ route('product.view') }}"
                               class="btn product-cancel-btn">

                                <i class="fa fa-times"></i>
                                Cancel

                            </a>

                            <button type="submit"
                                    class="btn product-save-btn">

                                <i class="fa fa-save"></i>
                                Save Product

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection

@push('scripts')

<script>
    $(document).ready(function () {

        const nameInput = $('#name');
        const slugInput = $('#slug');
        const imageInput = $('#image');
        const imagePreview = $('#imagePreview');
        const galleryInput = $('#gallery');
        const galleryPreview = $('#galleryPreview');

        // Auto-generate slug
        nameInput.on('input', function () {

            const slug = $(this)
                .val()
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-')
                .replace(/^-+|-+$/g, '');

            slugInput.val(slug);

        });

        // Main image preview
        imageInput.on('change', function () {

            const file = this.files[0];

            if (!file) {
                imagePreview.attr('src', '');
                imagePreview.addClass('d-none');
                return;
            }

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {

                alert('Please select a JPG, PNG or WEBP image.');

                $(this).val('');
                imagePreview.attr('src', '');
                imagePreview.addClass('d-none');

                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {

                imagePreview.attr('src', event.target.result);
                imagePreview.removeClass('d-none');

            };

            reader.readAsDataURL(file);

        });

        // Gallery images preview
        galleryInput.on('change', function () {

            galleryPreview.html('');

            const files = this.files;

            if (!files.length) {
                return;
            }

            Array.from(files).forEach(function (file) {

                const allowedTypes = [
                    'image/jpeg',
                    'image/png',
                    'image/webp'
                ];

                if (!allowedTypes.includes(file.type)) {
                    return;
                }

                const reader = new FileReader();

                reader.onload = function (event) {

                    galleryPreview.append(`
                        <img src="${event.target.result}"
                             alt="Gallery preview">
                    `);

                };

                reader.readAsDataURL(file);

            });

        });

    });
</script>

@endpush