@extends('layouts.store')

@section('title', '500 - Server Exception | Gifts and Wraps')

@section('content')
<section class="min-vh-100 d-flex align-items-center py-5">
    <div class="container-max">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="bg-white rounded-3xl p-5 border border-rose-200 shadow-xl my-4">
                    <span class="display-1 font-black text-rose-700 mb-2 d-block" style="font-size: 6rem; letter-spacing: -2px;">500</span>
                    <div class="d-inline-flex align-items-center gap-2 bg-rose-50 text-rose-900 font-bold px-4 py-1.5 rounded-full mb-4">
                        <i class="fa-solid fa-gears text-rose-600"></i> Temporary System Hiccup
                    </div>
                    <h1 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mb-3">Internal Server Error</h1>
                    <p class="text-slate-500 font-medium text-lg mb-5 max-w-xl mx-auto">
                        Something unexpected happened on our end while processing your request. Our technical team has been notified.
                    </p>
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <a href="{{ route('home') }}" class="btn btn-gradient px-5 py-3 rounded-full font-bold shadow-md">
                            <i class="fa-solid fa-house me-2"></i> Return Home
                        </a>
                        <button onclick="window.location.reload()" class="btn btn-outline-custom px-5 py-3 rounded-full font-bold">
                            <i class="fa-solid fa-rotate-right me-2"></i> Reload Page
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
