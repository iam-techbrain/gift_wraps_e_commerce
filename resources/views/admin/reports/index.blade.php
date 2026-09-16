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
                                <option value="all" {{ $statusFilter == 'all' ? 'selected' : '' }}>All Status</option>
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
        {{-- Detailed Orders Table Card with Vue 3 --}}
        <div id="reports-table-app" class="card card-round shadow-sm">
            <div class="card-header bg-white py-3">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <div>
                        <h5 class="card-title mb-0 fw-bold">
                            <i class="fas fa-list text-primary me-2"></i> Detailed Orders Table
                        </h5>
                        <span class="text-muted small">Live filter records, instant search, and 1-click status completion.</span>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <select v-model="statusFilter" @change="currentPage = 1" class="form-select form-select-sm w-auto bg-light">
                            <option value="all">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="processing">Processing</option>
                            <option value="shipped">Shipped</option>
                            <option value="delivered">Delivered</option>
                            <option value="cancelled">Cancelled</option>
                        </select>

                        <select v-model="paymentMethodFilter" @change="currentPage = 1" class="form-select form-select-sm w-auto bg-light">
                            <option value="all">All Methods</option>
                            <option value="cod">COD</option>
                            <option value="razorpay">Razorpay</option>
                        </select>
                    </div>
                </div>

                {{-- Live Search Toolbar --}}
                <div class="row g-2 mt-2 align-items-center no-print">
                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" 
                                   v-model="searchQuery" 
                                   @input="currentPage = 1" 
                                   class="form-control border-start-0 ps-0 bg-light" 
                                   placeholder="Search table by order #, customer name, phone...">
                            <button v-if="searchQuery" 
                                    @click="searchQuery = ''; currentPage = 1" 
                                    class="btn btn-light border border-start-0 text-muted" 
                                    type="button">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>

                    <div class="col-md-6 d-flex justify-content-md-end align-items-center gap-2">
                        <label class="text-muted small mb-0 text-nowrap">Show:</label>
                        <select v-model.number="perPage" @change="currentPage = 1" class="form-select form-select-sm w-auto">
                            <option :value="10">10</option>
                            <option :value="25">25</option>
                            <option :value="50">50</option>
                        </select>
                        <span class="text-muted small ms-2">Total: <strong>@{{ filteredOrders.length }}</strong></span>
                    </div>
                </div>
            </div>

            <div class="card-body p-0">
                <div v-if="filteredOrders.length === 0" class="text-center py-5">
                    <i class="fas fa-folder-open display-4 text-muted mb-3"></i>
                    <h5 class="fw-bold">No Orders Found</h5>
                    <p class="text-muted small mb-0">No records match the selected date or filter criteria.</p>
                </div>

                <div v-else class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3" style="width: 120px;">Order #</th>
                                <th>Customer Info</th>
                                <th>Date & Time</th>
                                <th>Items</th>
                                <th>Payment</th>
                                <th>Total Amount</th>
                                <th>Status</th>
                                <th class="text-end pe-3 no-print">Quick Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="order in paginatedOrders" :key="order.id">
                                <td class="ps-3">
                                    <a :href="'/orders/' + order.id" class="fw-bold text-primary">
                                        #@{{ order.order_number }}
                                    </a>
                                </td>

                                <td>
                                    <div class="fw-bold text-dark">@{{ order.customer_name }}</div>
                                    <div class="text-muted small"><i class="fas fa-phone me-1 text-secondary"></i>@{{ order.customer_phone }}</div>
                                </td>

                                <td>
                                    <div class="fw-bold text-dark small">@{{ formatDate(order.created_at) }}</div>
                                    <div class="text-muted small">@{{ formatTime(order.created_at) }}</div>
                                </td>

                                <td>
                                    <span class="badge bg-light text-dark border">
                                        @{{ getItemsCount(order) }} Item(s)
                                    </span>
                                </td>

                                <td>
                                    <span class="badge bg-light text-dark border mb-1">
                                        @{{ (order.payment_method || 'COD').toUpperCase() }}
                                    </span>
                                    <br>
                                    <span v-if="order.payment_status === 'paid'" class="badge bg-success">Paid</span>
                                    <span v-else class="badge bg-warning text-dark">@{{ capitalize(order.payment_status) }}</span>
                                </td>

                                <td>
                                    <span class="fw-bold text-dark fs-6">₹@{{ formatPrice(order.total_amount) }}</span>
                                </td>

                                <td>
                                    <span class="badge px-3 py-1" :class="getOrderStatusBadgeClass(order.order_status)">
                                        @{{ capitalize(order.order_status) }}
                                    </span>
                                </td>

                                <td class="text-end pe-3 no-print">
                                    <div class="d-flex align-items-center justify-content-end gap-1">
                                        <button v-if="order.order_status !== 'delivered'" 
                                                @click="markComplete(order)" 
                                                class="btn btn-sm btn-success" 
                                                title="Mark Complete / Delivered">
                                            <i class="fas fa-check me-1"></i> Deliver
                                        </button>

                                        <a :href="'/orders/' + order.id" class="btn btn-sm btn-outline-secondary" title="View Order">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- Pagination Controls --}}
                <div v-if="totalPages > 1" class="d-flex flex-column flex-md-row justify-content-between align-items-center p-3 border-top gap-3 no-print">
                    <span class="text-muted small">
                        Showing @{{ (currentPage - 1) * perPage + 1 }} to @{{ Math.min(currentPage * perPage, filteredOrders.length) }} of @{{ filteredOrders.length }} orders
                    </span>

                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item" :class="{ disabled: currentPage === 1 }">
                            <button class="page-link" @click="currentPage--">&laquo; Prev</button>
                        </li>
                        <li v-for="page in visiblePages" 
                            :key="page" 
                            class="page-item" 
                            :class="{ active: currentPage === page, disabled: page === '...' }">
                            <button class="page-link" @click="page !== '...' ? currentPage = page : null">@{{ page }}</button>
                        </li>
                        <li class="page-item" :class="{ disabled: currentPage === totalPages }">
                            <button class="page-link" @click="currentPage++">Next &raquo;</button>
                        </li>
                    </ul>
                </div>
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

    // Mount Vue 3 on Detailed Orders Table
    const { createApp, ref, computed } = Vue;

    createApp({
        setup() {
            const rawOrders = @json($allReportOrders ?? $ordersList->items());
            const orders = ref(rawOrders || []);

            const searchQuery = ref('');
            const statusFilter = ref('all');
            const paymentMethodFilter = ref('all');
            const perPage = ref(10);
            const currentPage = ref(1);

            const filteredOrders = computed(() => {
                const query = searchQuery.value.trim().toLowerCase();
                return orders.value.filter(o => {
                    if (statusFilter.value !== 'all' && o.order_status !== statusFilter.value) return false;
                    if (paymentMethodFilter.value !== 'all' && (o.payment_method || '').toLowerCase() !== paymentMethodFilter.value) return false;

                    if (query) {
                        const numMatch = (o.order_number || '').toLowerCase().includes(query);
                        const nameMatch = (o.customer_name || '').toLowerCase().includes(query);
                        const phoneMatch = (o.customer_phone || '').toLowerCase().includes(query);
                        if (!numMatch && !nameMatch && !phoneMatch) return false;
                    }
                    return true;
                });
            });

            const totalPages = computed(() => {
                return Math.ceil(filteredOrders.value.length / perPage.value) || 1;
            });

            const paginatedOrders = computed(() => {
                const start = (currentPage.value - 1) * perPage.value;
                return filteredOrders.value.slice(start, start + perPage.value);
            });

            const visiblePages = computed(() => {
                const total = totalPages.value;
                const current = currentPage.value;
                const pages = [];
                if (total <= 7) {
                    for (let i = 1; i <= total; i++) pages.push(i);
                } else {
                    pages.push(1);
                    if (current > 3) pages.push('...');
                    const start = Math.max(2, current - 1);
                    const end = Math.min(total - 1, current + 1);
                    for (let i = start; i <= end; i++) pages.push(i);
                    if (current < total - 2) pages.push('...');
                    pages.push(total);
                }
                return pages;
            });

            const formatPrice = (amount) => {
                const num = parseFloat(amount);
                return isNaN(num) ? '0.00' : num.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            };

            const formatDate = (dateStr) => {
                if (!dateStr) return '';
                const d = new Date(dateStr);
                return d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
            };

            const formatTime = (dateStr) => {
                if (!dateStr) return '';
                const d = new Date(dateStr);
                return d.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', hour12: true });
            };

            const capitalize = (str) => {
                if (!str) return '';
                return str.charAt(0).toUpperCase() + str.slice(1);
            };

            const getItemsCount = (order) => {
                if (!order.items || !Array.isArray(order.items)) return 1;
                return order.items.reduce((sum, item) => sum + (parseInt(item.quantity) || 1), 0);
            };

            const getOrderStatusBadgeClass = (status) => {
                switch (status) {
                    case 'delivered': return 'bg-success';
                    case 'shipped': return 'bg-primary';
                    case 'processing': return 'bg-info text-white';
                    case 'cancelled': return 'bg-danger';
                    default: return 'bg-warning text-dark';
                }
            };

            const markComplete = (order) => {
                swal({
                    title: 'Mark Order as Delivered?',
                    text: `Order #${order.order_number} will be marked as Delivered and Paid.`,
                    icon: 'info',
                    buttons: {
                        cancel: { visible: true, text: 'Cancel', className: 'btn btn-secondary btn-round' },
                        confirm: { text: 'Yes, Mark Delivered', className: 'btn btn-success btn-round' }
                    }
                }).then((confirmed) => {
                    if (confirmed) {
                        axios.patch(`/admin/orders/${order.id}/status`, {
                            order_status: 'delivered',
                            payment_status: 'paid'
                        })
                        .then(response => {
                            order.order_status = 'delivered';
                            order.payment_status = 'paid';
                            swal({
                                title: 'Order Completed!',
                                text: `Order #${order.order_number} is marked as Delivered.`,
                                icon: 'success',
                                buttons: false,
                                timer: 1500
                            });
                        })
                        .catch(error => {
                            console.error(error);
                            swal('Error!', 'Failed to update order status.', 'error');
                        });
                    }
                });
            };

            return {
                orders,
                searchQuery,
                statusFilter,
                paymentMethodFilter,
                perPage,
                currentPage,
                filteredOrders,
                totalPages,
                paginatedOrders,
                visiblePages,
                formatPrice,
                formatDate,
                formatTime,
                capitalize,
                getItemsCount,
                getOrderStatusBadgeClass,
                markComplete
            };
        }
    }).mount('#reports-table-app');
</script>
@endpush
