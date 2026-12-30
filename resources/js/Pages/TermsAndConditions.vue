<script setup>
import { Head, Link } from '@inertiajs/vue3';
import StoreLayout from '@/Layouts/StoreLayout.vue';
import PageBanner from '@/Components/PageBanner.vue';

const lastUpdated = 'November 11, 2026';
</script>

<template>
    <StoreLayout>
        <Head title="Terms & Conditions | Gifts & Wraps" />

        <div class="container-max py-5">
            <!-- Header Banner -->
            <PageBanner name="terms" />

            <!-- Content Layout -->
            <div class="row g-4 g-lg-5">
                <!-- Left Sticky Quick Links Navigation -->
                <div class="col-lg-3 d-none d-lg-block">
                    <div class="sticky-top" style="top: 100px; z-index: 10;">
                        <div class="bg-white rounded-3xl p-4 border border-rose-100 shadow-sm">
                            <div class="text-xs font-bold uppercase tracking-wider text-rose-800 mb-3 d-flex align-items-center gap-2">
                                <i class="fa-solid fa-list-check text-amber-500"></i> Terms Sections
                            </div>
                            <nav class="nav flex-column gap-1.5 legal-nav text-xs font-semibold">
                                <a class="nav-link px-3 py-2 rounded-xl text-slate-600 hover:text-[#8e2a4e] hover:bg-rose-50 transition" href="#acceptance">
                                    1. Acceptance of Terms
                                </a>
                                <a class="nav-link px-3 py-2 rounded-xl text-slate-600 hover:text-[#8e2a4e] hover:bg-rose-50 transition" href="#account-eligibility">
                                    2. Account & Eligibility
                                </a>
                                <a class="nav-link px-3 py-2 rounded-xl text-slate-600 hover:text-[#8e2a4e] hover:bg-rose-50 transition" href="#handcrafted-pricing">
                                    3. Products & Pricing
                                </a>
                                <a class="nav-link px-3 py-2 rounded-xl text-slate-600 hover:text-[#8e2a4e] hover:bg-rose-50 transition" href="#customized-orders">
                                    4. Customized Gift Orders
                                </a>
                                <a class="nav-link px-3 py-2 rounded-xl text-slate-600 hover:text-[#8e2a4e] hover:bg-rose-50 transition" href="#payments-cod">
                                    5. Payments & COD Policy
                                </a>
                                <a class="nav-link px-3 py-2 rounded-xl text-slate-600 hover:text-[#8e2a4e] hover:bg-rose-50 transition" href="#shipping-delivery">
                                    6. Shipping & Delivery
                                </a>
                                <a class="nav-link px-3 py-2 rounded-xl text-slate-600 hover:text-[#8e2a4e] hover:bg-rose-50 transition" href="#cancellation-refunds">
                                    7. Returns & Refunds
                                </a>
                                <a class="nav-link px-3 py-2 rounded-xl text-slate-600 hover:text-[#8e2a4e] hover:bg-rose-50 transition" href="#intellectual-property">
                                    8. Intellectual Property
                                </a>
                                <a class="nav-link px-3 py-2 rounded-xl text-slate-600 hover:text-[#8e2a4e] hover:bg-rose-50 transition" href="#governing-law">
                                    9. Governing Law
                                </a>
                                <a class="nav-link px-3 py-2 rounded-xl text-slate-600 hover:text-[#8e2a4e] hover:bg-rose-50 transition" href="#contact-support">
                                    10. Contact Information
                                </a>
                            </nav>

                            <div class="mt-4 pt-3 border-top border-slate-100 text-center">
                                <div class="text-[11px] text-slate-400 font-medium">Questions about orders?</div>
                                <a
                                    href="https://wa.me/918847764659?text=Hello%20I%20have%20a%20question%20regarding%20terms%20and%20orders"
                                    target="_blank"
                                    class="btn btn-outline-danger btn-sm rounded-pill w-100 mt-2 text-xs font-bold py-1.5"
                                >
                                    <i class="fa-brands fa-whatsapp me-1 text-emerald-500"></i> WhatsApp Support
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Terms Content -->
                <div class="col-lg-9">
                    <div class="bg-white rounded-3xl p-4 p-md-5 border border-slate-100 shadow-sm text-slate-700 legal-body">
                        <!-- Top Metadata Badge -->
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pb-4 mb-4 border-bottom border-slate-100">
                            <div class="d-inline-flex align-items-center gap-2 px-3 py-1.5 rounded-full bg-rose-50 text-[#8e2a4e] font-bold text-xs">
                                <i class="fa-solid fa-clock-rotate-left"></i>
                                <span>Last Updated: {{ lastUpdated }}</span>
                            </div>
                            <div class="text-xs text-slate-400 font-medium">
                                Valid for all orders placed on giftsandwraps.in
                            </div>
                        </div>

                        <!-- 1. Acceptance of Terms -->
                        <section id="acceptance" class="mb-5">
                            <h2 class="h4 font-extrabold text-slate-900 mb-3 d-flex align-items-center gap-2">
                                <span class="section-num">1</span> Acceptance of Terms
                            </h2>
                            <p class="leading-relaxed">
                                Welcome to <strong>Gifts & Wraps</strong> ("giftsandwraps.in"). By accessing our website, browsing our gift collections, ordering bespoke hampers, or submitting service inquiries, you acknowledge that you have read, understood, and agree to be bound by these Terms & Conditions.
                            </p>
                            <p class="leading-relaxed mb-0">
                                If you do not agree with any part of these terms, please do not use our website or services. We reserve the right to revise these terms at any time with an updated effective date.
                            </p>
                        </section>

                        <!-- 2. Account & Eligibility -->
                        <section id="account-eligibility" class="mb-5">
                            <h2 class="h4 font-extrabold text-slate-900 mb-3 d-flex align-items-center gap-2">
                                <span class="section-num">2</span> Account Registration & Eligibility
                            </h2>
                            <p class="leading-relaxed">
                                You must be at least 18 years of age or accessing the website under the supervision of a parent or legal guardian to complete transactions. You are responsible for:
                            </p>
                            <ul class="d-flex flex-column gap-2 text-sm leading-relaxed ps-3">
                                <li>Maintaining the confidentiality of your account credentials and password.</li>
                                <li>Providing accurate, current, and complete delivery addresses and active recipient phone numbers.</li>
                                <li>All activities and purchases that occur under your registered customer account.</li>
                            </ul>
                        </section>

                        <!-- 3. Products & Pricing -->
                        <section id="handcrafted-pricing" class="mb-5">
                            <h2 class="h4 font-extrabold text-slate-900 mb-3 d-flex align-items-center gap-2">
                                <span class="section-num">3</span> Products, Handcrafted Variations & Pricing
                            </h2>
                            <p class="leading-relaxed">
                                At Gifts & Wraps, our gift boxes, artisan wrapping, and celebration hampers are handcrafted with precision and care.
                            </p>
                            <div class="p-3.5 rounded-2xl bg-amber-50/70 border border-amber-200 text-amber-950 text-xs font-medium leading-relaxed mb-3 d-flex gap-3">
                                <i class="fa-solid fa-ribbon fs-5 text-amber-600 mt-0.5"></i>
                                <div>
                                    <strong>Artisanal Nature & Variations:</strong> Because every gift hamper and luxury wrap is individually hand-assembled, slight natural variations in ribbon placement, box textures, wood grain engravings, and floral arrangements may occur. These subtle differences celebrate the uniqueness of artisanal craft.
                                </div>
                            </div>
                            <p class="text-sm leading-relaxed mb-0">
                                All prices are listed in Indian Rupees (INR) and are inclusive of applicable GST unless explicitly stated otherwise. We reserve the right to modify prices or correct unintentional typographical pricing errors before order confirmation.
                            </p>
                        </section>

                        <!-- 4. Customized Gift Orders -->
                        <section id="customized-orders" class="mb-5">
                            <h2 class="h4 font-extrabold text-slate-900 mb-3 d-flex align-items-center gap-2">
                                <span class="section-num">4</span> Customized & Personalized Orders Policy
                            </h2>
                            <p class="leading-relaxed">
                                Personalized items—such as photo coffee mugs, engraved wooden plaques, custom t-shirts, personalized keychains, and photo frames—require careful review prior to submission:
                            </p>
                            <ul class="d-flex flex-column gap-2 text-sm leading-relaxed ps-3 mb-3">
                                <li><strong>Spellings & Details:</strong> Please double-check recipient names, dates, and greeting text carefully. Gifts & Wraps prints exactly what is provided.</li>
                                <li><strong>Photo Resolution:</strong> For best results on mugs and wood plaques, upload high-resolution images. Low-resolution photos may result in graininess, which is not considered a manufacturing defect.</li>
                                <li><strong>No Cancellations After Production Starts:</strong> Once a personalized item enters production or printing, orders cannot be cancelled, refunded, or modified.</li>
                            </ul>
                        </section>

                        <!-- 5. Payments & COD Policy -->
                        <section id="payments-cod" class="mb-5">
                            <h2 class="h4 font-extrabold text-slate-900 mb-3 d-flex align-items-center gap-2">
                                <span class="section-num">5</span> Payments & Cash on Delivery (COD)
                            </h2>
                            <p class="leading-relaxed">
                                We accept secure payments via:
                            </p>
                            <div class="row g-2.5 my-2">
                                <div class="col-sm-6 col-md-3">
                                    <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200 text-center">
                                        <i class="fa-solid fa-mobile-screen text-[#8e2a4e] fs-4 mb-1"></i>
                                        <div class="text-xs font-bold text-slate-800">UPI Instant</div>
                                        <div class="text-[11px] text-slate-500">GPay, PhonePe, Paytm</div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-3">
                                    <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200 text-center">
                                        <i class="fa-solid fa-credit-card text-[#8e2a4e] fs-4 mb-1"></i>
                                        <div class="text-xs font-bold text-slate-800">Debit & Credit Cards</div>
                                        <div class="text-[11px] text-slate-500">Visa, Mastercard, RuPay</div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-3">
                                    <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200 text-center">
                                        <i class="fa-solid fa-building-columns text-[#8e2a4e] fs-4 mb-1"></i>
                                        <div class="text-xs font-bold text-slate-800">Net Banking</div>
                                        <div class="text-[11px] text-slate-500">All Major Indian Banks</div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-3">
                                    <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200 text-center">
                                        <i class="fa-solid fa-hand-holding-dollar text-[#8e2a4e] fs-4 mb-1"></i>
                                        <div class="text-xs font-bold text-slate-800">Cash on Delivery</div>
                                        <div class="text-[11px] text-slate-500">Verified PIN codes</div>
                                    </div>
                                </div>
                            </div>
                            <p class="text-xs text-slate-600 mt-2">
                                <strong>COD Verification Note:</strong> For high-value hampers or personalized items chosen with Cash on Delivery, our customer verification team may reach out via phone call or WhatsApp to confirm the recipient's availability before dispatch.
                            </p>
                        </section>

                        <!-- 6. Shipping & Delivery -->
                        <section id="shipping-delivery" class="mb-5">
                            <h2 class="h4 font-extrabold text-slate-900 mb-3 d-flex align-items-center gap-2">
                                <span class="section-num">6</span> Shipping, Delivery Timelines & Tracking
                            </h2>
                            <ul class="d-flex flex-column gap-2 text-sm leading-relaxed ps-3">
                                <li><strong>Shipping Charges:</strong> Enjoy <strong>Free Delivery on orders above ₹500</strong>. Orders below ₹500 carry a flat standard shipping fee.</li>
                                <li><strong>Delivery Timelines:</strong> Standard orders are dispatched within 24–48 hours. Delivery typically takes <strong>3 to 7 business days</strong> depending on delivery city/pincode.</li>
                                <li><strong>Festive & Peak Season:</strong> During major festivals (Diwali, Rakhi, Valentine's, New Year), courier deliveries across India may encounter transit delays. We strongly recommend placing celebration orders in advance.</li>
                                <li><strong>Recipient Unavailability:</strong> Our delivery partners will attempt delivery up to three (3) times. If the recipient is unavailable or refuses the parcel, return shipping charges may apply.</li>
                            </ul>
                        </section>

                        <!-- 7. Returns & Refunds -->
                        <section id="cancellation-refunds" class="mb-5">
                            <h2 class="h4 font-extrabold text-slate-900 mb-3 d-flex align-items-center gap-2">
                                <span class="section-num">7</span> Returns, Replacements & Refund Policy
                            </h2>
                            <p class="text-xs text-slate-600 mb-2">
                                For full step-by-step instructions, please visit our dedicated <Link href="/returns" class="text-[#8e2a4e] font-bold">Returns & Refunds</Link> page.
                            </p>
                            <div class="p-4 rounded-3xl bg-rose-50/70 border border-rose-200 mb-3">
                                <h3 class="h6 font-extrabold text-rose-950 mb-2">
                                    <i class="fa-solid fa-box-tissue text-[#8e2a4e] me-1.5"></i> Damaged / Transit Defect Replacement
                                </h3>
                                <p class="text-xs text-rose-900 leading-relaxed mb-2">
                                    If your gift hamper or personalized item arrives broken, damaged in transit, or missing an item, we will happily provide a <strong>free replacement or full refund</strong>:
                                </p>
                                <ul class="text-xs text-rose-900 ps-3 mb-0 d-flex flex-column gap-1.5 leading-relaxed">
                                    <li><strong>Notification Window:</strong> Report the damage to our WhatsApp or email within <strong>48 hours of parcel delivery</strong>.</li>
                                    <li><strong>Proof Required:</strong> Please share clear photos and an unboxing video of the damaged item and packaging box.</li>
                                    <li><strong>Non-returnable Items:</strong> Perishable goods (chocolates, fresh edible treats) and correctly made custom-printed items cannot be returned due to change of mind.</li>
                                    <li><strong>Refund Timeline:</strong> Approved refunds are credited back to your original payment method (Bank/UPI/Card) within <strong>5 to 7 business days</strong>.</li>
                                </ul>
                            </div>
                        </section>

                        <!-- 8. Intellectual Property -->
                        <section id="intellectual-property" class="mb-5">
                            <h2 class="h4 font-extrabold text-slate-900 mb-3 d-flex align-items-center gap-2">
                                <span class="section-num">8</span> Intellectual Property Rights
                            </h2>
                            <p class="leading-relaxed mb-0">
                                All content on giftsandwraps.in—including our brand name "Gifts & Wraps," bespoke logo, hampers artwork, product photography, banner designs, graphics, and software code—is the proprietary property of Gifts & Wraps and is protected by Indian copyright and intellectual property laws. Unauthorized reproduction or commercial use is strictly prohibited.
                            </p>
                        </section>

                        <!-- 9. Governing Law -->
                        <section id="governing-law" class="mb-5">
                            <h2 class="h4 font-extrabold text-slate-900 mb-3 d-flex align-items-center gap-2">
                                <span class="section-num">9</span> Governing Law & Jurisdiction
                            </h2>
                            <p class="leading-relaxed mb-0">
                                These Terms & Conditions shall be governed by, construed, and enforced in accordance with the laws of <strong>India</strong>. Any disputes, claims, or controversies arising from or relating to the use of this website or orders placed shall be subject to the exclusive jurisdiction of the competent courts in India.
                            </p>
                        </section>

                        <!-- 10. Contact Information -->
                        <section id="contact-support" class="mb-2">
                            <h2 class="h4 font-extrabold text-slate-900 mb-3 d-flex align-items-center gap-2">
                                <span class="section-num">10</span> Contact & Customer Support
                            </h2>
                            <p class="leading-relaxed mb-3">
                                For any questions regarding our terms, order tracking, corporate gifting, or support, feel free to reach out to our dedicated care team:
                            </p>
                            <div class="p-4 rounded-3xl bg-slate-50 border border-slate-200">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="text-xs text-slate-400 font-bold uppercase tracking-wider mb-1">Store Brand</div>
                                        <div class="text-sm font-extrabold text-slate-800">Gifts & Wraps</div>
                                        <div class="text-xs text-slate-500">Handcrafted Gifts, Hampers & Custom Keepsakes</div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="text-xs text-slate-400 font-bold uppercase tracking-wider mb-1">Support Email</div>
                                        <a href="mailto:giftsandwraps26@gmail.com" class="text-sm font-bold text-[#8e2a4e] text-decoration-none">
                                            giftsandwraps26@gmail.com
                                        </a>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="text-xs text-slate-400 font-bold uppercase tracking-wider mb-1">WhatsApp & Call Helpline</div>
                                        <div class="text-sm font-bold text-slate-800">+91 8847764659 / +91 99342 89023</div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="text-xs text-slate-400 font-bold uppercase tracking-wider mb-1">Online Store</div>
                                        <div class="text-sm font-bold text-slate-800">https://giftsandwraps.in</div>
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

