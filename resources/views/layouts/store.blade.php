<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Gifts and Wraps | Luxury Gifts & Hampers')</title>

    <link rel="icon" href="{{ asset('assets/users/images/user_favicon.png') }}" type="image/x-icon" />

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('assets/users/css/style.css') }}" />
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            background-color: #fffdfb !important;
        }

        .btn-gradient,
        .btn-primary {
            background: linear-gradient(135deg, #8e2a4e 0%, #5c1830 100%) !important;
            color: #ffffff !important;
            border: none !important;
            transition: all 0.3s ease;
            font-weight: 700;
            box-shadow: 0 4px 14px rgba(142, 42, 78, 0.3);
        }

        .btn-gradient:hover,
        .btn-primary:hover {
            background: linear-gradient(135deg, #a3325b 0%, #721e3d 100%) !important;
            color: #ffffff !important;
            box-shadow: 0 6px 20px rgba(142, 42, 78, 0.5);
            transform: translateY(-2px);
        }

        .btn-outline-custom {
            border: 1.5px solid #8e2a4e !important;
            color: #8e2a4e !important;
            background: #ffffff !important;
            transition: all 0.3s ease;
            font-weight: 700;
        }

        .btn-outline-custom:hover {
            background: #8e2a4e !important;
            color: #ffffff !important;
            border-color: #8e2a4e !important;
            transform: translateY(-2px);
        }

        .badge-cart,
        .badge-custom {
            background: #8e2a4e !important;
            color: #fff !important;
            font-size: 0.75rem;
            padding: 3px 8px;
            border-radius: 9999px;
            font-weight: 700;
        }
    </style>
    @stack('styles')
</head>

<body>
    {{-- Central Master Header --}}
    @include('layouts.header')

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Central Master Footer --}}
    @include('layouts.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script src="{{ asset('assets/users/js/app.js') }}"></script>
    @stack('scripts')

</body>

</html>
