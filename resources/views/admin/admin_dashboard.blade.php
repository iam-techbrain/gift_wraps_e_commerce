@extends('admin.admin_master')
@section('title','Admin Dashboard & Store Reports')

@section('admin')
<div class="container">
    <div class="page-inner">

        {{-- Page Heading --}}
        <div class="d-flex align-items-center justify-content-between flex-column flex-md-row pt-2 pb-4">
            <div>
                <h3 class="fw-bold mb-1">
                    Store Dashboard & Analytics Overview
                </h3>
                <p class="text-muted mb-0">
                    Real-time metrics, order status tracking, and revenue reports for Gifts & Wraps
                </p>
            </div>
            <div class="mt-3 mt-md-0 d-flex gap-2">
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-primary btn-round">
                    <i class="fas fa-boxes me-1"></i> Manage Orders
                </a>
                <a href="{{ route('admin.reports.index') }}" class="btn btn-primary btn-round">
                    <i class="fas fa-chart-line me-1"></i> Detailed Reports
                </a>
            </div>
        </div>

        {{-- Key Performance Indicators (KPI Cards) --}}
        <div class="row">

            {{-- Total Revenue --}}
            <div class="col-sm-6 col-md-4 col-lg-3 mb-3">
                <div class="card card-stats card-round shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-success bubble-shadow-small">
                                    <i class="fas fa-rupee-sign"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category text-muted mb-0 fw-bold">Total Sales / Revenue</p>
                                    <h4 class="card-title text-success fw-bold">₹{{ number_format($totalSales, 2) }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Total Orders --}}
            <div class="col-sm-6 col-md-4 col-lg-3 mb-3">
                <div class="card card-stats card-round shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-primary bubble-shadow-small">
                                    <i class="fas fa-shopping-bag"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category text-muted mb-0 fw-bold">Total Orders</p>
                                    <h4 class="card-title text-primary fw-bold">{{ number_format($totalOrders) }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Total Products --}}
            <div class="col-sm-6 col-md-4 col-lg-3 mb-3">
                <div class="card card-stats card-round shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-secondary bubble-shadow-small">
                                    <i class="fas fa-gift"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category text-muted mb-0 fw-bold">Total Products</p>
                                    <h4 class="card-title fw-bold text-dark">{{ number_format($totalProducts) }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Total Categories --}}
            <div class="col-sm-6 col-md-4 col-lg-3 mb-3">
                <div class="card card-stats card-round shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-info bubble-shadow-small">
                                    <i class="fas fa-layer-group"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category text-muted mb-0 fw-bold">Categories</p>
                                    <h4 class="card-title text-info fw-bold">{{ number_format($totalCategories) }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Total Registered Users --}}
            <div class="col-sm-6 col-md-4 col-lg-3 mb-3">
                <div class="card card-stats card-round shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-warning bubble-shadow-small">
                                    <i class="fas fa-users"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category text-muted mb-0 fw-bold">Registered Users</p>
                                    <h4 class="card-title text-warning fw-bold">{{ number_format($totalUsers) }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Average Order Value --}}
            <div class="col-sm-6 col-md-4 col-lg-3 mb-3">
                <div class="card card-stats card-round shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-danger bubble-shadow-small">
                                    <i class="fas fa-calculator"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category text-muted mb-0 fw-bold">Avg Order Value</p>
                                    <h4 class="card-title text-danger fw-bold">₹{{ number_format($avgOrderValue, 2) }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Paid Orders --}}
            <div class="col-sm-6 col-md-4 col-lg-3 mb-3">
                <div class="card card-stats card-round shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-success bubble-shadow-small">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category text-muted mb-0 fw-bold">Paid Orders</p>
                                    <h4 class="card-title text-success fw-bold">{{ number_format($paidOrders) }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Pending Payments --}}
            <div class="col-sm-6 col-md-4 col-lg-3 mb-3">
                <div class="card card-stats card-round shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-warning bubble-shadow-small">
                                    <i class="fas fa-clock"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category text-muted mb-0 fw-bold">Pending Payments</p>
                                    <h4 class="card-title text-warning fw-bold">{{ number_format($pendingPayments) }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Order Status Quick Summary Bar --}}
        <div class="card shadow-sm mb-4 border-0">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0 fw-bold"><i class="fas fa-tasks text-primary me-2"></i> Order Fulfillment Breakdown</h5>
            </div>
            <div class="card-body">
                <div class="row text-center g-3">
                    <div class="col-6 col-md-2.4 col-lg">
                        <div class="p-3 bg-light rounded-3 border">
                            <span class="badge bg-warning text-dark mb-1 font-bold">Pending</span>
                            <h3 class="fw-bold mb-0 text-warning">{{ $pendingOrders }}</h3>
                            <small class="text-muted">Awaiting fulfillment</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-2.4 col-lg">
                        <div class="p-3 bg-light rounded-3 border">
                            <span class="badge bg-info text-white mb-1 font-bold">Processing</span>
                            <h3 class="fw-bold mb-0 text-info">{{ $processingOrders }}</h3>
                            <small class="text-muted">Being prepared</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-2.4 col-lg">
                        <div class="p-3 bg-light rounded-3 border">
                            <span class="badge bg-primary text-white mb-1 font-bold">Shipped</span>
                            <h3 class="fw-bold mb-0 text-primary">{{ $shippedOrders }}</h3>
                            <small class="text-muted">In transit</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-2.4 col-lg">
                        <div class="p-3 bg-light rounded-3 border">
                            <span class="badge bg-success text-white mb-1 font-bold">Delivered</span>
                            <h3 class="fw-bold mb-0 text-success">{{ $deliveredOrders }}</h3>
                            <small class="text-muted">Completed</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-2.4 col-lg">
                        <div class="p-3 bg-light rounded-3 border">
                            <span class="badge bg-danger text-white mb-1 font-bold">Cancelled</span>
                            <h3 class="fw-bold mb-0 text-danger">{{ $cancelledOrders }}</h3>
                            <small class="text-muted">Refunded/Cancelled</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Detailed Data Tables & Side Cards --}}
        <div class="row">
            
            {{-- Recent Orders Table --}}
            <div class="col-lg-8 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                        <h5 class="card-title fw-bold mb-0">
                            <i class="fas fa-shopping-cart text-primary me-2"></i> Recent Orders
                        </h5>
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-label-primary font-bold">
                            View All Orders <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Order #</th>
                                        <th>Customer</th>
                                        <th>Amount</th>
                                        <th>Payment</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentOrders as $order)
                                        <tr>
                                            <td>
                                                <span class="fw-bold text-primary">#{{ $order->order_number }}</span>
                                            </td>
                                            <td>
                                                <div class="fw-bold text-dark">{{ $order->customer_name }}</div>
                                                <small class="text-muted">{{ $order->customer_email }}</small>
                                            </td>
                                            <td class="fw-bold">
                                                ₹{{ number_format($order->total_amount, 2) }}
                                            </td>
                                            <td>
                                                <span class="badge {{ $order->payment_status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                                                    {{ strtoupper($order->payment_method ?? 'COD') }} • {{ ucfirst($order->payment_status) }}
                                                </span>
                                            </td>
                                            <td>
                                                @php
                                                    $statusBadge = match($order->order_status) {
                                                        'pending' => 'bg-warning text-dark',
                                                        'processing' => 'bg-info text-white',
                                                        'shipped' => 'bg-primary text-white',
                                                        'delivered' => 'bg-success text-white',
                                                        'cancelled' => 'bg-danger text-white',
                                                        default => 'bg-secondary text-white'
                                                    };
                                                @endphp
                                                <span class="badge {{ $statusBadge }}">
                                                    {{ ucfirst($order->order_status) }}
                                                </span>
                                            </td>
                                            <td class="text-muted small">
                                                {{ $order->created_at->format('M d, Y h:i A') }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">
                                                <i class="fas fa-inbox display-4 mb-2"></i>
                                                <p class="mb-0">No orders placed yet.</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Top Products & New Users Column --}}
            <div class="col-lg-4 mb-4">
                
                {{-- Top Selling Products --}}
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="card-title fw-bold mb-0">
                            <i class="fas fa-trophy text-amber-500 me-2" style="color: #f59e0b;"></i> Top Selling Products
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            @forelse($topProducts as $item)
                                <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                    <div>
                                        <h6 class="mb-0 fw-bold text-dark">{{ $item->product_name }}</h6>
                                        <small class="text-muted">{{ $item->total_sold }} units sold</small>
                                    </div>
                                    <span class="badge bg-light text-dark fw-bold border fs-6">
                                        ₹{{ number_format($item->total_revenue, 2) }}
                                    </span>
                                </li>
                            @empty
                                <li class="list-group-item text-center py-3 text-muted">
                                    No sales data available yet.
                                </li>
                            @endforelse
                        </ul>
                    </div>
                </div>

                {{-- Newly Registered Users --}}
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3">
                        <h5 class="card-title fw-bold mb-0">
                            <i class="fas fa-user-plus text-info me-2"></i> Recent Customers
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            @forelse($recentUsers as $user)
                                <li class="list-group-item d-flex align-items-center justify-content-between py-3">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar me-3">
                                            <span class="avatar-title rounded-circle bg-primary text-white font-bold p-2">
                                                {{ strtoupper(substr($user->name, 0, 2)) }}
                                            </span>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 fw-bold text-dark">{{ $user->name }}</h6>
                                            <small class="text-muted">{{ $user->email }}</small>
                                        </div>
                                    </div>
                                    <small class="text-muted">{{ $user->created_at->diffForHumans() }}</small>
                                </li>
                            @empty
                                <li class="list-group-item text-center py-3 text-muted">
                                    No users registered yet.
                                </li>
                            @endforelse
                        </ul>
                    </div>
                </div>

            </div>

        </div>

    </div>
</div>
@endsection