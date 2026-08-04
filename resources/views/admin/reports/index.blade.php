@extends('layouts.store')

@section('title', 'Sales & Order Reports | Admin - Gifts and Wraps')

@push('styles')
<style>
    .admin-card-luxury {
        background: #ffffff !important;
        color: #0f172a !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 24px !important;
        padding: 24px !important;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05) !important;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .hero-banner-admin {
        background: linear-gradient(135deg, rgba(92, 24, 48, 0.92) 0%, rgba(142, 42, 78, 0.92) 100%), url('https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=1600&q=80');
        background-size: cover;
        background-position: center;
        border-radius: 28px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 15px 35px rgba(142, 42, 78, 0.2);
    }

    .kpi-icon-luxury {
        width: 56px;
        height: 56px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
    }

    .kpi-icon-rose { background: #fdf2f8; color: #8e2a4e; }
    .kpi-icon-emerald { background: #ecfdf5; color: #10b981; }
    .kpi-icon-amber { background: #fffbeb; color: #f59e0b; }
    .kpi-icon-purple { background: #f3e8ff; color: #8b5cf6; }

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
        padding: 16px 20px;
        vertical-align: middle;
    }

    @media print {
        header, footer, .navbar, .no-print, .btn, .pagination {
            display: none !important;
        }
        body {
            background: #ffffff !important;
            color: #000000 !important;
        }
        .admin-card-luxury, .hero-banner-admin {
            background: #ffffff !important;
            color: #000000 !important;
            border: 1px solid #cbd5e1 !important;
            box-shadow: none !important;
        }
        .table-luxury-admin thead th {
            background: #1e293b !important;
            color: #ffffff !important;
        }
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
                        <i class="fa-solid fa-chart-line text-amber-300 me-1"></i> Analytics Console
                    </span>
                    <h1 class="text-3xl lg:text-4xl font-extrabold mb-2 text-white">Sales & Performance Reports</h1>
                    <p class="text-pink-100 font-medium mb-0 max-w-2xl">
                        Comprehensive store analytics, revenue trends, top-selling luxury gifts, order fulfillment statistics, and financial performance.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0 no-print">
                    <div class="d-flex flex-wrap justify-content-lg-end gap-2">
                        <button onclick="window.print()" class="btn btn-light rounded-full px-4 py-3 font-bold shadow-md text-slate-800 border-0">
                            <i class="fa-solid fa-print me-2 text-slate-600"></i> Print Report
                        </button>
                        <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-custom rounded-full px-4 py-3 font-bold text-white">
                            <i class="fa-solid fa-rotate me-2"></i> Reset Filters
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Control Box -->
        <div class="admin-card-luxury p-4 mb-4 no-print">
            <form action="{{ route('admin.reports.index') }}" method="GET">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label text-slate-500 text-xs font-extrabold uppercase">Date Range</label>
                        <select name="date_range" id="date_range_select" class="form-select border-slate-200 py-2.5 rounded-xl font-medium text-slate-900" onchange="toggleCustomDates()">
                            <option value="all" {{ $dateRange == 'all' ? 'selected' : '' }}>All Time</option>
                            <option value="today" {{ $dateRange == 'today' ? 'selected' : '' }}>Today</option>
                            <option value="this_week" {{ $dateRange == 'this_week' ? 'selected' : '' }}>This Week</option>
                            <option value="this_month" {{ $dateRange == 'this_month' ? 'selected' : '' }}>This Month</option>
                            <option value="this_year" {{ $dateRange == 'this_year' ? 'selected' : '' }}>This Year</option>
                            <option value="custom" {{ $dateRange == 'custom' ? 'selected' : '' }}>Custom Range</option>
                        </select>
                    </div>

                    <div class="col-md-2 custom-date-fields" style="{{ $dateRange == 'custom' ? '' : 'display:none;' }}">
                        <label class="form-label text-slate-500 text-xs font-extrabold uppercase">Start Date</label>
                        <input type="date" name="start_date" class="form-control border-slate-200 py-2.5 rounded-xl font-medium text-slate-900" value="{{ request('start_date') }}">
                    </div>

                    <div class="col-md-2 custom-date-fields" style="{{ $dateRange == 'custom' ? '' : 'display:none;' }}">
                        <label class="form-label text-slate-500 text-xs font-extrabold uppercase">End Date</label>
                        <input type="date" name="end_date" class="form-control border-slate-200 py-2.5 rounded-xl font-medium text-slate-900" value="{{ request('end_date') }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label text-slate-500 text-xs font-extrabold uppercase">Order Status</label>
                        <select name="status" class="form-select border-slate-200 py-2.5 rounded-xl font-medium text-slate-900">
                            <option value="all" {{ $statusFilter == 'all' ? 'selected' : '' }}>All Statuses</option>
                            <option value="pending" {{ $statusFilter == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processing" {{ $statusFilter == 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="shipped" {{ $statusFilter == 'shipped' ? 'selected' : '' }}>Shipped</option>
                            <option value="delivered" {{ $statusFilter == 'delivered' ? 'selected' : '' }}>Delivered</option>
                            <option value="cancelled" {{ $statusFilter == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label text-slate-500 text-xs font-extrabold uppercase">Payment Method</label>
                        <select name="payment_method" class="form-select border-slate-200 py-2.5 rounded-xl font-medium text-slate-900">
                            <option value="all" {{ $paymentMethodFilter == 'all' ? 'selected' : '' }}>All Methods</option>
                            <option value="cod" {{ $paymentMethodFilter == 'cod' ? 'selected' : '' }}>Cash on Delivery (COD)</option>
                            <option value="stripe" {{ $paymentMethodFilter == 'stripe' ? 'selected' : '' }}>Stripe</option>
                            <option value="razorpay" {{ $paymentMethodFilter == 'razorpay' ? 'selected' : '' }}>Razorpay</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label text-slate-500 text-xs font-extrabold uppercase">Search Customer / Order</label>
                        <div class="input-group">
                            <input type="text" name="search" class="form-control border-slate-200 py-2.5 rounded-l-xl font-medium text-slate-900" placeholder="Order #, name, phone..." value="{{ $search }}">
                            <button type="submit" class="btn btn-gradient rounded-r-xl px-4 font-bold">
                                <i class="fa-solid fa-filter me-1"></i> Filter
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
                <div class="admin-card-luxury d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-slate-500 text-xs font-extrabold uppercase d-block mb-1">Total Orders</span>
                        <h2 class="font-black text-slate-900 mb-0">{{ number_format($totalOrdersCount) }}</h2>
                        <span class="text-emerald-600 font-bold text-xs"><i class="fa-solid fa-box me-1"></i> Received Orders</span>
                    </div>
                    <div class="kpi-icon-luxury kpi-icon-rose">
                        <i class="fa-solid fa-shopping-bag"></i>
                    </div>
                </div>
            </div>

            <!-- Total Revenue -->
            <div class="col-xl-3 col-md-6">
                <div class="admin-card-luxury d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-slate-500 text-xs font-extrabold uppercase d-block mb-1">Total Revenue</span>
                        <h2 class="font-black mb-0" style="color: #8e2a4e;">₹{{ number_format($totalRevenue, 2) }}</h2>
                        <span class="text-emerald-600 font-bold text-xs"><i class="fa-solid fa-circle-check me-1"></i> Net Sales</span>
                    </div>
                    <div class="kpi-icon-luxury kpi-icon-emerald">
                        <i class="fa-solid fa-indian-rupee-sign"></i>
                    </div>
                </div>
            </div>

            <!-- AOV -->
            <div class="col-xl-3 col-md-6">
                <div class="admin-card-luxury d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-slate-500 text-xs font-extrabold uppercase d-block mb-1">Average Order Value</span>
                        <h2 class="font-black text-amber-600 mb-0">₹{{ number_format($avgOrderValue, 2) }}</h2>
                        <span class="text-slate-400 font-bold text-xs"><i class="fa-solid fa-calculator me-1"></i> Per Order Avg</span>
                    </div>
                    <div class="kpi-icon-luxury kpi-icon-amber">
                        <i class="fa-solid fa-chart-pie"></i>
                    </div>
                </div>
            </div>

            <!-- Delivered Rate -->
            <div class="col-xl-3 col-md-6">
                <div class="admin-card-luxury d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-slate-500 text-xs font-extrabold uppercase d-block mb-1">Completed Deliveries</span>
                        <h2 class="font-black text-purple-700 mb-0">{{ number_format($statusCounts['delivered']) }}</h2>
                        <span class="text-slate-500 font-bold text-xs">Pending: {{ $statusCounts['pending'] }}</span>
                    </div>
                    <div class="kpi-icon-luxury kpi-icon-purple">
                        <i class="fa-solid fa-truck-fast"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status & Payment Method Badges Bar -->
        <div class="row g-3 mb-4 no-print">
            <div class="col-md-7">
                <div class="admin-card-luxury py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <span class="text-slate-700 font-bold text-sm"><i class="fa-solid fa-bars-progress me-1 text-slate-400"></i> Statuses:</span>
                    <span class="badge bg-amber-100 text-amber-900 font-bold px-3 py-1.5 rounded-full text-xs">Pending: {{ $statusCounts['pending'] }}</span>
                    <span class="badge bg-blue-100 text-blue-900 font-bold px-3 py-1.5 rounded-full text-xs">Processing: {{ $statusCounts['processing'] }}</span>
                    <span class="badge bg-indigo-100 text-indigo-900 font-bold px-3 py-1.5 rounded-full text-xs">Shipped: {{ $statusCounts['shipped'] }}</span>
                    <span class="badge bg-emerald-100 text-emerald-900 font-bold px-3 py-1.5 rounded-full text-xs">Delivered: {{ $statusCounts['delivered'] }}</span>
                    <span class="badge bg-rose-100 text-rose-900 font-bold px-3 py-1.5 rounded-full text-xs">Cancelled: {{ $statusCounts['cancelled'] }}</span>
                </div>
            </div>

            <div class="col-md-5">
                <div class="admin-card-luxury py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <span class="text-slate-700 font-bold text-sm"><i class="fa-solid fa-credit-card me-1 text-slate-400"></i> Payments:</span>
                    <span class="badge bg-slate-100 text-slate-800 font-bold px-3 py-1.5 rounded-full text-xs">COD: {{ $paymentCounts['cod'] }}</span>
                    <span class="badge bg-slate-100 text-slate-800 font-bold px-3 py-1.5 rounded-full text-xs">Stripe: {{ $paymentCounts['stripe'] }}</span>
                    <span class="badge bg-slate-100 text-slate-800 font-bold px-3 py-1.5 rounded-full text-xs">Razorpay: {{ $paymentCounts['razorpay'] }}</span>
                </div>
            </div>
        </div>

        <!-- Analytics Chart & Top Products -->
        <div class="row g-4 mb-5 no-print">
            <!-- Line Chart -->
            <div class="col-lg-8">
                <div class="admin-card-luxury p-4 h-100">
                    <h5 class="font-extrabold text-slate-900 mb-3">
                        <i class="fa-solid fa-chart-line me-2 text-pink-700"></i> Sales Revenue & Order Trend
                    </h5>
                    <div style="height: 300px; position: relative;">
                        <canvas id="salesTrendChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Top Selling Products -->
            <div class="col-lg-4">
                <div class="admin-card-luxury p-4 h-100">
                    <h5 class="font-extrabold text-slate-900 mb-3">
                        <i class="fa-solid fa-crown me-2 text-amber-500"></i> Top Selling Items
                    </h5>
                    @if($topProducts->isEmpty())
                        <p class="text-slate-400 my-4 text-center font-medium">No sales data available yet.</p>
                    @else
                        <div class="list-group list-group-flush">
                            @foreach($topProducts as $item)
                                <div class="list-group-item bg-transparent px-0 py-3 border-slate-100 d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="font-bold text-slate-900 mb-0.5">{{ $item->product_name }}</h6>
                                        <span class="text-slate-400 font-medium text-xs">Sold: <strong class="text-pink-700">{{ $item->total_sold }}</strong></span>
                                    </div>
                                    <span class="font-extrabold text-emerald-600 text-sm">₹{{ number_format($item->total_sales, 2) }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Detailed Orders Report Table Card -->
        <div class="admin-card-luxury p-0 overflow-hidden">
            <div class="p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 border-bottom border-slate-100">
                <h4 class="font-extrabold text-slate-900 mb-0">
                    <i class="fa-solid fa-receipt me-2 text-purple-600"></i> Detailed Orders Table
                </h4>
                <span class="text-slate-500 font-medium text-sm">Showing {{ $ordersList->firstItem() ?? 0 }} - {{ $ordersList->lastItem() ?? 0 }} of {{ $ordersList->total() }} entries</span>
            </div>

            @if($ordersList->isEmpty())
                <div class="text-center py-5 p-4">
                    <i class="fa-solid fa-folder-open text-slate-300 display-4 mb-3"></i>
                    <h5 class="text-slate-900 font-bold">No Orders Found</h5>
                    <p class="text-slate-500 font-medium text-sm mb-0">No records match the selected date or filter criteria.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-luxury-admin align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Customer Info</th>
                                <th>Date & Time</th>
                                <th>Items</th>
                                <th>Payment</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th class="text-end no-print">Quick Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ordersList as $order)
                                <tr>
                                    <!-- Order Number -->
                                    <td>
                                        <a href="{{ route('orders.show', $order->id) }}" class="font-extrabold text-pink-800 text-decoration-none hover:text-pink-900">
                                            {{ $order->order_number }}
                                        </a>
                                    </td>

                                    <!-- Customer Info -->
                                    <td>
                                        <div class="font-bold text-slate-900">{{ $order->customer_name }}</div>
                                        <div class="text-slate-500 text-xs font-medium"><i class="fa-solid fa-phone me-1 text-slate-400"></i>{{ $order->customer_phone }}</div>
                                        <div class="text-slate-500 text-xs font-medium"><i class="fa-solid fa-envelope me-1 text-slate-400"></i>{{ $order->customer_email }}</div>
                                    </td>

                                    <!-- Date & Time -->
                                    <td>
                                        <div class="font-bold text-slate-800 text-xs">{{ $order->created_at->format('d M, Y') }}</div>
                                        <div class="text-slate-400 text-xs font-medium">{{ $order->created_at->format('h:i A') }}</div>
                                    </td>

                                    <!-- Items Count -->
                                    <td>
                                        <span class="badge bg-slate-100 text-slate-700 font-bold px-2.5 py-1 rounded-full text-xs">
                                            {{ $order->items->sum('quantity') }} Items
                                        </span>
                                    </td>

                                    <!-- Payment -->
                                    <td>
                                        <span class="badge bg-slate-100 text-slate-700 font-bold px-2.5 py-1 rounded-full text-xs uppercase mb-1 d-inline-block">
                                            {{ strtoupper($order->payment_method) }}
                                        </span>
                                        <br>
                                        @if($order->payment_status == 'paid')
                                            <span class="badge bg-emerald-100 text-emerald-800 font-bold px-2.5 py-0.5 rounded-full text-xs">Paid</span>
                                        @else
                                            <span class="badge bg-amber-100 text-amber-800 font-bold px-2.5 py-0.5 rounded-full text-xs">{{ ucfirst($order->payment_status) }}</span>
                                        @endif
                                    </td>

                                    <!-- Total Amount -->
                                    <td>
                                        <span class="font-extrabold fs-6" style="color: #8e2a4e;">₹{{ number_format($order->total_amount, 2) }}</span>
                                    </td>

                                    <!-- Status -->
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
                                        <span class="badge {{ $statusStyle }} px-3 py-1 rounded-full font-bold text-xs">
                                            {{ ucfirst($order->order_status) }}
                                        </span>
                                    </td>

                                    <!-- Actions -->
                                    <td class="text-end no-print">
                                        <div class="d-flex align-items-center justify-content-end gap-1.5">
                                            @if($order->order_status !== 'delivered')
                                                <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="order_status" value="delivered">
                                                    <input type="hidden" name="payment_status" value="paid">
                                                    <button type="submit" class="btn btn-sm btn-emerald text-white font-bold rounded-full px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 shadow-sm text-xs" title="Mark as Delivered">
                                                        <i class="fa-solid fa-circle-check"></i> Complete
                                                    </button>
                                                </form>
                                            @endif

                                            @if($order->order_status !== 'cancelled')
                                                <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Cancel order #{{ $order->order_number }}?')">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="order_status" value="cancelled">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger font-bold rounded-full px-2.5 py-1 text-xs" title="Cancel Order">
                                                        <i class="fa-solid fa-ban"></i>
                                                    </button>
                                                </form>
                                            @endif

                                            <div class="dropdown d-inline-block">
                                                <button class="btn btn-sm btn-light border border-slate-200 rounded-full px-2 py-1 text-slate-700 text-xs" type="button" data-bs-toggle="dropdown">
                                                    <i class="fa-solid fa-gear"></i>
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-end shadow-xl border border-slate-100 rounded-2xl p-3 mt-1" style="min-width: 220px;">
                                                    <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST">
                                                        @csrf
                                                        @method('PATCH')
                                                        <label class="form-label text-xs font-bold text-slate-500 mb-1">Order Status</label>
                                                        <select name="order_status" class="form-select form-select-sm border-slate-200 rounded-xl mb-2">
                                                            <option value="pending" {{ $order->order_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                            <option value="processing" {{ $order->order_status == 'processing' ? 'selected' : '' }}>Processing</option>
                                                            <option value="shipped" {{ $order->order_status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                                            <option value="delivered" {{ $order->order_status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                                            <option value="cancelled" {{ $order->order_status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                                        </select>

                                                        <label class="form-label text-xs font-bold text-slate-500 mb-1">Payment Status</label>
                                                        <select name="payment_status" class="form-select form-select-sm border-slate-200 rounded-xl mb-3">
                                                            <option value="pending" {{ $order->payment_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                            <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                                                            <option value="failed" {{ $order->payment_status == 'failed' ? 'selected' : '' }}>Failed</option>
                                                        </select>

                                                        <button type="submit" class="btn btn-sm btn-gradient w-100 font-bold rounded-xl py-1.5">Save Changes</button>
                                                    </form>
                                                </div>
                                            </div>

                                            <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-outline-custom rounded-full px-2.5 py-1 font-bold text-xs" title="View Receipt">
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
                <div class="p-4 d-flex justify-content-center border-top border-slate-100 no-print">
                    {{ $ordersList->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>

    </div>
</section>
@endsection

@push('scripts')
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

    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('salesTrendChart')?.getContext('2d');
        if (!ctx) return;

        const dates = @json($chartDates);
        const revenues = @json($chartRevenues);
        const orderCounts = @json($chartOrderCounts);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: dates.length > 0 ? dates : ['No Data'],
                datasets: [
                    {
                        label: 'Total Revenue (₹)',
                        data: revenues.length > 0 ? revenues : [0],
                        borderColor: '#8e2a4e',
                        backgroundColor: 'rgba(142, 42, 78, 0.08)',
                        fill: true,
                        tension: 0.4,
                        borderWidth: 3,
                        yAxisID: 'y',
                    },
                    {
                        label: 'Orders Count',
                        data: orderCounts.length > 0 ? orderCounts : [0],
                        borderColor: '#8b5cf6',
                        backgroundColor: 'rgba(139, 92, 246, 0.08)',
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
                        position: 'top',
                        labels: {
                            color: '#475569',
                            font: { family: 'Plus Jakarta Sans', size: 12, weight: 'bold' }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { color: '#f1f5f9' },
                        ticks: { color: '#64748b', font: { family: 'Plus Jakarta Sans' } }
                    },
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        grid: { color: '#f1f5f9' },
                        ticks: { color: '#8e2a4e', font: { family: 'Plus Jakarta Sans', weight: 'bold' } }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        grid: { drawOnChartArea: false },
                        ticks: { color: '#8b5cf6', font: { family: 'Plus Jakarta Sans' } }
                    }
                }
            }
        });
    });
</script>
@endpush
