@extends('layouts.store')

@section('title', 'Categories - Gift Wraps')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold text-light mb-1">Gift Wrap Categories</h1>
            <p class="text-muted mb-0">Browse our collection of themes, occasions, and wrapping textures</p>
        </div>
    </div>

    <div class="row g-4">
        @forelse($categories as $category)
            <div class="col-md-6 col-lg-4">
                <div class="glass-card h-100 p-4 d-flex flex-column">
                    <div class="rounded-3 overflow-hidden mb-3" style="height: 160px; background: rgba(255,255,255,0.04);">
                        @if($category->image)
                            <img src="{{ $category->image }}" alt="{{ $category->name }}" class="w-100 h-100 object-cover">
                        @else
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center text-pink-400 fs-1">
                                <i class="fa-solid fa-gift"></i>
                            </div>
                        @endif
                    </div>
                    <h4 class="text-light fw-bold mb-2">{{ $category->name }}</h4>
                    <p class="text-muted small flex-grow-1">{{ $category->description ?? 'Explore premium gift wraps in this category.' }}</p>
                    
                    <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top border-secondary border-opacity-25">
                        <span class="badge-custom"><i class="fa-solid fa-box me-1"></i> {{ $category->products_count ?? 0 }} Items</span>
                        <a href="{{ route('categories.show', $category->slug) }}" class="btn btn-outline-custom btn-sm">
                            View Category <i class="fa-solid fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="glass-card text-center p-5">
                    <i class="fa-solid fa-folder-open text-muted fs-1 mb-3"></i>
                    <h4 class="text-light">No Categories Available</h4>
                    <p class="text-muted">Check back later or add categories to your database.</p>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
