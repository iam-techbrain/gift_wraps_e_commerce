<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-PPDCMHGJ');</script>
    <!-- End Google Tag Manager -->

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-18551488392"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'AW-18551488392');
    </script>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title inertia>{{ config('app.name', 'Gifts and Wraps') }}</title>

    @php
        $siteFavicon = \App\Models\SiteSetting::get('site_favicon') ? asset(\App\Models\SiteSetting::get('site_favicon')) : asset('assets/users/images/user_favicon.png');
        $siteLogo = \App\Models\SiteSetting::get('site_logo') ? asset(\App\Models\SiteSetting::get('site_logo')) : asset('assets/users/images/gifts-and-wraps-logo.png');
    @endphp
    <link rel="icon" href="{{ $siteFavicon }}" type="image/x-icon" />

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

        /* Luxury Initial Page Preloader */
        #initial-page-preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: radial-gradient(circle at 50% 40%, #ffffff 0%, #fff7fa 55%, #fae6ed 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 99999999;
            transition: opacity 0.4s cubic-bezier(0.4, 0, 0.2, 1), visibility 0.4s ease;
            user-select: none;
            overflow: hidden;
        }

        #initial-page-preloader.preloader-fade-out {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        .preloader-inner {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            position: relative;
        }

        .preloader-logo-container {
            position: relative;
            width: 120px;
            height: 120px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 22px;
        }

        .preloader-glow-ring {
            position: absolute;
            inset: -14px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(142, 42, 78, 0.16) 0%, rgba(251, 191, 36, 0.12) 55%, transparent 70%);
            animation: preloader-pulse 2.2s infinite ease-in-out;
        }

        .preloader-spinner-ring {
            position: absolute;
            inset: 0;
            border-radius: 50%;
            border: 2.5px solid rgba(142, 42, 78, 0.1);
            border-top-color: #8e2a4e;
            border-right-color: #fbbf24;
            animation: preloader-spin 1.1s infinite linear;
        }

        .preloader-logo-img {
            max-width: 82px;
            max-height: 82px;
            object-fit: contain;
            filter: drop-shadow(0 4px 10px rgba(142, 42, 78, 0.15));
            animation: preloader-float 2.4s infinite ease-in-out;
        }

        .preloader-brand-title {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 21px;
            font-weight: 700;
            color: #5c1830;
            margin: 0 0 5px;
            letter-spacing: -0.2px;
        }

        .preloader-brand-subtitle {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #9c4d6a;
            margin: 0 0 16px;
        }

        .preloader-track {
            width: 150px;
            height: 3.5px;
            background: rgba(142, 42, 78, 0.1);
            border-radius: 9999px;
            overflow: hidden;
            position: relative;
        }

        .preloader-bar {
            position: absolute;
            top: 0;
            left: 0;
            bottom: 0;
            width: 40%;
            background: linear-gradient(90deg, #8e2a4e, #d94677, #fbbf24);
            border-radius: 9999px;
            animation: preloader-indeterminate 1.5s infinite ease-in-out;
        }

        @keyframes preloader-spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes preloader-pulse {
            0%, 100% { transform: scale(0.92); opacity: 0.6; }
            50% { transform: scale(1.12); opacity: 1; }
        }

        @keyframes preloader-float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-4px); }
        }

        @keyframes preloader-indeterminate {
            0% { left: -40%; width: 30%; }
            50% { left: 25%; width: 60%; }
            100% { left: 100%; width: 30%; }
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
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PPDCMHGJ"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

    <!-- Luxury Page Preloader -->
    <div id="initial-page-preloader" aria-hidden="true">
        <div class="preloader-inner">
            <div class="preloader-logo-container">
                <div class="preloader-glow-ring"></div>
                <div class="preloader-spinner-ring"></div>
                <img src="{{ $siteLogo }}" alt="Gifts & Wraps" class="preloader-logo-img" />
            </div>
            <div class="preloader-brand-title">Gifts and Wraps</div>
            <div class="preloader-brand-subtitle">Curating Luxury Moments</div>
            <div class="preloader-track">
                <div class="preloader-bar"></div>
            </div>
        </div>
    </div>

    @inertia

    <script>
        // Automatic preloader fallback dismisser
        window.addEventListener('load', function() {
            setTimeout(function() {
                var p = document.getElementById('initial-page-preloader');
                if (p) {
                    p.classList.add('preloader-fade-out');
                    setTimeout(function() { if (p && p.parentNode) p.remove(); }, 450);
                }
            }, 250);
        });
    </script>
</body>
</html>
