@extends('layouts.store')

@section('title', 'My Orders - Gift Wraps')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold text-light mb-1">My Orders</h1>
            <p class="text-muted mb-0">Track and manage your gift wrap purchases</p>
        </div>
    </div>

    <div class="row g-4">
        @forelse($orders as $order)
            <div class="col-12">
                <div class="glass-card p-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 border-bottom border-secondary border-opacity-25 pb-3 mb-3">
                        <div>
                            <span class="text-pink-400 font-semibold fs-5">{{ $order->order_number }}</span>
                            <span class="text-muted small ms-2">Placed on {{ $order->created_at->format('d M, Y - h:i A') }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-{{ $order->order_status == 'delivered' ? 'success' : ($order->order_status == 'cancelled' ? 'danger' : 'warning') }} px-3 py-2 text-capitalize">
                                Status: {{ $order->order_status }}
                            </span>
                            <span class="badge bg-secondary px-3 py-2 text-uppercase">
                                Payment: {{ $order->payment_status }} ({{ $order->payment_method }})
                            </span>
                        </div>
                    </div>

                    <div class="row align-items-center g-3">
                        <div class="col-md-8">
                            <h6 class="text-light fw-bold mb-2">Order Items ({{ $order->items->count() }})</h6>
                            <ul class="list-unstyled mb-0 text-muted small">
                                @foreach($order->items as $item)
                                    <li class="mb-1">
                                        <i class="fa-solid fa-gift text-pink-500 me-2"></i>
                                        <strong class="text-light">{{ $item->product_name }}</strong> x {{ $item->quantity }} — ₹{{ number_format($item->subtotal, 2) }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="col-md-4 text-md-end">
                            <p class="text-muted small mb-1">Total Amount</p>
                            <h4 class="fw-bold text-pink-400 mb-3">₹{{ number_format($order->total_amount, 2) }}</h4>
                            <div class="d-flex gap-2 justify-content-md-end">
                                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-outline-custom btn-sm">
                                    <i class="fa-solid fa-eye me-1"></i> Order Details
                                </a>
                                @if($order->order_status == 'pending')
                                    <form action="{{ route('orders.destroy', $order->id) }}" method="POST" onsubmit="return confirm('Cancel this order?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Cancel</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="glass-card text-center p-5">
                    <i class="fa-solid fa-receipt text-muted fs-1 mb-3"></i>
                    <h4 class="text-light mb-2">No Orders Found</h4>
                    <p class="text-muted mb-4">You haven't placed any gift wrap orders yet.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-gradient btn-lg">Start Shopping</a>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $orders->links() }}
    </div>
</div>
@endsection
