@extends('admin.admin_master')

@section('title', 'Edit Service - Admin Panel')

@section('admin')
<div class="container">
    <div class="page-inner">

        {{-- Page Header --}}
        <div class="d-flex align-items-center justify-content-between flex-column flex-md-row pt-2 pb-4">
            <div>
                <h3 class="fw-bold mb-1">Edit Service</h3>
                <p class="text-muted mb-0 small">
                    Update service details, icon, image cover, and publishing status.
                </p>
            </div>
            <div class="mt-3 mt-md-0">
                <a href="{{ route('services.view') }}" class="btn btn-outline-secondary btn-round">
                    <i class="fas fa-arrow-left me-1"></i> Back to Services List
                </a>
            </div>
        </div>

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong><i class="fas fa-exclamation-triangle me-2"></i> Please fix the following errors:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Form Card --}}
        <div class="card card-round shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0 fw-bold">
                    <i class="fas fa-edit text-primary me-2"></i> Edit Service: {{ $service->title }}
                </h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('services.update', $service->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row g-4">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="title" class="form-label fw-bold text-dark">Service Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $service->title) }}" placeholder="e.g. Luxury Gift Wrapping, Corporate Gifting" required>
                            </div>

                            <div class="mb-3">
                                <label for="short_description" class="form-label fw-bold text-dark">Short Description (Summary)</label>
                                <textarea class="form-control" id="short_description" name="short_description" rows="3" placeholder="Brief 1-2 sentence summary displayed on service cards...">{{ old('short_description', $service->short_description) }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label fw-bold text-dark">Full Description / Process Details</label>
                                <textarea class="form-control" id="description" name="description" rows="6" placeholder="Detailed explanation of what is included in this service...">{{ old('description', $service->description) }}</textarea>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="icon" class="form-label fw-bold text-dark">FontAwesome Icon Class</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas {{ Str::startsWith($service->icon, 'fa-') ? $service->icon : 'fa-' . ($service->icon ?? 'gift') }}" id="iconPreview"></i></span>
                                    <input type="text" class="form-control" id="icon" name="icon" value="{{ old('icon', $service->icon) }}" placeholder="fa-ribbon, fa-gift, fa-truck-fast">
                                </div>
                                <small class="text-muted">Enter FontAwesome class (e.g. <code>fa-ribbon</code>, <code>fa-truck-fast</code>)</small>
                            </div>

                            <div class="mb-3">
                                <label for="sort_order" class="form-label fw-bold text-dark">Display Sort Order</label>
                                <input type="number" class="form-control" id="sort_order" name="sort_order" value="{{ old('sort_order', $service->sort_order) }}" min="0">
                            </div>

                            <div class="mb-3">
                                <label for="image" class="form-label fw-bold text-dark">Cover Photo / Banner Image</label>
                                <input type="file" class="form-control" id="image" name="image" accept="image/*" onchange="previewImage(this)">
                                <small class="text-muted d-block mt-1">Leave blank to keep existing image</small>
                                
                                @if($service->image)
                                    @php
                                        $srvImg = Str::startsWith($service->image, ['http://', 'https://']) 
                                            ? $service->image 
                                            : asset($service->image);
                                    @endphp
                                    <div class="mt-3 text-center p-3 border rounded-3 bg-light" id="existingImageWrapper">
                                        <label class="form-label text-muted small d-block mb-2">Current Image:</label>
                                        <img id="imagePreview" src="{{ $srvImg }}" alt="Service Image" class="img-fluid rounded-3" style="max-height: 150px; object-fit: cover;">
                                    </div>
                                @else
                                    <div class="mt-3 text-center p-3 border rounded-3 bg-light d-none" id="existingImageWrapper">
                                        <img id="imagePreview" src="#" alt="Image Preview" class="img-fluid rounded-3" style="max-height: 150px; object-fit: cover;">
                                    </div>
                                @endif
                            </div>

                            <div class="form-check form-switch mb-4">
                                <input class="form-check-input" type="checkbox" id="status" name="status" value="1" {{ $service->status ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold text-dark ms-2" for="status">Publish & Show on Storefront</label>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-round py-2">
                                    <i class="fas fa-save me-1"></i> Update Service
                                </button>
                            </div>
                        </div>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('icon')?.addEventListener('input', function() {
        let val = this.value.trim();
        if (!val.startsWith('fa-')) {
            val = 'fa-' + val;
        }
        document.getElementById('iconPreview').className = 'fas ' + val;
    });

    function previewImage(input) {
        const wrapper = document.getElementById('existingImageWrapper');
        const img = document.getElementById('imagePreview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                img.src = e.target.result;
                wrapper.classList.remove('d-none');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
