@extends('admin.admin_master')

@section('title', 'Categories')

@section('admin')

<div class="page-header">

    <h3 class="fw-bold mb-3">Categories</h3>

    <ul class="breadcrumbs mb-3">

        <li class="nav-home">
            <a href="{{ route('dashboard') }}">
                <i class="icon-home"></i>
            </a>
        </li>

        <li class="separator">
            <i class="icon-arrow-right"></i>
        </li>

        <li class="nav-item">
            <a href="#">Categories</a>
        </li>

    </ul>

</div>

<div class="row">

    <div class="col-md-12">

        <div class="card">

            <div class="card-header">

                <div class="d-flex align-items-center">

                    <h4 class="card-title mb-0">
                        Category List
                    </h4>

                    <a href="{{ route('categories.add') }}"
                       class="btn btn-primary btn-round ms-auto">

                        <i class="fa fa-plus me-1"></i>
                        Add Category

                    </a>

                </div>

            </div>

            @if(Session::has('success'))

                <div class="alert alert-success alert-dismissible fade show mx-4 mt-3"
                     role="alert">

                    {{ Session::get('success') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Close">
                    </button>

                </div>

            @endif

            <div class="card-body">

                <div class="table-responsive">

                    <table id="category-table"
                           class="display table table-striped table-hover">

                        <thead>

                            <tr>
                                <th>SL</th>
                                <th>Image</th>
                                <th>Category Name</th>
                                <th>Slug</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>

                        </thead>

                        <tbody>

                            @foreach($allData as $key => $category)

                                <tr>

                                    <td>
                                        {{ $key + 1 }}
                                    </td>

                                    <td>

                                        @if($category->image)

                                            @php
                                                $imageUrl = \Illuminate\Support\Str::startsWith(
                                                    $category->image,
                                                    ['http://', 'https://']
                                                )
                                                    ? $category->image
                                                    : asset($category->image);
                                            @endphp

                                            <img src="{{ $imageUrl }}"
                                                 alt="{{ $category->name }}"
                                                 width="55"
                                                 height="55"
                                                 class="rounded"
                                                 style="object-fit: cover;">

                                        @else

                                            <span class="text-muted">
                                                No Image
                                            </span>

                                        @endif

                                    </td>

                                    <td>
                                        <strong>{{ $category->name }}</strong>
                                    </td>

                                    <td>
                                        {{ $category->slug }}
                                    </td>

                                    <td>
                                        {{ \Illuminate\Support\Str::limit(
                                            $category->description,
                                            80
                                        ) }}
                                    </td>

                                    <td>

                                        @if($category->is_active == 1)

                                            <span class="badge badge-success">
                                                Active
                                            </span>

                                        @else

                                            <span class="badge badge-danger">
                                                Inactive
                                            </span>

                                        @endif

                                    </td>

                                    <td>

                                        <div class="form-button-action d-flex gap-2">

                                            <a href="{{ route('category.edit', $category->id) }}"
                                               class="btn btn-link btn-primary btn-lg p-1"
                                               title="Edit Category">

                                                <i class="fa fa-edit"></i>

                                            </a>

                                            <a href="{{ route('category.delete', $category->id) }}"
                                               class="btn btn-link btn-danger btn-lg delete-category p-1"
                                               title="Delete Category">

                                                <i class="fa fa-times"></i>

                                            </a>

                                        </div>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection

@push('scripts')

<script>
    $(document).ready(function () {

        $('#category-table').DataTable({
            pageLength: 10,
            responsive: true
        });

        $(document).on('click', '.delete-category', function (event) {

            event.preventDefault();

            const deleteUrl = $(this).attr('href');

            swal({
                title: 'Are you sure?',
                text: 'Do you want to delete this category?',
                icon: 'warning',
                buttons: {
                    cancel: {
                        visible: true,
                        text: 'Cancel',
                        className: 'btn btn-danger'
                    },
                    confirm: {
                        text: 'Yes, delete it',
                        className: 'btn btn-success'
                    }
                }
            }).then((confirmed) => {

                if (confirmed) {
                    window.location.href = deleteUrl;
                }

            });

        });

    });
</script>

@endpush