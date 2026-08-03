@extends('layouts.store')

@section('title', '404 - Page Not Found | Gifts and Wraps')

@section('content')
<section class="min-vh-100 d-flex align-items-center py-5">
    <div class="container-max">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="bg-white rounded-3xl p-5 border border-slate-200 shadow-xl my-4">
                    <span class="display-1 font-black text-rose-600 mb-2 d-block" style="font-size: 6rem; letter-spacing: -2px;">404</span>
                    <div class="d-inline-flex align-items-center gap-2 bg-rose-50 text-rose-800 font-bold px-4 py-1.5 rounded-full mb-4">
                        <i class="fa-solid fa-gift"></i> Gift Package Lost in Transit!
                    </div>
                    <h1 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mb-3">Oops! Page Not Found</h1>
                    <p class="text-slate-500 font-medium text-lg mb-5 max-w-xl mx-auto">
                        The page you are looking for might have been moved, renamed, or is temporarily unavailable. Let's get you back to curated gifts.
                    </p>
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <a href="{{ route('home') }}" class="btn btn-gradient px-5 py-3 rounded-full font-bold shadow-md">
                            <i class="fa-solid fa-house me-2"></i> Back to Homepage
                        </a>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-custom px-5 py-3 rounded-full font-bold">
                            <i class="fa-solid fa-boxes-stacked me-2"></i> Explore All Gifts
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
