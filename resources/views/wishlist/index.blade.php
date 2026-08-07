@extends('layouts.store')

@section('title', 'My Wishlist | Gifts and Wraps')

@push('styles')
<style>
    .wishlist-card-luxury {
        background: #ffffff !important;
        color: #0f172a !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 24px !important;
        padding: 20px !important;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05) !important;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .wishlist-card-luxury:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1) !important;
    }

    .wishlist-img-box {
        height: 230px;
        border-radius: 18px;
        overflow: hidden;
        position: relative;
    }

    .wishlist-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .hero-banner-wishlist {
        background: linear-gradient(135deg, rgba(92, 24, 48, 0.88) 0%, rgba(142, 42, 78, 0.88) 100%), url('https://images.unsplash.com/photo-1513201099705-a9746e1e201f?auto=format&fit=crop&w=1600&q=80');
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
        <!-- Hero Header Banner -->
        <div class="hero-banner-wishlist p-4 p-md-5 mb-5 text-white">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="badge bg-white/20 text-white border border-white/30 px-3.5 py-2 rounded-pill mb-3 inline-block font-bold">
                        <i class="fa-solid fa-heart text-amber-300 me-1"></i> Your Saved Favourites
                    </span>
                    <h1 class="text-4xl lg:text-5xl font-extrabold text-white mb-2 leading-tight" style="font-family: 'Playfair Display', Georgia, serif;">
                        Your Curated Gift Wishlist
                    </h1>
                    <p class="text-slate-200 text-lg mb-0 font-medium max-w-2xl">
                        Return to the handcrafted hampers, artisan wraps, and luxury keepsakes you saved for later.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                    <a href="{{ route('products.index') }}" class="btn btn-light rounded-pill px-4 py-2.5 font-bold shadow-md">
                        <i class="fa-solid fa-plus me-1 text-pink-700"></i> Explore More Gifts
                    </a>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-2xl p-4 mb-4 d-flex align-items-center gap-3" style="background: #ecfdf5; border-left: 5px solid #10b981 !important;">
                <i class="fa-solid fa-circle-check text-emerald-600 fs-4"></i>
                <span class="text-emerald-900 font-bold mb-0">{{ session('success') }}</span>
            </div>
        @endif

        @if($wishlists->count() > 0)
            <div class="row g-4" id="wishlist-items-grid">
                @foreach($wishlists as $item)
                    @if($item->product)
                        <div class="col-md-6 col-lg-4" data-wishlist-card-id="{{ $item->id }}">
                            <div class="wishlist-card-luxury h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="wishlist-img-box mb-3">
                                        <a href="{{ route('products.show', $item->product->id) }}">
                                            @if($item->product->image)
                                                <img src="{{ Str::startsWith($item->product->image, ['http://', 'https://']) ? $item->product->image : (Str::startsWith($item->product->image, 'uploads/') ? asset($item->product->image) : asset('storage/' . $item->product->image)) }}" alt="{{ $item->product->name }}" class="wishlist-img">
                                            @else
                                                <img src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=600&q=80" alt="{{ $item->product->name }}" class="wishlist-img">
                                            @endif
                                        </a>
                                        <button type="button" class="btn btn-light rounded-circle shadow p-2 text-rose-600 border-0 position-absolute top-3 end-3 remove-wishlist-btn" data-id="{{ $item->id }}" data-url="{{ route('wishlist.destroy', $item->id) }}" style="width: 38px; height: 38px;" title="Remove from Wishlist">
                                            <i class="fa-solid fa-xmark fs-5"></i>
                                        </button>
                                    </div>

                                    <span class="badge bg-slate-100 text-slate-700 font-bold px-2.5 py-1 rounded-full text-xs uppercase mb-2 inline-block">
                                        {{ $item->product->category->name ?? 'Gift' }}
                                    </span>
                                    
                                    <h5 class="font-extrabold text-slate-900 mb-2">
                                        <a href="{{ route('products.show', $item->product->id) }}" class="text-decoration-none text-slate-900 hover:text-pink-700">
                                            {{ $item->product->name }}
                                        </a>
                                    </h5>

                                    <div class="d-flex align-items-center gap-2 mb-3">
                                        <span class="fs-4 font-black" style="color: #8e2a4e;">₹{{ number_format($item->product->effective_price, 2) }}</span>
                                        @if($item->product->sale_price)
                                            <del class="text-slate-400 font-medium small">₹{{ number_format($item->product->price, 2) }}</del>
                                        @endif
                                    </div>
                                </div>

                                <div class="d-flex gap-2 pt-2 border-top border-slate-100">
                                    <form action="{{ route('cart.store') }}" method="POST" class="flex-grow-1">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $item->product->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn btn-gradient w-100 rounded-full py-2.5 font-bold shadow-sm">
                                            <i class="fa-solid fa-bag-shopping me-1.5"></i> Add to Cart
                                        </button>
                                    </form>
                                    <a href="{{ route('products.show', $item->product->id) }}" class="btn btn-outline-custom rounded-full px-3 py-2.5 font-bold d-flex align-items-center justify-content-center">
                                        View
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-3xl p-5 border border-slate-200 shadow-xl text-center py-5">
                <div class="mb-3 text-rose-400 fs-1">
                    <i class="fa-regular fa-heart display-3"></i>
                </div>
                <h3 class="text-slate-900 font-extrabold mb-2">Your Wishlist is Empty</h3>
                <p class="text-slate-500 font-medium mb-4">Save your favorite gifts and luxury hampers here to purchase anytime.</p>
                <a href="{{ route('products.index') }}" class="btn btn-gradient px-5 py-3 rounded-full font-bold shadow-md">
                    <i class="fa-solid fa-gift me-2"></i> Explore Products
                </a>
            </div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        document.querySelectorAll('.remove-wishlist-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const id = this.dataset.id;
                const url = this.dataset.url;
                const card = document.querySelector(`[data-wishlist-card-id="${id}"]`);

                fetch(url, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        if (card) {
                            card.style.transition = 'all 0.4s ease';
                            card.style.opacity = '0';
                            card.style.transform = 'translateY(-10px)';
                            setTimeout(() => {
                                card.remove();
                                if (document.querySelectorAll('[data-wishlist-card-id]').length === 0) {
                                    location.reload();
                                }
                            }, 400);
                        }

                        // Update header wishlist badge
                        const wishBadges = document.querySelectorAll('[data-wish-count]');
                        wishBadges.forEach(badge => {
                            badge.textContent = data.count;
                            if (data.count === 0) badge.classList.add('d-none');
                        });

                        if (window.showLuxuryToast) {
                            window.showLuxuryToast("Removed from Wishlist", data.message, "info", "{{ route('wishlist.index') }}");
                        }
                    }
                })
                .catch(err => console.error('Wishlist removal error:', err));
            });
        });
    });
</script>
@endpush
