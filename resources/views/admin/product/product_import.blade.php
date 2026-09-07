@extends('admin.admin_master')

@section('title', 'Import Products via Excel - Admin Panel')

@section('admin')
<div class="container">
    <div class="page-inner">

        {{-- Page Header --}}
        <div class="d-flex align-items-center justify-content-between flex-column flex-md-row pt-2 pb-4">
            <div>
                <h3 class="fw-bold mb-1">
                    <i class="fas fa-file-excel text-success me-2"></i> Bulk Product Excel Import
                </h3>
                <p class="text-muted mb-0 small">
                    Upload an Excel or CSV file containing product content. Next step will let you select images for each item before saving.
                </p>
            </div>
            <div class="mt-3 mt-md-0 d-flex gap-2">
                <a href="{{ route('product.import.sample') }}" class="btn btn-outline-success btn-round">
                    <i class="fas fa-download me-1"></i> Download Sample Excel Template
                </a>
                <a href="{{ route('product.view') }}" class="btn btn-secondary btn-round">
                    <i class="fas fa-arrow-left me-1"></i> Back to Products
                </a>
            </div>
        </div>

        {{-- Session Notifications --}}
        @if(Session::has('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i> <strong>Error:</strong> {{ Session::get('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row">
            {{-- Main Import Card --}}
            <div class="col-lg-8">
                <div class="card card-round shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="card-title mb-0 fw-bold">Step 1: Upload Excel / CSV File</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('product.import.parse') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-4 text-center p-4 border border-2 border-dashed rounded-3 bg-light">
                                <i class="fas fa-file-csv fa-4x text-success mb-3"></i>
                                <h5>Select your Product Excel or CSV file</h5>
                                <p class="text-muted small mb-3">Supported formats: <strong>.xlsx, .xls, .csv</strong> (Max 10 MB)</p>
                                
                                <div class="col-md-8 mx-auto">
                                    <input type="file" 
                                           name="excel_file" 
                                           id="excel_file" 
                                           class="form-control form-control-lg @error('excel_file') is-invalid @enderror"
                                           accept=".csv, .xlsx, .xls" 
                                           required>
                                    @error('excel_file')
                                        <div class="invalid-feedback d-block text-start mt-2">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <a href="{{ route('product.import.sample') }}" class="text-success text-decoration-none small">
                                    <i class="fas fa-file-download me-1"></i> Need a format example? Download Sample Template
                                </a>
                                <button type="submit" class="btn btn-success btn-lg px-4">
                                    Upload & Proceed to Image Selection <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Instructions Sidebar --}}
            <div class="col-lg-4">
                <div class="card card-round shadow-sm border-0 bg-white">
                    <div class="card-header bg-light py-3">
                        <h6 class="card-title mb-0 fw-bold">
                            <i class="fas fa-info-circle text-primary me-2"></i> Import Instructions
                        </h6>
                    </div>
                    <div class="card-body">
                        <ol class="ps-3 mb-0 text-muted small lh-lg">
                            <li>Download the <strong>Sample Excel Template</strong>.</li>
                            <li>Fill in product details (Category, Product Name, SKU, Price, Sale Price, Stock Quantity, Description).</li>
                            <li>Save and upload the file using the form on the left.</li>
                            <li>In the next step, a staging page will display all rows.</li>
                            <li><strong>Select Primary Main Image</strong> for each product (Required). Selected rows will turn <span class="badge bg-success">Ready (Green)</span>.</li>
                            <li>Click <strong>Submit</strong> to save all ready products into your catalog.</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
