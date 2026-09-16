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

        <div id="orders-app">
            {{-- Status Filter Tabs --}}
            <div class="card card-round shadow-sm mb-4">
                <div class="card-body py-3">
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" 
                                class="btn btn-sm btn-round" 
                                :class="statusFilter === 'all' ? 'btn-primary' : 'btn-outline-secondary'"
                                @click="statusFilter = 'all'; currentPage = 1">
                            All Orders <span class="badge bg-white text-dark ms-1">@{{ orders.length }}</span>
                        </button>
                        <button type="button" 
                                class="btn btn-sm btn-round" 
                                :class="statusFilter === 'pending' ? 'btn-warning text-dark' : 'btn-outline-warning'"
                                @click="statusFilter = 'pending'; currentPage = 1">
                            <i class="fas fa-clock me-1"></i> Pending 
                            <span v-if="statusCounts.pending > 0" class="badge bg-dark text-white ms-1">@{{ statusCounts.pending }}</span>
                        </button>
                        <button type="button" 
                                class="btn btn-sm btn-round" 
                                :class="statusFilter === 'processing' ? 'btn-info text-white' : 'btn-outline-info'"
                                @click="statusFilter = 'processing'; currentPage = 1">
                            <i class="fas fa-spinner me-1"></i> Processing 
                            <span class="badge bg-white text-dark ms-1">@{{ statusCounts.processing }}</span>
                        </button>
                        <button type="button" 
                                class="btn btn-sm btn-round" 
                                :class="statusFilter === 'shipped' ? 'btn-primary' : 'btn-outline-primary'"
                                @click="statusFilter = 'shipped'; currentPage = 1">
                            <i class="fas fa-truck me-1"></i> Shipped 
                            <span class="badge bg-white text-dark ms-1">@{{ statusCounts.shipped }}</span>
                        </button>
                        <button type="button" 
                                class="btn btn-sm btn-round" 
                                :class="statusFilter === 'delivered' ? 'btn-success' : 'btn-outline-success'"
                                @click="statusFilter = 'delivered'; currentPage = 1">
                            <i class="fas fa-check-circle me-1"></i> Delivered 
                            <span class="badge bg-white text-dark ms-1">@{{ statusCounts.delivered }}</span>
                        </button>
                        <button type="button" 
                                class="btn btn-sm btn-round" 
                                :class="statusFilter === 'cancelled' ? 'btn-danger' : 'btn-outline-danger'"
                                @click="statusFilter = 'cancelled'; currentPage = 1">
                            <i class="fas fa-ban me-1"></i> Cancelled 
                            <span class="badge bg-white text-dark ms-1">@{{ statusCounts.cancelled }}</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Live Search & Filter Card --}}
            <div class="card card-round shadow-sm mb-4">
                <div class="card-body">
                    <div class="row g-3 align-items-center">
                        <div class="col-md-5">
                            <div class="input-group">
                                <span class="input-group-text bg-white">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" 
                                       v-model="searchQuery" 
                                       @input="currentPage = 1"
                                       class="form-control border-start-0 ps-0" 
                                       placeholder="Search order #, customer name, phone, email...">
                                <button v-if="searchQuery" 
                                        @click="searchQuery = ''; currentPage = 1" 
                                        class="btn btn-light border border-start-0 text-muted" 
                                        type="button">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <select v-model="paymentStatusFilter" @change="currentPage = 1" class="form-select">
                                <option value="all">All Payment Statuses</option>
                                <option value="pending">Pending Payment</option>
                                <option value="paid">Paid</option>
                                <option value="failed">Failed</option>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <select v-model="paymentMethodFilter" @change="currentPage = 1" class="form-select">
                                <option value="all">All Payment Methods</option>
                                <option value="cod">Cash on Delivery (COD)</option>
                                <option value="razorpay">Razorpay (Online)</option>
                            </select>
                        </div>

                        <div class="col-md-2 text-md-end">
                            <button v-if="hasActiveFilters" 
                                    @click="resetFilters" 
                                    class="btn btn-sm btn-outline-secondary btn-round">
                                <i class="fas fa-times me-1"></i> Clear Filters
                            </button>
                            <span class="text-muted ms-2 small">Total: <strong>@{{ filteredOrders.length }}</strong></span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Orders Data Table --}}
            <div class="card card-round shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0 fw-bold"><i class="fas fa-boxes me-2 text-primary"></i> Orders List</h4>
                    <div class="d-flex align-items-center gap-2">
                        <label class="text-muted small mb-0 text-nowrap">Show:</label>
                        <select v-model.number="perPage" @change="currentPage = 1" class="form-select form-select-sm w-auto">
                            <option :value="10">10</option>
                            <option :value="25">25</option>
                            <option :value="50">50</option>
                        </select>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div v-if="filteredOrders.length === 0" class="text-center py-5">
                        <i class="fas fa-inbox display-4 text-muted mb-3"></i>
                        <h5 class="fw-bold">No Orders Found</h5>
                        <p class="text-muted small">No orders match the selected filters or status.</p>
                    </div>

                    <div v-else class="table-responsive">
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
                                <tr v-for="order in paginatedOrders" :key="order.id">
                                    {{-- Order Number --}}
                                    <td>
                                        <a :href="'/orders/' + order.id" class="fw-bold text-primary">
                                            #@{{ order.order_number }}
                                        </a>
                                        <div class="text-muted small">
                                            <i class="far fa-clock me-1"></i>@{{ formatDate(order.created_at) }}
                                        </div>
                                    </td>

                                    {{-- Customer Details --}}
                                    <td>
                                        <div class="fw-bold text-dark">@{{ order.customer_name }}</div>
                                        <div class="text-muted small">
                                            <i class="fas fa-phone me-1 text-secondary"></i>@{{ order.customer_phone }}
                                        </div>
                                        <div class="text-muted small text-truncate" style="max-width: 250px;" :title="order.shipping_address">
                                            <i class="fas fa-map-marker-alt me-1 text-danger"></i>@{{ order.shipping_address }}
                                        </div>
                                    </td>

                                    {{-- Total Amount --}}
                                    <td>
                                        <div class="fw-bold text-dark fs-6">₹@{{ formatPrice(order.total_amount) }}</div>
                                        <small class="text-muted">@{{ getItemsCount(order) }} item(s)</small>
                                    </td>

                                    {{-- Payment Status --}}
                                    <td>
                                        <span class="badge bg-light text-dark border mb-1">
                                            @{{ (order.payment_method || 'COD').toUpperCase() }}
                                        </span>
                                        <br>
                                        <span v-if="order.payment_status === 'paid'" class="badge bg-success">
                                            <i class="fas fa-check me-1"></i> Paid
                                        </span>
                                        <span v-else class="badge bg-warning text-dark">
                                            <i class="fas fa-clock me-1"></i> @{{ capitalize(order.payment_status) }}
                                        </span>
                                    </td>

                                    {{-- Order Status Badge --}}
                                    <td>
                                        <span class="badge px-3 py-1.5" :class="getOrderStatusBadgeClass(order.order_status)">
                                            @{{ capitalize(order.order_status) }}
                                        </span>
                                    </td>

                                    {{-- Actions --}}
                                    <td class="text-end pe-3">
                                        <div class="d-flex align-items-center justify-content-end gap-1">
                                            {{-- Quick Action: Confirm --}}
                                            <button v-if="order.order_status === 'pending'" 
                                                    @click="changeStatus(order, 'processing')" 
                                                    class="btn btn-sm btn-success" 
                                                    title="Confirm Order">
                                                <i class="fas fa-check me-1"></i> Confirm
                                            </button>

                                            {{-- Quick Action: Ship --}}
                                            <button v-if="order.order_status === 'processing'" 
                                                    @click="changeStatus(order, 'shipped')" 
                                                    class="btn btn-sm btn-primary" 
                                                    title="Ship Order">
                                                <i class="fas fa-truck me-1"></i> Ship
                                            </button>

                                            {{-- Quick Action: Deliver --}}
                                            <button v-if="order.order_status === 'shipped'" 
                                                    @click="changeStatus(order, 'delivered', 'paid')" 
                                                    class="btn btn-sm btn-success" 
                                                    title="Mark Delivered">
                                                <i class="fas fa-check-double me-1"></i> Deliver
                                            </button>

                                            {{-- Quick Action: Cancel --}}
                                            <button v-if="order.order_status !== 'delivered' && order.order_status !== 'cancelled'" 
                                                    @click="promptCancel(order)" 
                                                    class="btn btn-sm btn-outline-danger" 
                                                    title="Cancel Order">
                                                <i class="fas fa-ban"></i>
                                            </button>

                                            {{-- View Details Link --}}
                                            <a :href="'/orders/' + order.id" class="btn btn-sm btn-outline-secondary" title="View Order">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            {{-- Dropdown for Status Override and Delete --}}
                                            <div class="dropdown d-inline-block">
                                                <button class="btn btn-sm btn-light border" type="button" data-bs-toggle="dropdown">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end shadow-sm p-2" style="font-size: 0.85rem; min-width: 170px;">
                                                    <li>
                                                        <label class="form-label text-xs fw-bold text-muted mb-1">Status Override</label>
                                                        <select class="form-select form-select-sm mb-2" 
                                                                :value="order.order_status" 
                                                                @change="changeStatus(order, $event.target.value)">
                                                            <option value="pending">Pending</option>
                                                            <option value="processing">Processing</option>
                                                            <option value="shipped">Shipped</option>
                                                            <option value="delivered">Delivered</option>
                                                            <option value="cancelled">Cancelled</option>
                                                        </select>
                                                    </li>
                                                    <li><hr class="dropdown-divider my-1"></li>
                                                    <li>
                                                        <button type="button" @click="deleteOrder(order)" class="dropdown-item text-danger fw-bold small p-1">
                                                            <i class="fas fa-trash me-2"></i> Delete Order
                                                        </button>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination Controls --}}
                    <div v-if="totalPages > 1" class="d-flex flex-column flex-md-row justify-content-between align-items-center p-3 border-top gap-3">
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
</div>
@endsection

@push('scripts')
<script>
    const { createApp, ref, computed } = Vue;

    createApp({
        setup() {
            const rawOrders = @json($allOrders ?? $orders->items());
            const orders = ref(rawOrders || []);

            const statusFilter = ref('{{ $status ?? "all" }}');
            const searchQuery = ref('{{ $search ?? "" }}');
            const paymentStatusFilter = ref('{{ $paymentStatus ?? "all" }}');
            const paymentMethodFilter = ref('all');
            const perPage = ref(10);
            const currentPage = ref(1);

            const statusCounts = computed(() => {
                return {
                    pending: orders.value.filter(o => o.order_status === 'pending').length,
                    processing: orders.value.filter(o => o.order_status === 'processing').length,
                    shipped: orders.value.filter(o => o.order_status === 'shipped').length,
                    delivered: orders.value.filter(o => o.order_status === 'delivered').length,
                    cancelled: orders.value.filter(o => o.order_status === 'cancelled').length,
                };
            });

            const hasActiveFilters = computed(() => {
                return searchQuery.value !== '' || paymentStatusFilter.value !== 'all' || paymentMethodFilter.value !== 'all' || statusFilter.value !== 'all';
            });

            const resetFilters = () => {
                searchQuery.value = '';
                paymentStatusFilter.value = 'all';
                paymentMethodFilter.value = 'all';
                statusFilter.value = 'all';
                currentPage.value = 1;
            };

            const filteredOrders = computed(() => {
                const query = searchQuery.value.trim().toLowerCase();
                return orders.value.filter(order => {
                    // Status tab filter
                    if (statusFilter.value !== 'all' && order.order_status !== statusFilter.value) {
                        return false;
                    }

                    // Payment status filter
                    if (paymentStatusFilter.value !== 'all' && order.payment_status !== paymentStatusFilter.value) {
                        return false;
                    }

                    // Payment method filter
                    if (paymentMethodFilter.value !== 'all' && (order.payment_method || '').toLowerCase() !== paymentMethodFilter.value) {
                        return false;
                    }

                    // Search match (order_number, customer_name, customer_phone, email, shipping_address)
                    if (query) {
                        const numMatch = (order.order_number || '').toLowerCase().includes(query);
                        const nameMatch = (order.customer_name || '').toLowerCase().includes(query);
                        const phoneMatch = (order.customer_phone || '').toLowerCase().includes(query);
                        const emailMatch = (order.customer_email || '').toLowerCase().includes(query);
                        const addrMatch = (order.shipping_address || '').toLowerCase().includes(query);
                        if (!numMatch && !nameMatch && !phoneMatch && !emailMatch && !addrMatch) return false;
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
                return d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }) + ' • ' + d.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', hour12: true });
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

            // AJAX Update Status
            const changeStatus = (order, newStatus, newPaymentStatus = null) => {
                const payload = { order_status: newStatus };
                if (newPaymentStatus) {
                    payload.payment_status = newPaymentStatus;
                }

                axios.patch(`/admin/orders/${order.id}/update-status`, payload)
                    .then(response => {
                        order.order_status = newStatus;
                        if (newPaymentStatus) {
                            order.payment_status = newPaymentStatus;
                        } else if (newStatus === 'delivered') {
                            order.payment_status = 'paid';
                        }
                        swal({
                            title: 'Status Updated!',
                            text: response.data.message || `Order status changed to ${capitalize(newStatus)}.`,
                            icon: 'success',
                            buttons: false,
                            timer: 1500
                        });
                    })
                    .catch(error => {
                        console.error(error);
                        swal('Error!', 'Failed to update order status.', 'error');
                    });
            };

            const promptCancel = (order) => {
                swal({
                    title: 'Cancel Order?',
                    text: `Are you sure you want to cancel order #${order.order_number}? Stock will be restored.`,
                    icon: 'warning',
                    buttons: {
                        cancel: { visible: true, text: 'No, Keep', className: 'btn btn-secondary btn-round' },
                        confirm: { text: 'Yes, Cancel Order', className: 'btn btn-danger btn-round' }
                    },
                    dangerMode: true
                }).then((confirmed) => {
                    if (confirmed) {
                        changeStatus(order, 'cancelled');
                    }
                });
            };

            const deleteOrder = (order) => {
                swal({
                    title: 'Delete Order Permanently?',
                    text: `Are you sure you want to delete order #${order.order_number}? This cannot be undone.`,
                    icon: 'warning',
                    buttons: {
                        cancel: { visible: true, text: 'Cancel', className: 'btn btn-secondary btn-round' },
                        confirm: { text: 'Yes, Delete Permanently', className: 'btn btn-danger btn-round' }
                    },
                    dangerMode: true
                }).then((confirmed) => {
                    if (confirmed) {
                        axios.delete(`/admin/orders/${order.id}`)
                            .then(response => {
                                orders.value = orders.value.filter(o => o.id !== order.id);
                                swal({
                                    title: 'Order Deleted!',
                                    text: `Order #${order.order_number} has been deleted.`,
                                    icon: 'success',
                                    buttons: false,
                                    timer: 1500
                                });
                            })
                            .catch(error => {
                                console.error(error);
                                swal('Error!', 'Failed to delete order.', 'error');
                            });
                    }
                });
            };

            return {
                orders,
                statusFilter,
                searchQuery,
                paymentStatusFilter,
                paymentMethodFilter,
                perPage,
                currentPage,
                statusCounts,
                hasActiveFilters,
                resetFilters,
                filteredOrders,
                totalPages,
                paginatedOrders,
                visiblePages,
                formatPrice,
                formatDate,
                capitalize,
                getItemsCount,
                getOrderStatusBadgeClass,
                changeStatus,
                promptCancel,
                deleteOrder
            };
        }
    }).mount('#orders-app');
</script>
@endpush
