<script setup>
import { ref } from 'vue';
import StoreLayout from '@/Layouts/StoreLayout.vue';
import PageBanner from '@/Components/PageBanner.vue';
import { Head, Link } from '@inertiajs/vue3';

const form = ref({
    name: '',
    phone: '',
    subject: 'Order & Delivery Inquiry',
    message: '',
});

const sendViaWhatsApp = () => {
    const text = `Hello Gifts & Wraps!%0A*Name:* ${encodeURIComponent(form.value.name)}%0A*Phone:* ${encodeURIComponent(form.value.phone)}%0A*Topic:* ${encodeURIComponent(form.value.subject)}%0A*Message:* ${encodeURIComponent(form.value.message)}`;
    window.open(`https://wa.me/918847764659?text=${text}`, '_blank', 'noopener,noreferrer');
};
</script>

<template>
    <StoreLayout>
        <Head title="Contact Us | Gifts & Wraps" />

        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
            <PageBanner name="contact" />

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Contact Channels -->
                <div class="lg:col-span-5 space-y-4">
                    <div class="bg-white rounded-[24px] shadow-sm border border-rose-100/80 p-6 space-y-5">
                        <h2 class="text-xl font-extrabold text-slate-900" style="font-family: 'Playfair Display', Georgia, serif;">
                            Direct Support Channels
                        </h2>

                        <a href="https://wa.me/918847764659?text=Hello%20Gifts%20%26%20Wraps" target="_blank" rel="noopener noreferrer" class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-emerald-50/70 border border-emerald-200 text-decoration-none hover:bg-emerald-50 transition">
                            <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0">
                                <i class="fa-brands fa-whatsapp text-lg"></i>
                            </div>
                            <div>
                                <div class="font-bold text-slate-900 text-sm">WhatsApp Support (Fastest)</div>
                                <div class="text-xs text-emerald-800 font-semibold">+91 88477 64659</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">Order help, bulk return gifts &amp; unboxing claims</div>
                            </div>
                        </a>

                        <a href="tel:+919934289023" class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-decoration-none hover:bg-rose-50/40 transition">
                            <div class="w-10 h-10 rounded-xl bg-[#691733] text-white flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-phone"></i>
                            </div>
                            <div>
                                <div class="font-bold text-slate-900 text-sm">Phone Support</div>
                                <div class="text-xs text-slate-700 font-semibold">+91 99342 89023</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">Mon – Sat, 10:00 AM – 7:00 PM IST</div>
                            </div>
                        </a>

                        <a href="mailto:giftsandwraps26@gmail.com" class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-decoration-none hover:bg-rose-50/40 transition">
                            <div class="w-10 h-10 rounded-xl bg-rose-100 text-[#691733] flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <div>
                                <div class="font-bold text-slate-900 text-sm">Email</div>
                                <div class="text-xs text-slate-700 font-semibold">giftsandwraps26@gmail.com</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">Replies within 24 business hours</div>
                            </div>
                        </a>

                        <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-slate-50 border border-slate-200">
                            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <div>
                                <div class="font-bold text-slate-900 text-sm">Store Address</div>
                                <div class="text-xs text-slate-600 leading-relaxed mt-0.5">
                                    Shop No. 12, Ground Floor, City Center Mall, Fraser Road, Patna, Bihar 800001
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Inquiry Form -->
                <div class="lg:col-span-7">
                    <div class="bg-white rounded-[24px] shadow-sm border border-rose-100/80 p-6 sm:p-8">
                        <h2 class="text-xl font-extrabold text-slate-900 mb-1" style="font-family: 'Playfair Display', Georgia, serif;">
                            Send Us a Message
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-500 mb-5">
                            Fill in your details and send your inquiry straight to our WhatsApp desk for a quick response.
                        </p>

                        <form @submit.prevent="sendViaWhatsApp" class="space-y-4">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Your Name *</label>
                                    <input
                                        v-model="form.name"
                                        type="text"
                                        required
                                        placeholder="e.g. Priya Sharma"
                                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#8e2a4e]"
                                    />
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Phone / WhatsApp *</label>
                                    <input
                                        v-model="form.phone"
                                        type="tel"
                                        required
                                        placeholder="+91 98XXXXXXXX"
                                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#8e2a4e]"
                                    />
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Topic</label>
                                <select
                                    v-model="form.subject"
                                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#8e2a4e]"
                                >
                                    <option>Order &amp; Delivery Inquiry</option>
                                    <option>Bulk / Return Gifts Quote</option>
                                    <option>Custom Gift Wrapping</option>
                                    <option>Damaged Item / Replacement Claim</option>
                                    <option>Other Question</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Message *</label>
                                <textarea
                                    v-model="form.message"
                                    rows="4"
                                    required
                                    placeholder="Share your order number, product name, or quantity details..."
                                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#8e2a4e]"
                                ></textarea>
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                                <Link href="/faqs" class="text-xs font-semibold text-[#8e2a4e] text-decoration-none hover:underline">
                                    Check FAQs first →
                                </Link>
                                <button type="submit" class="btn btn-gradient rounded-pill px-5 py-2.5 text-sm font-bold text-white d-inline-flex align-items-center gap-2">
                                    <i class="fa-brands fa-whatsapp"></i>
                                    <span>Send via WhatsApp</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </StoreLayout>
</template>
