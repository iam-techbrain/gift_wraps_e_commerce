@extends('layouts.store')

@section('title', 'Curated Gift Categories | Gifts and Wraps')

@push('styles')
<style>
    /* Ultra Premium Category Card Design */
    .category-card-premium {
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 24px !important;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05) !important;
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        position: relative;
    }

    .category-card-premium:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(142, 42, 78, 0.15) !important;
        border-color: #cbd5e1 !important;
    }

    .category-card-premium .img-wrapper {
        position: relative;
        height: 230px;
        overflow: hidden;
        background: #f8fafc;
    }

    .category-card-premium .img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }

    .category-card-premium:hover .img-wrapper img {
        transform: scale(1.08);
    }

    .category-card-premium .item-badge {
        position: absolute;
        top: 14px;
        right: 14px;
        background: rgba(15, 23, 42, 0.85);
        backdrop-filter: blur(8px);
        color: #ffffff;
        font-size: 0.78rem;
        font-weight: 700;
        padding: 6px 14px;
        border-radius: 9999px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    }

    .category-card-premium .crown-pill {
        position: absolute;
        top: 14px;
        left: 14px;
        background: rgba(142, 42, 78, 0.9);
        backdrop-filter: blur(8px);
        color: #ffffff;
        font-size: 0.72rem;
        font-weight: 800;
        padding: 4px 12px;
        border-radius: 9999px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .category-title-dark {
        color: #0f172a !important;
        font-weight: 800 !important;
        font-size: 1.45rem !important;
        letter-spacing: -0.3px;
    }

    .category-desc-dark {
        color: #475569 !important;
        font-size: 0.95rem !important;
        line-height: 1.6 !important;
    }

    .hero-banner-category {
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
        <!-- Luxury Hero Banner -->
        <div class="hero-banner-category p-4 p-md-5 mb-5 text-white">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="badge bg-white/20 text-white border border-white/30 px-3.5 py-2 rounded-pill mb-3 inline-block font-bold">
                        <i class="fa-solid fa-crown text-amber-300 me-1"></i> Luxury Gift Collections
                    </span>
                    <h1 class="text-4xl lg:text-5xl font-extrabold text-white mb-2 leading-tight">
                        Curated Gift Categories
                    </h1>
                    <p class="text-slate-100 text-lg mb-0 font-medium max-w-2xl">
                        Explore specialized gift collections curated for every celebration, anniversary, and cherished occasion.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                    <div class="d-inline-flex flex-column align-items-lg-end">
                        <span class="text-3xl font-black text-amber-300 mb-1">{{ $categories->count() }}</span>
                        <span class="text-slate-200 text-sm font-semibold uppercase tracking-wider">Active Collections</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Feature Pills Bar -->
        <div class="d-flex flex-wrap align-items-center justify-content-center gap-3 mb-5 p-3 rounded-2xl" style="background: #ffffff; border: 1px solid #e2e8f0; box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
            <div class="d-flex align-items-center gap-2 px-3 py-1.5 text-slate-800 font-bold">
                <i class="fa-solid fa-ribbon text-pink-600"></i>
                <span>Signature Ribbons</span>
            </div>
            <span class="text-slate-300">•</span>
            <div class="d-flex align-items-center gap-2 px-3 py-1.5 text-slate-800 font-bold">
                <i class="fa-solid fa-box-open text-purple-600"></i>
                <span>Handcrafted Boxes</span>
            </div>
            <span class="text-slate-300">•</span>
            <div class="d-flex align-items-center gap-2 px-3 py-1.5 text-slate-800 font-bold">
                <i class="fa-solid fa-envelope-open-text text-amber-600"></i>
                <span>Personalized Notes</span>
            </div>
        </div>

        <!-- Category Cards Grid -->
        <div class="row g-4 lg:g-5">
            @forelse($categories as $cat)
                <div class="col-md-6 col-lg-4">
                    <div class="category-card-premium">
                        <div class="img-wrapper">
                            <a href="{{ route('categories.show', $cat->id) }}">
                                @if($cat->image)
                                    @php
                                        $catImgUrl = Str::startsWith($cat->image, ['http://', 'https://'])
                                            ? $cat->image
                                            : (Str::startsWith($cat->image, ['uploads/', 'storage/'])
                                                ? asset($cat->image)
                                                : asset('storage/' . $cat->image));
                                    @endphp
                                    <img src="{{ $catImgUrl }}" alt="{{ $cat->name }}">
                                @else
                                    <img src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=800&q=80" alt="{{ $cat->name }}">
                                @endif
                            </a>
                            <span class="crown-pill">Collection</span>
                            <span class="item-badge">{{ $cat->products_count ?? $cat->products()->count() }} Gift Items</span>
                        </div>
                        <div class="p-4 p-lg-4.5">
                            <h3 class="category-title-dark mb-2.5">{{ $cat->name }}</h3>
                            <p class="category-desc-dark mb-4">
                                {{ Str::limit($cat->description ?? 'Discover elegant gifts and customized wrapping themes curated for this special occasion.', 95) }}
                            </p>
                            <a href="{{ route('categories.show', $cat->id) }}" class="btn btn-gradient w-100 py-2.5 rounded-full font-bold shadow">
                                Explore Collection <i class="fa-solid fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="p-5 text-center rounded-3xl shadow-sm" style="background: #ffffff; border: 1px dashed #cbd5e1;">
                        <i class="fa-solid fa-folder-open text-slate-400 display-3 mb-3"></i>
                        <h4 class="text-slate-900 font-extrabold mb-1">No Categories Found</h4>
                        <p class="text-slate-500 mb-4 font-medium">No active gift collections found at the moment.</p>
                        <a href="{{ route('products.index') }}" class="btn btn-gradient px-5 py-3 rounded-full font-bold shadow-md">
                            Browse All Products
                        </a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
