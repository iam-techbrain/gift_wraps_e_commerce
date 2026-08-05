@extends('admin.admin_master')

@section('title', 'Edit Category - Admin Panel')

@section('admin')
<div class="container">
    <div class="page-inner">

        {{-- Page Header --}}
        <div class="d-flex align-items-center justify-content-between flex-column flex-md-row pt-2 pb-4">
            <div>
                <h3 class="fw-bold mb-1">Edit Category</h3>
                <p class="text-muted mb-0 small">
                    Modify category details, update image thumbnail, or change publish status.
                </p>
            </div>
            <div class="mt-3 mt-md-0">
                <a href="{{ route('categories.view') }}" class="btn btn-outline-secondary btn-round">
                    <i class="fas fa-arrow-left me-1"></i> Back to Categories
                </a>
            </div>
        </div>

        {{-- Form Card --}}
        <div class="row">
            <div class="col-lg-9 mx-auto">
                <div class="card card-round shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="card-title mb-0 fw-bold">
                            <i class="fas fa-edit text-primary me-2"></i> Update Category: {{ $editData->name }}
                        </h5>
                    </div>
                    <div class="card-body p-4">

                        <form method="POST" action="{{ route('category.update', $editData->id) }}" enctype="multipart/form-data">
                            @csrf

                            <div class="row g-3">
                                {{-- Category Name --}}
                                <div class="col-md-6">
                                    <label for="name" class="form-label fw-bold small text-dark">Category Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" id="name" value="{{ old('name', $editData->name) }}" class="form-control @error('name') is-invalid @enderror" placeholder="Enter category name" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Slug --}}
                                <div class="col-md-6">
                                    <label for="slug" class="form-label fw-bold small text-dark">Category Slug <span class="text-danger">*</span></label>
                                    <input type="text" name="slug" id="slug" value="{{ old('slug', $editData->slug) }}" class="form-control @error('slug') is-invalid @enderror" placeholder="birthday-wraps" required>
                                    @error('slug')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Description --}}
                                <div class="col-12">
                                    <label for="description" class="form-label fw-bold small text-dark">Description</label>
                                    <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror" placeholder="Enter category description">{{ old('description', $editData->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Category Image --}}
                                <div class="col-md-6">
                                    <label for="image" class="form-label fw-bold small text-dark">Category Image</label>
                                    <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror" accept=".jpg,.jpeg,.png,.webp">
                                    <small class="text-muted d-block mt-1">Leave empty to keep current image</small>
                                    @error('image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    <div class="mt-2">
                                        @if($editData->image)
                                            @php
                                                $imageUrl = \Illuminate\Support\Str::startsWith($editData->image, ['http://', 'https://'])
                                                    ? $editData->image
                                                    : asset($editData->image);
                                            @endphp
                                            <img id="imagePreview" src="{{ $imageUrl }}" alt="{{ $editData->name }}" class="rounded-3 border shadow-sm" style="width: 100px; height: 100px; object-fit: cover;">
                                        @else
                                            <img id="imagePreview" src="" alt="Category preview" class="rounded-3 border shadow-sm d-none" style="width: 100px; height: 100px; object-fit: cover;">
                                        @endif
                                    </div>
                                </div>

                                {{-- Status --}}
                                <div class="col-md-6">
                                    <label for="is_active" class="form-label fw-bold small text-dark">Publish Status <span class="text-danger">*</span></label>
                                    <select name="is_active" id="is_active" class="form-select @error('is_active') is-invalid @enderror" required>
                                        <option value="1" {{ old('is_active', $editData->is_active) == 1 ? 'selected' : '' }}>Active (Visible on Storefront)</option>
                                        <option value="0" {{ old('is_active', $editData->is_active) == 0 ? 'selected' : '' }}>Inactive (Hidden)</option>
                                    </select>
                                    @error('is_active')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2 border-top pt-3 mt-4">
                                <a href="{{ route('categories.view') }}" class="btn btn-secondary btn-round">Cancel</a>
                                <button type="submit" class="btn btn-primary btn-round px-4">
                                    <i class="fas fa-save me-1"></i> Update Category
                                </button>
                            </div>
                        </form>

                    </div>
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
            const slug = $(this).val().toLowerCase().trim().replace(/[^a-z0-9\s-]/g, '').replace(/\s+/g, '-').replace(/-+/g, '-').replace(/^-+|-+$/g, '');
            slugInput.val(slug);
        });

        imageInput.on('change', function () {
            const file = this.files[0];
            if (!file) return;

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