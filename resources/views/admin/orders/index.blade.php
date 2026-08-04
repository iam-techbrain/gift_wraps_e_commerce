@extends('admin.admin_master')

@section('title', 'Manage Orders - Admin Panel')

@section('admin')
<div class="container">
    <div class="page-inner">

        {{-- Page Header & Breadcrumbs --}}
        <div class="d-flex align-items-center justify-content-between flex-column flex-md-row pt-2 pb-4">
            <div>
                <h3 class="fw-bold mb-1">Manage Store Orders</h3>
                <p class="text-muted mb-0 small">
                    Monitor incoming orders, track fulfillment, update shipping status, and manage payments.
                </p>
            </div>
            <div class="mt-3 mt-md-0">
                <a href="{{ route('admin.reports.index') }}" class="btn btn-primary btn-round">
                    <i class="fas fa-chart-line me-1"></i> Sales & Order Reports
                </a>
            </div>
        </div>

        {{-- Alert Notifications --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> <strong>Success:</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i> <strong>Error:</strong> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Status Filter Tabs --}}
        <div class="card card-round shadow-sm mb-4">
            <div class="card-body py-3">
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('admin.orders.index', ['status' => 'all']) }}" 
                       class="btn btn-sm {{ $status == 'all' ? 'btn-primary' : 'btn-outline-secondary' }} btn-round">
                        All Orders <span class="badge bg-white text-dark ms-1">{{ $counts['all'] }}</span>
                    </a>
                    <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" 
                       class="btn btn-sm {{ $status == 'pending' ? 'btn-warning text-dark' : 'btn-outline-warning' }} btn-round">
                        <i class="fas fa-clock me-1"></i> Pending 
                        @if($counts['pending'] > 0)
                            <span class="badge bg-dark text-white ms-1">{{ $counts['pending'] }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.orders.index', ['status' => 'processing']) }}" 
                       class="btn btn-sm {{ $status == 'processing' ? 'btn-info text-white' : 'btn-outline-info' }} btn-round">
                        <i class="fas fa-spinner me-1"></i> Processing 
                        <span class="badge bg-white text-dark ms-1">{{ $counts['processing'] }}</span>
                    </a>
                    <a href="{{ route('admin.orders.index', ['status' => 'shipped']) }}" 
                       class="btn btn-sm {{ $status == 'shipped' ? 'btn-primary' : 'btn-outline-primary' }} btn-round">
                        <i class="fas fa-truck me-1"></i> Shipped 
                        <span class="badge bg-white text-dark ms-1">{{ $counts['shipped'] }}</span>
                    </a>
                    <a href="{{ route('admin.orders.index', ['status' => 'delivered']) }}" 
                       class="btn btn-sm {{ $status == 'delivered' ? 'btn-success' : 'btn-outline-success' }} btn-round">
                        <i class="fas fa-check-circle me-1"></i> Delivered 
                        <span class="badge bg-white text-dark ms-1">{{ $counts['delivered'] }}</span>
                    </a>
                    <a href="{{ route('admin.orders.index', ['status' => 'cancelled']) }}" 
                       class="btn btn-sm {{ $status == 'cancelled' ? 'btn-danger' : 'btn-outline-danger' }} btn-round">
                        <i class="fas fa-ban me-1"></i> Cancelled 
                        <span class="badge bg-white text-dark ms-1">{{ $counts['cancelled'] }}</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Search & Filter Card --}}
        <div class="card card-round shadow-sm mb-4">
            <div class="card-body">
                <form action="{{ route('admin.orders.index') }}" method="GET" class="row g-3 align-items-center">
                    <input type="hidden" name="status" value="{{ $status }}">
                    
                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text bg-white">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" name="search" class="form-control" placeholder="Search order #, customer name, phone, or email..." value="{{ $search }}">
                            <button type="submit" class="btn btn-primary font-bold">
                                Search
                            </button>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <select name="payment_status" class="form-select" onchange="this.form.submit()">
                            <option value="all" {{ $paymentStatus == 'all' ? 'selected' : '' }}>All Payment Statuses</option>
                            <option value="pending" {{ $paymentStatus == 'pending' ? 'selected' : '' }}>Pending Payment</option>
                            <option value="paid" {{ $paymentStatus == 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="failed" {{ $paymentStatus == 'failed' ? 'selected' : '' }}>Failed</option>
                        </select>
                    </div>

                    <div class="col-md-3 text-md-end">
                        @if($search || $paymentStatus != 'all')
                            <a href="{{ route('admin.orders.index', ['status' => $status]) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-times me-1"></i> Clear Filters
                            </a>
                        @endif
                        <span class="text-muted ms-2 small">Total: <strong>{{ $orders->total() }}</strong></span>
                    </div>
                </form>
            </div>
        </div>

        {{-- Orders Data Table --}}
        <div class="card card-round shadow-sm">
            <div class="card-header bg-white py-3">
                <h4 class="card-title mb-0 fw-bold"><i class="fas fa-boxes me-2 text-primary"></i> Orders List</h4>
            </div>
            <div class="card-body p-0">
                @if($orders->isEmpty())
                    <div class="text-center py-5">
                        <i class="fas fa-inbox display-4 text-muted mb-3"></i>
                        <h5 class="fw-bold">No Orders Found</h5>
                        <p class="text-muted small">No orders match the selected filters or status.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer Details</th>
                                    <th>Total Amount</th>
                                    <th>Payment</th>
                                    <th>Order Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                    <tr>
                                        {{-- Order Number --}}
                                        <td>
                                            <a href="{{ route('orders.show', $order->id) }}" class="fw-bold text-primary">
                                                #{{ $order->order_number }}
                                            </a>
                                            <div class="text-muted small">
                                                <i class="far fa-clock me-1"></i>{{ $order->created_at->format('d M, Y • h:i A') }}
                                            </div>
                                        </td>

                                        {{-- Customer Details --}}
                                        <td>
                                            <div class="fw-bold text-dark">{{ $order->customer_name }}</div>
                                            <div class="text-muted small"><i class="fas fa-phone me-1 text-secondary"></i>{{ $order->customer_phone }}</div>
                                            <div class="text-muted small text-truncate max-w-xs" title="{{ $order->shipping_address }}">
                                                <i class="fas fa-map-marker-alt me-1 text-danger"></i>{{ $order->shipping_address }}
                                            </div>
                                        </td>

                                        {{-- Amount --}}
                                        <td>
                                            <div class="fw-bold text-dark fs-6">₹{{ number_format($order->total_amount, 2) }}</div>
                                            <small class="text-muted">{{ $order->items->sum('quantity') }} item(s)</small>
                                        </td>

                                        {{-- Payment --}}
                                        <td>
                                            <span class="badge bg-light text-dark border mb-1">
                                                {{ strtoupper($order->payment_method ?? 'COD') }}
                                            </span>
                                            <br>
                                            @if($order->payment_status == 'paid')
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check me-1"></i> Paid
                                                </span>
                                            @else
                                                <span class="badge bg-warning text-dark">
                                                    <i class="fas fa-clock me-1"></i> {{ ucfirst($order->payment_status) }}
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Order Status --}}
                                        <td>
                                            @php
                                                $badgeClass = match($order->order_status) {
                                                    'delivered' => 'bg-success',
                                                    'shipped' => 'bg-primary',
                                                    'processing' => 'bg-info text-white',
                                                    'cancelled' => 'bg-danger',
                                                    default => 'bg-warning text-dark',
                                                };
                                            @endphp
                                            <span class="badge {{ $badgeClass }} px-3 py-1.5">
                                                {{ ucfirst($order->order_status) }}
                                            </span>
                                        </td>

                                        {{-- Actions --}}
                                        <td class="text-end">
                                            <div class="d-flex align-items-center justify-content-end gap-1">
                                                @if($order->order_status === 'pending')
                                                    <form action="{{ route('admin.orders.change-status', $order->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="order_status" value="processing">
                                                        <button type="submit" class="btn btn-sm btn-success" title="Confirm Order">
                                                            <i class="fas fa-check me-1"></i> Confirm
                                                        </button>
                                                    </form>
                                                @endif

                                                @if($order->order_status === 'processing')
                                                    <form action="{{ route('admin.orders.change-status', $order->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="order_status" value="shipped">
                                                        <button type="submit" class="btn btn-sm btn-primary" title="Ship Order">
                                                            <i class="fas fa-truck me-1"></i> Ship
                                                        </button>
                                                    </form>
                                                @endif

                                                @if($order->order_status === 'shipped')
                                                    <form action="{{ route('admin.orders.change-status', $order->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="order_status" value="delivered">
                                                        <input type="hidden" name="payment_status" value="paid">
                                                        <button type="submit" class="btn btn-sm btn-success" title="Mark Delivered">
                                                            <i class="fas fa-check-double me-1"></i> Deliver
                                                        </button>
                                                    </form>
                                                @endif

                                                @if(!in_array($order->order_status, ['delivered', 'cancelled']))
                                                    <form action="{{ route('admin.orders.change-status', $order->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Cancel order #{{ $order->order_number }}?')">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="order_status" value="cancelled">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Cancel Order">
                                                            <i class="fas fa-ban"></i>
                                                        </button>
                                                    </form>
                                                @endif

                                                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-outline-secondary" title="View Order">
                                                    <i class="fas fa-eye"></i>
                                                </a>

                                                <div class="dropdown d-inline-block">
                                                    <button class="btn btn-sm btn-light border" type="button" data-bs-toggle="dropdown">
                                                        <i class="fas fa-ellipsis-v"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                                        <li>
                                                            <form action="{{ route('admin.orders.change-status', $order->id) }}" method="POST" class="p-2">
                                                                @csrf
                                                                @method('PATCH')
                                                                <label class="form-label text-xs fw-bold text-muted mb-1">Status Override</label>
                                                                <select name="order_status" class="form-select form-select-sm mb-2" onchange="this.form.submit()">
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
                                                                <button type="submit" class="dropdown-item text-danger fw-bold small">
                                                                    <i class="fas fa-trash me-2"></i> Delete Order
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

                    {{-- Pagination --}}
                    <div class="p-3 d-flex justify-content-center border-top">
                        {{ $orders->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection
