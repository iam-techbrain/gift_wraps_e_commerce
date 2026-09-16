<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    links: {
        type: Array,
        required: true,
    },
});
</script>

<template>
    <div v-if="links && links.length > 3" class="flex flex-wrap items-center justify-center gap-1.5 mt-8">
        <template v-for="(link, index) in links" :key="index">
            <span
                v-if="!link.url"
                class="px-3.5 py-2 text-xs font-semibold text-slate-400 bg-slate-100 rounded-xl cursor-not-allowed select-none"
                v-html="link.label"
            />
            <Link
                v-else
                :href="link.url"
                preserve-scroll
                class="px-3.5 py-2 text-xs font-bold rounded-xl transition duration-200 select-none"
                :class="link.active 
                    ? 'bg-gradient-to-r from-[#8e2a4e] to-[#5c1830] text-white shadow-md' 
                    : 'bg-white text-slate-700 hover:bg-pink-50 hover:text-[#8e2a4e] border border-slate-200'"
                v-html="link.label"
            />
        </template>
    </div>
</template>
