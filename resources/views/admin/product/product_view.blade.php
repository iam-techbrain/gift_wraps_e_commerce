@extends('admin.admin_master')

@section('title', 'Product Management - Admin Panel')

@push('styles')
<style>
    .action-btn-group {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        justify-content: flex-end;
    }

    .btn-action {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 11px;
        font-size: 0.76rem;
        font-weight: 600;
        border-radius: 8px;
        text-decoration: none;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid transparent;
        line-height: 1.35;
        letter-spacing: 0.01em;
    }

    .btn-action i {
        font-size: 0.74rem;
    }

    /* Edit Button - Soft Indigo */
    .btn-action-edit {
        background: #eef2ff;
        color: #4338ca;
        border-color: #e0e7ff;
    }
    .btn-action-edit:hover {
        background: #4338ca;
        color: #ffffff;
        border-color: #4338ca;
        box-shadow: 0 4px 12px rgba(67, 56, 202, 0.26);
        transform: translateY(-1px);
    }

    /* Deactivate Button - Soft Amber */
    .btn-action-deactivate {
        background: #fffbeb;
        color: #b45309;
        border-color: #fef3c7;
    }
    .btn-action-deactivate:hover {
        background: #d97706;
        color: #ffffff;
        border-color: #d97706;
        box-shadow: 0 4px 12px rgba(217, 119, 6, 0.26);
        transform: translateY(-1px);
    }

    /* Activate Button - Soft Emerald */
    .btn-action-activate {
        background: #ecfdf5;
        color: #047857;
        border-color: #d1fae5;
    }
    .btn-action-activate:hover {
        background: #059669;
        color: #ffffff;
        border-color: #059669;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.26);
        transform: translateY(-1px);
    }

    /* Delete Button - Soft Rose */
    .btn-action-delete {
        background: #fff1f2;
        color: #e11d48;
        border-color: #ffe4e6;
    }
    .btn-action-delete:hover {
        background: #e11d48;
        color: #ffffff;
        border-color: #e11d48;
        box-shadow: 0 4px 12px rgba(225, 29, 72, 0.26);
        transform: translateY(-1px);
    }

    .product-title-text {
        font-size: 0.88rem;
        font-weight: 600;
        color: #1e293b;
        line-height: 1.35;
        margin-bottom: 4px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        max-width: 280px;
    }

    .product-meta-badge {
        font-size: 0.72rem;
        padding: 2px 7px;
        border-radius: 6px;
        font-weight: 500;
        margin: 0 !important;
        display: inline-flex;
        align-items: center;
        line-height: 1.3;
    }

    /* Custom Category Select Dropdown */
    .cat-dropdown-menu {
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.12), 0 8px 10px -6px rgba(0, 0, 0, 0.08);
        padding: 4px;
        min-width: 210px;
        max-height: 250px;
        overflow-y: auto;
    }

    .cat-dropdown-menu::-webkit-scrollbar {
        width: 6px;
    }
    .cat-dropdown-menu::-webkit-scrollbar-track {
        background: #f8fafc;
        border-radius: 4px;
    }
    .cat-dropdown-menu::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
    }
    .cat-dropdown-menu::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    .cat-dropdown-item {
        font-size: 0.82rem;
        padding: 7px 12px;
        border-radius: 6px;
        color: #334155;
        transition: all 0.15s ease;
        margin-bottom: 2px;
        border: none;
        background: transparent;
        width: 100%;
        text-align: left;
    }

    .cat-dropdown-item:hover {
        background-color: #f1f5f9;
        color: #0f172a;
    }

    /* Selected Item - High contrast vibrant blue with white text and icon */
    .cat-dropdown-item.is-selected {
        background-color: #1572e8 !important;
        color: #ffffff !important;
        font-weight: 600 !important;
    }

    .cat-dropdown-item.is-selected .cat-label {
        color: #ffffff !important;
    }

    .cat-dropdown-item.is-selected .cat-check-icon {
        color: #ffffff !important;
        font-size: 0.82rem;
    }

    .cat-dropdown-item.is-selected:hover {
        background-color: #1261c8 !important;
        color: #ffffff !important;
    }

    /* Stock Inline Quick Editor */
    .stock-inline-edit {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #ffffff;
        padding: 3px 5px;
        border-radius: 8px;
        border: 1.5px solid #3b82f6;
        box-shadow: 0 2px 8px rgba(59, 130, 246, 0.15);
    }

    .stock-input-field {
        width: 65px !important;
        height: 28px !important;
        font-size: 0.85rem !important;
        font-weight: 700 !important;
        text-align: center !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 6px !important;
        padding: 0 4px !important;
        color: #0f172a !important;
        background: #f8fafc !important;
    }

    .stock-input-field:focus {
        border-color: #2563eb !important;
        background: #ffffff !important;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.2) !important;
        outline: none !important;
    }

    .btn-stock-action {
        width: 28px !important;
        height: 28px !important;
        min-width: 28px !important;
        border-radius: 6px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 0 !important;
        line-height: 1 !important;
        cursor: pointer !important;
        transition: all 0.15s ease-in-out !important;
    }

    /* Save Button - Solid Vibrant Green with crisp white check */
    .btn-stock-save {
        background-color: #22c55e !important;
        border: 1px solid #16a34a !important;
        color: #ffffff !important;
        box-shadow: 0 1px 3px rgba(34, 197, 94, 0.35) !important;
    }

    .btn-stock-save:hover {
        background-color: #16a34a !important;
        border-color: #15803d !important;
        color: #ffffff !important;
        transform: scale(1.06) !important;
        box-shadow: 0 2px 6px rgba(22, 163, 74, 0.45) !important;
    }

    .btn-stock-save i {
        font-size: 0.85rem !important;
        font-weight: 900 !important;
        color: #ffffff !important;
    }

    /* Cancel Button - Soft Red with bright red X, solid red on hover */
    .btn-stock-cancel {
        background-color: #fee2e2 !important;
        border: 1px solid #fca5a5 !important;
        color: #ef4444 !important;
    }

    .btn-stock-cancel:hover {
        background-color: #ef4444 !important;
        border-color: #dc2626 !important;
        color: #ffffff !important;
        transform: scale(1.06) !important;
        box-shadow: 0 2px 6px rgba(239, 68, 68, 0.35) !important;
    }

    .btn-stock-cancel:hover i {
        color: #ffffff !important;
    }

    .btn-stock-cancel i {
        font-size: 0.85rem !important;
        font-weight: 900 !important;
        color: #ef4444 !important;
        transition: color 0.15s ease-in-out !important;
    }
</style>
@endpush

@section('admin')
<div class="container">
    <div class="page-inner">

        {{-- Page Header --}}
        <div class="d-flex align-items-center justify-content-between flex-column flex-md-row pt-2 pb-4">
            <div>
                <h3 class="fw-bold mb-1">Product Management</h3>
                <p class="text-muted mb-0 small">
                    Manage store catalog, prices, inventory stocks, featured items, and gallery images.
                </p>
            </div>
            <div class="mt-3 mt-md-0 d-flex gap-2">
                <a href="{{ route('product.import.index') }}" class="btn btn-success btn-round">
                    <i class="fas fa-file-excel me-1"></i> Import Excel
                </a>
                <a href="{{ route('product.add') }}" class="btn btn-primary btn-round">
                    <i class="fas fa-plus me-1"></i> Add Product
                </a>
            </div>
        </div>

        {{-- System Notifications --}}
        @if(Session::has('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> <strong>Success:</strong> {{ Session::get('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(Session::has('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i> <strong>Error:</strong> {{ Session::get('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(Session::has('message') && !Session::has('success') && !Session::has('error'))
            @php
                $alertType = Session::get('alert-type', 'info');
                $bsClass = $alertType === 'error' ? 'danger' : ($alertType === 'success' ? 'success' : 'info');
                $iconClass = $alertType === 'error' ? 'fa-exclamation-triangle' : 'fa-check-circle';
            @endphp
            <div class="alert alert-{{ $bsClass }} alert-dismissible fade show" role="alert">
                <i class="fas {{ $iconClass }} me-2"></i> <strong>{{ ucfirst($alertType) }}:</strong> {{ Session::get('message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Product Table Card with Vue 3 --}}
        <div id="product-app" class="card card-round shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
                    <div>
                        <h5 class="card-title mb-0 fw-bold">
                            <i class="fas fa-gift text-primary me-2"></i> Product Catalog
                        </h5>
                        <span class="text-muted small">Manage items, live search, edit stock units & categories directly from table.</span>
                    </div>

                    {{-- Stock / Status Filter Pills --}}
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <button type="button" 
                                class="btn btn-sm btn-round" 
                                :class="stockFilter === 'all' ? 'btn-primary' : 'btn-outline-secondary'"
                                @click="stockFilter = 'all'; currentPage = 1">
                            All <span class="badge bg-white text-dark ms-1">@{{ products.length }}</span>
                        </button>
                        <button type="button" 
                                class="btn btn-sm btn-round" 
                                :class="stockFilter === 'in_stock' ? 'btn-success text-white' : 'btn-outline-success'"
                                @click="stockFilter = 'in_stock'; currentPage = 1">
                            <i class="fas fa-circle-check me-1"></i> In Stock 
                            <span class="badge bg-white text-dark ms-1">@{{ inStockCount }}</span>
                        </button>
                        <button type="button" 
                                class="btn btn-sm btn-round" 
                                :class="stockFilter === 'low_stock' ? 'btn-warning text-dark' : 'btn-outline-warning'"
                                @click="stockFilter = 'low_stock'; currentPage = 1">
                            <i class="fas fa-triangle-exclamation me-1"></i> Low Stock 
                            <span class="badge bg-dark text-white ms-1">@{{ lowStockCount }}</span>
                        </button>
                        <button type="button" 
                                class="btn btn-sm btn-round" 
                                :class="stockFilter === 'out_of_stock' ? 'btn-danger text-white' : 'btn-outline-danger'"
                                @click="stockFilter = 'out_of_stock'; currentPage = 1">
                            <i class="fas fa-circle-xmark me-1"></i> Out of Stock 
                            <span class="badge bg-white text-dark ms-1">@{{ outOfStockCount }}</span>
                        </button>
                        <button type="button" 
                                class="btn btn-sm btn-round" 
                                :class="featuredOnly ? 'btn-warning text-dark' : 'btn-outline-secondary'"
                                @click="featuredOnly = !featuredOnly; currentPage = 1">
                            <i class="fas fa-star text-warning me-1"></i> Featured
                        </button>
                    </div>
                </div>

                {{-- Live Search & Dropdown Filters Toolbar --}}
                <div class="row g-2 align-items-center">
                    <div class="col-md-4 col-lg-4">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" 
                                   v-model="searchQuery" 
                                   @input="currentPage = 1"
                                   class="form-control border-start-0 ps-0 bg-light" 
                                   placeholder="Search by product name, SKU, price...">
                            <button v-if="searchQuery" 
                                    @click="searchQuery = ''; currentPage = 1" 
                                    class="btn btn-light border border-start-0 text-muted" 
                                    type="button">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Category Filter Dropdown --}}
                    <div class="col-md-3 col-lg-3">
                        <select v-model="selectedCategory" @change="currentPage = 1" class="form-select form-select-sm bg-light">
                            <option value="all">All Categories</option>
                            <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                                @{{ cat.name }}
                            </option>
                        </select>
                    </div>

                    {{-- Status Filter --}}
                    <div class="col-md-2 col-lg-2">
                        <select v-model="statusFilter" @change="currentPage = 1" class="form-select form-select-sm bg-light">
                            <option value="all">All Status</option>
                            <option value="active">Active Only</option>
                            <option value="inactive">Inactive Only</option>
                        </select>
                    </div>

                    {{-- Per Page & Summary --}}
                    <div class="col-md-3 col-lg-3 d-flex justify-content-md-end align-items-center gap-2">
                        <label class="text-muted small mb-0 text-nowrap">Show:</label>
                        <select v-model.number="perPage" @change="currentPage = 1" class="form-select form-select-sm w-auto">
                            <option :value="10">10</option>
                            <option :value="25">25</option>
                            <option :value="50">50</option>
                            <option :value="100">100</option>
                        </select>
                        <button v-if="hasActiveFilters" 
                                @click="resetFilters" 
                                class="btn btn-sm btn-outline-secondary btn-round text-nowrap" 
                                title="Reset all filters">
                            <i class="fas fa-times me-1"></i> Reset
                        </button>
                    </div>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width: 50px;">SL</th>
                                <th>Product Details</th>
                                <th style="width: 140px;">Pricing</th>
                                <th style="width: 220px;">Stock & Status</th>
                                <th class="text-end pe-4" style="width: 230px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(product, index) in paginatedProducts" :key="product.id">
                                <td class="ps-4 fw-bold text-muted">@{{ (currentPage - 1) * perPage + index + 1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <template v-if="product.image">
                                            <img :src="getImageUrl(product.image)" 
                                                 :alt="product.name" 
                                                 width="46" 
                                                 height="46" 
                                                 class="rounded-3 border shadow-xs shrink-0" 
                                                 style="object-fit: cover;">
                                        </template>
                                        <div v-else class="avatar avatar-sm bg-light text-primary rounded-3 d-flex align-items-center justify-content-center fw-bold shrink-0 border" style="width: 46px; height: 46px;">
                                            <i class="fas fa-box text-muted"></i>
                                        </div>

                                        <div class="d-flex flex-column justify-content-center">
                                            <span class="fw-bold text-dark text-truncate mb-1" style="max-width: 300px; font-size: 0.88rem; line-height: 1.3;" :title="product.name">
                                                @{{ product.name }}
                                            </span>

                                            <div class="d-inline-flex align-items-center gap-1">
                                                {{-- Direct Category Select Dropdown --}}
                                                <div class="dropdown d-inline-block">
                                                    <button class="badge bg-light text-primary border product-meta-badge dropdown-toggle cursor-pointer" 
                                                            type="button" 
                                                            data-bs-toggle="dropdown" 
                                                            aria-expanded="false" 
                                                            title="Click to directly change category">
                                                        <i class="fas fa-layer-group me-1"></i>@{{ product.categorynew?.name || 'Uncategorized' }}
                                                    </button>
                                                    <ul class="dropdown-menu shadow cat-dropdown-menu py-1" style="max-height: 250px; overflow-y: auto; font-size: 0.82rem; z-index: 1050;">
                                                        <li class="dropdown-header text-xs text-muted fw-bold text-uppercase px-3 py-1 mb-1 border-bottom" style="font-size: 0.68rem; letter-spacing: 0.04em;">
                                                            Change Category:
                                                        </li>
                                                        <li v-for="cat in categories" :key="cat.id">
                                                            <button type="button" 
                                                                    class="dropdown-item cat-dropdown-item d-flex align-items-center justify-content-between" 
                                                                    :class="{ 'is-selected': product.category_id === cat.id }"
                                                                    @click="updateCategory(product, cat)">
                                                                <span class="cat-label">@{{ cat.name }}</span>
                                                                <i v-if="product.category_id === cat.id" class="fas fa-check cat-check-icon ms-2"></i>
                                                            </button>
                                                        </li>
                                                    </ul>
                                                </div>

                                                {{-- SKU Badge --}}
                                                <span v-if="product.sku" class="badge bg-light text-secondary border product-meta-badge font-mono">
                                                    SKU: @{{ product.sku }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                {{-- Pricing Column --}}
                                <td class="text-nowrap">
                                    <template v-if="product.sale_price !== null && product.sale_price !== ''">
                                        <span class="fw-bold text-danger fs-6">₹@{{ formatPrice(product.sale_price) }}</span>
                                        <del class="text-muted small ms-1">₹@{{ formatPrice(product.price) }}</del>
                                    </template>
                                    <template v-else>
                                        <span class="fw-bold text-dark fs-6">₹@{{ formatPrice(product.price) }}</span>
                                    </template>
                                </td>

                                {{-- Stock & Status with Direct Inline Edits --}}
                                <td class="text-nowrap">
                                    <div class="d-flex align-items-center gap-2">
                                        {{-- Direct Units (Stock) Editor --}}
                                        <div v-if="editingStockId === product.id" class="stock-inline-edit">
                                            <input type="number" 
                                                   v-model.number="tempStockValue" 
                                                   @keyup.enter="saveStock(product)" 
                                                   @keyup.esc="cancelStockEdit"
                                                   min="0"
                                                   class="form-control form-control-sm stock-input-field" 
                                                   autofocus>
                                            <button type="button" 
                                                    @click="saveStock(product)" 
                                                    class="btn btn-stock-action btn-stock-save" 
                                                    title="Save Units (Enter)">
                                                <i class="fas fa-check"></i>
                                            </button>
                                            <button type="button" 
                                                    @click="cancelStockEdit" 
                                                    class="btn btn-stock-action btn-stock-cancel" 
                                                    title="Cancel (Esc)">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                        <span v-else 
                                              @click="startEditStock(product)"
                                              class="badge cursor-pointer px-2 py-1"
                                              :class="getStockBadgeClass(product.stock_quantity)"
                                              style="font-size: 0.74rem;"
                                              title="Click to edit stock units directly">
                                            <i class="fas me-1" :class="getStockIconClass(product.stock_quantity)"></i>
                                            @{{ product.stock_quantity }} units
                                            <i class="fas fa-pen ms-1 text-muted" style="font-size: 0.65rem; opacity: 0.7;"></i>
                                        </span>

                                        {{-- 1-Click Status Badge --}}
                                        <button type="button" 
                                                class="badge border-0 cursor-pointer px-2 py-1"
                                                :class="product.is_active == 1 ? 'bg-success' : 'bg-danger'"
                                                style="font-size: 0.72rem;"
                                                @click="toggleStatus(product)"
                                                :title="product.is_active == 1 ? 'Active. Click to deactivate.' : 'Inactive. Click to activate.'">
                                            @{{ product.is_active == 1 ? 'Active' : 'Inactive' }}
                                        </button>

                                        {{-- 1-Click Featured Toggle Badge --}}
                                        <button type="button" 
                                                @click="toggleFeatured(product)" 
                                                class="badge border px-2 py-1 cursor-pointer transition-all"
                                                :style="product.is_featured == 1 ? 'background:#fef3c7; color:#b45309; border-color:#fde68a; font-size:0.72rem;' : 'background:#f8fafc; color:#94a3b8; border-color:#e2e8f0; font-size:0.72rem;'"
                                                :title="product.is_featured == 1 ? 'Featured. Click to unfeature.' : 'Click to make Featured.'">
                                            <i class="fas fa-star me-0.5" :class="product.is_featured == 1 ? 'text-warning' : 'text-muted'"></i>
                                            @{{ product.is_featured == 1 ? 'Featured' : 'Not Featured' }}
                                        </button>
                                    </div>
                                </td>

                                {{-- Action Buttons --}}
                                <td class="text-end pe-4">
                                    <div class="action-btn-group">
                                        <a :href="'/product-edit-' + product.id"
                                           class="btn-action btn-action-edit"
                                           title="Edit Product">
                                            <i class="fas fa-pen-to-square"></i>
                                            <span>Edit</span>
                                        </a>

                                        <button type="button"
                                                v-if="product.is_active == 1"
                                                @click="toggleStatus(product)"
                                                class="btn-action btn-action-deactivate"
                                                title="Deactivate Product">
                                            <i class="fas fa-eye-slash"></i>
                                            <span>Deactivate</span>
                                        </button>
                                        <button type="button"
                                                v-else
                                                @click="toggleStatus(product)"
                                                class="btn-action btn-action-activate"
                                                title="Activate Product">
                                            <i class="fas fa-check-circle"></i>
                                            <span>Activate</span>
                                        </button>

                                        <button type="button"
                                                @click="deleteProduct(product)"
                                                class="btn-action btn-action-delete"
                                                title="Delete Product">
                                            <i class="fas fa-trash-can"></i>
                                            <span>Delete</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="filteredProducts.length === 0">
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="fas fa-box-open fa-2x mb-2 text-muted d-block"></i>
                                    No products found matching your filters.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- Pagination Controls --}}
                <div v-if="totalPages > 1" class="d-flex flex-column flex-md-row justify-content-between align-items-center p-3 border-top gap-3">
                    <span class="text-muted small">
                        Showing @{{ (currentPage - 1) * perPage + 1 }} to @{{ Math.min(currentPage * perPage, filteredProducts.length) }} of @{{ filteredProducts.length }} products
                    </span>

                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item" :class="{ disabled: currentPage === 1 }">
                            <button class="page-link" @click="currentPage--">&laquo; Prev</button>
                        </li>
                        <li v-for="page in visiblePages" 
                            :key="page" 
                            class="page-item" 
                            :class="{ active: currentPage === page, disabled: page === '...' }">
                            <button class="page-link" @click="page !== '...' ? currentPage = page : null">@{{ page }}</button>
                        </li>
                        <li class="page-item" :class="{ disabled: currentPage === totalPages }">
                            <button class="page-link" @click="currentPage++">Next &raquo;</button>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    const { createApp, ref, computed } = Vue;

    createApp({
        setup() {
            const rawProducts = @json($allData);
            const rawCategories = @json($categories ?? []);

            const products = ref(rawProducts || []);
            const categories = ref(rawCategories || []);

            const searchQuery = ref('');
            const selectedCategory = ref('all');
            const stockFilter = ref('all');
            const statusFilter = ref('all');
            const featuredOnly = ref(false);
            const perPage = ref(10);
            const currentPage = ref(1);

            // Inline Stock Editing State
            const editingStockId = ref(null);
            const tempStockValue = ref(0);

            // Stock Counts
            const inStockCount = computed(() => products.value.filter(p => p.stock_quantity > 10).length);
            const lowStockCount = computed(() => products.value.filter(p => p.stock_quantity > 0 && p.stock_quantity <= 10).length);
            const outOfStockCount = computed(() => products.value.filter(p => p.stock_quantity <= 0).length);

            const hasActiveFilters = computed(() => {
                return searchQuery.value !== '' || selectedCategory.value !== 'all' || stockFilter.value !== 'all' || statusFilter.value !== 'all' || featuredOnly.value;
            });

            const resetFilters = () => {
                searchQuery.value = '';
                selectedCategory.value = 'all';
                stockFilter.value = 'all';
                statusFilter.value = 'all';
                featuredOnly.value = false;
                currentPage.value = 1;
            };

            const filteredProducts = computed(() => {
                const query = searchQuery.value.trim().toLowerCase();
                return products.value.filter(p => {
                    // Category filter
                    if (selectedCategory.value !== 'all' && p.category_id != selectedCategory.value) {
                        return false;
                    }

                    // Stock status filter
                    if (stockFilter.value === 'in_stock' && p.stock_quantity <= 10) return false;
                    if (stockFilter.value === 'low_stock' && (p.stock_quantity <= 0 || p.stock_quantity > 10)) return false;
                    if (stockFilter.value === 'out_of_stock' && p.stock_quantity > 0) return false;

                    // Active / Inactive filter
                    if (statusFilter.value === 'active' && p.is_active != 1) return false;
                    if (statusFilter.value === 'inactive' && p.is_active != 0) return false;

                    // Featured filter
                    if (featuredOnly.value && p.is_featured != 1) return false;

                    // Live search match (name, sku, price)
                    if (query) {
                        const nameMatch = (p.name || '').toLowerCase().includes(query);
                        const skuMatch = (p.sku || '').toLowerCase().includes(query);
                        const priceMatch = (p.price || '').toString().includes(query) || (p.sale_price || '').toString().includes(query);
                        const catMatch = (p.categorynew?.name || '').toLowerCase().includes(query);
                        if (!nameMatch && !skuMatch && !priceMatch && !catMatch) return false;
                    }

                    return true;
                });
            });

            const totalPages = computed(() => {
                return Math.ceil(filteredProducts.value.length / perPage.value) || 1;
            });

            const paginatedProducts = computed(() => {
                const start = (currentPage.value - 1) * perPage.value;
                return filteredProducts.value.slice(start, start + perPage.value);
            });

            const visiblePages = computed(() => {
                const total = totalPages.value;
                const current = currentPage.value;
                const pages = [];
                if (total <= 7) {
                    for (let i = 1; i <= total; i++) pages.push(i);
                } else {
                    pages.push(1);
                    if (current > 3) pages.push('...');
                    const start = Math.max(2, current - 1);
                    const end = Math.min(total - 1, current + 1);
                    for (let i = start; i <= end; i++) pages.push(i);
                    if (current < total - 2) pages.push('...');
                    pages.push(total);
                }
                return pages;
            });

            const formatPrice = (amount) => {
                const num = parseFloat(amount);
                return isNaN(num) ? '0.00' : num.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            };

            const getImageUrl = (path) => {
                if (!path) return '';
                if (path.startsWith('http://') || path.startsWith('https://')) return path;
                return '/' + path.replace(/^\/+/, '');
            };

            const getStockBadgeClass = (qty) => {
                if (qty > 10) return 'bg-success-subtle text-success border border-success-subtle';
                if (qty > 0) return 'bg-warning-subtle text-warning border border-warning-subtle';
                return 'bg-danger-subtle text-danger border border-danger-subtle';
            };

            const getStockIconClass = (qty) => {
                if (qty > 10) return 'fa-circle-check';
                if (qty > 0) return 'fa-triangle-exclamation';
                return 'fa-circle-xmark';
            };

            // Direct Category Update
            const updateCategory = (product, newCategory) => {
                if (product.category_id === newCategory.id) return;
                axios.post(`/product-quick-update/${product.id}`, { category_id: newCategory.id })
                    .then(response => {
                        product.category_id = newCategory.id;
                        product.categorynew = newCategory;
                        swal({
                            title: 'Category Updated!',
                            text: `Category changed to "${newCategory.name}"`,
                            icon: 'success',
                            buttons: false,
                            timer: 1200
                        });
                    })
                    .catch(error => {
                        console.error(error);
                        swal('Error!', 'Failed to update category.', 'error');
                    });
            };

            // Direct Featured Toggle
            const toggleFeatured = (product) => {
                const newFeatured = product.is_featured == 1 ? 0 : 1;
                axios.post(`/product-quick-update/${product.id}`, { is_featured: newFeatured })
                    .then(response => {
                        product.is_featured = newFeatured;
                        swal({
                            title: newFeatured ? 'Marked Featured!' : 'Unfeatured!',
                            text: `"${product.name}" is now ${newFeatured ? 'featured' : 'unfeatured'}.`,
                            icon: 'success',
                            buttons: false,
                            timer: 1200
                        });
                    })
                    .catch(error => {
                        console.error(error);
                        swal('Error!', 'Failed to update featured status.', 'error');
                    });
            };

            // Direct Units / Stock Editing
            const startEditStock = (product) => {
                editingStockId.value = product.id;
                tempStockValue.value = product.stock_quantity;
            };

            const cancelStockEdit = () => {
                editingStockId.value = null;
            };

            const saveStock = (product) => {
                const newStock = parseInt(tempStockValue.value);
                if (isNaN(newStock) || newStock < 0) {
                    swal('Invalid Units', 'Stock units must be 0 or higher.', 'warning');
                    return;
                }

                axios.post(`/product-quick-update/${product.id}`, { stock_quantity: newStock })
                    .then(response => {
                        product.stock_quantity = newStock;
                        editingStockId.value = null;
                        swal({
                            title: 'Stock Updated!',
                            text: `Stock set to ${newStock} units.`,
                            icon: 'success',
                            buttons: false,
                            timer: 1200
                        });
                    })
                    .catch(error => {
                        console.error(error);
                        swal('Error!', 'Failed to update stock quantity.', 'error');
                    });
            };

            // Status Toggle
            const toggleStatus = (product) => {
                const actionText = product.is_active == 1 ? 'deactivate' : 'activate';
                swal({
                    title: `Toggle Product Status?`,
                    text: `Are you sure you want to ${actionText} "${product.name}"?`,
                    icon: 'info',
                    buttons: {
                        cancel: { visible: true, text: 'Cancel', className: 'btn btn-secondary btn-round' },
                        confirm: { text: `Yes, ${actionText}`, className: 'btn btn-primary btn-round' }
                    }
                }).then((confirmed) => {
                    if (confirmed) {
                        axios.get(`/product-toggle-status/${product.id}`)
                            .then(response => {
                                product.is_active = response.data.is_active ? 1 : 0;
                                swal({
                                    title: 'Status Updated!',
                                    text: response.data.message || `Product has been ${actionText}d.`,
                                    icon: 'success',
                                    buttons: false,
                                    timer: 1500
                                });
                            })
                            .catch(error => {
                                console.error(error);
                                swal('Error!', 'Failed to update product status.', 'error');
                            });
                    }
                });
            };

            // Delete Product
            const deleteProduct = (product) => {
                swal({
                    title: 'Delete Product?',
                    text: `Are you sure you want to delete "${product.name}"? This action cannot be undone.`,
                    icon: 'warning',
                    buttons: {
                        cancel: { visible: true, text: 'Cancel', className: 'btn btn-secondary btn-round' },
                        confirm: { text: 'Yes, Delete', className: 'btn btn-danger btn-round' }
                    },
                    dangerMode: true
                }).then((confirmed) => {
                    if (confirmed) {
                        axios.get(`/product-delete/${product.id}`)
                            .then(response => {
                                products.value = products.value.filter(p => p.id !== product.id);
                                swal({
                                    title: 'Deleted!',
                                    text: 'Product deleted successfully.',
                                    icon: 'success',
                                    buttons: false,
                                    timer: 1500
                                });
                            })
                            .catch(error => {
                                console.error(error);
                                swal('Error!', 'Failed to delete product.', 'error');
                            });
                    }
                });
            };

            return {
                products,
                categories,
                searchQuery,
                selectedCategory,
                stockFilter,
                statusFilter,
                featuredOnly,
                perPage,
                currentPage,
                editingStockId,
                tempStockValue,
                inStockCount,
                lowStockCount,
                outOfStockCount,
                hasActiveFilters,
                resetFilters,
                filteredProducts,
                totalPages,
                paginatedProducts,
                visiblePages,
                formatPrice,
                getImageUrl,
                getStockBadgeClass,
                getStockIconClass,
                updateCategory,
                toggleFeatured,
                startEditStock,
                cancelStockEdit,
                saveStock,
                toggleStatus,
                deleteProduct
            };
        }
    }).mount('#product-app');
</script>
@endpush