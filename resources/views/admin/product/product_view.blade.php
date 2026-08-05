@extends('admin.admin_master')

@section('title', 'Products')

@section('admin')

<div class="page-header">
    <h3 class="fw-bold mb-3">Products</h3>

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
            <a href="#">Products</a>
        </li>

    </ul>
</div>

<div class="row">

    <div class="col-md-12">

        <div class="card">

            <div class="card-header">

                <div class="d-flex align-items-center">

                    <h4 class="card-title mb-0">
                        Product List
                    </h4>

                    <a href="{{ route('product.add') }}"
                       class="btn btn-primary btn-round ms-auto">

                        <i class="fa fa-plus me-1"></i>
                        Add Product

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

                    <table id="product-table"
                           class="display table table-striped table-hover">

                        <thead>

                            <tr>
                                <th>SL</th>
                                <th>Image</th>
                                <th>Product</th>
                                <th>Category</th>
                                <th>SKU</th>
                                <th>Price</th>
                                <th>Sale Price</th>
                                <th>Stock</th>
                                <th>Featured</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>

                        </thead>

                        <tbody>

                            @foreach($allData as $key => $product)

                                <tr>

                                    <td>
                                        {{ $key + 1 }}
                                    </td>

                                    <td>

                                        @if($product->image)

                                            @php
                                                $imageUrl = \Illuminate\Support\Str::startsWith(
                                                    $product->image,
                                                    ['http://', 'https://']
                                                )
                                                    ? $product->image
                                                    : asset($product->image);
                                            @endphp

                                            <img src="{{ $imageUrl }}"
                                                 alt="{{ $product->name }}"
                                                 width="55"
                                                 height="55"
                                                 class="rounded border"
                                                 style="object-fit: cover;">

                                        @else

                                            <span class="text-muted">
                                                No Image
                                            </span>

                                        @endif

                                    </td>

                                    <td>

                                        <strong>
                                            {{ $product->name }}
                                        </strong>

                                        <br>

                                        <small class="text-muted">
                                            {{ $product->slug }}
                                        </small>

                                    </td>

                                    <td>
                                        {{ $product['categorynew']['name'] ?? 'N/A' }}
                                    </td>

                                    <td>
                                        {{ $product->sku }}
                                    </td>

                                    <td>
                                        ₹{{ number_format($product->price, 2) }}
                                    </td>

                                    <td>

                                        @if(!is_null($product->sale_price))

                                            ₹{{ number_format($product->sale_price, 2) }}

                                        @else

                                            <span class="text-muted">
                                                N/A
                                            </span>

                                        @endif

                                    </td>

                                    <td>

                                        @if($product->stock_quantity > 10)

                                            <span class="badge badge-success">
                                                {{ $product->stock_quantity }}
                                            </span>

                                        @elseif($product->stock_quantity > 0)

                                            <span class="badge badge-warning">
                                                {{ $product->stock_quantity }}
                                            </span>

                                        @else

                                            <span class="badge badge-danger">
                                                Out of Stock
                                            </span>

                                        @endif

                                    </td>

                                    <td>

                                        @if($product->is_featured == 1)

                                            <span class="badge badge-primary">
                                                Featured
                                            </span>

                                        @else

                                            <span class="badge badge-secondary">
                                                No
                                            </span>

                                        @endif

                                    </td>

                                    <td>

                                        @if($product->is_active == 1)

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

                                            <a href="{{ route('product.edit', $product->id) }}"
                                               class="btn btn-link btn-primary btn-lg p-1"
                                               title="Edit Product">

                                                <i class="fa fa-edit"></i>

                                            </a>

                                            <a href="{{ route('product.delete', $product->id) }}"
                                               class="btn btn-link btn-danger btn-lg delete-product p-1"
                                               title="Delete Product">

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

    $('#product-table').DataTable({
        pageLength: 10,
        responsive: true,
        order: [[0, 'desc']]
    });

    $(document).on('click', '.delete-product', function (event) {

        event.preventDefault();

        const deleteUrl = $(this).attr('href');

        swal({
            title: 'Are you sure?',
            text: 'Do you want to delete this product?',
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