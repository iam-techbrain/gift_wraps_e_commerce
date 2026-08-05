@extends('layouts.store')

@section('title', $category->name . ' | Gifts and Wraps')

@push('styles')
<style>
    /* Ultra Premium Product Card Styling */
    .product-card-luxury {
        background: #ffffff !important;
        color: #0f172a !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 24px !important;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05) !important;
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .product-card-luxury:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(142, 42, 78, 0.15) !important;
        border-color: #cbd5e1 !important;
    }

    .product-card-luxury .img-wrap-box {
        position: relative;
        height: 230px;
        overflow: hidden;
        background: #f8fafc;
    }

    .product-card-luxury .img-wrap-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }

    .product-card-luxury:hover .img-wrap-box img {
        transform: scale(1.08);
    }

    .product-title-dark {
        color: #0f172a !important;
        font-weight: 800 !important;
        font-size: 1.25rem !important;
        line-height: 1.35 !important;
        letter-spacing: -0.2px;
    }

    .hero-banner-category-show {
        background: linear-gradient(135deg, rgba(92, 24, 48, 0.88) 0%, rgba(142, 42, 78, 0.88) 100%), url('https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=1600&q=80');
        background-size: cover;
        background-position: center;
        border-radius: 28px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 15px 35px rgba(142, 42, 78, 0.25);
    }
</style>
@endpush

@section('content')
<section class="page-wrap py-5">
    <div class="container-max">
        <!-- Back Link -->
        <div class="mb-4">
            <a href="{{ route('categories.index') }}" class="btn btn-sm btn-outline-custom rounded-pill px-4 py-2">
                <i class="fa-solid fa-arrow-left me-1.5"></i> Back to Categories
            </a>
        </div>

        <!-- Hero Banner Category Show -->
        <div class="hero-banner-category-show p-4 p-md-5 mb-5 text-white">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="badge bg-white/20 text-white border border-white/30 px-3.5 py-2 rounded-pill mb-3 inline-block font-bold">
                        <i class="fa-solid fa-folder-open text-amber-300 me-1"></i> Category Collection
                    </span>
                    <h1 class="text-4xl lg:text-5xl font-extrabold text-white mb-2 leading-tight">
                        {{ $category->name }}
                    </h1>
                    <p class="text-slate-100 text-lg mb-0 font-medium max-w-2xl">
                        {{ $category->description ?? 'Discover our curated selection of luxury gift hampers and personalized items in this collection.' }}
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                    <div class="d-inline-flex flex-column align-items-lg-end">
                        <span class="text-3xl font-black text-amber-300 mb-1">{{ $products->total() }}</span>
                        <span class="text-slate-200 text-sm font-semibold uppercase tracking-wider">Gift Items Available</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Grid -->
        <div class="row g-4 lg:g-5">
            @forelse($products as $product)
                @php
                    $isWishlisted = false;
                    if (auth()->check()) {
                        $isWishlisted = \App\Models\Wishlist::where('user_id', auth()->id())->where('product_id', $product->id)->exists();
                    } else {
                        $isWishlisted = \App\Models\Wishlist::where('session_id', session()->getId())->where('product_id', $product->id)->exists();
                    }
                @endphp
                <div class="col-md-6 col-lg-4">
                    <div class="product-card-luxury">
                        <div class="img-wrap-box">
                            <a href="{{ route('products.show', $product->id) }}">
                                @if ($product->image)
                                    @php
                                        $prodImgUrl = Str::startsWith($product->image, ['http://', 'https://'])
                                            ? $product->image
                                            : (Str::startsWith($product->image, ['uploads/', 'storage/'])
                                                ? asset($product->image)
                                                : asset('storage/' . $product->image));
                                    @endphp
                                    <img loading="lazy" src="{{ $prodImgUrl }}" alt="{{ $product->name }}">
                                @else
                                    <img loading="lazy" src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=600&q=80" alt="{{ $product->name }}">
                                @endif
                            </a>
                            @if ($product->sale_price)
                                <span class="position-absolute top-3 start-3 badge bg-rose-600 text-white px-3 py-1.5 rounded-full font-bold shadow">
                                    SALE
                                </span>
                            @endif
                            <button class="btn btn-sm {{ $isWishlisted ? 'btn-danger' : 'btn-light' }} position-absolute top-3 end-3 rounded-full p-2 px-2.5 shadow-md" type="button" data-action="wishlist" data-product-id="{{ $product->id }}" title="Wishlist">
                                <i class="fa-{{ $isWishlisted ? 'solid' : 'regular' }} fa-heart text-{{ $isWishlisted ? 'white' : 'danger' }}"></i>
                            </button>
                        </div>

                        <div class="p-4 p-lg-4.5 d-flex flex-column flex-grow-1">
                            <span class="text-xs font-extrabold uppercase mb-1.5" style="color: #8e2a4e; letter-spacing: 0.5px;">
                                {{ $category->name }}
                            </span>
                            <a href="{{ route('products.show', $product->id) }}" class="text-decoration-none">
                                <h3 class="product-title-dark mb-2 hover:text-pink-600 transition-colors">{{ $product->name }}</h3>
                            </a>
                            
                            <div class="d-flex align-items-center gap-1 text-amber-500 small font-bold mb-3">
                                ★ {{ $product->rating ?? '4.8' }} 
                                <span class="text-slate-400 font-normal">({{ $product->reviews_count ?? 12 }} reviews)</span>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top border-slate-200">
                                <div>
                                    <span class="fw-black fs-4" style="color: #8e2a4e;">₹{{ number_format($product->effective_price) }}</span>
                                    @if ($product->sale_price)
                                        <del class="small text-slate-400 ms-1 font-semibold">₹{{ number_format($product->price) }}</del>
                                    @endif
                                </div>
                                <div class="d-flex gap-2">
                                    <form action="{{ route('cart.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button class="btn btn-outline-custom btn-sm px-3 rounded-full font-bold" type="submit">
                                            <i class="fa-solid fa-cart-plus me-1"></i> Add
                                        </button>
                                    </form>
                                    <a href="{{ route('products.show', $product->id) }}" class="btn btn-gradient btn-sm px-3 rounded-full font-bold shadow">
                                        Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="p-5 text-center rounded-3xl shadow-sm" style="background: #ffffff; border: 1px dashed #cbd5e1;">
                        <i class="fa-solid fa-box-open text-slate-400 display-3 mb-3"></i>
                        <h4 class="text-slate-900 font-extrabold mb-1">No Gifts In This Category</h4>
                        <p class="text-slate-500 mb-4 font-medium">We are currently curating new products for {{ $category->name }}.</p>
                        <a href="{{ route('products.index') }}" class="btn btn-gradient px-5 py-3 rounded-full font-bold shadow-md">
                            Show All Gifts
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($products->hasPages())
            <div class="mt-5 d-flex justify-content-center">
                {{ $products->withQueryString()->links() }}
            </div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.addEventListener('click', function(e) {
            const wishBtn = e.target.closest('[data-action="wishlist"]');
            if (wishBtn) {
                e.preventDefault();
                const productId = wishBtn.dataset.productId;
                if (!productId) return;

                fetch("{{ route('wishlist.toggle') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ product_id: productId })
                })
                .then(res => res.json())
                .then(data => {
                    const icon = wishBtn.querySelector('i');
                    if (data.status === 'added') {
                        wishBtn.classList.remove('btn-light');
                        wishBtn.classList.add('btn-danger');
                        if (icon) {
                            icon.classList.remove('fa-regular', 'text-danger');
                            icon.classList.add('fa-solid', 'text-white');
                        }
                    } else {
                        wishBtn.classList.remove('btn-danger');
                        wishBtn.classList.add('btn-light');
                        if (icon) {
                            icon.classList.remove('fa-solid', 'text-white');
                            icon.classList.add('fa-regular', 'text-danger');
                        }
                    }
                    const countEl = document.querySelector('[data-wish-count]');
                    if (countEl) {
                        countEl.textContent = data.count;
                    }
                })
                .catch(err => console.error(err));
            }
        });
    });
</script>
@endpush
