@extends('admin.admin_master')
@section('title', 'Edit Product')
@section('admin')

<div class="page-header">
    <h3 class="fw-bold mb-3">Edit Product</h3>

    <ul class="breadcrumbs mb-3">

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
            <a href="#">Edit Product</a>
        </li>

    </ul>
</div>

<div class="row">

    <div class="col-md-12">

        <div class="card">

            <div class="card-header">

                <div class="d-flex align-items-center">

                    <h4 class="card-title mb-0">
                        Update Product
                    </h4>

                    <a href="{{ route('product.view') }}"
                       class="btn btn-secondary btn-round ms-auto">

                        <i class="fa fa-arrow-left me-1"></i>
                        Back

                    </a>

                </div>

            </div>

            <div class="card-body">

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

                            <label for="description" class="form-label">
                                Description
                            </label>

                            <textarea name="description"
                                      id="description"
                                      rows="4"
                                      class="form-control @error('description') is-invalid @enderror"
                                      placeholder="Enter product description">{{ old('description', $editData->description) }}</textarea>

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
                                Image change nahi karni ho to blank chhod dein.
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
                                New gallery select karne par purani gallery replace hogi.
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

        Array.from(files).forEach(function (file) {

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

    });

});
</script>

@endpush