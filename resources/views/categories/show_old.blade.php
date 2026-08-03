@extends('layouts.store')

@section('title', $category->name . ' - Gift Wraps')

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <a href="{{ route('categories.index') }}" class="text-muted text-decoration-none small">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Categories
        </a>
        <h1 class="fw-bold text-light mt-2 mb-1">{{ $category->name }}</h1>
        <p class="text-muted mb-0">{{ $category->description ?? 'Explore all products in this category.' }}</p>
    </div>

    <div class="row g-4">
        @forelse($category->products as $product)
            <div class="col-md-6 col-lg-4">
                <div class="glass-card h-100 d-flex flex-column">
                    <div class="position-relative overflow-hidden" style="height: 220px; background: #182232;">
                        @if($product->image)
                            <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-100 h-100" style="object-fit: cover;">
                        @else
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center text-secondary fs-1">
                                <i class="fa-solid fa-box-open"></i>
                            </div>
                        @endif
                        @if($product->sale_price)
                            <span class="position-absolute top-0 start-0 m-3 badge bg-danger">Sale</span>
                        @endif
                    </div>

                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <h5 class="text-light fw-bold mb-2">{{ $product->name }}</h5>
                        <p class="text-muted small mb-3 flex-grow-1">{{ Str::limit($product->description, 75) }}</p>

                        <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top border-secondary border-opacity-25">
                            <div>
                                <span class="price-text">₹{{ number_format($product->effective_price, 2) }}</span>
                                @if($product->sale_price)
                                    <span class="price-sale">₹{{ number_format($product->price, 2) }}</span>
                                @endif
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('products.show', $product->slug) }}" class="btn btn-outline-custom btn-sm">View</a>
                                <form action="{{ route('cart.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-gradient btn-sm">
                                        <i class="fa-solid fa-cart-plus"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="glass-card text-center p-5">
                    <i class="fa-solid fa-box-open text-muted fs-1 mb-3"></i>
                    <h4 class="text-light">No products in {{ $category->name }}</h4>
                    <p class="text-muted mb-0">Check back soon for new arrivals!</p>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
