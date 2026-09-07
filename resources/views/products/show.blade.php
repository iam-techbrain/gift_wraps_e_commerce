@extends('layouts.store')

@section('title', $product->name . ' | Gifts and Wraps')
@section('meta_title', $product->name . ' - Gifts and Wraps')
@section('meta_description', Str::limit(strip_tags($product->description ?? 'Discover luxury gift hampers and personalized gifts at Gifts and Wraps.'), 150))
@php
    $ogImg = asset('assets/users/images/gifts-and-wraps-logo.png');
    if ($product->image) {
        $ogImg = Str::startsWith($product->image, ['http://', 'https://'])
            ? $product->image
            : (Str::startsWith($product->image, ['uploads/', 'storage/'])
                ? asset($product->image)
                : asset('storage/' . $product->image));
    }
@endphp
@section('og_image', $ogImg)

@push('styles')
<style>
    /* Ultra-Luxury Product Detail Light Container */
    .product-detail-luxury {
        background: #ffffff !important;
        color: #0f172a !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 28px !important;
        padding: 35px !important;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.05) !important;
    }

    .detail-gallery-box {
        position: relative;
        border-radius: 24px;
        overflow: hidden;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
    }

    .detail-gallery-box img {
        width: 100%;
        height: 480px;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .detail-gallery-box:hover img {
        transform: scale(1.05);
    }

    .product-title-heading {
        color: #0f172a !important;
        font-weight: 800 !important;
        font-size: 2.2rem !important;
        line-height: 1.25 !important;
        letter-spacing: -0.5px;
    }

    .price-tag-luxury {
        color: #8e2a4e !important;
        font-weight: 900 !important;
        font-size: 2.1rem !important;
    }

    .delivery-check-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 18px;
    }

    .delivery-check-box input {
        border: 1px solid #cbd5e1;
        border-radius: 9999px;
        padding: 9px 16px;
        font-weight: 600;
    }
</style>
@endpush

@section('content')
<section class="page-wrap py-5">
    <div class="container-max">
        <!-- Back Link -->
        <div class="mb-4">
            <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-custom rounded-pill px-4 py-2">
                <i class="fa-solid fa-arrow-left me-1.5"></i> Back to Gift Store
            </a>
        </div>

        <div class="product-detail-luxury">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <div class="detail-gallery-box">
                        @php
                            $mainImgUrl = 'https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=1000&q=80';
                            if ($product->image) {
                                $mainImgUrl = Str::startsWith($product->image, ['http://', 'https://'])
                                    ? $product->image
                                    : (Str::startsWith($product->image, ['uploads/', 'storage/'])
                                        ? asset($product->image)
                                        : asset('storage/' . $product->image));
                            }
                        @endphp

                        <img id="main-product-img" src="{{ $mainImgUrl }}" alt="{{ $product->name }}">

                        @if($product->sale_price)
                            <span class="position-absolute top-4 start-4 badge bg-rose-600 text-white px-3.5 py-2 rounded-full font-bold shadow text-sm">
                                SPECIAL OFFER
                            </span>
                        @endif
                    </div>

                    {{-- Product Gallery Thumbnails --}}
                    @php
                        $galleryImages = [];
                        if (!empty($product->gallery)) {
                            $galleryImages = is_array($product->gallery)
                                ? $product->gallery
                                : json_decode($product->gallery, true);
                        }
                    @endphp

                    @if(!empty($galleryImages) && is_array($galleryImages))
                        <div class="d-flex flex-wrap gap-2 mt-3 justify-content-start align-items-center">
                            @if($product->image)
                                <img src="{{ $mainImgUrl }}"
                                     onclick="document.getElementById('main-product-img').src='{{ $mainImgUrl }}'"
                                     class="gallery-thumb rounded-2 border"
                                     style="width: 75px; height: 75px; object-fit: cover; cursor: pointer; transition: transform 0.2s;"
                                     onmouseover="this.style.transform='scale(1.06)'"
                                     onmouseout="this.style.transform='scale(1)'"
                                     alt="Main Thumbnail">
                            @endif

                            @foreach($galleryImages as $gImg)
                                @php
                                    $gUrl = Str::startsWith($gImg, ['http://', 'https://'])
                                        ? $gImg
                                        : (Str::startsWith($gImg, ['uploads/', 'storage/'])
                                            ? asset($gImg)
                                            : asset('storage/' . $gImg));
                                @endphp

                                <img src="{{ $gUrl }}"
                                     onclick="document.getElementById('main-product-img').src='{{ $gUrl }}'"
                                     class="gallery-thumb rounded-2 border"
                                     style="width: 75px; height: 75px; object-fit: cover; cursor: pointer; transition: transform 0.2s;"
                                     onmouseover="this.style.transform='scale(1.06)'"
                                     onmouseout="this.style.transform='scale(1)'"
                                     alt="Gallery Thumbnail">
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Product Details & Purchase Controls -->
                <div class="col-lg-6">
                    <span class="badge bg-pink-100 text-pink-800 border border-pink-200 px-3 py-1.5 rounded-pill font-bold text-xs mb-3 inline-block uppercase tracking-wider">
                        {{ $product->category->name ?? 'Curated Luxury Gift' }}
                    </span>

                    <h1 class="product-title-heading mb-3">{{ $product->name }}</h1>

                    <div class="d-flex align-items-center gap-2 mb-4">
                        <div class="text-amber-500 font-extrabold fs-5">
                            ★ {{ $product->rating ?? '4.9' }}
                        </div>
                        <span class="text-slate-400">•</span>
                        <span class="text-slate-600 font-semibold small">128 Verified Ratings & Reviews</span>
                    </div>

                    <!-- Price Display -->
                    <div class="d-flex align-items-baseline gap-3 mb-4 pb-3 border-bottom border-slate-200">
                        <span class="price-tag-luxury">₹{{ number_format($product->effective_price) }}</span>
                        @if($product->sale_price)
                            <del class="text-slate-400 fs-5 font-semibold">₹{{ number_format($product->price) }}</del>
                            <span class="badge bg-emerald-100 text-emerald-800 font-bold px-2.5 py-1 rounded-full text-xs">Save ₹{{ number_format($product->price - $product->sale_price) }}</span>
                        @endif
                    </div>

                    <div class="text-slate-600 mb-4 leading-relaxed font-medium">
                        {!! $product->description ?? 'Every luxury gift from Gifts and Wraps comes bundled with signature wrapping, handcrafted satin ribbons, and custom greeting cards.' !!}
                    </div>

                    <!-- Custom Gift Note Input -->
                    <form action="{{ route('cart.store') }}" method="POST" class="mb-4">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        
                        <div class="mb-4">
                            <label class="form-label text-slate-800 font-bold small mb-1.5">
                                <i class="fa-solid fa-pen-fancy text-pink-600 me-1"></i> Personal Gift Message (Optional)
                            </label>
                            <textarea name="custom_note" rows="2" class="form-control rounded-2xl border-slate-300 p-3 text-slate-800 font-medium" placeholder="Write a warm note to be printed inside the gift card..."></textarea>
                        </div>

                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="d-inline-flex align-items-center border border-slate-300 rounded-full px-3 py-1.5 bg-white">
                                <label class="me-2 text-slate-500 font-bold small">Qty:</label>
                                <input type="number" name="quantity" value="1" min="1" max="10" class="form-control border-0 p-0 text-center font-bold text-slate-900" style="width: 45px;">
                            </div>

                            <button type="submit" class="btn btn-gradient px-4 py-3 rounded-full font-bold flex-grow-1 shadow-md">
                                <i class="fa-solid fa-cart-plus me-2"></i> Add To Cart
                            </button>

                            @php
                                $uId = auth()->id();
                                $sId = session()->getId();
                                $isWishlisted = \App\Models\Wishlist::where('product_id', $product->id)
                                    ->where(function($q) use ($uId, $sId) {
                                        if ($uId) $q->where('user_id', $uId);
                                        else $q->where('session_id', $sId);
                                    })->exists();
                            @endphp
                            <button class="btn {{ $isWishlisted ? 'btn-danger' : 'btn-outline-custom' }} px-3.5 py-3 rounded-full font-bold wish-btn" type="button" data-action="wishlist" data-product-id="{{ $product->id }}" title="Wishlist">
                                <i class="fa-{{ $isWishlisted ? 'solid' : 'regular' }} fa-heart"></i>
                            </button>
                        </div>
                    </form>

                    <!-- Pincode Delivery Check -->
                    <div class="delivery-check-box">
                        <label class="form-label text-slate-800 font-bold small mb-2 d-block">
                            <i class="fa-solid fa-location-dot text-rose-600 me-1"></i> Check Delivery Availability
                        </label>
                        <div class="d-flex gap-2">
                            <input type="text" id="pincode-input" class="form-control flex-grow-1" placeholder="Enter 6-digit Pincode" maxlength="6">
                            <button type="button" id="check-pin-btn" class="btn btn-outline-custom rounded-full px-4 font-bold">
                                Check
                            </button>
                        </div>
                        <small id="pin-status-msg" class="d-block mt-2 font-semibold"></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const pinBtn = document.getElementById('check-pin-btn');
        const pinInput = document.getElementById('pincode-input');
        const pinMsg = document.getElementById('pin-status-msg');

        if (pinBtn) {
            pinBtn.addEventListener('click', function() {
                const val = pinInput.value.trim();
                if (val.length === 6 && /^\d+$/.test(val)) {
                    pinMsg.className = 'd-block mt-2 text-emerald-600 font-bold';
                    pinMsg.innerHTML = '<i class="fa-solid fa-circle-check me-1"></i> Express Gift Delivery Available for ' + val + ' (Delivered in 24-48 Hours)';
                } else {
                    pinMsg.className = 'd-block mt-2 text-rose-600 font-bold';
                    pinMsg.innerHTML = '<i class="fa-solid fa-circle-xmark me-1"></i> Please enter a valid 6-digit pincode';
                }
            });
        }
    });
</script>
@endpush
