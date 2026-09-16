@extends('admin.admin_master')

@section('title', 'Category Management - Admin Panel')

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
</style>
@endpush

@section('admin')
<div class="container">
    <div class="page-inner">

        {{-- Page Header --}}
        <div class="d-flex align-items-center justify-content-between flex-column flex-md-row pt-2 pb-4">
            <div>
                <h3 class="fw-bold mb-1">Category Management</h3>
                <p class="text-muted mb-0 small">
                    Organize gift items into categories, manage active status, and upload category thumbnails.
                </p>
            </div>
            <div class="mt-3 mt-md-0 d-flex gap-2">
                <a href="{{ route('categories.add') }}" class="btn btn-primary btn-round">
                    <i class="fas fa-plus me-1"></i> Add Category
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

        {{-- Category Table Card with Vue 3 --}}
        <div id="category-app" class="card card-round shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <div>
                        <h5 class="card-title mb-0 fw-bold">
                            <i class="fas fa-layer-group text-primary me-2"></i> Category Catalog
                        </h5>
                        <span class="text-muted small">Manage gift categories, status, and thumbnails with instant search.</span>
                    </div>

                    {{-- Status Pills --}}
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <button type="button" 
                                class="btn btn-sm btn-round" 
                                :class="statusFilter === 'all' ? 'btn-primary' : 'btn-outline-secondary'"
                                @click="statusFilter = 'all'; currentPage = 1">
                            All <span class="badge bg-white text-dark ms-1">@{{ categories.length }}</span>
                        </button>
                        <button type="button" 
                                class="btn btn-sm btn-round" 
                                :class="statusFilter === 'active' ? 'btn-success text-white' : 'btn-outline-success'"
                                @click="statusFilter = 'active'; currentPage = 1">
                            <i class="fas fa-check-circle me-1"></i> Active 
                            <span class="badge bg-white text-dark ms-1">@{{ activeCount }}</span>
                        </button>
                        <button type="button" 
                                class="btn btn-sm btn-round" 
                                :class="statusFilter === 'inactive' ? 'btn-danger text-white' : 'btn-outline-danger'"
                                @click="statusFilter = 'inactive'; currentPage = 1">
                            <i class="fas fa-eye-slash me-1"></i> Inactive 
                            <span class="badge bg-white text-dark ms-1">@{{ inactiveCount }}</span>
                        </button>
                    </div>
                </div>

                {{-- Live Search & Controls Toolbar --}}
                <div class="row g-2 mt-3 align-items-center">
                    <div class="col-md-6 col-lg-5">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" 
                                   v-model="searchQuery" 
                                   @input="currentPage = 1"
                                   class="form-control border-start-0 ps-0 bg-light" 
                                   placeholder="Search by category name, slug or description...">
                            <button v-if="searchQuery" 
                                    @click="searchQuery = ''; currentPage = 1" 
                                    class="btn btn-light border border-start-0 text-muted" 
                                    type="button">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-7 d-flex justify-content-md-end align-items-center gap-3">
                        <div class="d-flex align-items-center gap-2">
                            <label class="text-muted small mb-0 text-nowrap">Show:</label>
                            <select v-model.number="perPage" @change="currentPage = 1" class="form-select form-select-sm w-auto">
                                <option :value="10">10</option>
                                <option :value="25">25</option>
                                <option :value="50">50</option>
                                <option :value="100">100</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width: 60px;">SL</th>
                                <th style="width: 80px;">Image</th>
                                <th>Category Name</th>
                                <th>Slug</th>
                                <th>Description</th>
                                <th style="width: 110px;">Status</th>
                                <th class="text-end pe-4" style="width: 230px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(category, index) in paginatedCategories" :key="category.id">
                                <td class="ps-4 fw-bold text-muted">@{{ (currentPage - 1) * perPage + index + 1 }}</td>
                                <td>
                                    <template v-if="category.image">
                                        <img :src="getImageUrl(category.image)" 
                                             :alt="category.name" 
                                             width="45" 
                                             height="45" 
                                             class="rounded-circle border shadow-sm" 
                                             style="object-fit: cover;">
                                    </template>
                                    <div v-else class="avatar avatar-sm bg-light text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 45px; height: 45px;">
                                        <i class="fas fa-gift"></i>
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-bold text-dark d-block">@{{ category.name }}</span>
                                    <small class="text-muted">@{{ category.products_count ?? 0 }} products</small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border font-mono">@{{ category.slug }}</span>
                                </td>
                                <td>
                                    <span class="text-muted small">@{{ truncateText(category.description, 60) }}</span>
                                </td>
                                <td>
                                    <button type="button" 
                                            class="badge border-0 cursor-pointer"
                                            :class="category.is_active == 1 ? 'bg-success' : 'bg-danger'"
                                            @click="toggleStatus(category)"
                                            :title="category.is_active == 1 ? 'Click to deactivate' : 'Click to activate'">
                                        <i class="fas me-1" :class="category.is_active == 1 ? 'fa-check-circle' : 'fa-times-circle'"></i>
                                        @{{ category.is_active == 1 ? 'Active' : 'Inactive' }}
                                    </button>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="action-btn-group">
                                        <a :href="'/category-edit-' + category.id"
                                           class="btn-action btn-action-edit"
                                           title="Edit Category">
                                            <i class="fas fa-pen-to-square"></i>
                                            <span>Edit</span>
                                        </a>

                                        <button type="button"
                                                v-if="category.is_active == 1"
                                                @click="toggleStatus(category)"
                                                class="btn-action btn-action-deactivate"
                                                title="Deactivate Category">
                                            <i class="fas fa-eye-slash"></i>
                                            <span>Deactivate</span>
                                        </button>
                                        <button type="button"
                                                v-else
                                                @click="toggleStatus(category)"
                                                class="btn-action btn-action-activate"
                                                title="Activate Category">
                                            <i class="fas fa-check-circle"></i>
                                            <span>Activate</span>
                                        </button>

                                        <button type="button"
                                                @click="deleteCategory(category)"
                                                class="btn-action btn-action-delete"
                                                title="Delete Category">
                                            <i class="fas fa-trash-can"></i>
                                            <span>Delete</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="filteredCategories.length === 0">
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fas fa-folder-open fa-2x mb-2 text-muted d-block"></i>
                                    No categories found matching your criteria.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- Pagination Controls --}}
                <div v-if="totalPages > 1" class="d-flex flex-column flex-md-row justify-content-between align-items-center p-3 border-top gap-3">
                    <span class="text-muted small">
                        Showing @{{ (currentPage - 1) * perPage + 1 }} to @{{ Math.min(currentPage * perPage, filteredCategories.length) }} of @{{ filteredCategories.length }} categories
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
            const rawCategories = @json($allData);
            const categories = ref(rawCategories || []);
            const searchQuery = ref('');
            const statusFilter = ref('all');
            const perPage = ref(10);
            const currentPage = ref(1);

            const activeCount = computed(() => {
                return categories.value.filter(c => c.is_active == 1).length;
            });

            const inactiveCount = computed(() => {
                return categories.value.filter(c => c.is_active == 0).length;
            });

            const filteredCategories = computed(() => {
                const query = searchQuery.value.trim().toLowerCase();
                return categories.value.filter(category => {
                    // Status match
                    if (statusFilter.value === 'active' && category.is_active != 1) return false;
                    if (statusFilter.value === 'inactive' && category.is_active != 0) return false;

                    // Search match
                    if (query) {
                        const nameMatch = (category.name || '').toLowerCase().includes(query);
                        const slugMatch = (category.slug || '').toLowerCase().includes(query);
                        const descMatch = (category.description || '').toLowerCase().includes(query);
                        if (!nameMatch && !slugMatch && !descMatch) return false;
                    }

                    return true;
                });
            });

            const totalPages = computed(() => {
                return Math.ceil(filteredCategories.value.length / perPage.value) || 1;
            });

            const paginatedCategories = computed(() => {
                const start = (currentPage.value - 1) * perPage.value;
                return filteredCategories.value.slice(start, start + perPage.value);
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

            const getImageUrl = (path) => {
                if (!path) return '';
                if (path.startsWith('http://') || path.startsWith('https://')) return path;
                return '/' + path.replace(/^\/+/, '');
            };

            const truncateText = (text, length = 60) => {
                if (!text) return 'No description provided';
                return text.length > length ? text.substring(0, length) + '...' : text;
            };

            const toggleStatus = (category) => {
                const actionText = category.is_active == 1 ? 'deactivate' : 'activate';
                swal({
                    title: `Toggle Category Status?`,
                    text: `Are you sure you want to ${actionText} "${category.name}"?`,
                    icon: 'info',
                    buttons: {
                        cancel: { visible: true, text: 'Cancel', className: 'btn btn-secondary btn-round' },
                        confirm: { text: `Yes, ${actionText}`, className: 'btn btn-primary btn-round' }
                    }
                }).then((confirmed) => {
                    if (confirmed) {
                        axios.get(`/category-toggle-status/${category.id}`)
                            .then(response => {
                                category.is_active = response.data.is_active ? 1 : 0;
                                swal({
                                    title: 'Status Updated!',
                                    text: response.data.message || `Category has been ${actionText}d.`,
                                    icon: 'success',
                                    buttons: false,
                                    timer: 1500
                                });
                            })
                            .catch(error => {
                                console.error(error);
                                swal('Error!', 'Failed to update category status. Please try again.', 'error');
                            });
                    }
                });
            };

            const deleteCategory = (category) => {
                const count = parseInt(category.products_count || 0);
                if (count > 0) {
                    swal({
                        title: 'Cannot Delete Category!',
                        text: `"${category.name}" contains ${count} product(s). Please move or delete the products first.`,
                        icon: 'error',
                        button: { text: 'OK, Understood', className: 'btn btn-primary btn-round' }
                    });
                    return;
                }

                swal({
                    title: 'Delete Category?',
                    text: `Are you sure you want to delete "${category.name}"? This action cannot be undone.`,
                    icon: 'warning',
                    buttons: {
                        cancel: { visible: true, text: 'Cancel', className: 'btn btn-secondary btn-round' },
                        confirm: { text: 'Yes, Delete', className: 'btn btn-danger btn-round' }
                    },
                    dangerMode: true
                }).then((confirmed) => {
                    if (confirmed) {
                        axios.get(`/category-delete/${category.id}`)
                            .then(response => {
                                categories.value = categories.value.filter(c => c.id !== category.id);
                                swal({
                                    title: 'Deleted!',
                                    text: 'Category deleted successfully.',
                                    icon: 'success',
                                    buttons: false,
                                    timer: 1500
                                });
                            })
                            .catch(error => {
                                console.error(error);
                                const errorMsg = error.response?.data?.message || 'Failed to delete category.';
                                swal('Error!', errorMsg, 'error');
                            });
                    }
                });
            };

            return {
                categories,
                searchQuery,
                statusFilter,
                perPage,
                currentPage,
                activeCount,
                inactiveCount,
                filteredCategories,
                totalPages,
                paginatedCategories,
                visiblePages,
                getImageUrl,
                truncateText,
                toggleStatus,
                deleteCategory
            };
        }
    }).mount('#category-app');
</script>
@endpush