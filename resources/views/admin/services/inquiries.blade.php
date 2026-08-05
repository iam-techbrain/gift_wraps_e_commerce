@extends('admin.admin_master')

@section('title', 'Service Inquiries - Admin Panel')

@section('admin')
<div class="container">
    <div class="page-inner">

        {{-- Page Header --}}
        <div class="d-flex align-items-center justify-content-between flex-column flex-md-row pt-2 pb-4">
            <div>
                <h3 class="fw-bold mb-1">Service Inquiries & Concierge Requests</h3>
                <p class="text-muted mb-0 small">
                    Manage incoming customer inquiries for custom hampers, luxury gift wrapping, and bulk orders.
                </p>
            </div>
            <div class="mt-3 mt-md-0 d-flex gap-2">
                <a href="{{ route('services.view') }}" class="btn btn-outline-primary btn-round shadow-sm">
                    <i class="fas fa-arrow-left me-1"></i> Manage Services
                </a>
            </div>
        </div>

        {{-- Notifications --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                <i class="fas fa-check-circle me-2 fs-5"></i> <strong>Success:</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Metric Summary Cards --}}
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-md-4">
                <div class="card card-stats card-round border-0 shadow-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-warning bubble-shadow-small">
                                    <i class="fas fa-clock"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category text-uppercase fw-bold text-muted small mb-0">Pending Requests</p>
                                    <h4 class="card-title fw-bold text-warning mb-0">{{ $pendingCount }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-md-4">
                <div class="card card-stats card-round border-0 shadow-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-success bubble-shadow-small">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category text-uppercase fw-bold text-muted small mb-0">Replied / Contacted</p>
                                    <h4 class="card-title fw-bold text-success mb-0">{{ $repliedCount }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-md-4">
                <div class="card card-stats card-round border-0 shadow-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-primary bubble-shadow-small">
                                    <i class="fas fa-envelope-open-text"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category text-uppercase fw-bold text-muted small mb-0">Total Inquiries</p>
                                    <h4 class="card-title fw-bold text-primary mb-0">{{ $totalCount }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Filter & Inquiries Table Card --}}
        <div class="card card-round shadow-sm border-0">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="card-title mb-0 fw-bold text-dark">
                    <i class="fas fa-list text-primary me-2"></i> All Customer Inquiries
                </h5>
                <div class="d-flex gap-1">
                    <a href="{{ route('services.inquiries.index') }}" class="btn btn-sm {{ !request('status') ? 'btn-primary' : 'btn-outline-secondary' }} btn-round">All</a>
                    <a href="{{ route('services.inquiries.index', ['status' => 'pending']) }}" class="btn btn-sm {{ request('status') == 'pending' ? 'btn-warning text-dark' : 'btn-outline-warning' }} btn-round">Pending</a>
                    <a href="{{ route('services.inquiries.index', ['status' => 'replied']) }}" class="btn btn-sm {{ request('status') == 'replied' ? 'btn-success' : 'btn-outline-success' }} btn-round">Replied</a>
                    <a href="{{ route('services.inquiries.index', ['status' => 'closed']) }}" class="btn btn-sm {{ request('status') == 'closed' ? 'btn-secondary' : 'btn-outline-secondary' }} btn-round">Closed</a>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-uppercase">
                            <tr>
                                <th class="ps-4">Inquiry ID</th>
                                <th>Customer Details</th>
                                <th>Service Requested</th>
                                <th>Message / Notes</th>
                                <th>Submitted Date</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($inquiries as $inq)
                                <tr>
                                    <td class="ps-4 fw-bold text-muted">#INQ-{{ str_pad($inq->id, 5, '0', STR_PAD_LEFT) }}</td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $inq->name }}</div>
                                        <small class="text-muted d-block"><i class="fas fa-phone me-1 text-primary"></i> {{ $inq->phone }}</small>
                                        @if($inq->email)
                                            <small class="text-muted d-block"><i class="fas fa-envelope me-1 text-secondary"></i> {{ $inq->email }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-primary border font-semibold px-2.5 py-1.5">
                                            <i class="fas fa-concierge-bell me-1"></i> {{ $inq->service_title }}
                                        </span>
                                    </td>
                                    <td>
                                        <small class="text-muted text-break d-block" style="max-width: 250px;">
                                            {{ \Illuminate\Support\Str::limit($inq->message, 70) ?: 'No additional notes' }}
                                        </small>
                                    </td>
                                    <td>
                                        <small class="text-dark fw-bold d-block">{{ $inq->created_at->format('M d, Y') }}</small>
                                        <small class="text-muted">{{ $inq->created_at->format('h:i A') }}</small>
                                    </td>
                                    <td>
                                        @if($inq->status == 'pending')
                                            <span class="badge bg-warning text-dark px-2.5 py-1.5"><i class="fas fa-clock me-1"></i> Pending</span>
                                        @elseif($inq->status == 'replied')
                                            <span class="badge bg-success px-2.5 py-1.5"><i class="fas fa-check-circle me-1"></i> Replied</span>
                                        @else
                                            <span class="badge bg-secondary px-2.5 py-1.5"><i class="fas fa-folder-minus me-1"></i> Closed</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex justify-content-end gap-1">
                                            <button type="button" class="btn btn-sm btn-outline-primary btn-round" data-bs-toggle="modal" data-bs-target="#replyInquiryModal{{ $inq->id }}" title="View & Reply">
                                                <i class="fas fa-reply me-1"></i> View / Reply
                                            </button>
                                            <form action="{{ route('services.inquiries.destroy', $inq->id) }}" method="POST" onsubmit="return confirm('Delete this inquiry?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger btn-round" title="Delete Inquiry">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">No service inquiries found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($inquiries->hasPages())
                    <div class="p-3 d-flex justify-content-center border-top">
                        {{ $inquiries->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>

{{-- Reply / View Modals --}}
@foreach($inquiries as $inq)
    <div class="modal fade" id="replyInquiryModal{{ $inq->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold">
                        <i class="fas fa-envelope-open-text me-2"></i> Inquiry Details #INQ-{{ str_pad($inq->id, 5, '0', STR_PAD_LEFT) }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('services.inquiries.reply', $inq->id) }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="row g-3 mb-4 p-3 bg-light rounded border">
                            <div class="col-md-6">
                                <label class="text-muted small fw-bold text-uppercase d-block mb-1">Customer Name</label>
                                <span class="fw-bold text-dark fs-6">{{ $inq->name }}</span>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small fw-bold text-uppercase d-block mb-1">Phone / WhatsApp</label>
                                <span class="fw-bold text-primary fs-6"><i class="fas fa-phone me-1"></i> {{ $inq->phone }}</span>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small fw-bold text-uppercase d-block mb-1">Email Address</label>
                                <span class="fw-bold text-dark">{{ $inq->email ?: 'N/A' }}</span>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small fw-bold text-uppercase d-block mb-1">Requested Service</label>
                                <span class="badge bg-primary text-white fs-6 py-1 px-2">{{ $inq->service_title }}</span>
                            </div>
                            <div class="col-12 mt-3 pt-3 border-top">
                                <label class="text-muted small fw-bold text-uppercase d-block mb-1">Customer Message / Special Requirements</label>
                                <div class="p-3 bg-white rounded border text-dark">
                                    {{ $inq->message ?: 'No additional customization notes specified.' }}
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark">Update Inquiry Status</label>
                            <select name="status" class="form-select fw-bold">
                                <option value="pending" {{ $inq->status == 'pending' ? 'selected' : '' }}>⏳ PENDING (Awaiting Contact)</option>
                                <option value="replied" {{ $inq->status == 'replied' ? 'selected' : '' }}>✅ REPLIED / CONTACTED</option>
                                <option value="closed" {{ $inq->status == 'closed' ? 'selected' : '' }}>📁 CLOSED / COMPLETED</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark">Admin Response / Notes (Visible to Customer in My Account)</label>
                            <textarea name="admin_response" class="form-control" rows="4" placeholder="Enter your response, quote price, or update message for the customer...">{{ $inq->admin_response }}</textarea>
                            <small class="text-muted mt-1 d-block"><i class="fas fa-info-circle me-1"></i> This response will be shown to the customer when they check 'My Service Inquiries' in their profile.</small>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary btn-round" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-round px-4 fw-bold">Save Response</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

@endsection
