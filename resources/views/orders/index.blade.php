@extends('layouts.store')

@section('title', 'My Orders | Gifts and Wraps')

@push('styles')
<style>
    /* Order Card Light Styling */
    .order-card-luxury {
        background: #ffffff !important;
        color: #0f172a !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 20px !important;
        padding: 24px !important;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05) !important;
        transition: all 0.3s ease;
        margin-bottom: 20px;
    }

    .order-card-luxury:hover {
        box-shadow: 0 14px 35px rgba(0, 0, 0, 0.09) !important;
        border-color: #cbd5e1 !important;
    }

    .hero-banner-orders {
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
        <!-- Hero Header Banner -->
        <div class="hero-banner-orders p-4 p-md-5 mb-5 text-center text-md-start">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="badge bg-white/20 text-white border border-white/30 px-3.5 py-2 rounded-pill mb-3 inline-block font-bold">
                        <i class="fa-solid fa-box-open me-1 text-amber-300"></i> Customer Dashboard
                    </span>
                    <h1 class="text-4xl lg:text-5xl font-extrabold text-white mb-2 leading-tight" style="font-family: 'Playfair Display', Georgia, serif;">
                        My Purchase History
                    </h1>
                    <p class="text-slate-100 text-lg mb-0 font-medium max-w-2xl">
                        Track active gift shipments, review past order invoices, and manage delivery status.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                    <div class="d-inline-flex flex-column align-items-lg-end">
                        <span class="text-3xl font-black text-amber-300 mb-1">{{ $orders->count() }}</span>
                        <span class="text-slate-200 text-sm font-semibold uppercase tracking-wider">Total Orders</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Orders List -->
        <div id="orders-container">
            @forelse($orders as $order)
                <div class="order-card-luxury">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3 pb-3 border-bottom border-slate-200">
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <b class="fs-5 text-slate-900 font-extrabold">Order #{{ $order->order_number }}</b>
                                <span class="badge bg-slate-100 text-slate-700 border border-slate-300 font-semibold px-2.5 py-1 rounded-pill small">
                                    {{ $order->payment_method ? strtoupper($order->payment_method) : 'ONLINE' }}
                                </span>
                            </div>
                            <p class="text-slate-500 small mb-0 mt-1">
                                <i class="fa-regular fa-calendar me-1"></i> Placed on {{ $order->created_at->format('M d, Y - h:i A') }}
                            </p>
                        </div>

                        <div>
                            @if($order->order_status == 'delivered')
                                <span class="badge bg-emerald-100 text-emerald-800 border border-emerald-300 px-3.5 py-2 rounded-pill font-bold fs-6">
                                    <i class="fa-solid fa-circle-check me-1"></i> Delivered
                                </span>
                            @elseif($order->order_status == 'cancelled')
                                <span class="badge bg-rose-100 text-rose-800 border border-rose-300 px-3.5 py-2 rounded-pill font-bold fs-6">
                                    <i class="fa-solid fa-circle-xmark me-1"></i> Cancelled
                                </span>
                            @else
                                <span class="badge bg-amber-100 text-amber-800 border border-amber-300 px-3.5 py-2 rounded-pill font-bold fs-6">
                                    <i class="fa-solid fa-truck-ramp-box me-1"></i> {{ ucfirst($order->order_status ?? 'Processing') }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div class="d-flex align-items-center gap-4">
                            <div>
                                <span class="text-slate-500 small d-block font-semibold">Total Amount</span>
                                <b class="fs-4 text-slate-900 font-black" style="color: #8e2a4e !important;">₹{{ number_format($order->total_amount, 2) }}</b>
                            </div>
                            <div class="border-start border-slate-200 ps-4">
                                <span class="text-slate-500 small d-block font-semibold">Purchased Items</span>
                                <span class="text-slate-800 font-bold fs-6">{{ $order->items->count() }} Gift Item(s)</span>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-2 mt-md-0">
                            <a class="btn btn-outline-custom rounded-pill px-4 py-2 text-sm font-bold" href="{{ route('orders.show', $order->id) }}">
                                View Details & Receipt <i class="fa-solid fa-arrow-right ms-1.5"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-5 text-center rounded-3xl shadow-sm" style="background: #ffffff; border: 1px dashed #cbd5e1;">
                    <i class="fa-solid fa-box-open text-slate-400 display-3 mb-3"></i>
                    <h4 class="text-slate-900 font-extrabold mb-1">No Orders Found</h4>
                    <p class="text-slate-500 mb-4 font-medium">You haven't placed any gift orders yet. Explore our luxury collection!</p>
                    <a class="btn btn-gradient px-5 py-3 rounded-full font-bold shadow-md" href="{{ route('products.index') }}">
                        <i class="fa-solid fa-gift me-2"></i> Shop Luxury Gifts Now
                    </a>
                </div>
            @endforelse

            @if($orders->hasPages())
                <div class="mt-4">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
