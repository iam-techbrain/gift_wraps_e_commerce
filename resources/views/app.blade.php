<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title inertia>{{ config('app.name', 'Gifts and Wraps') }}</title>

    <link rel="icon" href="{{ asset('assets/users/images/user_favicon.png') }}" type="image/x-icon" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Original Store CSS -->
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
            transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: inline-block;
        }
    </style>

    <!-- Razorpay Checkout Script -->
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Scripts & Styles via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @inertiaHead
</head>
<body class="font-sans antialiased text-slate-800 bg-[#fffdfb] selection:bg-[#8e2a4e] selection:text-white">
    @inertia
</body>
</html>
