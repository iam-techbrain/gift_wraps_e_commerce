<template>
    <div class="product-skeleton-card d-flex flex-column h-100 position-relative rounded-2xl overflow-hidden bg-white border border-slate-200/80 shadow-sm">
        <!-- Image Box Skeleton -->
        <div class="skeleton-shimmer position-relative" style="height: 200px; width: 100%;">
            <div class="position-absolute top-3 start-3 w-16 h-5 rounded-full skeleton-shimmer bg-slate-300/40"></div>
            <div class="position-absolute top-3 end-3 w-8 h-8 rounded-full skeleton-shimmer bg-slate-300/40"></div>
        </div>

        <!-- Details Skeleton -->
        <div class="p-3 p-lg-3.5 d-flex flex-column flex-grow-1 space-y-2.5">
            <!-- Category Tag -->
            <div class="w-20 h-3 rounded-md skeleton-shimmer"></div>

            <!-- Title (2 lines) -->
            <div class="space-y-1.5 my-1">
                <div class="w-full h-3.5 rounded-md skeleton-shimmer"></div>
                <div class="w-3/4 h-3.5 rounded-md skeleton-shimmer"></div>
            </div>

            <!-- Rating bar -->
            <div class="w-24 h-3 rounded-md skeleton-shimmer"></div>

            <!-- Bottom Price & Buttons -->
            <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-t border-slate-100">
                <div class="w-16 h-4 rounded-md skeleton-shimmer"></div>
                <div class="d-flex gap-1.5">
                    <div class="w-12 h-6 rounded-full skeleton-shimmer"></div>
                    <div class="w-12 h-6 rounded-full skeleton-shimmer"></div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.product-skeleton-card {
    min-height: 330px;
}
</style>
