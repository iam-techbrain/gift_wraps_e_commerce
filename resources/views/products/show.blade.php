@extends('layouts.store')

@section('title', $product->name . ' - Gift Wraps')

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <a href="{{ route('products.index') }}" class="text-muted text-decoration-none small">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Catalog
        </a>
    </div>

    <div class="glass-card p-4 p-md-5 mb-5">
        <div class="row g-5 align-items-center">
            <!-- Product Image -->
            <div class="col-lg-6">
                <div class="rounded-4 overflow-hidden shadow-lg position-relative" style="height: 380px; background: #182232;">
                    @if($product->image)
                        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-100 h-100 object-cover">
                    @else
                        <div class="w-100 h-100 d-flex align-items-center justify-content-center text-secondary fs-1">
                            <i class="fa-solid fa-gift"></i>
                        </div>
                    @endif
                    @if($product->category)
                        <span class="position-absolute top-0 end-0 m-4 badge-custom">{{ $product->category->name }}</span>
                    @endif
                </div>
            </div>

            <!-- Product Info & Add to Cart -->
            <div class="col-lg-6">
                <h1 class="display-6 fw-bold text-light mb-2">{{ $product->name }}</h1>
                <p class="text-muted mb-3">SKU: <span class="text-secondary">{{ $product->sku ?? 'N/A' }}</span></p>

                <div class="mb-4">
                    <span class="display-6 fw-bold text-pink-400">₹{{ number_format($product->effective_price, 2) }}</span>
                    @if($product->sale_price)
                        <span class="price-sale fs-5 ms-2">₹{{ number_format($product->price, 2) }}</span>
                    @endif
                </div>

                <p class="text-slate-300 mb-4 lead fs-6">{{ $product->description ?? 'Premium gift wrap product with smooth textured finish and elegant design.' }}</p>

                <!-- Add to Cart Form -->
                <form action="{{ route('cart.store') }}" method="POST" class="glass-card p-4 mb-4">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    
                    <div class="row g-3 align-items-center mb-3">
                        <div class="col-sm-4">
                            <label class="form-label text-light fw-semibold small">Quantity</label>
                            <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock_quantity > 0 ? $product->stock_quantity : 99 }}" class="form-control bg-dark border-secondary text-light">
                        </div>
                        <div class="col-sm-8">
                            <label class="form-label text-light fw-semibold small">Custom Wrap Note (Optional)</label>
                            <input type="text" name="custom_note" placeholder="e.g. Happy Birthday Rahul!" class="form-control bg-dark border-secondary text-light">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-gradient btn-lg w-100 mt-2">
                        <i class="fa-solid fa-cart-plus me-2"></i> Add to Shopping Cart
                    </button>
                </form>

                <div class="d-flex gap-4 text-muted small">
                    <div><i class="fa-solid fa-check text-emerald-400 me-1"></i> In Stock ({{ $product->stock_quantity }} units)</div>
                    <div><i class="fa-solid fa-truck text-purple-400 me-1"></i> Fast Delivery</div>
                    <div><i class="fa-solid fa-rotate-left text-pink-400 me-1"></i> Easy Return</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Reviews -->
    <div class="glass-card p-4 p-md-5">
        <h3 class="fw-bold text-light mb-4"><i class="fa-solid fa-star text-amber-400 me-2"></i> Customer Reviews</h3>
        
        <div class="row g-4">
            <!-- Review Form -->
            <div class="col-lg-5">
                <form action="{{ route('reviews.store') }}" method="POST" class="p-4 rounded-3 bg-dark border border-secondary border-opacity-25">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    
                    <h5 class="text-light mb-3">Write a Review</h5>
                    
                    <div class="mb-3">
                        <label class="form-label text-muted small">Your Name</label>
                        <input type="text" name="reviewer_name" value="{{ auth()->user()?->name ?? '' }}" required class="form-control bg-dark border-secondary text-light" placeholder="John Doe">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small">Rating (1 to 5 Stars)</label>
                        <select name="rating" class="form-select bg-dark border-secondary text-light" required>
                            <option value="5">⭐⭐⭐⭐⭐ (5/5)</option>
                            <option value="4">⭐⭐⭐⭐ (4/5)</option>
                            <option value="3">⭐⭐⭐ (3/5)</option>
                            <option value="2">⭐⭐ (2/5)</option>
                            <option value="1">⭐ (1/5)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small">Your Review Comment</label>
                        <textarea name="comment" rows="3" class="form-control bg-dark border-secondary text-light" placeholder="Share what you liked about this gift wrap..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-gradient w-100">Submit Review</button>
                </form>
            </div>

            <!-- Review List -->
            <div class="col-lg-7">
                <div class="d-flex flex-column gap-3">
                    @forelse($product->reviews as $review)
                        <div class="p-3 rounded-3 bg-dark border border-secondary border-opacity-25">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <h6 class="text-light fw-bold mb-0">{{ $review->reviewer_name }}</h6>
                                <span class="text-amber-400 small">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fa-{{ $i <= $review->rating ? 'solid' : 'regular' }} fa-star"></i>
                                    @endfor
                                </span>
                            </div>
                            <small class="text-muted d-block mb-2">{{ $review->created_at->diffForHumans() }}</small>
                            <p class="text-slate-300 small mb-0">{{ $review->comment ?? 'Great product!' }}</p>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No reviews yet for this product. Be the first to leave a review!</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
