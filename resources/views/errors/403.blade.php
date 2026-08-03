@extends('layouts.store')

@section('title', '403 - Access Restricted | Gifts and Wraps')

@section('content')
<section class="min-vh-100 d-flex align-items-center py-5">
    <div class="container-max">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="bg-white rounded-3xl p-5 border border-amber-200 shadow-xl my-4">
                    <span class="display-1 font-black text-amber-600 mb-2 d-block" style="font-size: 6rem; letter-spacing: -2px;">403</span>
                    <div class="d-inline-flex align-items-center gap-2 bg-amber-50 text-amber-900 font-bold px-4 py-1.5 rounded-full mb-4">
                        <i class="fa-solid fa-user-shield text-amber-600"></i> Admin Privilege Required
                    </div>
                    <h1 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mb-3">Access Denied / Restricted Area</h1>
                    <p class="text-slate-500 font-medium text-lg mb-5 max-w-xl mx-auto">
                        Sorry! You do not have permission or administrative privileges to view this section. If you are an administrator, please log in with your Admin credentials.
                    </p>
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <a href="{{ route('home') }}" class="btn btn-gradient px-5 py-3 rounded-full font-bold shadow-md">
                            <i class="fa-solid fa-house me-2"></i> Go to Homepage
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-outline-custom px-5 py-3 rounded-full font-bold">
                            <i class="fa-solid fa-right-to-bracket me-2"></i> Login as Admin
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
