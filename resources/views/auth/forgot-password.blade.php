{{-- <x-guest-layout>
    <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Email Password Reset Link') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout> --}}

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-PPDCMHGJ');</script>
    <!-- End Google Tag Manager -->

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Forgot Password | Gifts & Wraps</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
    >

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 24px;
            overflow-x: hidden;
            font-family: "Segoe UI", sans-serif;
            background:
                radial-gradient(
                    circle at top left,
                    rgba(170, 0, 0, 0.10),
                    transparent 30%
                ),
                linear-gradient(135deg, #f6eeee, #ffffff);
        }

        .forgot-container {
            width: 100%;
            max-width: 1180px;
            min-height: 620px;
            display: flex;
            overflow: hidden;
            border: 1px solid rgba(120, 0, 0, 0.08);
            border-radius: 28px;
            background: #ffffff;
            box-shadow: 0 28px 70px rgba(76, 0, 0, 0.18);
            animation: containerEntry 0.9s ease forwards;
        }

        .left-side,
        .right-side {
            width: 50%;
        }

        .left-side {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            padding: 45px;
            background:
                radial-gradient(
                    circle at top left,
                    rgba(255, 255, 255, 0.14),
                    transparent 32%
                ),
                linear-gradient(145deg, #700000, #9e0000 55%, #c00000);
        }

        .left-side::before {
            content: "";
            position: absolute;
            top: -115px;
            left: -115px;
            width: 310px;
            height: 310px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.06);
            animation: circleMove 8s ease-in-out infinite;
        }

        .left-side::after {
            content: "";
            position: absolute;
            right: -110px;
            bottom: -110px;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
            animation: circleMove 9s ease-in-out infinite reverse;
        }

        .left-content {
            position: relative;
            z-index: 2;
            width: 100%;
            text-align: center;
            animation: leftEntry 1s ease forwards;
        }

        .logo-frame {
            width: 100%;
            max-width: 370px;
            margin: 0 auto;
            padding: 12px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.98);
            box-shadow: 0 22px 40px rgba(0, 0, 0, 0.22);
            animation: floatingLogo 4.5s ease-in-out infinite;
        }

        .logo-image {
            display: block;
            width: 100%;
            height: auto;
            border-radius: 14px;
            object-fit: contain;
        }

        .left-heading {
            margin-top: 30px;
            margin-bottom: 10px;
            color: #ffffff;
            font-size: 27px;
            font-weight: 750;
        }

        .left-text {
            max-width: 430px;
            margin: 0 auto;
            color: rgba(255, 255, 255, 0.82);
            font-size: 14px;
            line-height: 1.7;
        }

        .right-side {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
            background:
                radial-gradient(
                    circle at top right,
                    rgba(185, 0, 0, 0.07),
                    transparent 34%
                ),
                #fffdfd;
        }

        .forgot-wrapper {
            width: 100%;
            max-width: 390px;
            animation: formEntry 1s ease forwards;
        }

        .forgot-box {
            width: 100%;
            padding: 32px;
            border: 1px solid rgba(130, 0, 0, 0.09);
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.96);
            box-shadow: 0 18px 45px rgba(86, 0, 0, 0.11);
            transition: transform 0.35s ease, box-shadow 0.35s ease;
        }

        .forgot-box:hover {
            transform: translateY(-4px);
            box-shadow: 0 24px 52px rgba(86, 0, 0, 0.16);
        }

        .welcome-text {
            margin-bottom: 6px;
            color: #a10000;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .brand {
            margin-bottom: 8px;
            color: #8d0000;
            font-size: 29px;
            font-weight: 750;
        }

        .brand span {
            color: #d19a19;
        }

        .subtitle {
            margin-bottom: 22px;
            color: #777;
            font-size: 13px;
            line-height: 1.65;
        }

        .form-label {
            margin-bottom: 7px;
            color: #333;
            font-size: 13px;
            font-weight: 650;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            top: 50%;
            left: 14px;
            z-index: 5;
            color: #be8a12;
            font-size: 14px;
            transform: translateY(-50%);
        }

        .form-control {
            height: 47px;
            padding: 10px 42px;
            border: 1px solid #dedede;
            border-radius: 11px;
            background: #fffdfd;
            font-size: 13px;
            transition: all 0.3s ease;
        }

        .form-control::placeholder {
            color: #a4a4a4;
        }

        .form-control:focus {
            border-color: #a30000;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(163, 0, 0, 0.08);
            transform: translateY(-1px);
        }

        .btn-reset {
            height: 47px;
            border: none;
            border-radius: 11px;
            color: #ffffff;
            background: linear-gradient(135deg, #820000, #c40000);
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.3px;
            box-shadow: 0 11px 22px rgba(170, 0, 0, 0.22);
            transition: all 0.3s ease;
        }

        .btn-reset:hover {
            color: #ffffff;
            background: linear-gradient(135deg, #650000, #a90000);
            box-shadow: 0 15px 27px rgba(170, 0, 0, 0.32);
            transform: translateY(-3px);
        }

        .back-login {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-top: 18px;
            color: #9d0000;
            font-size: 13px;
            font-weight: 650;
            text-decoration: none;
            transition: color 0.25s ease, gap 0.25s ease;
        }

        .back-login:hover {
            gap: 10px;
            color: #d19a19;
        }

        .alert-success {
            border: 1px solid #b8e7c7;
            border-radius: 10px;
            color: #216e39;
            background: #edf9f1;
            font-size: 12px;
        }

        .error-message {
            display: block;
            margin-top: 5px;
            color: #dc3545;
            font-size: 12px;
        }

        .footer-text {
            margin-top: 17px;
            color: #999;
            font-size: 11px;
            text-align: center;
        }

        @keyframes containerEntry {
            from {
                opacity: 0;
                transform: scale(0.96) translateY(25px);
            }

            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        @keyframes leftEntry {
            from {
                opacity: 0;
                transform: translateX(-45px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes formEntry {
            from {
                opacity: 0;
                transform: translateX(45px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes floatingLogo {
            0%,
            100% {
                transform: translateY(0) rotate(0);
            }

            50% {
                transform: translateY(-12px) rotate(0.5deg);
            }
        }

        @keyframes circleMove {
            0%,
            100% {
                transform: translate(0, 0);
            }

            50% {
                transform: translate(20px, 18px);
            }
        }

        @media (min-width: 992px) and (max-width: 1399.98px) {
            .forgot-container {
                max-width: 1050px;
                min-height: 580px;
            }

            .left-side,
            .right-side {
                padding: 34px;
            }

            .logo-frame {
                max-width: 320px;
            }

            .forgot-wrapper {
                max-width: 370px;
            }
        }

        @media (max-width: 991.98px) {
            body {
                padding: 20px;
                align-items: flex-start;
                overflow-y: auto;
            }

            .forgot-container {
                max-width: 680px;
                min-height: auto;
                flex-direction: column;
            }

            .left-side,
            .right-side {
                width: 100%;
            }

            .left-side {
                min-height: 350px;
                padding: 34px 24px;
            }

            .right-side {
                padding: 34px 22px;
            }

            .logo-frame {
                max-width: 285px;
            }

            .forgot-wrapper {
                max-width: 400px;
            }
        }

        @media (max-width: 575.98px) {
            body {
                display: block;
                padding: 10px;
            }

            .forgot-container {
                border-radius: 18px;
            }

            .left-side {
                min-height: 250px;
                padding: 22px 14px;
            }

            .logo-frame {
                max-width: 205px;
                padding: 7px;
            }

            .left-heading {
                margin-top: 17px;
                font-size: 18px;
            }

            .left-text {
                font-size: 11px;
            }

            .right-side {
                padding: 24px 14px;
            }

            .forgot-box {
                padding: 24px 18px;
                border-radius: 16px;
            }

            .brand {
                font-size: 25px;
            }

            .subtitle {
                font-size: 12px;
            }

            .form-control,
            .btn-reset {
                height: 45px;
            }
        }

        @media (max-width: 360px) {
            body {
                padding: 6px;
            }

            .left-side {
                min-height: 220px;
            }

            .logo-frame {
                max-width: 175px;
            }

            .right-side {
                padding: 20px 10px;
            }

            .forgot-box {
                padding: 20px 14px;
            }

            .brand {
                font-size: 22px;
            }
        }

        @media (min-width: 992px) and (max-height: 700px) {
            body {
                padding: 14px;
            }

            .forgot-container {
                min-height: 540px;
            }

            .logo-frame {
                max-width: 285px;
            }

            .forgot-box {
                padding: 26px 28px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>

<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PPDCMHGJ"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

    <main class="forgot-container">

        <!-- Left side -->
        <section class="left-side">
            <div class="left-content">

                <div class="logo-frame">
                    <img
                        src="{{ asset('assets/images/logo.png') }}"
                        alt="Gifts and Wraps"
                        class="logo-image"
                    >
                </div>

                <h2 class="left-heading">
                    We’ll Help You Get Back In
                </h2>

                <p class="left-text">
                    Enter your registered email address and we’ll send you
                    a secure link to create a new password.
                </p>

            </div>
        </section>

        <!-- Right side -->
        <section class="right-side">
            <div class="forgot-wrapper">

                <div class="forgot-box">

                    <div class="welcome-text">
                        Account Recovery
                    </div>

                    <h1 class="brand">
                        Forgot <span>Password?</span>
                    </h1>

                    <p class="subtitle">
                        No problem. Enter your email address and we will send
                        you a password reset link.
                    </p>

                    <x-auth-session-status
                        class="alert alert-success mb-3"
                        :status="session('status')"
                    />

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        <div class="mb-4">

                            <label for="email" class="form-label">
                                Email Address
                            </label>

                            <div class="input-wrapper">

                                <i class="fa-regular fa-envelope input-icon"></i>

                                <input
                                    id="email"
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="Enter your registered email"
                                    autocomplete="email"
                                    required
                                    autofocus
                                >

                            </div>

                            @error('email')
                                <span class="error-message">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>

                        <button
                            type="submit"
                            class="btn btn-reset w-100"
                        >
                            <i class="fa-regular fa-paper-plane me-2"></i>
                            Email Password Reset Link
                        </button>

                    </form>

                    <div class="text-center">
                        <a
                            href="{{ route('login') }}"
                            class="back-login"
                        >
                            <i class="fa-solid fa-arrow-left"></i>
                            Back to Login
                        </a>
                    </div>

                </div>

                <div class="footer-text">
                    © {{ date('Y') }} Gifts & Wraps. All rights reserved.
                </div>

            </div>
        </section>

    </main>

</body>
</html>
