@extends('layouts.store')

@section('title', 'Order Details ' . $order->order_number . ' - Gift Wraps')

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <a href="{{ route('orders.index') }}" class="text-muted text-decoration-none small">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Orders
        </a>
    </div>

    <div class="glass-card p-4 p-md-5">
        <!-- Order Header -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 border-bottom border-secondary border-opacity-25 pb-4 mb-4">
            <div>
                <span class="badge-custom mb-2 d-inline-block">Order Receipt</span>
                <h2 class="fw-bold text-light mb-1">{{ $order->order_number }}</h2>
                <p class="text-muted mb-0">Date: {{ $order->created_at->format('F d, Y - h:i A') }}</p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="badge bg-{{ $order->order_status == 'delivered' ? 'success' : ($order->order_status == 'cancelled' ? 'danger' : 'warning') }} px-3 py-2 fs-6">
                    {{ ucfirst($order->order_status) }}
                </span>
                <span class="badge bg-secondary px-3 py-2 fs-6">
                    Payment: {{ strtoupper($order->payment_status) }} ({{ strtoupper($order->payment_method) }})
                </span>

                <!-- Admin Actions -->
                <div class="ms-md-3 d-flex gap-2">
                    @if($order->order_status !== 'delivered')
                        <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="order_status" value="delivered">
                            <input type="hidden" name="payment_status" value="paid">
                            <button type="submit" class="btn btn-sm btn-success px-3 py-2 fw-semibold">
                                <i class="fa-solid fa-circle-check me-1"></i> Mark Successful
                            </button>
                        </form>
                    @endif

                    @if($order->order_status !== 'cancelled')
                        <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this order? Product stock will be restored.')">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="order_status" value="cancelled">
                            <button type="submit" class="btn btn-sm btn-danger px-3 py-2 fw-semibold">
                                <i class="fa-solid fa-ban me-1"></i> Cancel Order
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <!-- Customer Info -->
            <div class="col-md-6">
                <div class="p-4 rounded-3 bg-dark border border-secondary border-opacity-25 h-100">
                    <h5 class="text-light fw-bold mb-3"><i class="fa-solid fa-user me-2 text-pink-400"></i> Customer & Delivery Information</h5>
                    <p class="text-muted small mb-2"><strong class="text-light">Name:</strong> {{ $order->customer_name }}</p>
                    <p class="text-muted small mb-2"><strong class="text-light">Email:</strong> {{ $order->customer_email }}</p>
                    <p class="text-muted small mb-2"><strong class="text-light">Phone:</strong> {{ $order->customer_phone }}</p>
                    <p class="text-muted small mb-0"><strong class="text-light">Shipping Address:</strong><br>{{ $order->shipping_address }}</p>
                    @if($order->notes)
                        <p class="text-amber-400 small mt-2 mb-0"><i class="fa-solid fa-circle-info me-1"></i> Notes: {{ $order->notes }}</p>
                    @endif
                </div>
            </div>

            <!-- Price Breakdown -->
            <div class="col-md-6">
                <div class="p-4 rounded-3 bg-dark border border-secondary border-opacity-25 h-100">
                    <h5 class="text-light fw-bold mb-3"><i class="fa-solid fa-calculator me-2 text-purple-400"></i> Payment Breakdown</h5>
                    <div class="d-flex justify-content-between text-muted mb-2">
                        <span>Items Subtotal</span>
                        <span class="text-light">₹{{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between text-muted mb-2">
                        <span>Tax</span>
                        <span class="text-light">₹{{ number_format($order->tax, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between text-muted mb-3">
                        <span>Shipping Cost</span>
                        <span class="text-light">₹{{ number_format($order->shipping_cost, 2) }}</span>
                    </div>
                    <hr class="border-secondary opacity-25">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-light fs-5">Total Paid</span>
                        <span class="fw-bold text-pink-400 fs-4">₹{{ number_format($order->total_amount, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ordered Items Table -->
        <h5 class="fw-bold text-light mb-3">Ordered Wrap Items</h5>
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle">
                <thead class="table-secondary">
                    <tr>
                        <th>Item Description</th>
                        <th class="text-center">Unit Price</th>
                        <th class="text-center">Quantity</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td>
                                <strong class="text-light">{{ $item->product_name }}</strong>
                            </td>
                            <td class="text-center text-muted">₹{{ number_format($item->unit_price, 2) }}</td>
                            <td class="text-center text-light font-semibold">{{ $item->quantity }}</td>
                            <td class="text-end text-pink-400 fw-bold">₹{{ number_format($item->subtotal, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
