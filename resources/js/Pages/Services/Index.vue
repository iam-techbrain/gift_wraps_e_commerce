<script setup>
import { ref } from 'vue';
import { Head, usePage, router } from '@inertiajs/vue3';
import StoreLayout from '@/Layouts/StoreLayout.vue';

const props = defineProps({
    services: {
        type: Array,
        default: () => [],
    },
});

const page = usePage();
const currentUser = page.props.auth?.user;

// Modal State
const showModal = ref(false);
const isSubmitting = ref(false);
const selectedServiceId = ref(null);
const selectedServiceTitle = ref('Luxury Gift Wrapping');

// Form Fields
const name = ref(currentUser?.name || '');
const email = ref(currentUser?.email || '');
const phone = ref(currentUser?.phone || '');
const message = ref('');

const openModal = (serviceId = null, serviceTitle = 'Luxury Gift Wrapping') => {
    selectedServiceId.value = serviceId;
    selectedServiceTitle.value = serviceTitle || 'Luxury Gift Wrapping';
    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
};

const getServiceImg = (service) => {
    if (!service.image) {
        return 'https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=800&q=80';
    }
    if (service.image.startsWith('http://') || service.image.startsWith('https://')) {
        return service.image;
    }
    if (service.image.startsWith('uploads/') || service.image.startsWith('storage/')) {
        return `/${service.image}`;
    }
    return `/storage/${service.image}`;
};

const submitInquiry = () => {
    if (!name.value || !phone.value) {
        if (typeof window !== 'undefined' && window.showLuxuryToast) {
            window.showLuxuryToast('Missing Information', 'Please enter your name and contact phone number.', 'error');
        }
        return;
    }

    isSubmitting.value = true;

    router.post('/service-inquiry', {
        service_id: selectedServiceId.value || undefined,
        service_title: selectedServiceTitle.value,
        name: name.value,
        email: email.value || undefined,
        phone: phone.value,
        message: message.value || undefined,
    }, {
        preserveScroll: true,
        onSuccess: () => {
            closeModal();
            message.value = '';
            if (typeof window !== 'undefined' && window.showLuxuryToast) {
                window.showLuxuryToast('Inquiry Submitted! 💌', 'Thank you! Our gifting team will contact you shortly.', 'success');
            }
        },
        onError: (errors) => {
            const firstError = Object.values(errors)[0] || 'Could not submit inquiry. Please try again.';
            if (typeof window !== 'undefined' && window.showLuxuryToast) {
                window.showLuxuryToast('Error Submitting', firstError, 'error');
            }
        },
        onFinish: () => {
            isSubmitting.value = false;
        },
    });
};
</script>

<template>
    <StoreLayout>
        <Head title="Our Services | Bespoke Luxury Gifting & Hamper Curation" />

        <div class="py-5" style="background-color: #fdfbfd;">
            <div class="container-max">
                
                <!-- 1. Hero Header Banner (Exact design from screenshot) -->
                <div class="hero-banner-services p-4 p-md-5 mb-5 text-white position-relative overflow-hidden">
                    <div class="row align-items-center position-relative" style="z-index: 2;">
                        <div class="col-lg-8">
                            <span class="service-badge-pill mb-3 d-inline-flex align-items-center gap-1.5 font-bold">
                                <i class="fa-solid fa-bell-concierge text-amber-300"></i>
                                <span>Bespoke & Corporate Offerings</span>
                            </span>
                            <h1 class="hero-services-title text-white mb-2 leading-tight">
                                Our Premium Gifting Services
                            </h1>
                            <p class="text-slate-200 text-sm sm:text-base mb-0 font-medium max-w-2xl leading-relaxed">
                                From luxury gift wraps and personalized hampers to corporate bulk gifting and express delivery — we craft unforgettable gifting experiences.
                            </p>
                        </div>
                        <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                            <button
                                @click="openModal(null, 'General Consultation & Bespoke Gifting')"
                                type="button"
                                class="btn btn-light rounded-pill px-4 py-2.5 font-bold shadow-md d-inline-flex align-items-center gap-2 text-sm text-[#8e2a4e] hover:scale-105 transition"
                            >
                                <i class="fa-solid fa-paper-plane text-[#8e2a4e]"></i>
                                <span>Book a Consultation</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- 2. Services Cards Grid -->
                <div class="row g-4 mb-5">
                    <div
                        v-for="service in services"
                        :key="service.id"
                        class="col-md-6 col-lg-4"
                    >
                        <div class="service-card h-100">
                            <!-- Image Wrapper -->
                            <div class="service-img-wrapper position-relative">
                                <img
                                    :src="getServiceImg(service)"
                                    :alt="service.title"
                                    loading="lazy"
                                    onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=800&q=80';"
                                />
                                <div class="service-icon-badge">
                                    <i :class="service.icon ? `fa-solid ${service.icon}` : 'fa-solid fa-gift'"></i>
                                </div>
                            </div>

                            <!-- Card Body -->
                            <div class="service-body d-flex flex-column flex-grow-1">
                                <h3 class="service-title">{{ service.title }}</h3>
                                <p class="service-desc">
                                    {{ service.short_description || service.description || 'Custom bespoke service tailored for your special celebrations and milestones.' }}
                                </p>

                                <div class="mb-3 d-flex align-items-center text-emerald-600 fw-bold" style="font-size: 11.5px;">
                                    <i class="fa-solid fa-circle-check me-1.5 text-emerald-500"></i>
                                    <span>Full customization available</span>
                                </div>

                                <button
                                    @click="openModal(service.id, service.title)"
                                    type="button"
                                    class="btn-service-inquire mt-auto"
                                >
                                    <i class="fa-solid fa-paper-plane me-1.5"></i>
                                    <span>Inquire / Book Service</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- 3. Features Trust Strip (Exact 4 icons from screenshot) -->
            <section class="features-strip mt-5">
                <div class="container-max">
                    <div class="row g-4 text-center">
                        <div class="col-md-3 col-6">
                            <div class="feature-box">
                                <div class="feature-icon">
                                    <i class="fa-solid fa-ribbon"></i>
                                </div>
                                <h5 class="fw-bold fs-6 mb-1 text-slate-800">Handcrafted Wraps</h5>
                                <p class="text-slate-500 small mb-0">Custom satin ribbons & wax seals</p>
                            </div>
                        </div>

                        <div class="col-md-3 col-6">
                            <div class="feature-box">
                                <div class="feature-icon">
                                    <i class="fa-solid fa-box-open"></i>
                                </div>
                                <h5 class="fw-bold fs-6 mb-1 text-slate-800">Bespoke Hampers</h5>
                                <p class="text-slate-500 small mb-0">Curated with premium artisan treats</p>
                            </div>
                        </div>

                        <div class="col-md-3 col-6">
                            <div class="feature-box">
                                <div class="feature-icon">
                                    <i class="fa-solid fa-truck-fast"></i>
                                </div>
                                <h5 class="fw-bold fs-6 mb-1 text-slate-800">Express Delivery</h5>
                                <p class="text-slate-500 small mb-0">Careful same-day dispatch</p>
                            </div>
                        </div>

                        <div class="col-md-3 col-6">
                            <div class="feature-box">
                                <div class="feature-icon">
                                    <i class="fa-solid fa-headset"></i>
                                </div>
                                <h5 class="fw-bold fs-6 mb-1 text-slate-800">Dedicated Concierge</h5>
                                <p class="text-slate-500 small mb-0">Personalized gifting consultation</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- 4. Service Inquiry Modal (Exact matching modal from screenshot) -->
        <transition name="modal-fade">
            <div
                v-if="showModal"
                class="fixed inset-0 z-[99999] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
                @click.self="closeModal"
            >
                <div class="bg-white rounded-3xl shadow-2xl max-w-lg w-full overflow-hidden border border-slate-100 animate-in zoom-in-95 duration-200">
                    
                    <!-- Modal Header -->
                    <div class="d-flex align-items-center justify-content-between p-4 pb-3 border-bottom border-slate-100 bg-slate-50/50">
                        <h3 class="font-bold text-slate-900 text-base sm:text-lg d-flex align-items-center gap-2 m-0">
                            <span class="text-blue-600 fs-5">📩</span>
                            <span>Service Inquiry Form</span>
                        </h3>
                        <button
                            @click="closeModal"
                            type="button"
                            class="text-slate-400 hover:text-slate-600 p-1.5 rounded-full hover:bg-slate-100 transition"
                            aria-label="Close"
                        >
                            <i class="fa-solid fa-xmark fs-5"></i>
                        </button>
                    </div>

                    <!-- Modal Body Form -->
                    <form @submit.prevent="submitInquiry" class="p-4 space-y-4">
                        
                        <!-- SELECTED SERVICE -->
                        <div>
                            <label class="form-label text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5 block">
                                Selected Service
                            </label>
                            <div class="bg-blue-50/70 border border-blue-100 text-blue-600 font-bold px-3.5 py-2.5 rounded-2xl text-sm">
                                {{ selectedServiceTitle }}
                            </div>
                        </div>

                        <!-- YOUR FULL NAME * -->
                        <div>
                            <label class="form-label text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5 block">
                                Your Full Name *
                            </label>
                            <input
                                v-model="name"
                                type="text"
                                required
                                placeholder="Enter your full name"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-[#8e2a4e] focus:bg-white transition"
                            />
                        </div>

                        <!-- EMAIL ADDRESS (OPTIONAL) -->
                        <div>
                            <label class="form-label text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5 block">
                                Email Address (Optional)
                            </label>
                            <input
                                v-model="email"
                                type="email"
                                placeholder="Enter your email address"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-[#8e2a4e] focus:bg-white transition"
                            />
                        </div>

                        <!-- PHONE / WHATSAPP NUMBER * -->
                        <div>
                            <label class="form-label text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5 block">
                                Phone / WhatsApp Number *
                            </label>
                            <input
                                v-model="phone"
                                type="tel"
                                required
                                placeholder="Enter your phone number"
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-[#8e2a4e] focus:bg-white transition"
                            />
                        </div>

                        <!-- EVENT DATE / CUSTOMIZATION NOTES -->
                        <div>
                            <label class="form-label text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5 block">
                                Event Date / Customization Notes
                            </label>
                            <textarea
                                v-model="message"
                                rows="3"
                                placeholder="Tell us your event date, number of hampers needed, or special requests..."
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:outline-none focus:border-[#8e2a4e] focus:bg-white transition resize-none"
                            ></textarea>
                        </div>

                        <!-- Submit Button -->
                        <div class="pt-2">
                            <button
                                type="submit"
                                :disabled="isSubmitting"
                                class="w-full py-3 bg-[#691733] hover:bg-[#5c1830] text-white rounded-2xl font-bold text-sm shadow-md transition flex items-center justify-center gap-2 cursor-pointer"
                            >
                                <i :class="isSubmitting ? 'fa-solid fa-spinner fa-spin' : 'fa-solid fa-paper-plane'"></i>
                                <span>{{ isSubmitting ? 'Sending Inquiry...' : 'Send Service Inquiry' }}</span>
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </transition>

    </StoreLayout>
</template>

<style scoped>
.hero-banner-services {
    background: linear-gradient(135deg, rgba(92, 24, 48, 0.92) 0%, rgba(142, 42, 78, 0.92) 100%), url('https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=1600&q=80');
    background-size: cover;
    background-position: center;
    border-radius: 28px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 15px 35px rgba(142, 42, 78, 0.22);
}

.service-badge-pill {
    background: rgba(255, 255, 255, 0.2);
    border: 1px solid rgba(255, 255, 255, 0.3);
    padding: 6px 14px;
    border-radius: 9999px;
    font-size: 11px;
}

.hero-services-title {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 2.2rem;
    font-weight: 800;
}

@media (min-width: 768px) {
    .hero-services-title {
        font-size: 2.8rem;
    }
}

.service-card {
    background: #ffffff;
    border-radius: 20px;
    border: 1px solid rgba(226, 232, 240, 0.9);
    box-shadow: 0 8px 24px -4px rgba(0, 0, 0, 0.05);
    transition: all 0.35s cubic-bezier(0.165, 0.84, 0.44, 1);
    overflow: hidden;
    display: flex;
    flex-direction: column;
}

.service-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 38px -8px rgba(105, 23, 51, 0.18);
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
    bottom: -20px;
    left: 20px;
    width: 48px;
    height: 48px;
    border-radius: 14px;
    background: linear-gradient(135deg, #a82855 0%, #691733 100%);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    box-shadow: 0 8px 18px rgba(105, 23, 51, 0.35);
    border: 3px solid #ffffff;
    z-index: 2;
}

.service-body {
    padding: 30px 22px 22px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

.service-title {
    font-family: 'Playfair Display', Georgia, serif;
    font-weight: 700;
    font-size: 1.28rem;
    color: #1e293b;
    margin-bottom: 8px;
}

.service-desc {
    color: #64748b;
    font-size: 0.88rem;
    line-height: 1.6;
    margin-bottom: 16px;
    flex-grow: 1;
}

.btn-service-inquire {
    background: #fdf2f5;
    color: #a82855;
    border: 1px solid #f9d5e0;
    font-weight: 700;
    border-radius: 50px;
    padding: 10px 18px;
    font-size: 0.85rem;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    cursor: pointer;
}

.service-card:hover .btn-service-inquire {
    background: linear-gradient(135deg, #a82855 0%, #691733 100%);
    color: #ffffff;
    border-color: transparent;
    box-shadow: 0 6px 18px rgba(105, 23, 51, 0.3);
}

/* Features Trust Strip */
.features-strip {
    background: #f8fafc;
    border-top: 1px solid #e2e8f0;
    border-bottom: 1px solid #e2e8f0;
    padding: 45px 0;
}

.feature-box {
    padding: 10px;
}

.feature-icon {
    width: 54px;
    height: 54px;
    border-radius: 50%;
    background: #fdf2f5;
    color: #a82855;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    margin: 0 auto 12px;
    border: 1px solid #f9d5e0;
}

.modal-fade-enter-active,
.modal-fade-leave-active {
    transition: opacity 0.25s ease;
}

.modal-fade-enter-from,
.modal-fade-leave-to {
    opacity: 0;
}
</style>
