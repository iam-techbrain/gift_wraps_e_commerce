<script setup>
import { Head, Link } from '@inertiajs/vue3';
import StoreLayout from '@/Layouts/StoreLayout.vue';
import PageBanner from '@/Components/PageBanner.vue';

const lastUpdated = 'November 11, 2026';
</script>

<template>
    <StoreLayout>
        <Head title="Privacy Policy | Gifts & Wraps" />

        <div class="container-max py-5">
            <!-- Header Banner -->
            <PageBanner name="privacy" />

            <!-- Policy Content Layout -->
            <div class="row g-4 g-lg-5">
                <!-- Left Sticky Quick Links Navigation -->
                <div class="col-lg-3 d-none d-lg-block">
                    <div class="sticky-top" style="top: 100px; z-index: 10;">
                        <div class="bg-white rounded-3xl p-4 border border-rose-100 shadow-sm">
                            <div class="text-xs font-bold uppercase tracking-wider text-rose-800 mb-3 d-flex align-items-center gap-2">
                                <i class="fa-solid fa-compass text-amber-500"></i> Table of Contents
                            </div>
                            <nav class="nav flex-column gap-1.5 legal-nav text-xs font-semibold">
                                <a class="nav-link px-3 py-2 rounded-xl text-slate-600 hover:text-[#8e2a4e] hover:bg-rose-50 transition" href="#introduction">
                                    1. Introduction
                                </a>
                                <a class="nav-link px-3 py-2 rounded-xl text-slate-600 hover:text-[#8e2a4e] hover:bg-rose-50 transition" href="#information-collected">
                                    2. Information We Collect
                                </a>
                                <a class="nav-link px-3 py-2 rounded-xl text-slate-600 hover:text-[#8e2a4e] hover:bg-rose-50 transition" href="#custom-photos-policy">
                                    3. Personalized Photos & Media
                                </a>
                                <a class="nav-link px-3 py-2 rounded-xl text-slate-600 hover:text-[#8e2a4e] hover:bg-rose-50 transition" href="#how-we-use">
                                    4. How We Use Information
                                </a>
                                <a class="nav-link px-3 py-2 rounded-xl text-slate-600 hover:text-[#8e2a4e] hover:bg-rose-50 transition" href="#payment-security">
                                    5. Payment Security
                                </a>
                                <a class="nav-link px-3 py-2 rounded-xl text-slate-600 hover:text-[#8e2a4e] hover:bg-rose-50 transition" href="#third-party">
                                    6. Third-Party Sharing
                                </a>
                                <a class="nav-link px-3 py-2 rounded-xl text-slate-600 hover:text-[#8e2a4e] hover:bg-rose-50 transition" href="#cookies">
                                    7. Cookies & Analytics
                                </a>
                                <a class="nav-link px-3 py-2 rounded-xl text-slate-600 hover:text-[#8e2a4e] hover:bg-rose-50 transition" href="#your-rights">
                                    8. Your Privacy Rights
                                </a>
                                <a class="nav-link px-3 py-2 rounded-xl text-slate-600 hover:text-[#8e2a4e] hover:bg-rose-50 transition" href="#contact-grievance">
                                    9. Grievance Officer
                                </a>
                            </nav>

                            <div class="mt-4 pt-3 border-top border-slate-100 text-center">
                                <div class="text-[11px] text-slate-400 font-medium">Need immediate help?</div>
                                <a
                                    href="https://wa.me/918847764659?text=Hello%20Gifts%20and%20Wraps%20support"
                                    target="_blank"
                                    class="btn btn-outline-danger btn-sm rounded-pill w-100 mt-2 text-xs font-bold py-1.5"
                                >
                                    <i class="fa-brands fa-whatsapp me-1 text-emerald-500"></i> WhatsApp Support
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Detailed Policy Articles -->
                <div class="col-lg-9">
                    <div class="bg-white rounded-3xl p-4 p-md-5 border border-slate-100 shadow-sm text-slate-700 legal-body">
                        <!-- Top Metadata Badge -->
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pb-4 mb-4 border-bottom border-slate-100">
                            <div class="d-inline-flex align-items-center gap-2 px-3 py-1.5 rounded-full bg-rose-50 text-[#8e2a4e] font-bold text-xs">
                                <i class="fa-solid fa-clock-rotate-left"></i>
                                <span>Last Updated: {{ lastUpdated }}</span>
                            </div>
                            <div class="text-xs text-slate-400 font-medium">
                                Operates under the Information Technology Act, 2000 (India)
                            </div>
                        </div>

                        <!-- 1. Introduction -->
                        <section id="introduction" class="mb-5">
                            <h2 class="h4 font-extrabold text-slate-900 mb-3 d-flex align-items-center gap-2">
                                <span class="section-num">1</span> Introduction & Overview
                            </h2>
                            <p class="leading-relaxed">
                                Welcome to <strong>Gifts & Wraps</strong> ("we," "our," "us," or "giftsandwraps.in"). We specialize in crafting luxury gift hampers, custom printing (personalized mugs, engraved wood plaques, custom t-shirts, frames), artisan gift packaging, and celebration surprises.
                            </p>
                            <p class="leading-relaxed">
                                We are deeply committed to respecting your privacy and protecting the personal details and memories you share with us. This Privacy Policy outlines what information we collect, why we collect it, how we safeguard your uploaded photos and personal greetings, and your choices regarding your data.
                            </p>
                            <div class="p-3.5 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs font-medium leading-relaxed d-flex gap-3">
                                <i class="fa-solid fa-shield-cat fs-5 text-amber-600 mt-0.5"></i>
                                <div>
                                    <strong>Our Golden Promise:</strong> We never sell, rent, or lease your personal information, recipient contact details, or uploaded personalized photographs to any third-party advertisers or brokers.
                                </div>
                            </div>
                        </section>

                        <!-- 2. Information We Collect -->
                        <section id="information-collected" class="mb-5">
                            <h2 class="h4 font-extrabold text-slate-900 mb-3 d-flex align-items-center gap-2">
                                <span class="section-num">2</span> Information We Collect
                            </h2>
                            <p class="leading-relaxed">
                                When you browse our store, create an account, or place a gift order, we collect certain information to provide a smooth, customized experience:
                            </p>
                            <div class="row g-3 my-2">
                                <div class="col-md-6">
                                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 h-100">
                                        <div class="font-bold text-slate-900 text-sm mb-1.5 d-flex align-items-center gap-2">
                                            <i class="fa-solid fa-user-tag text-[#8e2a4e]"></i> Contact & Account Info
                                        </div>
                                        <p class="text-xs text-slate-600 mb-0 leading-relaxed">
                                            Your full name, email address, mobile phone number, account password (encrypted), and notification preferences.
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 h-100">
                                        <div class="font-bold text-slate-900 text-sm mb-1.5 d-flex align-items-center gap-2">
                                            <i class="fa-solid fa-location-dot text-[#8e2a4e]"></i> Shipping & Recipient Info
                                        </div>
                                        <p class="text-xs text-slate-600 mb-0 leading-relaxed">
                                            Delivery address, pin code, state, city, recipient’s name and contact number for parcel delivery.
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 h-100">
                                        <div class="font-bold text-slate-900 text-sm mb-1.5 d-flex align-items-center gap-2">
                                            <i class="fa-solid fa-wand-magic-sparkles text-[#8e2a4e]"></i> Customization Content
                                        </div>
                                        <p class="text-xs text-slate-600 mb-0 leading-relaxed">
                                            Names, custom dates, quotes, greetings, gift card messages, and personal photos uploaded for customized printing.
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 h-100">
                                        <div class="font-bold text-slate-900 text-sm mb-1.5 d-flex align-items-center gap-2">
                                            <i class="fa-solid fa-credit-card text-[#8e2a4e]"></i> Transaction Records
                                        </div>
                                        <p class="text-xs text-slate-600 mb-0 leading-relaxed">
                                            Order ID, products ordered, transaction amount, payment mode (UPI, Card, COD), and Razorpay transaction IDs.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <!-- 3. Personalized Photos & Media Policy -->
                        <section id="custom-photos-policy" class="mb-5">
                            <h2 class="h4 font-extrabold text-slate-900 mb-3 d-flex align-items-center gap-2">
                                <span class="section-num">3</span> Personalized Photos & Custom Media Privacy
                            </h2>
                            <div class="p-4 rounded-3xl bg-rose-50/60 border border-rose-200">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="w-10 h-10 rounded-2xl bg-[#8e2a4e] text-white d-flex align-items-center justify-content-center shrink-0">
                                        <i class="fa-solid fa-camera-retro"></i>
                                    </div>
                                    <div>
                                        <h3 class="h6 font-extrabold text-rose-950 mb-1.5">Strict Confidentiality for Your Personal Memories</h3>
                                        <p class="text-xs text-rose-900 leading-relaxed mb-2.5">
                                            Because Gifts & Wraps customizes gifts with intimate family, anniversary, and birthday photos, we treat uploaded photos with utmost confidentiality:
                                        </p>
                                        <ul class="text-xs text-rose-900 ps-3 mb-0 d-flex flex-column gap-1.5 leading-relaxed">
                                            <li><strong>Manufacturing Only:</strong> Uploaded images are strictly accessed by authorized production artists solely to print or engrave your specific order.</li>
                                            <li><strong>No Marketing Display:</strong> Your personal photos or engraved plaques will <em>never</em> be posted on our social media or promotional banners without your explicit prior written consent.</li>
                                            <li><strong>Secure Storage:</strong> Media files are stored on isolated, encrypted cloud storage and automatically scheduled for deletion after order fulfillment and delivery confirmation.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <!-- 4. How We Use Information -->
                        <section id="how-we-use" class="mb-5">
                            <h2 class="h4 font-extrabold text-slate-900 mb-3 d-flex align-items-center gap-2">
                                <span class="section-num">4</span> How We Use Your Information
                            </h2>
                            <ul class="d-flex flex-column gap-2 text-sm leading-relaxed ps-3">
                                <li><strong>Order Processing & Fulfillment:</strong> Handcrafting, wrapping, packaging, and dispatching your gift orders.</li>
                                <li><strong>Order Tracking & Notifications:</strong> Sending SMS, WhatsApp updates, and emails with tracking numbers and courier links.</li>
                                <li><strong>Customer Support:</strong> Resolving inquiries regarding customization, delivery rescheduling, or replacement requests.</li>
                                <li><strong>Safety & Fraud Prevention:</strong> Verifying Cash on Delivery (COD) orders and preventing duplicate or unauthorized transactions.</li>
                                <li><strong>Service Improvements:</strong> Enhancing website navigation, category organization, and curated hamper selections.</li>
                            </ul>
                        </section>

                        <!-- 5. Payment Security -->
                        <section id="payment-security" class="mb-5">
                            <h2 class="h4 font-extrabold text-slate-900 mb-3 d-flex align-items-center gap-2">
                                <span class="section-num">5</span> Payment Security & Gateway Handling
                            </h2>
                            <p class="leading-relaxed">
                                All online payments on <strong>giftsandwraps.in</strong> are processed through <strong>Razorpay</strong>, India's leading PCI-DSS Level 1 certified payment gateway:
                            </p>
                            <div class="p-3.5 rounded-2xl bg-emerald-50/70 border border-emerald-200 text-emerald-950 text-xs font-medium leading-relaxed mb-3 d-flex gap-3">
                                <i class="fa-solid fa-lock fs-5 text-emerald-600 mt-0.5"></i>
                                <div>
                                    <strong>No Card Storage:</strong> Gifts & Wraps <strong>never</strong> collects, views, or stores your credit/debit card numbers, CVV codes, UPI PINs, or net banking passwords on our servers. All sensitive financial transactions occur securely on encrypted Razorpay servers with 256-bit SSL encryption and Two-Factor Authentication (2FA).
                                </div>
                            </div>
                        </section>

                        <!-- 6. Third-Party Sharing -->
                        <section id="third-party" class="mb-5">
                            <h2 class="h4 font-extrabold text-slate-900 mb-3 d-flex align-items-center gap-2">
                                <span class="section-num">6</span> Third-Party Service Providers
                            </h2>
                            <p class="leading-relaxed">
                                We share only essential, minimal information with vetted third-party partners strictly necessary to fulfill your purchases:
                            </p>
                            <ul class="d-flex flex-column gap-2 text-sm leading-relaxed ps-3">
                                <li><strong>Logistics & Courier Partners:</strong> Courier aggregators (e.g. Shiprocket, Delhivery, Blue Dart, DTDC) receive the recipient's name, delivery address, and contact phone number solely for parcel delivery.</li>
                                <li><strong>Payment Processors:</strong> Razorpay receives billing amounts and transaction identifiers.</li>
                                <li><strong>SMS & WhatsApp Gateways:</strong> Used exclusively to deliver your order confirmation and dispatch alerts.</li>
                            </ul>
                        </section>

                        <!-- 7. Cookies & Analytics -->
                        <section id="cookies" class="mb-5">
                            <h2 class="h4 font-extrabold text-slate-900 mb-3 d-flex align-items-center gap-2">
                                <span class="section-num">7</span> Cookies & Tracking Technologies
                            </h2>
                            <p class="leading-relaxed">
                                We use standard session cookies and local storage to:
                            </p>
                            <ul class="d-flex flex-column gap-2 text-sm leading-relaxed ps-3">
                                <li>Remember items placed in your Shopping Bag and Wishlist across visits.</li>
                                <li>Keep you authenticated and logged in securely.</li>
                                <li>Analyze aggregated, anonymized web traffic to optimize loading speed and mobile performance.</li>
                            </ul>
                            <p class="text-xs text-slate-500 mb-0">
                                You can choose to disable cookies through your individual browser settings; however, some shopping bag features may require cookies to function smoothly.
                            </p>
                        </section>

                        <!-- 8. Your Rights -->
                        <section id="your-rights" class="mb-5">
                            <h2 class="h4 font-extrabold text-slate-900 mb-3 d-flex align-items-center gap-2">
                                <span class="section-num">8</span> Your Privacy Rights
                            </h2>
                            <p class="leading-relaxed">
                                Under applicable Indian consumer and information technology regulations, you have the right to:
                            </p>
                            <ul class="d-flex flex-column gap-2 text-sm leading-relaxed ps-3">
                                <li><strong>Access & Edit:</strong> Review and update your profile name, phone, and saved addresses in your <Link href="/dashboard" class="text-[#8e2a4e] font-bold">My Account</Link> dashboard.</li>
                                <li><strong>Data Deletion:</strong> Request complete deletion of your customer profile, order history, or uploaded photos by contacting our support desk.</li>
                                <li><strong>Marketing Opt-out:</strong> Unsubscribe from promotional emails or WhatsApp updates anytime with a single click or reply.</li>
                            </ul>
                        </section>

                        <!-- 9. Grievance Officer & Contact -->
                        <section id="contact-grievance" class="mb-2">
                            <h2 class="h4 font-extrabold text-slate-900 mb-3 d-flex align-items-center gap-2">
                                <span class="section-num">9</span> Grievance Officer & Contact Details
                            </h2>
                            <p class="leading-relaxed mb-3">
                                In accordance with the Information Technology Act, 2000 and rules made thereunder, the name and contact details of our Grievance Officer are provided below:
                            </p>
                            <div class="p-4 rounded-3xl bg-slate-50 border border-slate-200">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="text-xs text-slate-400 font-bold uppercase tracking-wider mb-1">Company / Brand</div>
                                        <div class="text-sm font-extrabold text-slate-800">Gifts & Wraps</div>
                                        <div class="text-xs text-slate-500">Luxury Gifting & Personalized Studio</div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="text-xs text-slate-400 font-bold uppercase tracking-wider mb-1">Official Email</div>
                                        <a href="mailto:giftsandwraps26@gmail.com" class="text-sm font-bold text-[#8e2a4e] text-decoration-none">
                                            giftsandwraps26@gmail.com
                                        </a>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="text-xs text-slate-400 font-bold uppercase tracking-wider mb-1">Support Helpline / WhatsApp</div>
                                        <div class="text-sm font-bold text-slate-800">+91 8847764659 / +91 99342 89023</div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="text-xs text-slate-400 font-bold uppercase tracking-wider mb-1">Operating Hours</div>
                                        <div class="text-sm text-slate-700 font-medium">Monday – Saturday (10:00 AM – 7:00 PM IST)</div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </StoreLayout>
</template>

<style scoped>
.legal-body {
    font-size: 0.95rem;
    line-height: 1.7;
}

.section-num {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: #fff0f5;
    color: #8e2a4e;
    font-size: 13px;
    font-weight: 800;
}

.legal-nav .nav-link {
    transition: all 0.2s ease;
}

.legal-nav .nav-link:hover {
    padding-left: 16px !important;
}
</style>

