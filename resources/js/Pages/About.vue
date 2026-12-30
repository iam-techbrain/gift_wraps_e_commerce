<script setup>
import StoreLayout from '@/Layouts/StoreLayout.vue';
import PageBanner from '@/Components/PageBanner.vue';
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <StoreLayout>
        <Head title="About Us | Gifts & Wraps" />

        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
            <PageBanner name="about" />

            <div class="bg-white rounded-[28px] shadow-sm border border-rose-100/80 p-6 sm:p-10 md:p-12 space-y-10">
                <!-- Story Intro -->
                <section class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-7 space-y-4">
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-rose-50 text-[#691733] text-xs font-bold uppercase tracking-wider border border-rose-200">
                            <i class="fa-solid fa-sparkles"></i> Who We Are
                        </span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-snug" style="font-family: 'Playfair Display', Georgia, serif;">
                            Affordable Gifts, Return Gifts &amp; Thoughtful Wrapping for Every Celebration
                        </h2>
                        <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                            Born in <strong>Patna, Bihar</strong>, <strong>Gifts &amp; Wraps</strong> was created with a simple belief: meaningful gifting should be joyful, accessible, and beautifully presented — without inflated price tags.
                        </p>
                        <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                            Whether you are planning a child's birthday party and need bulk return gifts, picking out a baby cradle or kids’ ride-on toy, or personalizing a keepsake for a loved one, we hand-check every item and wrap it with care before dispatching across India.
                        </p>
                    </div>
                    <div class="lg:col-span-5">
                        <div class="p-6 rounded-3xl bg-gradient-to-br from-[#5c1830] to-[#8e2a4e] text-white shadow-lg space-y-4">
                            <div class="flex items-center gap-3">
                                <div class="w-11 h-11 rounded-2xl bg-white/15 flex items-center justify-center text-amber-300 text-lg">
                                    <i class="fa-solid fa-store"></i>
                                </div>
                                <div>
                                    <div class="text-xs uppercase tracking-wider text-amber-200 font-bold">Our Storefront</div>
                                    <div class="font-bold text-base">City Center Mall, Patna</div>
                                </div>
                            </div>
                            <p class="text-xs sm:text-sm text-rose-100 leading-relaxed mb-0">
                                Shop No. 12, Ground Floor, City Center Mall, Fraser Road, Patna, Bihar 800001
                            </p>
                            <div class="pt-2 border-t border-white/15 grid grid-cols-2 gap-3 text-xs">
                                <div>
                                    <div class="text-amber-200 font-bold">Free Delivery</div>
                                    <div>Orders above ₹500</div>
                                </div>
                                <div>
                                    <div class="text-amber-200 font-bold">Pan-India Shipping</div>
                                    <div>3–7 business days</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Why Choose Us -->
                <section class="pt-6 border-t border-slate-100">
                    <h3 class="text-xl font-extrabold text-slate-900 mb-5">What Makes Gifts &amp; Wraps Different</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-100 space-y-2">
                            <div class="w-10 h-10 rounded-xl bg-rose-100 text-[#691733] flex items-center justify-center">
                                <i class="fa-solid fa-tags"></i>
                            </div>
                            <h4 class="font-bold text-slate-900 text-sm">Honest, Affordable Prices</h4>
                            <p class="text-xs text-slate-600 leading-relaxed mb-0">
                                Curated toys, return gifts, stationery, chocolates, and baby essentials priced fairly for everyday celebrations.
                            </p>
                        </div>

                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-100 space-y-2">
                            <div class="w-10 h-10 rounded-xl bg-rose-100 text-[#691733] flex items-center justify-center">
                                <i class="fa-solid fa-gift"></i>
                            </div>
                            <h4 class="font-bold text-slate-900 text-sm">Custom Gift Wrapping</h4>
                            <p class="text-xs text-slate-600 leading-relaxed mb-0">
                                Add signature gift wrapping &amp; personal message cards right at checkout so your gift arrives ready to delight.
                            </p>
                        </div>

                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-100 space-y-2">
                            <div class="w-10 h-10 rounded-xl bg-rose-100 text-[#691733] flex items-center justify-center">
                                <i class="fa-solid fa-truck-fast"></i>
                            </div>
                            <h4 class="font-bold text-slate-900 text-sm">3–7 Day Pan-India Delivery</h4>
                            <p class="text-xs text-slate-600 leading-relaxed mb-0">
                                Dispatched within 24–48 hours with Free Delivery on orders above ₹500 and Cash on Delivery support.
                            </p>
                        </div>

                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-100 space-y-2">
                            <div class="w-10 h-10 rounded-xl bg-rose-100 text-[#691733] flex items-center justify-center">
                                <i class="fa-solid fa-shield-heart"></i>
                            </div>
                            <h4 class="font-bold text-slate-900 text-sm">48-Hour Damage Guarantee</h4>
                            <p class="text-xs text-slate-600 leading-relaxed mb-0">
                                If anything arrives damaged in transit, share an unboxing video within 48 hours for a free replacement or refund.
                            </p>
                        </div>
                    </div>
                </section>

                <!-- CTA -->
                <section class="p-6 rounded-3xl bg-rose-50/70 border border-rose-200 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div>
                        <h4 class="font-extrabold text-slate-900 text-base mb-1">Planning a birthday or bulk return-gift order?</h4>
                        <p class="text-xs sm:text-sm text-slate-600 mb-0">
                            Browse our full catalog or reach out to our team for custom quantities and wrapping.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <Link href="/products" class="btn btn-gradient rounded-pill px-4 py-2 text-xs font-bold text-white text-decoration-none">
                            Browse Gifts
                        </Link>
                        <Link href="/contact" class="btn btn-outline-secondary rounded-pill px-4 py-2 text-xs font-bold text-decoration-none">
                            Contact Us
                        </Link>
                    </div>
                </section>
            </div>
        </div>
    </StoreLayout>
</template>
