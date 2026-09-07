@extends('admin.admin_master')

@section('title', 'Edit Product')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<style>
    .note-editor.note-frame {
        border: 1px solid #dfe3e8 !important;
        border-radius: 12px !important;
        overflow: hidden;
        box-shadow: none !important;
    }
    .note-editor.note-frame .note-toolbar {
        background-color: #f8fafc !important;
        border-bottom: 1px solid #e2e8f0 !important;
        padding: 6px 10px !important;
    }
    .note-btn {
        background-color: #ffffff !important;
        border: 1px solid #cbd5e1 !important;
        color: #334155 !important;
    }
</style>
@endpush

@section('admin')

<div class="container">
    <div class="page-inner">

        {{-- Page Header --}}
        <div class="d-flex align-items-center justify-content-between flex-column flex-md-row pt-2 pb-4">
            <div>
                <h3 class="fw-bold mb-1">Edit Product</h3>
                <p class="text-muted mb-0 small">
                    Modify product details, update category, pricing, stock levels, and upload product gallery photos.
                </p>
            </div>
            <div class="mt-3 mt-md-0">
                <a href="{{ route('product.view') }}" class="btn btn-outline-secondary btn-round">
                    <i class="fas fa-arrow-left me-1"></i> Back to Products
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card card-round shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="card-title mb-0 fw-bold">
                            <i class="fas fa-edit text-primary me-2"></i> Update Product: {{ $editData->name }}
                        </h5>
                    </div>
                    <div class="card-body p-4">

                <form method="POST" action="{{ route('product.update', $editData->id) }}" enctype="multipart/form-data">
    
                    @csrf

                    <div class="row">

                        {{-- Category --}}
                        <div class="col-md-6 mb-3">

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
                                    <option value="{{ $category->id }}"{{ old('category_id', $editData->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach

                            </select>

                            @error('category_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- Product Name --}}
                        <div class="col-md-6 mb-3">

                            <label for="name" class="form-label">
                                Product Name
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="name"
                                   id="name"
                                   value="{{ old('name', $editData->name) }}"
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
                        <div class="col-md-6 mb-3">

                            <label for="slug" class="form-label">
                                Slug
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="slug"
                                   id="slug"
                                   value="{{ old('slug', $editData->slug) }}"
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
                        <div class="col-md-6 mb-3">

                            <label for="sku" class="form-label">
                                SKU
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="sku"
                                   id="sku"
                                   value="{{ old('sku', $editData->sku) }}"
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
                        <div class="col-md-12 mb-3">

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label for="description" class="form-label mb-0 fw-bold">
                                    Description <span class="text-primary small">(Rich Text Editor)</span>
                                </label>
                                <span class="badge bg-light text-dark border px-2 py-1" id="descriptionCounter" style="font-size: 12px; font-weight: 600;">
                                    0 / 10,000 characters
                                </span>
                            </div>

                            <textarea name="description"
                                      id="description"
                                      rows="5"
                                      class="form-control @error('description') is-invalid @enderror"
                                      placeholder="Enter detailed product description...">{{ old('description', $editData->description) }}</textarea>

                            <div id="descriptionWarning" class="alert alert-danger py-2 px-3 mt-2 d-none" role="alert" style="border-radius: 8px;">
                                <i class="fas fa-exclamation-triangle me-1"></i>
                                <strong>Long Text Warning:</strong> Description text is too long! Maximum limit is 10,000 characters. Please reduce character count to proceed.
                            </div>

                            @error('description')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- Price --}}
                        <div class="col-md-4 mb-3">

                            <label for="price" class="form-label">
                                Price
                                <span class="text-danger">*</span>
                            </label>

                            <input type="number"
                                   name="price"
                                   id="price"
                                   value="{{ old('price', $editData->price) }}"
                                   class="form-control @error('price') is-invalid @enderror"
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
                        <div class="col-md-4 mb-3">

                            <label for="sale_price" class="form-label">
                                Sale Price
                            </label>

                            <input type="number"
                                   name="sale_price"
                                   id="sale_price"
                                   value="{{ old('sale_price', $editData->sale_price) }}"
                                   class="form-control @error('sale_price') is-invalid @enderror"
                                   min="0"
                                   step="0.01">

                            @error('sale_price')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- Stock Quantity --}}
                        <div class="col-md-4 mb-3">

                            <label for="stock_quantity" class="form-label">
                                Stock Quantity
                                <span class="text-danger">*</span>
                            </label>

                            <input type="number"
                                   name="stock_quantity"
                                   id="stock_quantity"
                                   value="{{ old('stock_quantity', $editData->stock_quantity) }}"
                                   class="form-control @error('stock_quantity') is-invalid @enderror"
                                   min="0"
                                   required>

                            @error('stock_quantity')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- Main Image --}}
                        <div class="col-md-6 mb-3">

                            <label for="image" class="form-label">
                                Main Product Image
                            </label>

                            <input type="file"
                                   name="image"
                                   id="image"
                                   class="form-control @error('image') is-invalid @enderror"
                                   accept="image/png,image/jpeg,image/jpg,image/webp">

                            <small class="form-text text-muted">
                                Leave empty if you do not wish to update the main product image. Max size: 2.5 MB.
                            </small>

                            @error('image')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                            <div class="mt-3">

                                @if($editData->image)

                                    <img id="imagePreview"
                                         src="{{ asset($editData->image) }}"
                                         alt="{{ $editData->name }}"
                                         width="150"
                                         height="110"
                                         class="rounded border"
                                         style="object-fit: cover;">

                                @else

                                    <img id="imagePreview"
                                         src=""
                                         alt="Product preview"
                                         width="150"
                                         height="110"
                                         class="rounded border d-none"
                                         style="object-fit: cover;">

                                @endif

                            </div>

                        </div>

                        {{-- Gallery --}}
                        <div class="col-md-6 mb-3">

                            <label for="gallery" class="form-label">
                                Product Gallery
                            </label>

                            <input type="file"
                                   name="gallery[]"
                                   id="gallery"
                                   class="form-control @error('gallery.*') is-invalid @enderror"
                                   accept="image/png,image/jpeg,image/jpg,image/webp"
                                   multiple>

                            <small class="form-text text-muted">
                                Selecting new images will replace the existing gallery photos. Max size: 2.5 MB per image.
                            </small>

                            @error('gallery.*')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                            <div id="galleryPreview"
                                 class="d-flex flex-wrap gap-2 mt-3">

                                @php
                                    $galleryImages = [];

                                    if (!empty($editData->gallery)) {
                                        $galleryImages = is_array($editData->gallery)
                                            ? $editData->gallery
                                            : json_decode($editData->gallery, true);
                                    }
                                @endphp

                                @if(!empty($galleryImages))

                                    @foreach($galleryImages as $galleryImage)

                                        <img src="{{ asset($galleryImage) }}"
                                             width="90"
                                             height="90"
                                             class="rounded border"
                                             style="object-fit: cover;"
                                             alt="Gallery image">

                                    @endforeach

                                @endif

                            </div>

                        </div>

                        {{-- Featured --}}
                        <div class="col-md-6 mb-3">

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
                                    {{ old('is_featured', $editData->is_featured) == 1 ? 'selected' : '' }}>
                                    Yes
                                </option>

                                <option value="0"
                                    {{ old('is_featured', $editData->is_featured) == 0 ? 'selected' : '' }}>
                                    No
                                </option>

                            </select>

                            @error('is_featured')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- Status --}}
                        <div class="col-md-6 mb-3">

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
                                    {{ old('is_active', $editData->is_active) == 1 ? 'selected' : '' }}>
                                    Active
                                </option>

                                <option value="0"
                                    {{ old('is_active', $editData->is_active) == 0 ? 'selected' : '' }}>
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

                    <div class="card-action px-0 pb-0">

                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save me-1"></i>
                            Update Product
                        </button>

                        <a href="{{ route('product.view') }}"
                           class="btn btn-danger">

                            <i class="fa fa-times me-1"></i>
                            Cancel

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<script>
$(document).ready(function () {

    const nameInput = $('#name');
    const slugInput = $('#slug');
    const imageInput = $('#image');
    const imagePreview = $('#imagePreview');
    const galleryInput = $('#gallery');
    const galleryPreview = $('#galleryPreview');
    const MAX_DESC_LENGTH = 10000;

    // Initialize Summernote Rich Text Editor
    $('#description').summernote({
        placeholder: 'Write elegant, styled description with bold text, bullet points, headers, or formatted text...',
        tabsize: 2,
        height: 220,
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'italic', 'underline', 'clear']],
            ['fontname', ['fontname']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link', 'picture', 'video']],
            ['view', ['fullscreen', 'codeview']]
        ],
        callbacks: {
            onInit: function() {
                checkDescriptionLength();
            },
            onChange: function(contents, $editable) {
                checkDescriptionLength();
            }
        }
    });

    function checkDescriptionLength() {
        const code = $('#description').summernote('code');
        const cleanText = $('<div>').html(code).text().trim();
        const textLength = cleanText.length;
        const counterBadge = $('#descriptionCounter');
        const warningAlert = $('#descriptionWarning');

        counterBadge.text(textLength.toLocaleString() + ' / 10,000 characters');

        if (textLength > MAX_DESC_LENGTH) {
            counterBadge.removeClass('bg-light text-dark bg-warning text-dark').addClass('bg-danger text-white');
            warningAlert.removeClass('d-none');
        } else if (textLength > MAX_DESC_LENGTH * 0.8) {
            counterBadge.removeClass('bg-light text-dark bg-danger text-white').addClass('bg-warning text-dark');
            warningAlert.addClass('d-none');
        } else {
            counterBadge.removeClass('bg-warning text-dark bg-danger text-white').addClass('bg-light text-dark');
            warningAlert.addClass('d-none');
        }
    }

    // Validate form submit for long text
    $('form').on('submit', function (e) {
        const code = $('#description').summernote('code');
        const cleanText = $('<div>').html(code).text().trim();

        if (cleanText.length > MAX_DESC_LENGTH) {
            e.preventDefault();
            if (typeof swal === 'function') {
                swal({
                    title: "Description Too Long!",
                    text: "Product description content exceeds the maximum limit of 10,000 characters (" + cleanText.length + " characters typed). Please shorten description text before updating.",
                    icon: "warning",
                    buttons: { confirm: { className: "btn btn-warning" } }
                });
            } else {
                alert("Description text is too long! Maximum limit is 10,000 characters. Please reduce character count.");
            }
            return false;
        }
    });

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

    imageInput.on('change', function () {
        const file = this.files[0];

        if (!file) {
            return;
        }

        const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        if (!allowedTypes.includes(file.type)) {
            alert('Please select a JPG, PNG or WEBP image.');
            $(this).val('');
            return;
        }

        const maxSize = 2.5 * 1024 * 1024; // 2.5 MB
        if (file.size > maxSize) {
            alert('Main image file size must not exceed 2.5 MB.');
            $(this).val('');
            return;
        }

        const reader = new FileReader();

        reader.onload = function (event) {
            imagePreview.attr('src', event.target.result);
            imagePreview.removeClass('d-none');
        };

        reader.readAsDataURL(file);
    });

    galleryInput.on('change', function () {
        galleryPreview.html('');
        const files = this.files;

        if (!files.length) {
            return;
        }

        const maxSize = 2.5 * 1024 * 1024; // 2.5 MB
        let hasOverSizeFile = false;

        Array.from(files).forEach(function (file) {
            const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

            if (!allowedTypes.includes(file.type)) {
                return;
            }

            if (file.size > maxSize) {
                hasOverSizeFile = true;
                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {
                galleryPreview.append(`
                    <img src="${event.target.result}"
                         width="90"
                         height="90"
                         class="rounded border"
                         style="object-fit: cover;"
                         alt="Gallery preview">
                `);
            };

            reader.readAsDataURL(file);
        });

        if (hasOverSizeFile) {
            alert('One or more gallery images exceed the 2.5 MB size limit and were excluded.');
        }
    });

});
</script>

@endpush