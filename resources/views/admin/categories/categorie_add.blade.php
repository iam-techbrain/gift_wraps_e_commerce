@extends('admin.admin_master')

@section('title', 'Add Category')

@section('admin')

<style>
    .category-form-page {
        padding-bottom: 20px;
    }

    .category-page-header {
        margin-bottom: 22px;
    }

    .category-page-header h3 {
        margin-bottom: 8px;
        color: #1f2937;
        font-size: 24px;
        font-weight: 700;
    }

    .category-page-header .breadcrumbs {
        margin: 0;
        padding: 0;
    }

    .category-form-card {
        overflow: hidden;
        border: 1px solid #e9edf3;
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
    }

    .category-form-card .card-header {
        padding: 20px 24px;
        background: #ffffff;
        border-bottom: 1px solid #edf0f5;
    }

    .category-form-card .card-title {
        margin: 0;
        color: #1f2937;
        font-size: 18px;
        font-weight: 700;
    }

    .category-form-card .card-subtitle {
        margin-top: 5px;
        color: #8b93a1;
        font-size: 13px;
    }

    .category-form-card .card-body {
        padding: 26px 24px;
    }

    .category-form-card .form-label {
        margin-bottom: 8px;
        color: #344054;
        font-size: 13px;
        font-weight: 600;
    }

    .category-form-card .form-control,
    .category-form-card .form-select {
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

    .category-form-card textarea.form-control {
        min-height: 120px;
        resize: vertical;
    }

    .category-form-card .form-control:focus,
    .category-form-card .form-select:focus {
        border-color: #177dff;
        box-shadow: 0 0 0 3px rgba(23, 125, 255, 0.10);
    }

    .category-form-card .form-control::placeholder {
        color: #a0a7b2;
    }

    .category-form-card .form-text {
        display: block;
        margin-top: 7px;
        color: #8b93a1;
        font-size: 12px;
        line-height: 1.5;
    }

    .category-form-card .invalid-feedback {
        display: block;
        margin-top: 6px;
        font-size: 12px;
    }

    .category-image-preview {
        width: 160px;
        height: 115px;
        padding: 4px;
        border: 1px solid #e4e7ec;
        border-radius: 12px;
        background: #f8f9fb;
        object-fit: cover;
    }

    .category-form-actions {
        margin-top: 8px;
        padding-top: 22px;
        border-top: 1px solid #edf0f5;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
    }

    .category-form-actions .btn,
    .category-header-actions .btn {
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

    .category-back-btn {
        border: 1px solid #dfe3e8;
        background: #ffffff;
        color: #475467;
    }

    .category-back-btn:hover {
        border-color: #cfd4dc;
        background: #f8f9fb;
        color: #344054;
    }

    .category-save-btn {
        border-color: #177dff;
        background: #177dff;
        color: #ffffff;
        box-shadow: 0 5px 14px rgba(23, 125, 255, 0.20);
    }

    .category-save-btn:hover {
        border-color: #126fdc;
        background: #126fdc;
        color: #ffffff;
    }

    .category-cancel-btn {
        border-color: #f3545d;
        background: #f3545d;
        color: #ffffff;
    }

    .category-cancel-btn:hover {
        border-color: #dc3545;
        background: #dc3545;
        color: #ffffff;
    }

    .category-success-alert {
        margin: 18px 24px 0;
        border: 0;
        border-radius: 10px;
        font-size: 13px;
    }

    @media (max-width: 767.98px) {
        .category-page-header {
            margin-bottom: 16px;
        }

        .category-page-header h3 {
            font-size: 20px;
        }

        .category-form-card {
            border-radius: 13px;
        }

        .category-form-card .card-header {
            padding: 16px;
        }

        .category-form-card .card-title {
            font-size: 16px;
        }

        .category-form-card .card-body {
            padding: 18px 16px;
        }

        .category-header-wrapper {
            align-items: flex-start !important;
            gap: 12px;
        }

        .category-header-actions {
            margin-left: auto;
        }

        .category-form-actions {
            justify-content: stretch;
        }

        .category-form-actions .btn {
            flex: 1;
        }

        .category-success-alert {
            margin: 14px 16px 0;
        }
    }

    @media (max-width: 575.98px) {
        .category-page-header h3 {
            font-size: 18px;
        }

        .category-form-card .card-header {
            padding: 14px;
        }

        .category-form-card .card-body {
            padding: 16px 14px;
        }

        .category-header-wrapper {
            flex-direction: column;
            align-items: stretch !important;
        }

        .category-header-actions {
            width: 100%;
            margin-left: 0;
        }

        .category-header-actions .btn {
            width: 100%;
        }

        .category-form-card .form-control,
        .category-form-card .form-select {
            min-height: 44px;
            font-size: 13px;
        }

        .category-image-preview {
            width: 140px;
            height: 100px;
        }

        .category-form-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .category-form-actions .btn {
            width: 100%;
        }
    }
</style>

<div class="category-form-page">

    {{-- Page Header --}}
    <div class="page-header category-page-header">

        <h3>Add Category</h3>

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
                <a href="{{ route('categories.view') }}">
                    Categories
                </a>
            </li>

            <li class="separator">
                <i class="icon-arrow-right"></i>
            </li>

            <li class="nav-item">
                <a href="#">Add Category</a>
            </li>

        </ul>

    </div>

    <div class="row">

        <div class="col-12">

            <div class="card category-form-card">

                {{-- Card Header --}}
                <div class="card-header">

                    <div class="d-flex align-items-center justify-content-between category-header-wrapper">

                        <div>
                            <h4 class="card-title">
                                Add New Category
                            </h4>

                            <div class="card-subtitle">
                                Enter the category information below.
                            </div>
                        </div>

                        <div class="category-header-actions">

                            <a href="{{ route('categories.view') }}"
                               class="btn category-back-btn">

                                <i class="fa fa-arrow-left"></i>
                                Back

                            </a>

                        </div>

                    </div>

                </div>

                {{-- Success Message --}}
                @if(Session::has('success'))

                    <div class="alert alert-success alert-dismissible fade show category-success-alert"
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

                {{-- Form --}}
                <div class="card-body">

                    <form method="POST"
                          action="{{ route('category.store') }}"
                          enctype="multipart/form-data">

                        @csrf

                        <div class="row g-3">

                            {{-- Category Name --}}
                            <div class="col-12 col-md-6">

                                <label for="name" class="form-label">
                                    Category Name
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="text"
                                       name="name"
                                       id="name"
                                       value="{{ old('name') }}"
                                       class="form-control @error('name') is-invalid @enderror"
                                       placeholder="Enter category name"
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
                                       placeholder="birthday-wraps"
                                       required>

                                @error('slug')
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
                                          placeholder="Enter category description">{{ old('description') }}</textarea>

                                @error('description')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            {{-- Category Image --}}
                            <div class="col-12 col-md-6">

                                <label for="image" class="form-label">
                                    Category Image
                                </label>

                                <input type="file"
                                       name="image"
                                       id="image"
                                       class="form-control @error('image') is-invalid @enderror"
                                       accept="image/png,image/jpeg,image/jpg,image/webp">

                                <small class="form-text">
                                    Allowed formats: JPG, JPEG, PNG and WEBP. Maximum size: 2 MB.
                                </small>

                                @error('image')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <div class="mt-3">

                                    <img id="imagePreview"
                                         src=""
                                         alt="Category image preview"
                                         class="category-image-preview d-none">

                                </div>

                            </div>

                            {{-- Status --}}
                            <div class="col-12 col-md-6">

                                <label for="is_active" class="form-label">
                                    Status
                                    <span class="text-danger">*</span>
                                </label>

                                <select name="is_active"
                                        id="is_active"
                                        class="form-select @error('is_active') is-invalid @enderror"
                                        required>

                                    <option value="">
                                        Select Status
                                    </option>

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

                        {{-- Actions --}}
                        <div class="category-form-actions">

                            <a href="{{ route('categories.view') }}"
                               class="btn category-cancel-btn">

                                <i class="fa fa-times"></i>
                                Cancel

                            </a>

                            <button type="submit"
                                    class="btn category-save-btn">

                                <i class="fa fa-save"></i>
                                Save Category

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

    });
</script>

@endpush