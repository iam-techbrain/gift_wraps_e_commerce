<script setup>
import StoreLayout from '@/Layouts/StoreLayout.vue';
import PageBanner from '@/Components/PageBanner.vue';
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <StoreLayout>
        <Head title="Returns, Replacements & Refund Policy | Gifts & Wraps" />

        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
            <PageBanner name="returns" />

            <div class="bg-white rounded-[28px] shadow-sm border border-rose-100/80 p-6 sm:p-10 space-y-8 text-slate-700">
                <!-- Highlight Box -->
                <div class="p-5 rounded-3xl bg-rose-50/70 border border-rose-200 flex flex-col sm:flex-row gap-4 items-start">
                    <div class="w-11 h-11 rounded-2xl bg-[#691733] text-white flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-shield-check text-lg"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold text-rose-950 mb-1">48-Hour Transit Damage &amp; Missing Item Guarantee</h2>
                        <p class="text-xs sm:text-sm text-rose-900 leading-relaxed mb-0">
                            If any product arrives broken, defective, wrong, or missing an item, report it within <strong>48 hours of delivery</strong> with an unboxing video and photos. We will arrange a <strong>free replacement or full refund</strong>.
                        </p>
                    </div>
                </div>

                <!-- Step by step -->
                <section class="space-y-3">
                    <h3 class="text-lg font-extrabold text-slate-900">1. How to Request a Replacement or Refund</h3>
                    <ol class="ps-4 space-y-2 text-sm leading-relaxed">
                        <li><strong>Record an Unboxing Video:</strong> Capture a continuous unboxing video starting from the sealed parcel label so transit damage or missing items are clearly visible.</li>
                        <li><strong>Notify Us Within 48 Hours:</strong> Send your Order ID, photos, and unboxing video to WhatsApp (<a href="https://wa.me/918847764659" target="_blank" class="text-[#8e2a4e] font-semibold">+91 88477 64659</a>) or email (<a href="mailto:giftsandwraps26@gmail.com" class="text-[#8e2a4e] font-semibold">giftsandwraps26@gmail.com</a>).</li>
                        <li><strong>Quick Verification:</strong> Our team reviews claims within 24 business hours and schedules a free replacement dispatch or initiates your refund.</li>
                    </ol>
                </section>

                <!-- Refund Timelines -->
                <section class="space-y-3 pt-4 border-t border-slate-100">
                    <h3 class="text-lg font-extrabold text-slate-900">2. Refund Timelines &amp; Mode</h3>
                    <ul class="ps-4 space-y-2 text-sm leading-relaxed">
                        <li><strong>Prepaid Orders:</strong> Approved refunds are credited back to your original payment method (UPI / Card / NetBanking) within <strong>5 to 7 business days</strong>.</li>
                        <li><strong>Cash on Delivery (COD) Orders:</strong> Approved refunds are transferred via UPI or bank transfer (IMPS/NEFT) within <strong>5 to 7 business days</strong> after sharing your bank/UPI details.</li>
                    </ul>
                </section>

                <!-- Non-returnable -->
                <section class="space-y-3 pt-4 border-t border-slate-100">
                    <h3 class="text-lg font-extrabold text-slate-900">3. Non-Returnable Items &amp; Cancellations</h3>
                    <ul class="ps-4 space-y-2 text-sm leading-relaxed">
                        <li><strong>Order Cancellation:</strong> Orders can be cancelled free of charge before dispatch. Once shipped, cancellations are not possible.</li>
                        <li><strong>Non-Returnable Categories:</strong> Perishable items (chocolates, food/groceries) and custom-printed/personalized items made accurately to your specifications are not eligible for return due to change of mind.</li>
                        <li><strong>Opened / Used Products:</strong> Items returned without original packaging or damaged due to misuse after delivery cannot be accepted.</li>
                    </ul>
                </section>

                <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                    <span class="text-xs text-slate-500">Need help with an existing order?</span>
                    <div class="flex gap-3">
                        <Link href="/orders" class="btn btn-outline-secondary rounded-pill px-4 py-2 text-xs font-bold text-decoration-none">
                            View My Orders
                        </Link>
                        <Link href="/contact" class="btn btn-gradient rounded-pill px-4 py-2 text-xs font-bold text-white text-decoration-none">
                            Contact Support
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </StoreLayout>
</template>
