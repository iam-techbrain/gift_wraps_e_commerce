@extends('layouts.store')

@section('title', 'Admin Sales & Order Reports - Gift Wraps')

@section('styles')
<style>
    .report-card {
        background: rgba(30, 41, 59, 0.8);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 16px;
        padding: 24px;
        transition: all 0.3s ease;
    }
    .report-card:hover {
        border-color: rgba(236, 72, 153, 0.4);
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.3);
    }
    .kpi-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }
    .bg-icon-primary { background: rgba(236, 72, 153, 0.2); color: #ec4899; }
    .bg-icon-success { background: rgba(16, 185, 129, 0.2); color: #10b981; }
    .bg-icon-warning { background: rgba(245, 158, 11, 0.2); color: #f59e0b; }
    .bg-icon-info { background: rgba(59, 130, 246, 0.2); color: #3b82f6; }
    .bg-icon-purple { background: rgba(139, 92, 246, 0.2); color: #8b5cf6; }

    .filter-box {
        background: rgba(15, 23, 42, 0.9);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 16px;
        padding: 20px;
    }

    @media print {
        header, footer, .navbar, .no-print, .btn, .pagination {
            display: none !important;
        }
        body {
            background: #fff !important;
            color: #000 !important;
        }
        .report-card, .glass-card, .filter-box {
            background: #fff !important;
            color: #000 !important;
            border: 1px solid #ccc !important;
            box-shadow: none !important;
        }
        .table-dark {
            background: #fff !important;
            color: #000 !important;
        }
        .table-dark td, .table-dark th {
            color: #000 !important;
            border-color: #ddd !important;
        }
    }
</style>
@endsection

@section('content')
<div class="container py-4">
    <!-- Header Title & Print Action -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <span class="badge-custom mb-2 d-inline-block">Management Console</span>
            <h2 class="fw-bold text-light mb-1">
                <i class="fa-solid fa-chart-line text-pink-500 me-2"></i> Admin Sales & Order Reports
            </h2>
            <p class="text-muted mb-0">Detailed insights into overall store performance, order volumes, revenue, and product analytics.</p>
        </div>
        <div class="d-flex gap-2 no-print">
            <button onclick="window.print()" class="btn btn-outline-custom">
                <i class="fa-solid fa-print me-2"></i> Print / Save PDF Report
            </button>
            <a href="{{ route('admin.reports.index') }}" class="btn btn-gradient">
                <i class="fa-solid fa-rotate me-2"></i> Reset Filters
            </a>
        </div>
    </div>

    <!-- Filter Control Box -->
    <div class="filter-box mb-4 no-print">
        <form action="{{ route('admin.reports.index') }}" method="GET">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label text-muted small font-semibold">Date Range</label>
                    <select name="date_range" id="date_range_select" class="form-select bg-white text-dark shadow-sm border-0" onchange="toggleCustomDates()">
                        <option value="all" {{ $dateRange == 'all' ? 'selected' : '' }}>All Time</option>
                        <option value="today" {{ $dateRange == 'today' ? 'selected' : '' }}>Today</option>
                        <option value="this_week" {{ $dateRange == 'this_week' ? 'selected' : '' }}>This Week</option>
                        <option value="this_month" {{ $dateRange == 'this_month' ? 'selected' : '' }}>This Month</option>
                        <option value="this_year" {{ $dateRange == 'this_year' ? 'selected' : '' }}>This Year</option>
                        <option value="custom" {{ $dateRange == 'custom' ? 'selected' : '' }}>Custom Date Range</option>
                    </select>
                </div>

                <div class="col-md-2 custom-date-fields" style="{{ $dateRange == 'custom' ? '' : 'display:none;' }}">
                    <label class="form-label text-muted small font-semibold">Start Date</label>
                    <input type="date" name="start_date" class="form-control bg-white text-dark shadow-sm border-0" value="{{ request('start_date') }}">
                </div>

                <div class="col-md-2 custom-date-fields" style="{{ $dateRange == 'custom' ? '' : 'display:none;' }}">
                    <label class="form-label text-muted small font-semibold">End Date</label>
                    <input type="date" name="end_date" class="form-control bg-white text-dark shadow-sm border-0" value="{{ request('end_date') }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label text-muted small font-semibold">Order Status</label>
                    <select name="status" class="form-select bg-white text-dark shadow-sm border-0">
                        <option value="all" {{ $statusFilter == 'all' ? 'selected' : '' }}>All Statuses</option>
                        <option value="pending" {{ $statusFilter == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ $statusFilter == 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="shipped" {{ $statusFilter == 'shipped' ? 'selected' : '' }}>Shipped</option>
                        <option value="delivered" {{ $statusFilter == 'delivered' ? 'selected' : '' }}>Delivered</option>
                        <option value="cancelled" {{ $statusFilter == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label text-muted small font-semibold">Payment Method</label>
                    <select name="payment_method" class="form-select bg-white text-dark shadow-sm border-0">
                        <option value="all" {{ $paymentMethodFilter == 'all' ? 'selected' : '' }}>All Methods</option>
                        <option value="cod" {{ $paymentMethodFilter == 'cod' ? 'selected' : '' }}>Cash on Delivery (COD)</option>
                        <option value="stripe" {{ $paymentMethodFilter == 'stripe' ? 'selected' : '' }}>Stripe</option>
                        <option value="razorpay" {{ $paymentMethodFilter == 'razorpay' ? 'selected' : '' }}>Razorpay</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label text-muted small font-semibold">Search Customer / Order</label>
                    <div class="input-group">
                        <input type="text" name="search" class="form-control bg-white text-dark shadow-sm border-0" placeholder="Order #, name, phone..." value="{{ $search }}">
                        <button type="submit" class="btn btn-gradient">
                            <i class="fa-solid fa-filter"></i> Filter
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Overview KPI Cards -->
    <div class="row g-4 mb-4">
        <!-- Total Orders -->
        <div class="col-xl-3 col-md-6">
            <div class="report-card d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small font-semibold d-block mb-1">Total Orders</span>
                    <h3 class="fw-bold text-light mb-0">{{ number_format($totalOrdersCount) }}</h3>
                    <small class="text-emerald-400"><i class="fa-solid fa-box me-1"></i> Orders Received</small>
                </div>
                <div class="kpi-icon bg-icon-primary">
                    <i class="fa-solid fa-shopping-bag"></i>
                </div>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="col-xl-3 col-md-6">
            <div class="report-card d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small font-semibold d-block mb-1">Total Revenue / Sales</span>
                    <h3 class="fw-bold text-pink-400 mb-0">₹{{ number_format($totalRevenue, 2) }}</h3>
                    <small class="text-muted"><i class="fa-solid fa-circle-check me-1 text-emerald-400"></i> Excl. Cancelled</small>
                </div>
                <div class="kpi-icon bg-icon-success">
                    <i class="fa-solid fa-indian-rupee-sign"></i>
                </div>
            </div>
        </div>

        <!-- Average Order Value -->
        <div class="col-xl-3 col-md-6">
            <div class="report-card d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small font-semibold d-block mb-1">Average Order Value (AOV)</span>
                    <h3 class="fw-bold text-amber-400 mb-0">₹{{ number_format($avgOrderValue, 2) }}</h3>
                    <small class="text-muted"><i class="fa-solid fa-calculator me-1"></i> Per Order</small>
                </div>
                <div class="kpi-icon bg-icon-warning">
                    <i class="fa-solid fa-chart-pie"></i>
                </div>
            </div>
        </div>

        <!-- Delivered Rate -->
        <div class="col-xl-3 col-md-6">
            <div class="report-card d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small font-semibold d-block mb-1">Completed Deliveries</span>
                    <h3 class="fw-bold text-purple-400 mb-0">{{ number_format($statusCounts['delivered']) }}</h3>
                    <small class="text-muted">Pending: {{ $statusCounts['pending'] }}</small>
                </div>
                <div class="kpi-icon bg-icon-purple">
                    <i class="fa-solid fa-truck-fast"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Status & Payment Breakdown Mini Pills -->
    <div class="row g-3 mb-4">
        <div class="col-md-7">
            <div class="p-3 glass-card d-flex flex-wrap align-items-center justify-content-between gap-2">
                <span class="text-muted font-semibold"><i class="fa-solid fa-bars-progress me-1"></i> Status Breakdown:</span>
                <span class="badge bg-warning text-dark px-3 py-2">Pending: {{ $statusCounts['pending'] }}</span>
                <span class="badge bg-info text-dark px-3 py-2">Processing: {{ $statusCounts['processing'] }}</span>
                <span class="badge bg-primary px-3 py-2">Shipped: {{ $statusCounts['shipped'] }}</span>
                <span class="badge bg-success px-3 py-2">Delivered: {{ $statusCounts['delivered'] }}</span>
                <span class="badge bg-danger px-3 py-2">Cancelled: {{ $statusCounts['cancelled'] }}</span>
            </div>
        </div>

        <div class="col-md-5">
            <div class="p-3 glass-card d-flex flex-wrap align-items-center justify-content-between gap-2">
                <span class="text-muted font-semibold"><i class="fa-solid fa-credit-card me-1"></i> Payment Methods:</span>
                <span class="badge bg-secondary px-3 py-2">COD: {{ $paymentCounts['cod'] }}</span>
                <span class="badge bg-secondary px-3 py-2">Stripe: {{ $paymentCounts['stripe'] }}</span>
                <span class="badge bg-secondary px-3 py-2">Razorpay: {{ $paymentCounts['razorpay'] }}</span>
            </div>
        </div>
    </div>

    <!-- Charts & Analytics Section -->
    <div class="row g-4 mb-5">
        <!-- Sales Trend Line Chart -->
        <div class="col-lg-8">
            <div class="glass-card p-4 h-100">
                <h5 class="fw-bold text-light mb-3">
                    <i class="fa-solid fa-chart-line text-pink-500 me-2"></i> Revenue & Order Trend Over Time
                </h5>
                <canvas id="salesTrendChart" height="280"></canvas>
            </div>
        </div>

        <!-- Top Selling Products -->
        <div class="col-lg-4">
            <div class="glass-card p-4 h-100">
                <h5 class="fw-bold text-light mb-3">
                    <i class="fa-solid fa-crown text-amber-400 me-2"></i> Top Selling Wraps
                </h5>
                @if($topProducts->isEmpty())
                    <p class="text-muted my-4 text-center">No sales data available yet.</p>
                @else
                    <div class="list-group list-group-flush bg-transparent">
                        @foreach($topProducts as $item)
                            <div class="list-group-item bg-transparent text-light border-secondary border-opacity-25 px-0 py-3 d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="fw-bold mb-1 text-light">{{ $item->product_name }}</h6>
                                    <small class="text-muted">Units Sold: <strong class="text-pink-400">{{ $item->total_sold }}</strong></small>
                                </div>
                                <div class="text-end">
                                    <span class="fw-bold text-emerald-400">₹{{ number_format($item->total_sales, 2) }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Comprehensive Orders Data Table -->
    <div class="glass-card p-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <h4 class="fw-bold text-light mb-0">
                <i class="fa-solid fa-receipt text-purple-400 me-2"></i> Orders Report Table
            </h4>
            <span class="text-muted small">Showing {{ $ordersList->firstItem() ?? 0 }} - {{ $ordersList->lastItem() ?? 0 }} of {{ $ordersList->total() }} entries</span>
        </div>

        @if($ordersList->isEmpty())
            <div class="text-center py-5">
                <i class="fa-solid fa-folder-open text-muted fa-3x mb-3"></i>
                <h5 class="text-muted">No orders found matching the filter criteria.</h5>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle">
                    <thead class="table-secondary">
                        <tr>
                            <th>Order #</th>
                            <th>Customer Info</th>
                            <th>Date & Time</th>
                            <th>Items</th>
                            <th>Payment</th>
                            <th>Total Amount</th>
                            <th>Order Status</th>
                            <th class="text-end no-print">Quick Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ordersList as $order)
                            <tr>
                                <td>
                                    <a href="{{ route('orders.show', $order->id) }}" class="fw-bold text-pink-400 text-decoration-none">
                                        {{ $order->order_number }}
                                    </a>
                                </td>
                                <td>
                                    <div class="fw-bold text-light">{{ $order->customer_name }}</div>
                                    <div class="small text-muted"><i class="fa-solid fa-phone me-1"></i>{{ $order->customer_phone }}</div>
                                    <div class="small text-muted"><i class="fa-solid fa-envelope me-1"></i>{{ $order->customer_email }}</div>
                                </td>
                                <td>
                                    <span class="small text-light">{{ $order->created_at->format('d M, Y') }}</span><br>
                                    <span class="small text-muted">{{ $order->created_at->format('h:i A') }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary rounded-pill px-2 py-1">
                                        {{ $order->items->sum('quantity') }} items
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-outline border border-secondary text-light me-1">
                                        {{ strtoupper($order->payment_method) }}
                                    </span>
                                    <span class="badge bg-{{ $order->payment_status == 'paid' ? 'success' : 'warning' }}">
                                        {{ ucfirst($order->payment_status) }}
                                    </span>
                                </td>
                                <td class="fw-bold text-pink-400">
                                    ₹{{ number_format($order->total_amount, 2) }}
                                </td>
                                <td>
                                    @php
                                        $badgeColor = match($order->order_status) {
                                            'delivered' => 'success',
                                            'shipped' => 'primary',
                                            'processing' => 'info text-dark',
                                            'cancelled' => 'danger',
                                            default => 'warning text-dark',
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $badgeColor }} px-3 py-2">
                                        {{ ucfirst($order->order_status) }}
                                    </span>
                                </td>
                                <td class="text-end no-print">
                                    <div class="d-flex align-items-center justify-content-end gap-1">
                                        @if($order->order_status !== 'delivered')
                                            <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="order_status" value="delivered">
                                                <input type="hidden" name="payment_status" value="paid">
                                                <button type="submit" class="btn btn-sm btn-success px-2 py-1" title="Mark as Successful / Delivered">
                                                    <i class="fa-solid fa-circle-check"></i> Complete
                                                </button>
                                            </form>
                                        @endif

                                        @if($order->order_status !== 'cancelled')
                                            <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to cancel order #{{ $order->order_number }}? Product stock will be restored.')">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="order_status" value="cancelled">
                                                <button type="submit" class="btn btn-sm btn-danger px-2 py-1" title="Cancel Order">
                                                    <i class="fa-solid fa-ban"></i> Cancel
                                                </button>
                                            </form>
                                        @endif

                                        <div class="dropdown d-inline-block">
                                            <button class="btn btn-sm btn-outline-custom dropdown-toggle px-2 py-1" type="button" data-bs-toggle="dropdown">
                                                <i class="fa-solid fa-gear"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-dark dropdown-menu-end shadow p-3" style="min-width: 220px;">
                                                <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <label class="form-label small text-muted font-semibold mb-1">Order Status</label>
                                                    <select name="order_status" class="form-select form-select-sm bg-dark text-light border-secondary mb-2">
                                                        <option value="pending" {{ $order->order_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                        <option value="processing" {{ $order->order_status == 'processing' ? 'selected' : '' }}>Processing</option>
                                                        <option value="shipped" {{ $order->order_status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                                        <option value="delivered" {{ $order->order_status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                                        <option value="cancelled" {{ $order->order_status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                                    </select>

                                                    <label class="form-label small text-muted font-semibold mb-1">Payment Status</label>
                                                    <select name="payment_status" class="form-select form-select-sm bg-dark text-light border-secondary mb-3">
                                                        <option value="pending" {{ $order->payment_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                        <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                                                        <option value="failed" {{ $order->payment_status == 'failed' ? 'selected' : '' }}>Failed</option>
                                                    </select>

                                                    <button type="submit" class="btn btn-sm btn-gradient w-100">Save Changes</button>
                                                </form>
                                            </div>
                                        </div>
                                        <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-outline-custom px-2 py-1" title="View Order Receipt">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4 no-print">
                {{ $ordersList->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    function toggleCustomDates() {
        const select = document.getElementById('date_range_select');
        const customFields = document.querySelectorAll('.custom-date-fields');
        if (select.value === 'custom') {
            customFields.forEach(el => el.style.display = 'block');
        } else {
            customFields.forEach(el => el.style.display = 'none');
        }
    }

    // Initialize Chart.js Chart
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('salesTrendChart').getContext('2d');
        const dates = @json($chartDates);
        const revenues = @json($chartRevenues);
        const orderCounts = @json($chartOrderCounts);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: dates.length > 0 ? dates : ['No Data'],
                datasets: [
                    {
                        label: 'Total Sales Revenue (₹)',
                        data: revenues.length > 0 ? revenues : [0],
                        borderColor: '#ec4899',
                        backgroundColor: 'rgba(236, 72, 153, 0.15)',
                        fill: true,
                        tension: 0.4,
                        borderWidth: 3,
                        yAxisID: 'y',
                    },
                    {
                        label: 'Orders Count',
                        data: orderCounts.length > 0 ? orderCounts : [0],
                        borderColor: '#8b5cf6',
                        backgroundColor: 'rgba(139, 92, 246, 0.15)',
                        fill: false,
                        tension: 0.4,
                        borderWidth: 2,
                        borderDash: [5, 5],
                        yAxisID: 'y1',
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            color: '#94a3b8',
                            font: { family: 'Plus Jakarta Sans', size: 12 }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { color: 'rgba(255, 255, 255, 0.05)' },
                        ticks: { color: '#94a3b8' }
                    },
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        grid: { color: 'rgba(255, 255, 255, 0.05)' },
                        ticks: { color: '#f472b6' }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        grid: { drawOnChartArea: false },
                        ticks: { color: '#c084fc' }
                    }
                }
            }
        });
    });
</script>
@endsection
