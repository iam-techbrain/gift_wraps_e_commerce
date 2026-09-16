<script setup>
import { Head, Link } from '@inertiajs/vue3';
import StoreLayout from '@/Layouts/StoreLayout.vue';
import Pagination from '@/Components/Pagination.vue';

defineProps({
    orders: {
        type: Object,
        required: true,
    },
});

const getStatusBadge = (status) => {
    switch (status) {
        case 'delivered':
            return 'bg-emerald-50 text-emerald-700 border-emerald-200';
        case 'shipped':
            return 'bg-blue-50 text-blue-700 border-blue-200';
        case 'processing':
            return 'bg-amber-50 text-amber-700 border-amber-200';
        case 'cancelled':
            return 'bg-rose-50 text-rose-700 border-rose-200';
        default:
            return 'bg-slate-50 text-slate-700 border-slate-200';
    }
};
</script>

<template>
    <StoreLayout>
        <Head title="My Orders & Order History | Gifts and Wraps" />

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
            
            <div class="bg-gradient-to-r from-[#5c1830] to-[#8e2a4e] rounded-3xl p-6 sm:p-10 text-white shadow-xl">
                <span class="text-xs font-bold uppercase tracking-widest text-pink-200">Customer Portal</span>
                <h1 class="text-2xl sm:text-4xl font-serif font-extrabold mt-1">My Orders & Tracking</h1>
                <p class="text-xs sm:text-sm text-pink-100 mt-1">
                    Track the live delivery progress and history of your handcrafted gifts and hampers.
                </p>
            </div>

            <div v-if="orders.data && orders.data.length > 0" class="space-y-4">
                <div
                    v-for="order in orders.data"
                    :key="order.id"
                    class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm hover:shadow-md transition space-y-4"
                >
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-slate-100 gap-2">
                        <div class="space-y-1">
                            <div class="flex items-center gap-3">
                                <span class="font-extrabold text-base text-slate-900">Order #{{ order.order_number || order.id }}</span>
                                <span
                                    class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider border"
                                    :class="getStatusBadge((order.order_status || order.status || 'pending').toLowerCase())"
                                >
                                    {{ order.order_status || order.status || 'pending' }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-500">
                                Placed on {{ new Date(order.created_at).toLocaleDateString('en-IN', { day: 'numeric', month: 'short', year: 'numeric' }) }}
                            </p>
                        </div>

                        <div class="flex items-center gap-4">
                            <div class="text-right">
                                <span class="text-xs text-slate-400 block">Total Amount</span>
                                <span class="text-base font-black text-slate-900">
                                    ₹{{ Number(order.total_amount).toLocaleString('en-IN') }}
                                </span>
                            </div>
                            <Link
                                :href="`/orders/${order.id}`"
                                class="px-4 py-2 bg-[#8e2a4e] hover:bg-[#721e3d] text-white text-xs font-bold rounded-xl shadow transition"
                            >
                                Track & View
                            </Link>
                        </div>
                    </div>

                    <!-- Items Quick Preview -->
                    <div v-if="order.items && order.items.length > 0" class="flex flex-wrap items-center gap-3">
                        <div
                            v-for="item in order.items"
                            :key="item.id"
                            class="flex items-center gap-2 bg-slate-50 rounded-xl p-1.5 pr-3 border border-slate-100 text-xs"
                        >
                            <img
                                v-if="item.product?.image"
                                :src="item.product.image.startsWith('http') ? item.product.image : (item.product.image.startsWith('uploads/') ? `/${item.product.image}` : `/storage/${item.product.image}`)"
                                class="w-8 h-8 rounded-lg object-cover"
                            />
                            <span class="font-bold text-slate-700 truncate max-w-[120px]">{{ item.product?.name || 'Gift' }}</span>
                            <span class="text-slate-400 font-medium">x{{ item.quantity }}</span>
                        </div>
                    </div>
                </div>

                <Pagination :links="orders.links" />
            </div>

            <!-- Empty Orders State -->
            <div v-else class="text-center py-20 bg-white rounded-3xl border border-slate-100 shadow-sm">
                <div class="w-20 h-20 rounded-full bg-pink-50 text-[#8e2a4e] flex items-center justify-center mx-auto text-3xl mb-4">
                    <i class="fa-solid fa-truck-ramp-box"></i>
                </div>
                <h2 class="text-xl font-serif font-extrabold text-slate-800">No Orders Yet</h2>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                    You haven't placed any gift orders yet. Explore our curated collections to send your first surprise!
                </p>
                <Link
                    href="/products"
                    class="mt-6 inline-flex items-center gap-2 px-6 py-3 bg-[#8e2a4e] text-white text-xs font-extrabold rounded-full shadow hover:bg-[#721e3d] transition"
                >
                    Start Shopping <i class="fa-solid fa-arrow-right"></i>
                </Link>
            </div>

        </div>
    </StoreLayout>
</template>
