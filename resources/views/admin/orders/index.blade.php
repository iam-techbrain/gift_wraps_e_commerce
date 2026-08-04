@extends('layouts.store')

@section('title', 'Manage Orders | Admin - Gifts and Wraps')

@push('styles')
<style>
    .admin-card-luxury {
        background: #ffffff !important;
        color: #0f172a !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 24px !important;
        padding: 24px !important;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05) !important;
    }

    .hero-banner-admin {
        background: linear-gradient(135deg, rgba(92, 24, 48, 0.92) 0%, rgba(142, 42, 78, 0.92) 100%), url('https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=1600&q=80');
        background-size: cover;
        background-position: center;
        border-radius: 28px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 15px 35px rgba(142, 42, 78, 0.2);
    }

    .nav-pills-luxury .nav-link {
        color: #64748b !important;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 9999px;
        padding: 10px 20px;
        font-weight: 700;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }

    .nav-pills-luxury .nav-link:hover {
        color: #8e2a4e !important;
        background: #fdf2f8;
        border-color: #fbcfe8;
    }

    .nav-pills-luxury .nav-link.active {
        color: #ffffff !important;
        background: linear-gradient(135deg, #8e2a4e 0%, #5c1830 100%) !important;
        border-color: transparent !important;
        box-shadow: 0 4px 15px rgba(142, 42, 78, 0.3);
    }

    .table-luxury-admin {
        color: #0f172a !important;
    }

    .table-luxury-admin thead th {
        background: #0f172a !important;
        color: #ffffff !important;
        font-weight: 800;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        padding: 16px 20px;
        border: none;
    }

    .table-luxury-admin tbody tr {
        transition: background-color 0.2s ease;
        border-bottom: 1px solid #f1f5f9;
    }

    .table-luxury-admin tbody tr:hover {
        background-color: #f8fafc !important;
    }

    .table-luxury-admin td {
        padding: 18px 20px;
        vertical-align: middle;
    }

    .action-btn-group {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
    }
</style>
@endpush

@section('content')
<section class="page-wrap py-5">
    <div class="container-max">

        <!-- Hero Header Banner -->
        <div class="hero-banner-admin p-4 p-md-5 text-white mb-5">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="badge bg-white/20 text-white border border-white/30 px-3.5 py-2 rounded-pill mb-3 inline-block font-bold">
                        <i class="fa-solid fa-boxes-packing text-amber-300 me-1"></i> Orders Console
                    </span>
                    <h1 class="text-3xl lg:text-4xl font-extrabold mb-2 text-white">Manage Customer Orders</h1>
                    <p class="text-pink-100 font-medium mb-0 max-w-2xl">
                        Monitor incoming store orders, track fulfillment status, update shipping details, and view payment status in real-time.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                    <a href="{{ route('admin.reports.index') }}" class="btn btn-light rounded-full px-4 py-3 font-bold shadow-md text-pink-900 border-0">
                        <i class="fa-solid fa-chart-line me-2 text-pink-700"></i> Sales Reports
                    </a>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-2xl p-4 mb-4 d-flex align-items-center gap-3" style="background: #ecfdf5; border-left: 5px solid #10b981 !important;">
                <i class="fa-solid fa-circle-check text-emerald-600 fs-4"></i>
                <span class="text-emerald-900 font-bold mb-0">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger border-0 shadow-sm rounded-2xl p-4 mb-4 d-flex align-items-center gap-3" style="background: #fef2f2; border-left: 5px solid #ef4444 !important;">
                <i class="fa-solid fa-circle-exclamation text-rose-600 fs-4"></i>
                <span class="text-rose-900 font-bold mb-0">{{ session('error') }}</span>
            </div>
        @endif

        <!-- Status Filter Pills -->
        <div class="d-flex flex-wrap gap-2 mb-4 nav-pills-luxury">
            <a class="nav-link {{ $status == 'all' ? 'active' : '' }}" href="{{ route('admin.orders.index', ['status' => 'all']) }}">
                <i class="fa-solid fa-layer-group me-1.5"></i> All Orders
                <span class="badge bg-white text-slate-800 rounded-full ms-1 px-2 py-0.5 text-xs font-bold">{{ $counts['all'] }}</span>
            </a>
            <a class="nav-link {{ $status == 'pending' ? 'active' : '' }}" href="{{ route('admin.orders.index', ['status' => 'pending']) }}">
                <i class="fa-solid fa-clock me-1.5 text-amber-500"></i> Pending
                @if($counts['pending'] > 0)
                    <span class="badge bg-amber-500 text-white rounded-full ms-1 px-2 py-0.5 text-xs font-bold">{{ $counts['pending'] }}</span>
                @endif
            </a>
            <a class="nav-link {{ $status == 'processing' ? 'active' : '' }}" href="{{ route('admin.orders.index', ['status' => 'processing']) }}">
                <i class="fa-solid fa-spinner me-1.5 text-blue-500"></i> Processing
                <span class="badge bg-blue-100 text-blue-800 rounded-full ms-1 px-2 py-0.5 text-xs font-bold">{{ $counts['processing'] }}</span>
            </a>
            <a class="nav-link {{ $status == 'shipped' ? 'active' : '' }}" href="{{ route('admin.orders.index', ['status' => 'shipped']) }}">
                <i class="fa-solid fa-truck-fast me-1.5 text-indigo-500"></i> Shipped
                <span class="badge bg-indigo-100 text-indigo-800 rounded-full ms-1 px-2 py-0.5 text-xs font-bold">{{ $counts['shipped'] }}</span>
            </a>
            <a class="nav-link {{ $status == 'delivered' ? 'active' : '' }}" href="{{ route('admin.orders.index', ['status' => 'delivered']) }}">
                <i class="fa-solid fa-circle-check me-1.5 text-emerald-500"></i> Delivered
                <span class="badge bg-emerald-100 text-emerald-800 rounded-full ms-1 px-2 py-0.5 text-xs font-bold">{{ $counts['delivered'] }}</span>
            </a>
            <a class="nav-link {{ $status == 'cancelled' ? 'active' : '' }}" href="{{ route('admin.orders.index', ['status' => 'cancelled']) }}">
                <i class="fa-solid fa-ban me-1.5 text-rose-500"></i> Cancelled
                <span class="badge bg-rose-100 text-rose-800 rounded-full ms-1 px-2 py-0.5 text-xs font-bold">{{ $counts['cancelled'] }}</span>
            </a>
        </div>

        <!-- Search & Filter Controls Card -->
        <div class="admin-card-luxury p-4 mb-4">
            <form action="{{ route('admin.orders.index') }}" method="GET" class="row g-3 align-items-center">
                <input type="hidden" name="status" value="{{ $status }}">
                
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-slate-50 border-slate-200 text-slate-400 rounded-l-2xl px-3">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-slate-200 py-2.5 text-slate-900 rounded-r-none font-medium" placeholder="Search order #, customer name, phone, email..." value="{{ $search }}">
                        <button type="submit" class="btn btn-gradient rounded-r-2xl px-4 font-bold">
                            Search
                        </button>
                    </div>
                </div>

                <div class="col-md-3">
                    <select name="payment_status" class="form-select border-slate-200 py-2.5 text-slate-900 rounded-2xl font-medium" onchange="this.form.submit()">
                        <option value="all" {{ $paymentStatus == 'all' ? 'selected' : '' }}>All Payment Statuses</option>
                        <option value="pending" {{ $paymentStatus == 'pending' ? 'selected' : '' }}>Pending Payment</option>
                        <option value="paid" {{ $paymentStatus == 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="failed" {{ $paymentStatus == 'failed' ? 'selected' : '' }}>Failed</option>
                    </select>
                </div>

                <div class="col-md-3 text-md-end">
                    @if($search || $paymentStatus != 'all')
                        <a href="{{ route('admin.orders.index', ['status' => $status]) }}" class="btn btn-light rounded-full px-3 py-2 font-bold text-slate-600 text-sm">
                            <i class="fa-solid fa-xmark me-1"></i> Clear Filter
                        </a>
                    @endif
                    <span class="text-slate-500 font-semibold text-sm ms-2">Total: <strong>{{ $orders->total() }}</strong></span>
                </div>
            </form>
        </div>

        <!-- Orders Table Card -->
        <div class="admin-card-luxury p-0 overflow-hidden">
            @if($orders->isEmpty())
                <div class="text-center py-5 p-4">
                    <div class="mb-3 text-slate-300 fs-1">
                        <i class="fa-solid fa-box-open"></i>
                    </div>
                    <h5 class="text-slate-900 font-bold mb-1">No Orders Found</h5>
                    <p class="text-slate-500 font-medium small mb-0">Try switching status tabs or clear search filters.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-luxury-admin align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Customer Info</th>
                                <th>Items & Amount</th>
                                <th>Payment</th>
                                <th>Status</th>
                                <th class="text-end" style="min-width: 260px;">Action Controls</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <!-- Order Number & Date -->
                                    <td>
                                        <a href="{{ route('orders.show', $order->id) }}" class="font-extrabold text-pink-800 text-decoration-none hover:text-pink-900">
                                            {{ $order->order_number }}
                                        </a>
                                        <div class="text-slate-400 font-medium text-xs mt-1">
                                            <i class="fa-regular fa-clock me-1"></i>{{ $order->created_at->format('d M, Y • h:i A') }}
                                        </div>
                                    </td>

                                    <!-- Customer Details -->
                                    <td>
                                        <div class="font-bold text-slate-900">{{ $order->customer_name }}</div>
                                        <div class="text-slate-500 text-xs font-medium mt-0.5">
                                            <i class="fa-solid fa-phone me-1 text-slate-400"></i>{{ $order->customer_phone }}
                                        </div>
                                        <div class="text-slate-500 text-xs font-medium text-truncate max-w-xs" title="{{ $order->shipping_address }}">
                                            <i class="fa-solid fa-location-dot me-1 text-pink-600"></i>{{ $order->shipping_address }}
                                        </div>
                                    </td>

                                    <!-- Items & Amount -->
                                    <td>
                                        <div class="font-extrabold fs-6" style="color: #8e2a4e;">₹{{ number_format($order->total_amount, 2) }}</div>
                                        <div class="text-slate-500 text-xs font-medium">{{ $order->items->sum('quantity') }} Item(s)</div>
                                    </td>

                                    <!-- Payment Status Badge -->
                                    <td>
                                        <span class="badge bg-slate-100 text-slate-700 font-bold px-2.5 py-1 rounded-full text-xs uppercase mb-1 d-inline-block">
                                            {{ strtoupper($order->payment_method) }}
                                        </span>
                                        <br>
                                        @if($order->payment_status == 'paid')
                                            <span class="badge bg-emerald-100 text-emerald-800 font-bold px-3 py-1 rounded-full text-xs">
                                                <i class="fa-solid fa-circle-check me-1"></i> Paid
                                            </span>
                                        @else
                                            <span class="badge bg-amber-100 text-amber-800 font-bold px-3 py-1 rounded-full text-xs">
                                                <i class="fa-solid fa-clock me-1"></i> {{ ucfirst($order->payment_status) }}
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Order Status Badge -->
                                    <td>
                                        @php
                                            $statusStyle = match($order->order_status) {
                                                'delivered' => 'bg-emerald-100 text-emerald-800 border border-emerald-200',
                                                'shipped' => 'bg-indigo-100 text-indigo-800 border border-indigo-200',
                                                'processing' => 'bg-blue-100 text-blue-800 border border-blue-200',
                                                'cancelled' => 'bg-rose-100 text-rose-800 border border-rose-200',
                                                default => 'bg-amber-100 text-amber-800 border border-amber-200',
                                            };
                                        @endphp
                                        <span class="badge {{ $statusStyle }} px-3 py-1.5 rounded-full font-bold text-xs">
                                            {{ ucfirst($order->order_status) }}
                                        </span>
                                    </td>

                                    <!-- Action Buttons -->
                                    <td class="text-end">
                                        <div class="action-btn-group">
                                            <!-- PENDING -> CONFIRM -->
                                            @if($order->order_status === 'pending')
                                                <form action="{{ route('admin.orders.change-status', $order->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="order_status" value="processing">
                                                    <button type="submit" class="btn btn-sm btn-emerald text-white font-bold rounded-full px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 shadow-sm" title="Confirm Order">
                                                        <i class="fa-solid fa-circle-check me-1"></i> Confirm
                                                    </button>
                                                </form>
                                            @endif

                                            <!-- PROCESSING -> SHIP -->
                                            @if($order->order_status === 'processing')
                                                <form action="{{ route('admin.orders.change-status', $order->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="order_status" value="shipped">
                                                    <button type="submit" class="btn btn-sm text-white font-bold rounded-full px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 shadow-sm" title="Ship Order">
                                                        <i class="fa-solid fa-truck-fast me-1"></i> Ship
                                                    </button>
                                                </form>
                                            @endif

                                            <!-- SHIPPED -> DELIVERED -->
                                            @if($order->order_status === 'shipped')
                                                <form action="{{ route('admin.orders.change-status', $order->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="order_status" value="delivered">
                                                    <input type="hidden" name="payment_status" value="paid">
                                                    <button type="submit" class="btn btn-sm text-white font-bold rounded-full px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 shadow-sm" title="Mark as Delivered">
                                                        <i class="fa-solid fa-circle-check me-1"></i> Deliver
                                                    </button>
                                                </form>
                                            @endif

                                            <!-- CANCEL BUTTON -->
                                            @if(!in_array($order->order_status, ['delivered', 'cancelled']))
                                                <form action="{{ route('admin.orders.change-status', $order->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Cancel order #{{ $order->order_number }}? Product stock will be restored.')">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="order_status" value="cancelled">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger font-bold rounded-full px-3 py-1.5" title="Cancel Order">
                                                        <i class="fa-solid fa-ban"></i>
                                                    </button>
                                                </form>
                                            @endif

                                            <!-- RE-OPEN CANCELLED -->
                                            @if($order->order_status === 'cancelled')
                                                <form action="{{ route('admin.orders.change-status', $order->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="order_status" value="pending">
                                                    <button type="submit" class="btn btn-sm btn-outline-warning font-bold rounded-full px-3 py-1.5" title="Re-open Order">
                                                        <i class="fa-solid fa-rotate-left me-1"></i> Re-open
                                                    </button>
                                                </form>
                                            @endif

                                            <!-- VIEW RECEIPT -->
                                            <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-outline-custom rounded-full px-3 py-1.5 font-bold" title="View Order Receipt">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>

                                            <!-- DROPDOWN OPTIONS -->
                                            <div class="dropdown d-inline-block">
                                                <button class="btn btn-sm btn-light border border-slate-200 rounded-full px-2.5 py-1.5 text-slate-700" type="button" data-bs-toggle="dropdown">
                                                    <i class="fa-solid fa-ellipsis-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end shadow-xl border border-slate-100 rounded-2xl p-2 mt-1">
                                                    <li>
                                                        <form action="{{ route('admin.orders.change-status', $order->id) }}" method="POST" class="p-2">
                                                            @csrf
                                                            @method('PATCH')
                                                            <label class="form-label text-xs font-bold text-slate-500 mb-1">Status Override</label>
                                                            <select name="order_status" class="form-select form-select-sm border-slate-200 rounded-xl mb-2" onchange="this.form.submit()">
                                                                <option value="pending" {{ $order->order_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                                <option value="processing" {{ $order->order_status == 'processing' ? 'selected' : '' }}>Processing</option>
                                                                <option value="shipped" {{ $order->order_status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                                                <option value="delivered" {{ $order->order_status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                                                <option value="cancelled" {{ $order->order_status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                                            </select>
                                                        </form>
                                                    </li>
                                                    <li><hr class="dropdown-divider my-1"></li>
                                                    <li>
                                                        <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" onsubmit="return confirm('Permanently delete order #{{ $order->order_number }}?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="dropdown-item text-rose-600 font-bold rounded-xl py-2 text-xs">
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
                <div class="p-4 d-flex justify-content-center border-top border-slate-100">
                    {{ $orders->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>

    </div>
</section>
@endsection
