@extends('layouts.store')

@section('title', 'Admin Order Management - Gift Wraps')

@section('styles')
<style>
    .nav-tabs-custom {
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    .nav-tabs-custom .nav-link {
        color: #94a3b8 !important;
        border: none;
        border-bottom: 2px solid transparent;
        padding: 12px 20px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    .nav-tabs-custom .nav-link.active, .nav-tabs-custom .nav-link:hover {
        color: #ec4899 !important;
        border-bottom-color: #ec4899;
        background: transparent;
    }
    .action-btn-group {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 6px;
    }
</style>
@endsection

@section('content')
<div class="container py-4">
    <!-- Header Title -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <span class="badge-custom mb-2 d-inline-block">Admin Order Console</span>
            <h2 class="fw-bold text-light mb-1">
                <i class="fa-solid fa-boxes-packing text-pink-500 me-2"></i> Manage Incoming Orders
            </h2>
            <p class="text-muted mb-0">Confirm, process, ship, complete, or cancel customer orders directly from the right-side action buttons.</p>
        </div>
        <div>
            <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-custom">
                <i class="fa-solid fa-chart-line me-2 text-pink-400"></i> View Sales Reports
            </a>
        </div>
    </div>

    <!-- Status Navigation Tabs -->
    <ul class="nav nav-tabs nav-tabs-custom mb-4">
        <li class="nav-item">
            <a class="nav-link {{ $status == 'all' ? 'active' : '' }}" href="{{ route('admin.orders.index', ['status' => 'all']) }}">
                <i class="fa-solid fa-layer-group me-1"></i> All Orders
                <span class="badge bg-secondary ms-1">{{ $counts['all'] }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $status == 'pending' ? 'active' : '' }}" href="{{ route('admin.orders.index', ['status' => 'pending']) }}">
                <i class="fa-solid fa-clock me-1 text-warning"></i> New / Pending
                @if($counts['pending'] > 0)
                    <span class="badge bg-warning text-dark ms-1">{{ $counts['pending'] }}</span>
                @endif
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $status == 'processing' ? 'active' : '' }}" href="{{ route('admin.orders.index', ['status' => 'processing']) }}">
                <i class="fa-solid fa-spinner me-1 text-info"></i> Confirmed & Processing
                <span class="badge bg-info text-dark ms-1">{{ $counts['processing'] }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $status == 'shipped' ? 'active' : '' }}" href="{{ route('admin.orders.index', ['status' => 'shipped']) }}">
                <i class="fa-solid fa-truck-fast me-1 text-primary"></i> Shipped
                <span class="badge bg-primary ms-1">{{ $counts['shipped'] }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $status == 'delivered' ? 'active' : '' }}" href="{{ route('admin.orders.index', ['status' => 'delivered']) }}">
                <i class="fa-solid fa-circle-check me-1 text-success"></i> Completed / Delivered
                <span class="badge bg-success ms-1">{{ $counts['delivered'] }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $status == 'cancelled' ? 'active' : '' }}" href="{{ route('admin.orders.index', ['status' => 'cancelled']) }}">
                <i class="fa-solid fa-ban me-1 text-danger"></i> Cancelled
                <span class="badge bg-danger ms-1">{{ $counts['cancelled'] }}</span>
            </a>
        </li>
    </ul>

    <!-- Filter & Search Bar -->
    <div class="glass-card p-3 mb-4">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="row g-3 align-items-center">
            <input type="hidden" name="status" value="{{ $status }}">
            <div class="col-md-5">
                <div class="input-group">
                    <input type="text" name="search" class="form-control bg-white text-dark shadow-sm" placeholder="Search order #, customer name, phone, email..." value="{{ $search }}" style="border-radius: 8px 0 0 8px;">
                    <button type="submit" class="btn btn-gradient">
                        <i class="fa-solid fa-magnifying-glass me-1"></i> Search
                    </button>
                </div>
            </div>
            <div class="col-md-3">
                <select name="payment_status" class="form-select bg-white text-dark shadow-sm" onchange="this.form.submit()" style="border-radius: 8px;">
                    <option value="all" {{ $paymentStatus == 'all' ? 'selected' : '' }}>All Payment Statuses</option>
                    <option value="pending" {{ $paymentStatus == 'pending' ? 'selected' : '' }}>Pending Payment</option>
                    <option value="paid" {{ $paymentStatus == 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="failed" {{ $paymentStatus == 'failed' ? 'selected' : '' }}>Failed</option>
                </select>
            </div>
            <div class="col-md-4 text-md-end">
                @if($search || $paymentStatus != 'all')
                    <a href="{{ route('admin.orders.index', ['status' => $status]) }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fa-solid fa-xmark me-1"></i> Clear Filters
                    </a>
                @endif
                <span class="text-muted small ms-2">Showing <strong>{{ $orders->total() }}</strong> total orders</span>
            </div>
        </form>
    </div>

    <!-- Orders List Table with Right-Side Actions -->
    <div class="glass-card p-4">
        @if($orders->isEmpty())
            <div class="text-center py-5">
                <i class="fa-solid fa-box-open text-muted fa-3x mb-3"></i>
                <h5 class="text-muted">No orders found in this section.</h5>
                <p class="text-muted small">Try switching tabs or adjusting search filter.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle">
                    <thead class="table-secondary">
                        <tr>
                            <th>Order Details</th>
                            <th>Customer & Shipping</th>
                            <th>Items & Total</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th class="text-end" style="min-width: 250px;">Action Controls (Right Side)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <!-- Order Details -->
                                <td>
                                    <a href="{{ route('orders.show', $order->id) }}" class="fw-bold text-pink-400 text-decoration-none fs-6">
                                        {{ $order->order_number }}
                                    </a>
                                    <div class="text-muted small">{{ $order->created_at->format('d M, Y - h:i A') }}</div>
                                </td>

                                <!-- Customer & Shipping -->
                                <td>
                                    <div class="fw-bold text-light">{{ $order->customer_name }}</div>
                                    <div class="small text-muted"><i class="fa-solid fa-phone me-1 text-pink-500"></i>{{ $order->customer_phone }}</div>
                                    <div class="small text-muted text-truncate" style="max-width: 200px;" title="{{ $order->shipping_address }}">
                                        <i class="fa-solid fa-location-dot me-1 text-purple-400"></i>{{ $order->shipping_address }}
                                    </div>
                                </td>

                                <!-- Items & Total -->
                                <td>
                                    <div class="fw-bold text-pink-400">₹{{ number_format($order->total_amount, 2) }}</div>
                                    <div class="small text-muted">{{ $order->items->sum('quantity') }} Item(s)</div>
                                </td>

                                <!-- Payment -->
                                <td>
                                    <span class="badge bg-secondary me-1">{{ strtoupper($order->payment_method) }}</span>
                                    <span class="badge bg-{{ $order->payment_status == 'paid' ? 'success' : 'warning' }}">
                                        {{ ucfirst($order->payment_status) }}
                                    </span>
                                </td>

                                <!-- Status Badge -->
                                <td>
                                    @php
                                        $statusBadge = match($order->order_status) {
                                            'delivered' => 'bg-success',
                                            'shipped' => 'bg-primary',
                                            'processing' => 'bg-info text-dark',
                                            'cancelled' => 'bg-danger',
                                            default => 'bg-warning text-dark',
                                        };
                                    @endphp
                                    <span class="badge {{ $statusBadge }} px-3 py-2">
                                        {{ ucfirst($order->order_status) }}
                                    </span>
                                </td>

                                <!-- RIGHT SIDE ACTION BUTTONS -->
                                <td class="text-end">
                                    <div class="action-btn-group">
                                        <!-- 1. PENDING ORDER -> CONFIRM BUTTON -->
                                        @if($order->order_status === 'pending')
                                            <form action="{{ route('admin.orders.change-status', $order->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="order_status" value="processing">
                                                <button type="submit" class="btn btn-sm btn-success fw-bold" title="Confirm Order">
                                                    <i class="fa-solid fa-circle-check me-1"></i> Confirm Order
                                                </button>
                                            </form>
                                        @endif

                                        <!-- 2. PROCESSING ORDER -> SHIP BUTTON -->
                                        @if($order->order_status === 'processing')
                                            <form action="{{ route('admin.orders.change-status', $order->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="order_status" value="shipped">
                                                <button type="submit" class="btn btn-sm btn-primary fw-bold" title="Ship Order">
                                                    <i class="fa-solid fa-truck-fast me-1"></i> Ship Order
                                                </button>
                                            </form>
                                        @endif

                                        <!-- 3. SHIPPED ORDER -> DELIVER / COMPLETE BUTTON -->
                                        @if($order->order_status === 'shipped')
                                            <form action="{{ route('admin.orders.change-status', $order->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="order_status" value="delivered">
                                                <input type="hidden" name="payment_status" value="paid">
                                                <button type="submit" class="btn btn-sm btn-emerald text-white fw-bold bg-success" title="Mark as Delivered">
                                                    <i class="fa-solid fa-circle-check me-1"></i> Mark Delivered
                                                </button>
                                            </form>
                                        @endif

                                        <!-- 4. CANCEL BUTTON (Active for non-delivered and non-cancelled) -->
                                        @if(!in_array($order->order_status, ['delivered', 'cancelled']))
                                            <form action="{{ route('admin.orders.change-status', $order->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Cancel order #{{ $order->order_number }}? Product stock will be restored.')">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="order_status" value="cancelled">
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Cancel Order">
                                                    <i class="fa-solid fa-ban"></i> Cancel
                                                </button>
                                            </form>
                                        @endif

                                        <!-- 5. RE-OPEN CANCELLED ORDER -->
                                        @if($order->order_status === 'cancelled')
                                            <form action="{{ route('admin.orders.change-status', $order->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="order_status" value="pending">
                                                <button type="submit" class="btn btn-sm btn-outline-warning" title="Re-open Order">
                                                    <i class="fa-solid fa-rotate-left me-1"></i> Re-open
                                                </button>
                                            </form>
                                        @endif

                                        <!-- VIEW DETAILS & MORE OPTIONS -->
                                        <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-outline-custom" title="View Order Receipt">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>

                                        <!-- Dropdown Menu for Custom Adjustment or Delete -->
                                        <div class="dropdown d-inline-block">
                                            <button class="btn btn-sm btn-outline-custom dropdown-toggle px-2" type="button" data-bs-toggle="dropdown">
                                                <i class="fa-solid fa-ellipsis-vertical"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end shadow">
                                                <li>
                                                    <form action="{{ route('admin.orders.change-status', $order->id) }}" method="POST" class="px-3 py-2">
                                                        @csrf
                                                        @method('PATCH')
                                                        <label class="form-label small text-muted font-semibold mb-1">Set Order Status</label>
                                                        <select name="order_status" class="form-select form-select-sm bg-dark text-light border-secondary mb-2" onchange="this.form.submit()">
                                                            <option value="pending" {{ $order->order_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                            <option value="processing" {{ $order->order_status == 'processing' ? 'selected' : '' }}>Confirmed / Processing</option>
                                                            <option value="shipped" {{ $order->order_status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                                            <option value="delivered" {{ $order->order_status == 'delivered' ? 'selected' : '' }}>Delivered / Successful</option>
                                                            <option value="cancelled" {{ $order->order_status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                                        </select>
                                                    </form>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to permanently delete order #{{ $order->order_number }}?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger small">
                                                            <i class="fa-solid fa-trash me-2"></i> Delete Order
                                                        </button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $orders->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
@endsection
