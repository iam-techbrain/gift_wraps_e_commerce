@extends('admin.admin_master')

@section('title', 'Add New Category - Admin Panel')

@section('admin')
<div class="container">
    <div class="page-inner">

        {{-- Page Header --}}
        <div class="d-flex align-items-center justify-content-between flex-column flex-md-row pt-2 pb-4">
            <div>
                <h3 class="fw-bold mb-1">Add New Category</h3>
                <p class="text-muted mb-0 small">
                    Create a new product category with slug, image thumbnail, and description.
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
            <div class="col-lg-12 mx-auto">
                <div class="card card-round shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="card-title mb-0 fw-bold">
                            <i class="fas fa-layer-group text-primary me-2"></i> Category Details
                        </h5>
                    </div>
                    <div class="card-body p-4">

                        @if(Session::has('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i> {{ Session::get('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('category.store') }}" enctype="multipart/form-data">
                            @csrf

                            <div class="row g-3">
                                {{-- Category Name --}}
                                <div class="col-md-6">
                                    <label for="name" class="form-label fw-bold small text-dark">Category Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" id="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="e.g. Birthday Wraps" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Slug --}}
                                <div class="col-md-6">
                                    <label for="slug" class="form-label fw-bold small text-dark">Category Slug <span class="text-danger">*</span></label>
                                    <input type="text" name="slug" id="slug" value="{{ old('slug') }}" class="form-control @error('slug') is-invalid @enderror" placeholder="e.g. birthday-wraps" required>
                                    @error('slug')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Description --}}
                                <div class="col-12">
                                    <label for="description" class="form-label fw-bold small text-dark">Description</label>
                                    <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror" placeholder="Enter a brief summary for this category">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Image Upload --}}
                                <div class="col-md-6">
                                    <label for="image" class="form-label fw-bold small text-dark">Category Image</label>
                                    <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror" accept="image/png,image/jpeg,image/jpg,image/webp">
                                    <small class="text-muted d-block mt-1">Allowed formats: JPG, PNG, WEBP (Max 2MB)</small>
                                    @error('image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    <div class="mt-2">
                                        <img id="imagePreview" src="" alt="Preview" class="rounded-3 border shadow-sm d-none" style="width: 100px; height: 100px; object-fit: cover;">
                                    </div>
                                </div>

                                {{-- Status --}}
                                <div class="col-md-6">
                                    <label for="is_active" class="form-label fw-bold small text-dark">Publish Status <span class="text-danger">*</span></label>
                                    <select name="is_active" id="is_active" class="form-select @error('is_active') is-invalid @enderror" required>
                                        <option value="1" {{ old('is_active', '1') === '1' ? 'selected' : '' }}>Active (Visible on Storefront)</option>
                                        <option value="0" {{ old('is_active') === '0' ? 'selected' : '' }}>Inactive (Hidden)</option>
                                    </select>
                                    @error('is_active')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2 border-top pt-3 mt-4">
                                <a href="{{ route('categories.view') }}" class="btn btn-secondary btn-round">Cancel</a>
                                <button type="submit" class="btn btn-primary btn-round px-4">
                                    <i class="fas fa-save me-1"></i> Save Category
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
    document.addEventListener('DOMContentLoaded', function() {
        const nameInput = document.getElementById('name');
        const slugInput = document.getElementById('slug');
        const imageInput = document.getElementById('image');
        const imagePreview = document.getElementById('imagePreview');

        if (nameInput && slugInput) {
            nameInput.addEventListener('keyup', function() {
                if (!slugInput.value || slugInput.dataset.autoGenerated === 'true') {
                    slugInput.value = nameInput.value.toLowerCase().replace(/[^a-z0-9]/g, '-').replace(/-+/g, '-').replace(/^-|-$/g, '');
                    slugInput.dataset.autoGenerated = 'true';
                }
            });
        }

        if (imageInput && imagePreview) {
            imageInput.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        imagePreview.src = e.target.result;
                        imagePreview.classList.remove('d-none');
                    };
                    reader.readAsDataURL(this.files[0]);
                }
            });
        }
    });
</script>
@endpush