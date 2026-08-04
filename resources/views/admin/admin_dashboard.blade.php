@extends('admin.admin_master')
@section('title','Dashboard')

@section('admin')

<div class="container">
    <div class="page-inner">


        {{-- Page Heading --}}
        <div class="d-flex align-items-center justify-content-between flex-column flex-md-row pt-2 pb-4">

            <div>
                <h3 class="fw-bold mb-1">
                    Dashboard
                </h3>

                <p class="text-muted mb-0">
                    Welcome to Gifts & Wraps Admin Panel
                </p>
            </div>

        </div>



        {{-- Welcome Banner --}}

        <div class="card shadow-sm mb-4">

            <div class="card-body">

                <div class="row align-items-center">


                    <div class="col-md-7">

                        <h2 class="fw-bold mb-2">
                            Manage Your Gift Store Easily 🎁
                        </h2>


                        <p class="text-muted mb-3">

                            Track products, categories, orders and sales
                            from one simple dashboard.
                            Create memorable gifting experiences for your customers.

                        </p>


                        <a href="{{ route('product.view') }}"
                           class="btn btn-primary">

                            <i class="fas fa-box-open me-2"></i>
                            Manage Products

                        </a>


                    </div>



                    <div class="col-md-5 text-center mt-3 mt-md-0">


                        <img src="{{ asset('assets/images/logo.png') }}"
                             class="img-fluid"
                             style="max-height:150px;"
                             alt="Gifts & Wraps">


                    </div>


                </div>

            </div>

        </div>




        {{-- Dashboard Cards --}}


        <div class="row">


            {{-- Total Products --}}

            <div class="col-sm-6 col-md-3">

                <div class="card card-stats card-round shadow-sm">

                    <div class="card-body">

                        <div class="row align-items-center">


                            <div class="col-icon">

                                <div class="icon-big text-center icon-primary bubble-shadow-small">

                                    <i class="fas fa-gift"></i>

                                </div>

                            </div>


                            <div class="col col-stats ms-3 ms-sm-0">

                                <div class="numbers">

                                    <p class="card-category">
                                        Total Products
                                    </p>


                                    <h4 class="card-title">
                                        245
                                    </h4>


                                </div>

                            </div>


                        </div>

                    </div>

                </div>

            </div>




            {{-- Categories --}}

            <div class="col-sm-6 col-md-3">

                <div class="card card-stats card-round shadow-sm">

                    <div class="card-body">

                        <div class="row align-items-center">


                            <div class="col-icon">

                                <div class="icon-big text-center icon-info bubble-shadow-small">

                                    <i class="fas fa-layer-group"></i>

                                </div>

                            </div>


                            <div class="col col-stats ms-3 ms-sm-0">

                                <div class="numbers">

                                    <p class="card-category">
                                        Categories
                                    </p>


                                    <h4 class="card-title">
                                        12
                                    </h4>


                                </div>


                            </div>


                        </div>


                    </div>

                </div>

            </div>





            {{-- Orders --}}

            <div class="col-sm-6 col-md-3">


                <div class="card card-stats card-round shadow-sm">


                    <div class="card-body">


                        <div class="row align-items-center">


                            <div class="col-icon">


                                <div class="icon-big text-center icon-success bubble-shadow-small">


                                    <i class="fas fa-shopping-cart"></i>


                                </div>


                            </div>



                            <div class="col col-stats ms-3 ms-sm-0">


                                <div class="numbers">


                                    <p class="card-category">
                                        Total Orders
                                    </p>


                                    <h4 class="card-title">
                                        576
                                    </h4>


                                </div>


                            </div>


                        </div>


                    </div>


                </div>


            </div>





            {{-- Sales --}}

            <div class="col-sm-6 col-md-3">


                <div class="card card-stats card-round shadow-sm">


                    <div class="card-body">


                        <div class="row align-items-center">


                            <div class="col-icon">


                                <div class="icon-big text-center icon-secondary bubble-shadow-small">


                                    <i class="fas fa-chart-line"></i>


                                </div>


                            </div>




                            <div class="col col-stats ms-3 ms-sm-0">


                                <div class="numbers">


                                    <p class="card-category">
                                        Total Sales
                                    </p>


                                    <h4 class="card-title">
                                        ₹ 1,34,500
                                    </h4>


                                </div>


                            </div>


                        </div>


                    </div>


                </div>


            </div>



        </div>



    </div>
</div>


@endsection