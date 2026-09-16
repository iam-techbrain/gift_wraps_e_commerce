@extends('layouts.store')

@section('title', 'My Account | Gifts and Wraps')

@push('styles')
<style>
    .account-hero {
        background: linear-gradient(135deg, #2c151d 0%, #4a1c2b 50%, #1a080e 100%);
        color: #ffffff;
        padding: 50px 0 60px;
    }

    .account-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid rgba(226, 232, 240, 0.8);
        box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.05);
        padding: 30px 24px;
        text-align: center;
    }

    .user-avatar-lg {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #691733;
        box-shadow: 0 8px 20px rgba(105, 23, 51, 0.2);
        margin: 0 auto 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fdf2f5;
        color: #691733;
        font-size: 36px;
    }

    .stat-card-link {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        padding: 20px 16px;
        text-align: center;
        text-decoration: none;
        display: block;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    }

    .stat-card-link:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(105, 23, 51, 0.12);
        border-color: #f9d5e0;
    }

    .stat-card-link b {
        font-size: 1.8rem;
        color: #691733;
        display: block;
        line-height: 1.2;
    }

    .stat-card-link span {
        font-size: 0.88rem;
        color: #64748b;
        font-weight: 600;
    }

    .feature-shortcut-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        padding: 22px 20px;
        text-decoration: none;
        display: flex;
        align-items: flex-start;
        gap: 16px;
        transition: all 0.3s ease;
        height: 100%;
    }

    .feature-shortcut-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);
        border-color: #a82855;
    }

    .feature-shortcut-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: #fdf2f5;
        color: #a82855;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
        border: 1px solid #f9d5e0;
    }
</style>
@endpush

@section('content')
<section class="py-4 bg-light">
    <div class="container-max">
        {{-- Page Hero Banner --}}
        <div class="p-4 p-md-5 mb-4 text-white" style="background: linear-gradient(135deg, rgba(92, 24, 48, 0.88) 0%, rgba(142, 42, 78, 0.88) 100%), url('https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=1600&q=80'); background-size: cover; background-position: center; border-radius: 28px; border: 1px solid rgba(255, 255, 255, 0.2); box-shadow: 0 15px 35px rgba(142, 42, 78, 0.25);">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="badge bg-white/20 text-white border border-white/30 px-3.5 py-2 rounded-pill mb-3 inline-block font-bold">
                        <i class="fa-solid fa-crown text-amber-300 me-1"></i> Your Gifting Dashboard
                    </span>
                    <h1 class="text-4xl lg:text-5xl font-extrabold text-white mb-2 leading-tight" style="font-family: 'Playfair Display', Georgia, serif;">
                        My Account
                    </h1>
                    <p class="text-slate-200 text-lg mb-0 font-medium max-w-2xl">
                        Welcome back, {{ $user->name }}! Manage orders, saved gifts, cart items, and account credentials.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                    <a href="{{ route('profile.edit') }}" class="btn btn-light rounded-pill px-4 py-2.5 font-bold shadow-md">
                        <i class="fa-solid fa-gear me-1 text-pink-700"></i> Account Settings
                    </a>
                </div>
            </div>
        </div>
        <div class="row g-4">
            
            {{-- User Profile Sidebar Panel --}}
            <div class="col-lg-4">
                <div class="account-card">
                    @if($user->profile_photo)
                        <img src="{{ Str::startsWith($user->profile_photo, 'uploads/') ? asset($user->profile_photo) : asset('storage/' . $user->profile_photo) }}" alt="{{ $user->name }}" class="user-avatar-lg">
                    @else
                        <div class="user-avatar-lg">
                            <i class="fa-solid fa-user"></i>
                        </div>
                    @endif

                    <h3 class="fw-bold text-dark mb-1 fs-5">{{ $user->name }}</h3>
                    <p class="text-muted small mb-3">{{ $user->email }}</p>

                    @if($user->phone)
                        <p class="text-muted small mb-3"><i class="fa-solid fa-phone me-1 text-primary"></i> {{ $user->phone }}</p>
                    @endif

                    <div class="d-grid gap-2">
                        <a href="{{ route('profile.edit') }}" class="btn btn-outline-custom rounded-pill btn-sm py-2">
                            <i class="fa-solid fa-user-pen me-1"></i> Edit Profile & Address
                        </a>

                        <form method="POST" action="{{ route('logout') }}" class="w-100 mt-1">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm rounded-pill w-100 py-2">
                                <i class="fa-solid fa-power-off me-1"></i> Logout Account
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Stats & Shortcuts Section --}}
            <div class="col-lg-8">
                
                {{-- Quick Stats Row --}}
                <div class="row g-3 mb-4">
                    <div class="col-4">
                        <a class="stat-card-link" href="{{ route('orders.index') }}">
                            <b>{{ $ordersCount ?? 0 }}</b>
                            <span>My Orders</span>
                        </a>
                    </div>
                    <div class="col-4">
                        <a class="stat-card-link" href="{{ route('wishlist.index') }}">
                            <b>{{ $wishCount ?? 0 }}</b>
                            <span>Saved Gifts</span>
                        </a>
                    </div>
                    <div class="col-4">
                        <a class="stat-card-link" href="{{ route('cart.index') }}">
                            <b>{{ $cartCount ?? 0 }}</b>
                            <span>Cart Items</span>
                        </a>
                    </div>
                </div>

                {{-- Account Shortcuts Panel --}}
                <div class="bg-white p-4 rounded-4 border shadow-sm mb-4">
                    <h4 class="fw-bold text-dark mb-3 fs-5">
                        <i class="fa-solid fa-grid-2 text-primary me-2"></i> Account Shortcuts
                    </h4>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <a class="feature-shortcut-card" href="{{ route('orders.index') }}">
                                <div class="feature-shortcut-icon">
                                    <i class="fa-solid fa-box-open"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold text-dark fs-6 mb-1">My Orders</h5>
                                    <p class="text-muted small mb-0">Review purchases and tracking status.</p>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-6">
                            <a class="feature-shortcut-card" href="{{ route('orders.index') }}">
                                <div class="feature-shortcut-icon">
                                    <i class="fa-solid fa-truck-fast"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold text-dark fs-6 mb-1">Track an Order</h5>
                                    <p class="text-muted small mb-0">See real-time delivery updates.</p>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-6">
                            <a class="feature-shortcut-card" href="{{ route('wishlist.index') }}">
                                <div class="feature-shortcut-icon">
                                    <i class="fa-solid fa-heart"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold text-dark fs-6 mb-1">My Wishlist</h5>
                                    <p class="text-muted small mb-0">Return to your saved favorite gifts.</p>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-6">
                            <a class="feature-shortcut-card" href="{{ route('services.index') }}">
                                <div class="feature-shortcut-icon">
                                    <i class="fa-solid fa-headset"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold text-dark fs-6 mb-1">Customer Support</h5>
                                    <p class="text-muted small mb-0">Get help with an order or service.</p>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-6">
                            <a class="feature-shortcut-card" href="{{ route('cart.index') }}">
                                <div class="feature-shortcut-icon">
                                    <i class="fa-solid fa-shopping-bag"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold text-dark fs-6 mb-1">My Shopping Cart</h5>
                                    <p class="text-muted small mb-0">View & checkout items in your cart.</p>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-6">
                            <a class="feature-shortcut-card" href="{{ route('profile.edit') }}">
                                <div class="feature-shortcut-icon">
                                    <i class="fa-solid fa-gear"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold text-dark fs-6 mb-1">Profile & Security</h5>
                                    <p class="text-muted small mb-0">Update name, photo & password.</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Recent Orders Preview --}}
                @if(isset($recentOrders) && count($recentOrders) > 0)
                    <div class="bg-white p-4 rounded-4 border shadow-sm">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="fw-bold text-dark mb-0 fs-5">
                                <i class="fa-solid fa-clock-rotate-left text-primary me-2"></i> Recent Orders
                            </h4>
                            <a href="{{ route('orders.index') }}" class="text-primary fw-bold text-decoration-none small">View All →</a>
                        </div>

                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="table-light small">
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Total</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentOrders as $order)
                                        <tr>
                                            <td class="fw-bold text-dark">#{{ $order->order_number ?? $order->id }}</td>
                                            <td class="small text-muted">{{ $order->created_at->format('M d, Y') }}</td>
                                            <td>
                                                @if($order->status == 'completed' || $order->status == 'delivered')
                                                    <span class="badge bg-success">Delivered</span>
                                                @elseif($order->status == 'cancelled')
                                                    <span class="badge bg-danger">Cancelled</span>
                                                @else
                                                    <span class="badge bg-warning text-dark">{{ ucfirst($order->status ?? 'Processing') }}</span>
                                                @endif
                                            </td>
                                            <td class="fw-bold text-dark">₹{{ number_format($order->total_amount ?? $order->total_price, 2) }}</td>
                                            <td class="text-end">
                                                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-outline-custom rounded-pill">View</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

                {{-- Service Inquiries Section --}}
                <div class="bg-white p-4 rounded-4 border shadow-sm mt-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="fw-bold text-dark mb-0 fs-5">
                            <i class="fa-solid fa-concierge-bell text-pink-700 me-2"></i> My Service Inquiries & Consultations
                        </h4>
                        <a href="{{ route('services.index') }}" class="btn btn-sm btn-custom rounded-pill">
                            <i class="fa-solid fa-plus me-1"></i> New Inquiry
                        </a>
                    </div>

                    @if(isset($serviceInquiries) && count($serviceInquiries) > 0)
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="table-light small">
                                    <tr>
                                        <th>Inquiry ID</th>
                                        <th>Service Title</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Admin Response</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($serviceInquiries as $inq)
                                        <tr>
                                            <td class="fw-bold text-dark">#INQ-{{ str_pad($inq->id, 5, '0', STR_PAD_LEFT) }}</td>
                                            <td>
                                                <span class="fw-semibold text-dark">{{ $inq->service_title }}</span>
                                                @if($inq->message)
                                                    <small class="text-muted d-block text-truncate" style="max-width: 220px;">{{ $inq->message }}</small>
                                                @endif
                                            </td>
                                            <td class="small text-muted">{{ $inq->created_at->format('M d, Y') }}</td>
                                            <td>
                                                @if($inq->status == 'pending')
                                                    <span class="badge bg-warning text-dark"><i class="fa-solid fa-clock me-1"></i> Pending</span>
                                                @elseif($inq->status == 'replied')
                                                    <span class="badge bg-success"><i class="fa-solid fa-check-circle me-1"></i> Contacted / Replied</span>
                                                @else
                                                    <span class="badge bg-secondary"><i class="fa-solid fa-folder-closed me-1"></i> Closed</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($inq->admin_response)
                                                    <div class="p-2 bg-light border rounded small text-dark" style="max-width: 280px; word-break: break-word; overflow-wrap: anywhere;">
                                                        <strong class="text-primary d-block"><i class="fa-solid fa-reply me-1"></i> Response:</strong>
                                                        <span style="word-break: break-all; overflow-wrap: anywhere;">{{ $inq->admin_response }}</span>
                                                    </div>
                                                @else
                                                    <span class="text-muted small italic">Awaiting concierge response</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4 text-muted">
                            <i class="fa-solid fa-envelope-open-text display-6 text-muted mb-2 d-block"></i>
                            <p class="mb-2">You haven't submitted any service inquiries yet.</p>
                            <a href="{{ route('services.index') }}" class="btn btn-sm btn-outline-custom rounded-pill">Explore Our Gifting Services</a>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
</section>
@endsection
