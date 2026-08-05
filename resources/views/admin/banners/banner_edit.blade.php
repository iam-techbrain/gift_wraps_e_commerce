@extends('admin.admin_master')

@section('title', 'Edit Banner - Admin Panel')

@section('admin')
<div class="container">
    <div class="page-inner">

        {{-- Page Header --}}
        <div class="d-flex align-items-center justify-content-between flex-column flex-md-row pt-2 pb-4">
            <div>
                <h3 class="fw-bold mb-1">Edit Banner</h3>
                <p class="text-muted mb-0 small">
                    Update banner image, title text, subtitle descriptions, and button links.
                </p>
            </div>
            <div class="mt-3 mt-md-0">
                <a href="{{ route('banners.view') }}" class="btn btn-outline-secondary btn-round">
                    <i class="fas fa-arrow-left me-1"></i> Back to Banners
                </a>
            </div>
        </div>

        {{-- Form Card --}}
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card card-round shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="card-title mb-0 fw-bold">
                            <i class="fas fa-edit text-primary me-2"></i> Update Banner
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('banners.update', $banner->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            @php
                                $currentImg = Str::startsWith($banner->image, ['http://', 'https://']) 
                                    ? $banner->image 
                                    : asset($banner->image);
                            @endphp

                            <div class="mb-4 text-center">
                                <div class="border rounded-4 p-2 bg-light d-inline-block position-relative w-100" style="max-width: 600px;">
                                    <img id="banner-preview" src="{{ $currentImg }}" class="img-fluid rounded-3 shadow-sm w-100" style="max-height: 220px; object-fit: cover;">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-dark">Change Banner Image</label>
                                <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" onchange="previewImage(this)">
                                <small class="text-muted">Leave empty to keep existing image (Max 3MB)</small>
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-dark">Banner Title</label>
                                <input type="text" name="title" class="form-control" value="{{ old('title', $banner->title) }}" placeholder="e.g. Festive Gift Collection">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-dark">Subtitle / Description</label>
                                <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle', $banner->subtitle) }}" placeholder="e.g. Handcrafted hampers & personalized wrappings for loved ones">
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold small text-dark">Button Text</label>
                                    <input type="text" name="button_text" class="form-control" value="{{ old('button_text', $banner->button_text) }}" placeholder="e.g. Shop Now">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold small text-dark">Button Link URL</label>
                                    <input type="text" name="button_link" class="form-control" value="{{ old('button_link', $banner->button_link) }}" placeholder="e.g. /products">
                                </div>
                            </div>

                            <div class="form-check form-switch mb-4">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" {{ $banner->is_active ? 'checked' : '' }} value="1">
                                <label class="form-check-label fw-bold small text-dark ms-2" for="is_active">Publish Banner immediately</label>
                            </div>

                            <div class="d-flex justify-content-end gap-2 border-top pt-3">
                                <a href="{{ route('banners.view') }}" class="btn btn-secondary btn-round">Cancel</a>
                                <button type="submit" class="btn btn-primary btn-round px-4">
                                    <i class="fas fa-save me-1"></i> Update Banner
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
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('banner-preview').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
