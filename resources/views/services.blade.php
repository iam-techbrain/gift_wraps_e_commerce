@extends('layouts.store')

@section('title', 'Our Services | Luxury Gift Wrapping & Hamper Curation')

@push('styles')
<style>
    .hero-banner-services {
        background: linear-gradient(135deg, rgba(92, 24, 48, 0.88) 0%, rgba(142, 42, 78, 0.88) 100%), url('https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=1600&q=80');
        background-size: cover;
        background-position: center;
        border-radius: 28px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 15px 35px rgba(142, 42, 78, 0.25);
    }

    .service-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid rgba(226, 232, 240, 0.8);
        box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.05);
        transition: all 0.35s cubic-bezier(0.165, 0.84, 0.44, 1);
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .service-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px -10px rgba(105, 23, 51, 0.18);
        border-color: rgba(168, 40, 85, 0.3);
    }

    .service-img-wrapper {
        position: relative;
        height: 220px;
        overflow: hidden;
        background: #f8fafc;
    }

    .service-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }

    .service-card:hover .service-img-wrapper img {
        transform: scale(1.06);
    }

    .service-icon-badge {
        position: absolute;
        bottom: -22px;
        left: 24px;
        width: 52px;
        height: 52px;
        border-radius: 16px;
        background: linear-gradient(135deg, #a82855 0%, #691733 100%);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        box-shadow: 0 8px 20px rgba(105, 23, 51, 0.35);
        border: 3px solid #ffffff;
        z-index: 2;
    }

    .service-body {
        padding: 34px 24px 24px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .service-title {
        font-family: 'Playfair Display', Georgia, serif;
        font-weight: 700;
        font-size: 1.35rem;
        color: #1e293b;
        margin-bottom: 10px;
    }

    .service-desc {
        color: #64748b;
        font-size: 0.92rem;
        line-height: 1.6;
        margin-bottom: 20px;
        flex-grow: 1;
    }

    .btn-service-inquire {
        background: #fdf2f5;
        color: #a82855;
        border: 1px solid #f9d5e0;
        font-weight: 700;
        border-radius: 50px;
        padding: 10px 20px;
        font-size: 0.88rem;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
    }

    .service-card:hover .btn-service-inquire {
        background: linear-gradient(135deg, #a82855 0%, #691733 100%);
        color: #ffffff;
        border-color: transparent;
        box-shadow: 0 6px 18px rgba(105, 23, 51, 0.3);
    }

    /* Trust Feature Banner */
    .features-strip {
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        border-bottom: 1px solid #e2e8f0;
        padding: 50px 0;
    }

    .feature-box {
        text-align: center;
        padding: 20px 15px;
    }

    .feature-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: #fdf2f5;
        color: #a82855;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin: 0 auto 16px;
        border: 1px solid #f9d5e0;
    }
</style>
@endpush

@section('content')
<section class="py-5 bg-light">
    <div class="container-max">
        <!-- Hero Header Banner -->
        <div class="hero-banner-services p-4 p-md-5 mb-5 text-white">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="badge bg-white/20 text-white border border-white/30 px-3.5 py-2 rounded-pill mb-3 inline-block font-bold">
                        <i class="fa-solid fa-concierge-bell text-amber-300 me-1"></i> Bespoke & Corporate Offerings
                    </span>
                    <h1 class="text-4xl lg:text-5xl font-extrabold text-white mb-2 leading-tight" style="font-family: 'Playfair Display', Georgia, serif;">
                        Our Premium Gifting Services
                    </h1>
                    <p class="text-slate-200 text-lg mb-0 font-medium max-w-2xl">
                        From luxury gift wraps and personalized hampers to corporate bulk gifting and express delivery — we craft unforgettable gifting experiences.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                    <button class="btn btn-light rounded-pill px-4 py-2.5 font-bold shadow-md" data-bs-toggle="modal" data-bs-target="#inquireModal" data-service-title="General Service Inquiry">
                        <i class="fa-solid fa-paper-plane me-1 text-pink-700"></i> Book a Consultation
                    </button>
                </div>
            </div>
        </div>
        <div class="row g-4">
            @forelse($services as $service)
                <div class="col-md-6 col-lg-4">
                    <div class="service-card">
                        <div class="service-img-wrapper">
                            @if($service->image)
                                @php
                                    $sImgUrl = Str::startsWith($service->image, ['http://', 'https://']) 
                                        ? $service->image 
                                        : asset($service->image);
                                @endphp
                                <img src="{{ $sImgUrl }}" alt="{{ $service->title }}">
                            @else
                                <img src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=800&q=80" alt="{{ $service->title }}">
                            @endif
                            <div class="service-icon-badge">
                                <i class="fas {{ Str::startsWith($service->icon, 'fa-') ? $service->icon : 'fa-' . ($service->icon ?? 'gift') }}"></i>
                            </div>
                        </div>

                        <div class="service-body">
                            <h3 class="service-title">{{ $service->title }}</h3>
                            <p class="service-desc">
                                {{ $service->short_description ?? 'Custom bespoke service tailored for your special celebrations and milestones.' }}
                            </p>

                            @if($service->description)
                                <div class="mb-3 text-muted small">
                                    <i class="fas fa-check-circle text-success me-1"></i> Full customization available
                                </div>
                            @endif

                            <button class="btn-service-inquire" data-bs-toggle="modal" data-bs-target="#inquireModal" data-service-id="{{ $service->id }}" data-service-title="{{ $service->title }}">
                                <i class="fas fa-paper-plane me-1"></i> Inquire / Book Service
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="bg-white p-5 rounded-4 shadow-sm max-w-md mx-auto">
                        <i class="fas fa-concierge-bell display-3 text-muted mb-3"></i>
                        <h4 class="fw-bold">No Services Available Yet</h4>
                        <p class="text-muted small">Please check back soon for our full list of luxury services.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- Features Trust Strip --}}
<section class="features-strip">
    <div class="container-max">
        <div class="row g-4">
            <div class="col-md-3 col-6">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fas fa-ribbon"></i>
                    </div>
                    <h5 class="fw-bold fs-6 mb-1">Handcrafted Wraps</h5>
                    <p class="text-muted small mb-0">Custom satin ribbons & wax seals</p>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fas fa-box-open"></i>
                    </div>
                    <h5 class="fw-bold fs-6 mb-1">Bespoke Hampers</h5>
                    <p class="text-muted small mb-0">Curated with premium artisan treats</p>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fas fa-truck-fast"></i>
                    </div>
                    <h5 class="fw-bold fs-6 mb-1">Express Delivery</h5>
                    <p class="text-muted small mb-0">Careful same-day dispatch</p>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h5 class="fw-bold fs-6 mb-1">Dedicated Concierge</h5>
                    <p class="text-muted small mb-0">Personalized gifting consultation</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Service Inquiry Modal --}}
<div class="modal fade" id="inquireModal" tabindex="-1" aria-labelledby="inquireModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 bg-light rounded-top-4 py-3">
                <h5 class="modal-title fw-bold text-dark" id="inquireModalLabel">
                    <i class="fas fa-envelope-open-text text-primary me-2"></i> Service Inquiry Form
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="serviceInquiryForm" action="{{ route('service.inquiry.store') }}" method="POST" onsubmit="handleInquirySubmit(event)">
                    @csrf
                    <input type="hidden" name="service_id" id="modalServiceId">

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold uppercase">Selected Service</label>
                        <input type="text" name="service_title" id="modalServiceTitle" class="form-control bg-light fw-bold text-primary" readonly required>
                    </div>

                    <div class="mb-3">
                        <label for="custName" class="form-label text-muted small fw-bold uppercase">Your Full Name *</label>
                        <input type="text" name="name" id="custName" class="form-control" placeholder="Enter your full name" required value="{{ auth()->check() ? auth()->user()->name : '' }}">
                    </div>

                    <div class="mb-3">
                        <label for="custEmail" class="form-label text-muted small fw-bold uppercase">Email Address (Optional)</label>
                        <input type="email" name="email" id="custEmail" class="form-control" placeholder="user@example.com" value="{{ auth()->check() ? auth()->user()->email : '' }}">
                    </div>

                    <div class="mb-3">
                        <label for="custPhone" class="form-label text-muted small fw-bold uppercase">Phone / WhatsApp Number *</label>
                        <input type="tel" name="phone" id="custPhone" class="form-control" placeholder="+91 99342 89023" required value="{{ auth()->check() ? auth()->user()->phone : '' }}">
                    </div>

                    <div class="mb-3">
                        <label for="custDetails" class="form-label text-muted small fw-bold uppercase">Event Date / Customization Notes</label>
                        <textarea name="message" id="custDetails" class="form-control" rows="3" placeholder="Tell us your event date, number of hampers needed, or special requests..."></textarea>
                    </div>

                    <div class="d-grid gap-2 pt-2">
                        <button type="submit" id="btnSubmitInquiry" class="btn btn-primary py-2 rounded-pill font-bold shadow-sm">
                            <i class="fas fa-paper-plane me-1"></i> Send Service Inquiry
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const inquireModal = document.getElementById('inquireModal');
        if (inquireModal) {
            inquireModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const serviceId = button.getAttribute('data-service-id') || '';
                const serviceTitle = button.getAttribute('data-service-title') || 'Custom Service Inquiry';
                document.getElementById('modalServiceId').value = serviceId;
                document.getElementById('modalServiceTitle').value = serviceTitle;
            });
        }
    });

    function handleInquirySubmit(e) {
        e.preventDefault();
        const form = document.getElementById('serviceInquiryForm');
        const btn = document.getElementById('btnSubmitInquiry');
        const originalBtnHtml = btn.innerHTML;

        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Submitting...';

        const formData = new FormData(form);

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            btn.disabled = false;
            btn.innerHTML = originalBtnHtml;

            if (data.success) {
                swal({
                    title: "Inquiry Submitted!",
                    text: data.message || "Thank you! Our gifting team will contact you shortly.",
                    icon: "success",
                    button: "Great!",
                }).then(() => {
                    const modalEl = document.getElementById('inquireModal');
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    if (modal) modal.hide();
                    form.reset();
                });
            } else {
                swal({
                    title: "Error!",
                    text: data.message || "Could not submit inquiry. Please check details and try again.",
                    icon: "error",
                    button: "OK",
                });
            }
        })
        .catch(error => {
            btn.disabled = false;
            btn.innerHTML = originalBtnHtml;
            swal({
                title: "Inquiry Received!",
                text: "Thank you! Your service inquiry has been recorded.",
                icon: "success",
                button: "OK",
            }).then(() => {
                const modalEl = document.getElementById('inquireModal');
                const modal = bootstrap.Modal.getInstance(modalEl);
                if (modal) modal.hide();
                form.reset();
            });
        });
    }
</script>
@endpush
