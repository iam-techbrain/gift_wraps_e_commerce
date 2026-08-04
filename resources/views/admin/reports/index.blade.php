@extends('admin.admin_master')

@section('title', 'Sales & Order Reports - Admin Panel')

@section('admin')
<div class="container">
    <div class="page-inner">

        {{-- Header & Actions --}}
        <div class="d-flex align-items-center justify-content-between flex-column flex-md-row pt-2 pb-4">
            <div>
                <h3 class="fw-bold mb-1">Sales & Performance Reports</h3>
                <p class="text-muted mb-0 small">
                    Store sales analytics, revenue trends, top-selling products, and order fulfillment statistics.
                </p>
            </div>
            <div class="mt-3 mt-md-0 d-flex gap-2 no-print">
                <button onclick="window.print()" class="btn btn-outline-secondary btn-round">
                    <i class="fas fa-print me-1"></i> Print Report
                </button>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-primary btn-round">
                    <i class="fas fa-boxes me-1"></i> Manage Orders
                </a>
            </div>
        </div>

        {{-- Filter Control Card --}}
        <div class="card card-round shadow-sm mb-4 no-print">
            <div class="card-body">
                <form action="{{ route('admin.reports.index') }}" method="GET">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label text-muted small fw-bold uppercase">Date Range</label>
                            <select name="date_range" id="date_range_select" class="form-select" onchange="toggleCustomDates()">
                                <option value="all" {{ $dateRange == 'all' ? 'selected' : '' }}>All Time</option>
                                <option value="today" {{ $dateRange == 'today' ? 'selected' : '' }}>Today</option>
                                <option value="this_week" {{ $dateRange == 'this_week' ? 'selected' : '' }}>This Week</option>
                                <option value="this_month" {{ $dateRange == 'this_month' ? 'selected' : '' }}>This Month</option>
                                <option value="this_year" {{ $dateRange == 'this_year' ? 'selected' : '' }}>This Year</option>
                                <option value="custom" {{ $dateRange == 'custom' ? 'selected' : '' }}>Custom Range</option>
                            </select>
                        </div>

                        <div class="col-md-2 custom-date-fields" style="{{ $dateRange == 'custom' ? '' : 'display:none;' }}">
                            <label class="form-label text-muted small fw-bold uppercase">Start Date</label>
                            <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                        </div>

                        <div class="col-md-2 custom-date-fields" style="{{ $dateRange == 'custom' ? '' : 'display:none;' }}">
                            <label class="form-label text-muted small fw-bold uppercase">End Date</label>
                            <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                        </div>

                        <div class="col-md-2">
                            <label class="form-label text-muted small fw-bold uppercase">Order Status</label>
                            <select name="status" class="form-select">
                                <option value="all" {{ $statusFilter == 'all' ? 'selected' : '' }}>All Statuses</option>
                                <option value="pending" {{ $statusFilter == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="processing" {{ $statusFilter == 'processing' ? 'selected' : '' }}>Processing</option>
                                <option value="shipped" {{ $statusFilter == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                <option value="delivered" {{ $statusFilter == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                <option value="cancelled" {{ $statusFilter == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label text-muted small fw-bold uppercase">Payment Method</label>
                            <select name="payment_method" class="form-select">
                                <option value="all" {{ $paymentMethodFilter == 'all' ? 'selected' : '' }}>All Methods</option>
                                <option value="cod" {{ $paymentMethodFilter == 'cod' ? 'selected' : '' }}>Cash on Delivery (COD)</option>
                                <option value="stripe" {{ $paymentMethodFilter == 'stripe' ? 'selected' : '' }}>Stripe</option>
                                <option value="razorpay" {{ $paymentMethodFilter == 'razorpay' ? 'selected' : '' }}>Razorpay</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label text-muted small fw-bold uppercase">Search Order / Customer</label>
                            <div class="input-group">
                                <input type="text" name="search" class="form-control" placeholder="Order #, name, phone..." value="{{ $search }}">
                                <button type="submit" class="btn btn-primary fw-bold">
                                    <i class="fas fa-filter me-1"></i> Filter
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Overview KPI Cards --}}
        <div class="row mb-4">
            <div class="col-sm-6 col-md-3 mb-3">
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
                                    <h4 class="card-title text-primary fw-bold">{{ number_format($totalOrdersCount) }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-md-3 mb-3">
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
                                    <p class="card-category text-muted mb-0 fw-bold">Total Revenue</p>
                                    <h4 class="card-title text-success fw-bold">₹{{ number_format($totalRevenue, 2) }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-md-3 mb-3">
                <div class="card card-stats card-round shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-warning bubble-shadow-small">
                                    <i class="fas fa-calculator"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category text-muted mb-0 fw-bold">Avg Order Value</p>
                                    <h4 class="card-title text-warning fw-bold">₹{{ number_format($avgOrderValue, 2) }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-md-3 mb-3">
                <div class="card card-stats card-round shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-info bubble-shadow-small">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category text-muted mb-0 fw-bold">Delivered Orders</p>
                                    <h4 class="card-title text-info fw-bold">{{ number_format($statusCounts['delivered']) }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Analytics Chart & Top Selling Items --}}
        <div class="row mb-4 no-print">
            <div class="col-lg-8 mb-3">
                <div class="card card-round shadow-sm h-100">
                    <div class="card-header bg-white py-3">
                        <h5 class="card-title mb-0 fw-bold">
                            <i class="fas fa-chart-line text-primary me-2"></i> Sales Revenue & Order Trend
                        </h5>
                    </div>
                    <div class="card-body">
                        <div style="height: 300px; position: relative;">
                            <canvas id="salesTrendChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 mb-3">
                <div class="card card-round shadow-sm h-100">
                    <div class="card-header bg-white py-3">
                        <h5 class="card-title mb-0 fw-bold">
                            <i class="fas fa-trophy text-warning me-2"></i> Top Selling Items
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        @if($topProducts->isEmpty())
                            <p class="text-muted text-center py-4 my-0">No sales data available yet.</p>
                        @else
                            <ul class="list-group list-group-flush">
                                @foreach($topProducts as $item)
                                    <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                        <div>
                                            <h6 class="mb-0 fw-bold text-dark">{{ $item->product_name }}</h6>
                                            <small class="text-muted">Sold: <strong>{{ $item->total_sold }}</strong> units</small>
                                        </div>
                                        <span class="badge bg-light text-dark border fs-6 fw-bold">
                                            ₹{{ number_format($item->total_sales, 2) }}
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Detailed Orders Table Card --}}
        <div class="card card-round shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0 fw-bold">
                    <i class="fas fa-list text-primary me-2"></i> Detailed Orders Table
                </h5>
                <span class="text-muted small">Showing {{ $ordersList->firstItem() ?? 0 }} - {{ $ordersList->lastItem() ?? 0 }} of {{ $ordersList->total() }} entries</span>
            </div>

            <div class="card-body p-0">
                @if($ordersList->isEmpty())
                    <div class="text-center py-5">
                        <i class="fas fa-folder-open display-4 text-muted mb-3"></i>
                        <h5 class="fw-bold">No Orders Found</h5>
                        <p class="text-muted small mb-0">No records match the selected date or filter criteria.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer Info</th>
                                    <th>Date & Time</th>
                                    <th>Items</th>
                                    <th>Payment</th>
                                    <th>Total Amount</th>
                                    <th>Status</th>
                                    <th class="text-end no-print">Quick Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($ordersList as $order)
                                    <tr>
                                        <td>
                                            <a href="{{ route('orders.show', $order->id) }}" class="fw-bold text-primary">
                                                #{{ $order->order_number }}
                                            </a>
                                        </td>

                                        <td>
                                            <div class="fw-bold text-dark">{{ $order->customer_name }}</div>
                                            <div class="text-muted small"><i class="fas fa-phone me-1"></i>{{ $order->customer_phone }}</div>
                                        </td>

                                        <td>
                                            <div class="fw-bold text-dark small">{{ $order->created_at->format('d M, Y') }}</div>
                                            <div class="text-muted small">{{ $order->created_at->format('h:i A') }}</div>
                                        </td>

                                        <td>
                                            <span class="badge bg-light text-dark border">
                                                {{ $order->items->sum('quantity') }} Item(s)
                                            </span>
                                        </td>

                                        <td>
                                            <span class="badge bg-light text-dark border mb-1">
                                                {{ strtoupper($order->payment_method ?? 'COD') }}
                                            </span>
                                            <br>
                                            @if($order->payment_status == 'paid')
                                                <span class="badge bg-success">Paid</span>
                                            @else
                                                <span class="badge bg-warning text-dark">{{ ucfirst($order->payment_status) }}</span>
                                            @endif
                                        </td>

                                        <td>
                                            <span class="fw-bold text-dark">₹{{ number_format($order->total_amount, 2) }}</span>
                                        </td>

                                        <td>
                                            @php
                                                $statusClass = match($order->order_status) {
                                                    'delivered' => 'bg-success',
                                                    'shipped' => 'bg-primary',
                                                    'processing' => 'bg-info text-white',
                                                    'cancelled' => 'bg-danger',
                                                    default => 'bg-warning text-dark',
                                                };
                                            @endphp
                                            <span class="badge {{ $statusClass }} px-3 py-1">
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
                                                        <button type="submit" class="btn btn-sm btn-success" title="Mark Complete">
                                                            <i class="fas fa-check"></i>
                                                        </button>
                                                    </form>
                                                @endif

                                                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-outline-secondary" title="View Order">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="p-3 d-flex justify-content-center border-top no-print">
                        {{ $ordersList->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>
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
                        borderColor: '#177dff',
                        backgroundColor: 'rgba(23, 125, 255, 0.08)',
                        fill: true,
                        tension: 0.4,
                        borderWidth: 3,
                        yAxisID: 'y',
                    },
                    {
                        label: 'Orders Count',
                        data: orderCounts.length > 0 ? orderCounts : [0],
                        borderColor: '#5c1830',
                        backgroundColor: 'rgba(92, 24, 48, 0.08)',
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
                        position: 'top'
                    }
                },
                scales: {
                    x: {
                        grid: { color: '#f1f5f9' }
                    },
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        grid: { color: '#f1f5f9' }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        grid: { drawOnChartArea: false }
                    }
                }
            }
        });
    });
</script>
@endpush
