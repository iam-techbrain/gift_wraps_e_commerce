@extends('layouts.store')

@section('title', '419 - Session Expired | Gifts and Wraps')

@section('content')
<section class="min-vh-100 d-flex align-items-center py-5">
    <div class="container-max">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="bg-white rounded-3xl p-5 border border-indigo-200 shadow-xl my-4">
                    <span class="display-1 font-black text-indigo-600 mb-2 d-block" style="font-size: 6rem; letter-spacing: -2px;">419</span>
                    <div class="d-inline-flex align-items-center gap-2 bg-indigo-50 text-indigo-900 font-bold px-4 py-1.5 rounded-full mb-4">
                        <i class="fa-solid fa-hourglass-end text-indigo-600"></i> Session Timed Out
                    </div>
                    <h1 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mb-3">Page Session Expired</h1>
                    <p class="text-slate-500 font-medium text-lg mb-5 max-w-xl mx-auto">
                        Your security session has expired due to inactivity. Please refresh the page or try submitting the form again.
                    </p>
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <button onclick="window.location.reload()" class="btn btn-gradient px-5 py-3 rounded-full font-bold shadow-md">
                            <i class="fa-solid fa-rotate-right me-2"></i> Refresh Page
                        </button>
                        <a href="{{ route('home') }}" class="btn btn-outline-custom px-5 py-3 rounded-full font-bold">
                            <i class="fa-solid fa-house me-2"></i> Go to Homepage
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
