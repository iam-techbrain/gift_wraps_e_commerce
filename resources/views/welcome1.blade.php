@extends('layouts.store')

@section('title', 'Gift Wraps - Premium Wrapping Paper & Custom Gift Boxes')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="badge badge-custom mb-3"><i class="fa-solid fa-sparkles me-1"></i> Luxury Gift Packaging</span>
                <h1 class="display-4 fw-bold mb-3 text-light">Make Every Gift Unforgettable</h1>
                <p class="lead text-muted mb-4">Discover luxury gift wraps, metallic foils, custom ribbons, and designer gift boxes crafted to make every celebration special.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('products.index') }}" class="btn btn-gradient btn-lg">
                        <i class="fa-solid fa-bag-shopping me-2"></i> Shop Collection
                    </a>
                    <a href="{{ route('categories.index') }}" class="btn btn-outline-custom btn-lg">
                        <i class="fa-solid fa-layer-group me-2"></i> Explore Categories
                    </a>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <div class="position-relative">
                    <img src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?q=80&w=800&auto=format&fit=crop" alt="Gift Wrap Box" class="img-fluid rounded-4 shadow-lg border border-secondary border-opacity-25" style="max-height: 420px; object-fit: cover; width: 100%;">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Highlight -->
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="text-pink-500 font-semibold small text-uppercase tracking-wider">Collections</span>
                <h2 class="fw-bold text-light mb-0">Shop by Category</h2>
            </div>
            <a href="{{ route('categories.index') }}" class="btn btn-outline-custom btn-sm">View All <i class="fa-solid fa-arrow-right ms-1"></i></a>
        </div>

        <div class="row g-4">
            @forelse($categories as $category)
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('categories.show', $category->slug) }}" class="text-decoration-none">
                        <div class="glass-card text-center p-3 h-100">
                            <div class="mb-3 rounded-3 overflow-hidden" style="height: 100px; background: rgba(255,255,255,0.05);">
                                @if($category->image)
                                    <img src="{{ $category->image }}" alt="{{ $category->name }}" class="w-100 h-100 object-cover">
                                @else
                                    <div class="w-100 h-100 d-flex align-items-center justify-content-center text-pink-400 fs-1">
                                        <i class="fa-solid fa-gift"></i>
                                    </div>
                                @endif
                            </div>
                            <h6 class="text-light fw-semibold mb-1 fs-6">{{ $category->name }}</h6>
                            <small class="text-muted">{{ $category->products_count ?? 0 }} items</small>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12">
                    <div class="glass-card text-center p-4">
                        <p class="text-muted mb-0">No categories found yet.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-5 bg-opacity-10 bg-black border-top border-bottom border-secondary border-opacity-10">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="text-purple-400 font-semibold small text-uppercase tracking-wider">Best Sellers</span>
                <h2 class="fw-bold text-light mb-0">Featured Gift Wraps</h2>
            </div>
            <a href="{{ route('products.index') }}" class="btn btn-outline-custom btn-sm">Browse Catalog <i class="fa-solid fa-arrow-right ms-1"></i></a>
        </div>

        <div class="row g-4">
            @forelse($featuredProducts as $product)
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
                            <h5 class="text-light fw-bold mb-2">{{ $product->name }}</h5>
                            <p class="text-muted small mb-3 flex-grow-1">{{ Str::limit($product->description, 75) }}</p>

                            <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top border-secondary border-opacity-25">
                                <div>
                                    <span class="price-text">₹{{ number_format($product->effective_price, 2) }}</span>
                                    @if($product->sale_price)
                                        <span class="price-sale">₹{{ number_format($product->price, 2) }}</span>
                                    @endif
                                </div>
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
            @empty
                <div class="col-12">
                    <div class="glass-card text-center p-5">
                        <i class="fa-solid fa-box-open text-muted fs-1 mb-3"></i>
                        <h4 class="text-light">No featured products available</h4>
                        <p class="text-muted">Add new products in the database to see them displayed here.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Features / Value Proposition -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="glass-card p-4 text-center">
                    <div class="fs-1 text-pink-400 mb-3"><i class="fa-solid fa-wand-magic-sparkles"></i></div>
                    <h5 class="text-light fw-bold mb-2">Personalized Wrapping Notes</h5>
                    <p class="text-muted small mb-0">Add custom messages and notes for every gift wrap item directly during checkout.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-card p-4 text-center">
                    <div class="fs-1 text-purple-400 mb-3"><i class="fa-solid fa-leaf"></i></div>
                    <h5 class="text-light fw-bold mb-2">Eco-Friendly Materials</h5>
                    <p class="text-muted small mb-0">Premium quality recyclable papers and organic fabric ribbons made with care.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-card p-4 text-center">
                    <div class="fs-1 text-amber-400 mb-3"><i class="fa-solid fa-truck-fast"></i></div>
                    <h5 class="text-light fw-bold mb-2">Express Dispatch</h5>
                    <p class="text-muted small mb-0">Same-day dispatch for orders before 2 PM. Free shipping over ₹500.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
