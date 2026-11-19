@extends('admin.admin_master')

@section('title', 'Customer Shopping Carts - Admin Panel')

@section('admin')
<div class="container">
    <div class="page-inner">

        {{-- Page Header --}}
        <div class="d-flex align-items-center justify-content-between flex-column flex-md-row pt-2 pb-4">
            <div>
                <h3 class="fw-bold mb-1">
                    <i class="fas fa-shopping-bag text-primary me-2"></i>Customer Shopping Carts
                </h3>
                <p class="text-muted mb-0 small">
                    Live monitoring of customer gift bags, active shopping sessions, and potential orders in progress.
                </p>
            </div>
            <div class="mt-3 mt-md-0 d-flex gap-2">
                <form action="{{ route('admin.cart.clear-guests') }}" method="POST" onsubmit="return confirm('Clean up guest carts older than 15 days?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-secondary btn-round btn-sm">
                        <i class="fas fa-broom me-1"></i> Clear Old Inactive Guests
                    </button>
                </form>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-primary btn-round btn-sm">
                    <i class="fas fa-boxes me-1"></i> Manage Confirmed Orders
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

        {{-- Top Summary Stats Cards --}}
        <div class="row g-3 mb-4">
            <!-- 1. Total Items in Carts -->
            <div class="col-sm-6 col-lg-3">
                <div class="card card-stats card-round shadow-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-primary bubble-shadow-small">
                                    <i class="fas fa-gifts"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category text-muted mb-0">Total Gifts in Carts</p>
                                    <h4 class="card-title fw-bold mb-0">{{ number_format($stats['total_items']) }}</h4>
                                    <small class="text-muted font-weight-bold">({{ $stats['total_records'] }} line items)</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Potential Cart Revenue -->
            <div class="col-sm-6 col-lg-3">
                <div class="card card-stats card-round shadow-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-success bubble-shadow-small">
                                    <i class="fas fa-indian-rupee-sign"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category text-muted mb-0">Potential Revenue</p>
                                    <h4 class="card-title fw-bold text-success mb-0">₹{{ number_format($stats['total_value'], 2) }}</h4>
                                    <small class="text-muted font-weight-bold">Active in bags</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Registered Customer Carts -->
            <div class="col-sm-6 col-lg-3">
                <div class="card card-stats card-round shadow-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-secondary bubble-shadow-small">
                                    <i class="fas fa-user-check"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category text-muted mb-0">Verified Accounts</p>
                                    <h4 class="card-title fw-bold text-primary mb-0">{{ $stats['registered_count'] }}</h4>
                                    <small class="text-muted font-weight-bold">{{ $stats['unique_registered_users'] }} registered customers</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4. Guest Visitor Carts -->
            <div class="col-sm-6 col-lg-3">
                <div class="card card-stats card-round shadow-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-warning bubble-shadow-small">
                                    <i class="fas fa-globe"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category text-muted mb-0">Guest Shoppers</p>
                                    <h4 class="card-title fw-bold text-warning mb-0">{{ $stats['guest_count'] }}</h4>
                                    <small class="text-muted font-weight-bold">{{ $stats['unique_guest_sessions'] }} anonymous sessions</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Filter Tabs & Search Controls --}}
        <div class="card card-round shadow-sm mb-4">
            <div class="card-body py-3">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <!-- Filter Tabs -->
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('admin.cart.index', ['type' => 'all', 'search' => $search]) }}" 
                           class="btn btn-sm btn-round {{ $filterType === 'all' ? 'btn-primary' : 'btn-outline-secondary' }}">
                            All Carts <span class="badge bg-white text-dark ms-1">{{ $stats['total_records'] }}</span>
                        </a>
                        <a href="{{ route('admin.cart.index', ['type' => 'registered', 'search' => $search]) }}" 
                           class="btn btn-sm btn-round {{ $filterType === 'registered' ? 'btn-success' : 'btn-outline-success' }}">
                            <i class="fas fa-user-check me-1"></i> Verified Customers 
                            <span class="badge bg-white text-dark ms-1">{{ $stats['registered_count'] }}</span>
                        </a>
                        <a href="{{ route('admin.cart.index', ['type' => 'guest', 'search' => $search]) }}" 
                           class="btn btn-sm btn-round {{ $filterType === 'guest' ? 'btn-warning text-dark' : 'btn-outline-warning' }}">
                            <i class="fas fa-globe me-1"></i> Guest Shoppers 
                            <span class="badge bg-white text-dark ms-1">{{ $stats['guest_count'] }}</span>
                        </a>
                    </div>

                    <!-- Search Form -->
                    <form action="{{ route('admin.cart.index') }}" method="GET" class="d-flex gap-2">
                        <input type="hidden" name="type" value="{{ $filterType }}">
                        <div class="input-group input-group-sm" style="max-width: 320px;">
                            <input type="text" 
                                   name="search" 
                                   class="form-control rounded-start-pill ps-3" 
                                   placeholder="Search customer, product..." 
                                   value="{{ $search }}">
                            <button class="btn btn-primary rounded-end-pill px-3" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                        @if($search)
                            <a href="{{ route('admin.cart.index', ['type' => $filterType]) }}" class="btn btn-sm btn-outline-danger rounded-pill px-2.5 d-flex align-items-center" title="Clear Search">
                                <i class="fas fa-times"></i>
                            </a>
                        @endif
                    </form>
                </div>
            </div>
        </div>

        {{-- Main Cart Items Table --}}
        <div class="card card-round shadow-sm">
            <div class="card-header d-flex align-items-center justify-content-between py-3">
                <div class="card-title fw-bold fs-6 mb-0">
                    Active Items in Carts ({{ $cartItems->total() }})
                </div>
                <div class="small text-muted">
                    Showing {{ $cartItems->firstItem() ?? 0 }} to {{ $cartItems->lastItem() ?? 0 }} of {{ $cartItems->total() }} items
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-uppercase small text-muted font-weight-bold">
                            <tr>
                                <th style="width: 250px;">Customer Profile</th>
                                <th style="width: 320px;">Gift / Product</th>
                                <th class="text-center" style="width: 110px;">Quantity</th>
                                <th class="text-end" style="width: 140px;">Item Subtotal</th>
                                <th>Custom Note / Greeting</th>
                                <th style="width: 160px;">Added / Updated</th>
                                <th class="text-center" style="width: 90px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($cartItems as $item)
                                @php
                                    $product = $item->product;
                                    $unitPrice = $product ? $product->effective_price : 0;
                                    $subtotal = $unitPrice * $item->quantity;
                                    $isRegistered = !empty($item->user_id);
                                    $user = $item->user;
                                @endphp
                                <tr>
                                    {{-- Customer Profile & Identification --}}
                                    <td>
                                        @if($isRegistered && $user)
                                            {{-- Registered Customer Card --}}
                                            <div class="d-flex align-items-start gap-2.5">
                                                <div class="avatar avatar-sm shrink-0 mt-0.5">
                                                    @if($user->profile_photo)
                                                        <img src="{{ Str::startsWith($user->profile_photo, ['http', 'https']) ? $user->profile_photo : asset($user->profile_photo) }}" 
                                                             alt="{{ $user->name }}" 
                                                             class="avatar-img rounded-circle border">
                                                    @else
                                                        <span class="avatar-title rounded-circle bg-success-light text-success fw-bold">
                                                            {{ strtoupper(substr($user->name, 0, 2)) }}
                                                        </span>
                                                    @endif
                                                </div>
                                                <div class="overflow-hidden">
                                                    <div class="d-flex align-items-center gap-1.5 mb-1">
                                                        <span class="badge badge-success rounded-pill px-2 py-0.5" style="font-size: 10px; font-weight: 700;">
                                                            <i class="fas fa-user-check me-1"></i> Verified Account
                                                        </span>
                                                        <span class="badge badge-light border text-muted" style="font-size: 9.5px;">#ID-{{ $user->id }}</span>
                                                    </div>
                                                    <div class="fw-bold text-dark text-truncate" title="{{ $user->name }}" style="font-size: 13.5px;">
                                                        {{ $user->name }}
                                                    </div>
                                                    <div class="small text-muted text-truncate" style="font-size: 11.5px;">
                                                        <i class="far fa-envelope me-1 text-primary"></i>{{ $user->email }}
                                                    </div>
                                                    @if($user->phone)
                                                        <div class="small text-muted text-truncate" style="font-size: 11.5px;">
                                                            <i class="fas fa-phone-alt me-1 text-success"></i>{{ $user->phone }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @else
                                            {{-- Guest Visitor Card --}}
                                            <div class="d-flex align-items-start gap-2.5">
                                                <div class="avatar avatar-sm shrink-0 mt-0.5">
                                                    <span class="avatar-title rounded-circle bg-warning-light text-warning fw-bold">
                                                        <i class="fas fa-globe"></i>
                                                    </span>
                                                </div>
                                                <div>
                                                    <div class="mb-1">
                                                        <span class="badge badge-warning text-dark rounded-pill px-2 py-0.5" style="font-size: 10px; font-weight: 700;">
                                                            <i class="fas fa-user-secret me-1"></i> Guest Shopper
                                                        </span>
                                                    </div>
                                                    <div class="fw-semibold text-secondary" style="font-size: 12.5px;">
                                                        Browsing Anonymously
                                                    </div>
                                                    <div class="small text-muted font-monospace" style="font-size: 10.5px;" title="{{ $item->session_id }}">
                                                        <i class="fas fa-fingerprint me-1"></i>{{ Str::limit($item->session_id ?? 'No-Session', 15) }}
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </td>

                                    {{-- Product / Gift Item Details --}}
                                    <td>
                                        @if($product)
                                            <div class="d-flex align-items-center gap-2.5">
                                                <div class="rounded border p-1 shrink-0 bg-white" style="width: 52px; height: 52px; overflow: hidden;">
                                                    <img src="{{ Str::startsWith($product->image, ['http', 'https']) ? $product->image : asset($product->image ? (Str::startsWith($product->image, 'uploads/') ? $product->image : 'storage/'.$product->image) : 'assets/images/placeholder.jpg') }}" 
                                                         alt="{{ $product->name }}" 
                                                         class="w-100 h-100 object-fit-cover rounded">
                                                </div>
                                                <div class="overflow-hidden">
                                                    <a href="{{ url('/products/' . $product->id) }}" target="_blank" class="fw-bold text-dark text-decoration-none hover-primary text-truncate d-block" style="font-size: 13.5px;" title="{{ $product->name }}">
                                                        {{ $product->name }}
                                                    </a>
                                                    <div class="d-flex align-items-center gap-2 mt-0.5">
                                                        @if($product->category)
                                                            <span class="badge badge-light border text-muted" style="font-size: 10px;">
                                                                {{ $product->category->name }}
                                                            </span>
                                                        @endif
                                                        <span class="fw-bold text-muted small">₹{{ number_format($unitPrice, 2) }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-danger small fst-italic">
                                                <i class="fas fa-exclamation-triangle me-1"></i> Product Removed (ID: {{ $item->product_id }})
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Quantity --}}
                                    <td class="text-center">
                                        <span class="badge badge-primary px-2.5 py-1.5 fw-bold" style="font-size: 12px;">
                                            {{ $item->quantity }}
                                        </span>
                                    </td>

                                    {{-- Item Subtotal --}}
                                    <td class="text-end">
                                        <div class="fw-bold text-dark fs-6">
                                            ₹{{ number_format($subtotal, 2) }}
                                        </div>
                                        <small class="text-muted" style="font-size: 11px;">
                                            ({{ $item->quantity }} × ₹{{ number_format($unitPrice, 0) }})
                                        </small>
                                    </td>

                                    {{-- Custom Note / Gift Wrap Greeting --}}
                                    <td>
                                        @if($item->custom_note)
                                            <div class="p-2 rounded bg-light border border-dashed small text-dark" style="max-width: 280px; font-size: 12px;">
                                                <i class="fas fa-quote-left text-muted me-1 small"></i>
                                                {{ Str::limit($item->custom_note, 75) }}
                                            </div>
                                        @else
                                            <span class="text-muted small fst-italic">—</span>
                                        @endif
                                    </td>

                                    {{-- Added On / Last Activity --}}
                                    <td>
                                        <div class="small fw-bold text-dark">
                                            {{ $item->updated_at->format('d M Y, h:i A') }}
                                        </div>
                                        <small class="text-muted">
                                            <i class="far fa-clock me-1"></i>{{ $item->updated_at->diffForHumans() }}
                                        </small>
                                    </td>

                                    {{-- Actions (Delete Cart Item) --}}
                                    <td class="text-center">
                                        <form action="{{ route('admin.cart.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Remove this item from the customer cart?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-icon btn-link btn-danger btn-sm" title="Remove Item">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fas fa-shopping-bag fa-3x mb-3 text-secondary" style="opacity: 0.4;"></i>
                                            <h5 class="fw-bold mb-1">No Shopping Cart Records Found</h5>
                                            <p class="small mb-0">There are currently no active items matching your search or filter.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Pagination Footer --}}
            @if($cartItems->hasPages())
                <div class="card-footer py-3 d-flex justify-content-between align-items-center">
                    <div class="small text-muted">
                        Page {{ $cartItems->currentPage() }} of {{ $cartItems->lastPage() }}
                    </div>
                    <div>
                        {{ $cartItems->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @endif
        </div>

    </div>
</div>
@endsection
