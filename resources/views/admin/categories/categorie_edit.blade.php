@extends('admin.admin_master')
@section('title', 'Add Category')
@section('admin')

<div class="page-header">
    <h3 class="fw-bold mb-3">Edit Category</h3>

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
            <a href="{{ route('categories.view') }}">
                Categories
            </a>
        </li>

        <li class="separator">
            <i class="icon-arrow-right"></i>
        </li>

        <li class="nav-item">
            <a href="#">Edit Category</a>
        </li>

    </ul>
</div>

<div class="row">

    <div class="col-md-12">

        <div class="card">

            <div class="card-header">

                <div class="d-flex align-items-center">

                    <h4 class="card-title mb-0">
                        Update Category
                    </h4>

                    <a href="{{ route('categories.view') }}"
                       class="btn btn-secondary btn-round ms-auto">

                        <i class="fa fa-arrow-left me-1"></i>
                        Back

                    </a>

                </div>

            </div>

            <div class="card-body">

                <form method="POST"
                      action="{{ route('category.update', $editData->id) }}"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <div class="form-group p-0">

                                <label for="name">
                                    Category Name
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="text"
                                       name="name"
                                       id="name"
                                       value="{{ old('name', $editData->name) }}"
                                       class="form-control @error('name') is-invalid @enderror"
                                       placeholder="Enter category name"
                                       required>

                                @error('name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>

                        <div class="col-md-6 mb-3">

                            <div class="form-group p-0">

                                <label for="slug">
                                    Slug
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="text"
                                       name="slug"
                                       id="slug"
                                       value="{{ old('slug', $editData->slug) }}"
                                       class="form-control @error('slug') is-invalid @enderror"
                                       placeholder="birthday-wraps"
                                       required>

                                @error('slug')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>

                        <div class="col-md-12 mb-3">

                            <div class="form-group p-0">

                                <label for="description">
                                    Description
                                </label>

                                <textarea name="description"
                                          id="description"
                                          rows="4"
                                          class="form-control @error('description') is-invalid @enderror"
                                          placeholder="Enter category description">{{ old('description', $editData->description) }}</textarea>

                                @error('description')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>

                        <div class="col-md-6 mb-3">

                            <div class="form-group p-0">

                                <label for="image">
                                    Category Image
                                </label>

                                <input type="file"
                                       name="image"
                                       id="image"
                                       class="form-control @error('image') is-invalid @enderror"
                                       accept=".jpg,.jpeg,.png,.webp">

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

                                        @php
                                            $imageUrl = \Illuminate\Support\Str::startsWith(
                                                $editData->image,
                                                ['http://', 'https://']
                                            )
                                                ? $editData->image
                                                : asset($editData->image);
                                        @endphp

                                        <img id="imagePreview"
                                             src="{{ $imageUrl }}"
                                             alt="{{ $editData->name }}"
                                             width="150"
                                             height="110"
                                             class="rounded border"
                                             style="object-fit: cover;">

                                    @else

                                        <img id="imagePreview"
                                             src=""
                                             alt="Category preview"
                                             width="150"
                                             height="110"
                                             class="rounded border d-none"
                                             style="object-fit: cover;">

                                    @endif

                                </div>

                            </div>

                        </div>

                        <div class="col-md-6 mb-3">

                            <div class="form-group p-0">

                                <label for="is_active">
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

                    </div>

                    <div class="card-action px-0 pb-0">

                        <button type="submit"
                                class="btn btn-primary">

                            <i class="fa fa-save me-1"></i>
                            Update Category

                        </button>

                        <a href="{{ route('categories.view') }}"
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
@endsection