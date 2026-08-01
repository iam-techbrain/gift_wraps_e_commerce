@extends('layouts.store')

@section('title', 'Shop Products - Gift Wraps')

@section('content')
<div class="container py-5">
    <div class="row align-items-center mb-4 g-3">
        <div class="col-md-6">
            <h1 class="fw-bold text-light mb-1">Explore Products</h1>
            <p class="text-muted mb-0">Premium gift wrapping paper, glossy ribbons, gift boxes, and accessories</p>
        </div>
        <div class="col-md-6">
            <form action="{{ route('products.index') }}" method="GET" class="d-flex justify-content-md-end gap-2">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control bg-dark border-secondary text-light" placeholder="Search product name..." style="max-width: 280px;">
                <button type="submit" class="btn btn-gradient">Filter</button>
            </form>
        </div>
    </div>

    <div class="row g-4">
        @forelse($products as $product)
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
                        @if($product->category)
                            <span class="position-absolute top-0 end-0 m-3 badge-custom">{{ $product->category->name }}</span>
                        @endif
                    </div>

                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <h5 class="text-light fw-bold mb-2">
                            <a href="{{ route('products.show', $product->slug) }}" class="text-light text-decoration-none hover-pink">{{ $product->name }}</a>
                        </h5>
                        <p class="text-muted small mb-3 flex-grow-1">{{ Str::limit($product->description, 80) }}</p>

                        <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top border-secondary border-opacity-25">
                            <div>
                                <span class="price-text">₹{{ number_format($product->effective_price, 2) }}</span>
                                @if($product->sale_price)
                                    <span class="price-sale">₹{{ number_format($product->price, 2) }}</span>
                                @endif
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('products.show', $product->slug) }}" class="btn btn-outline-custom btn-sm">Details</a>
                                <form action="{{ route('cart.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-gradient btn-sm">
                                        <i class="fa-solid fa-cart-plus me-1"></i> Add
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
                    <i class="fa-solid fa-boxes-stacked text-muted fs-1 mb-3"></i>
                    <h4 class="text-light">No Products Found</h4>
                    <p class="text-muted mb-0">Try searching for something else or browse categories.</p>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-5 d-flex justify-content-center">
        {{ $products->withQueryString()->links() }}
    </div>
</div>
@endsection
