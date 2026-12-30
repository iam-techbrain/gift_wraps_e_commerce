<script setup>
import { ref } from 'vue';
import StoreLayout from '@/Layouts/StoreLayout.vue';
import PageBanner from '@/Components/PageBanner.vue';
import { Head, Link } from '@inertiajs/vue3';

const openIndex = ref(0);

const faqs = [
    {
        q: 'What are the delivery charges and when is shipping free?',
        a: 'Delivery is FREE on all orders above ₹500. For orders below ₹500, a nominal flat shipping fee applies and is clearly shown in your cart summary before checkout.',
    },
    {
        q: 'How long does delivery take across India?',
        a: 'All standard orders are dispatched within 24–48 hours and typically arrive in 3 to 7 business days depending on your city and pincode. During major festivals, courier transit may take 1–2 extra days.',
    },
    {
        q: 'Do you offer Cash on Delivery (COD)?',
        a: 'Yes! Cash on Delivery is available on eligible orders. For high-value or custom-wrapped orders, our team may confirm availability via phone or WhatsApp before dispatch.',
    },
    {
        q: 'Can I add gift wrapping and a personal note to my order?',
        a: 'Yes. On the Cart & Checkout page, you can select the Gift Wrapping & Card add-on and type your custom delivery/gift note.',
    },
    {
        q: 'Do you take bulk orders for birthday return gifts or events?',
        a: 'Yes! We supply bulk return gifts (toys, stationery, chocolates, kids’ items) for birthdays, school events, and corporate celebrations. Message us on WhatsApp (+91 88477 64659) or visit our Services page for bulk pricing.',
    },
    {
        q: 'What if my item arrives damaged or something is missing?',
        a: 'Please share clear photos and an unboxing video on WhatsApp (+91 88477 64659) or email (giftsandwraps26@gmail.com) within 48 hours of delivery. We will arrange a free replacement or a full refund within 5–7 business days.',
    },
    {
        q: 'Can I cancel my order after placing it?',
        a: 'Orders can be cancelled before they are dispatched. Contact our support team on WhatsApp as soon as possible with your Order ID.',
    },
];

const toggleFaq = (idx) => {
    openIndex.value = openIndex.value === idx ? -1 : idx;
};
</script>

<template>
    <StoreLayout>
        <Head title="Frequently Asked Questions | Gifts & Wraps" />

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
            <PageBanner name="faqs" />

            <div class="space-y-3">
                <div
                    v-for="(item, idx) in faqs"
                    :key="idx"
                    class="bg-white rounded-2xl border border-rose-100/90 shadow-sm overflow-hidden transition"
                >
                    <button
                        type="button"
                        @click="toggleFaq(idx)"
                        class="w-full px-5 py-4 text-left flex items-center justify-between gap-4 bg-white border-0"
                    >
                        <span class="font-bold text-slate-900 text-sm sm:text-base">{{ item.q }}</span>
                        <i
                            class="fa-solid fa-chevron-down text-xs text-[#8e2a4e] transition-transform duration-200"
                            :class="{ 'rotate-180': openIndex === idx }"
                        ></i>
                    </button>
                    <div v-show="openIndex === idx" class="px-5 pb-4 pt-1 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-100">
                        {{ item.a }}
                    </div>
                </div>
            </div>

            <div class="mt-8 p-6 rounded-3xl bg-rose-50/70 border border-rose-200 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div>
                    <h3 class="font-extrabold text-slate-900 text-base mb-1">Still have a question?</h3>
                    <p class="text-xs sm:text-sm text-slate-600 mb-0">Our support team is happy to help via WhatsApp, phone, or email.</p>
                </div>
                <Link href="/contact" class="btn btn-gradient rounded-pill px-5 py-2.5 text-xs font-bold text-white text-decoration-none">
                    Contact Us
                </Link>
            </div>
        </div>
    </StoreLayout>
</template>
