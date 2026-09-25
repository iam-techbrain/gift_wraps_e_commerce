{{-- <x-guest-layout>
    <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
        {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-green-600 dark:text-green-400">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div class="mt-4 flex items-center justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div>
                <x-primary-button>
                    {{ __('Resend Verification Email') }}
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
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

    <title>Verify Email | Gifts & Wraps</title>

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

        .verify-container {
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

        .verify-wrapper {
            width: 100%;
            max-width: 410px;
            animation: formEntry 1s ease forwards;
        }

        .verify-box {
            width: 100%;
            padding: 34px;
            border: 1px solid rgba(130, 0, 0, 0.09);
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.96);
            box-shadow: 0 18px 45px rgba(86, 0, 0, 0.11);
            transition: transform 0.35s ease, box-shadow 0.35s ease;
        }

        .verify-box:hover {
            transform: translateY(-4px);
            box-shadow: 0 24px 52px rgba(86, 0, 0, 0.16);
        }

        .icon-circle {
            width: 68px;
            height: 68px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 20px;
            border-radius: 50%;
            color: #ffffff;
            background: linear-gradient(135deg, #820000, #c40000);
            font-size: 28px;
            box-shadow: 0 12px 25px rgba(170, 0, 0, 0.25);
            animation: iconPulse 2.5s ease-in-out infinite;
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
            margin-bottom: 10px;
            color: #8d0000;
            font-size: 29px;
            font-weight: 750;
        }

        .brand span {
            color: #d19a19;
        }

        .subtitle {
            margin-bottom: 24px;
            color: #777;
            font-size: 13px;
            line-height: 1.7;
        }

        .status-message {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 20px;
            padding: 13px 14px;
            border: 1px solid #b8e7c7;
            border-radius: 11px;
            color: #216e39;
            background: #edf9f1;
            font-size: 12px;
            line-height: 1.55;
        }

        .status-message i {
            margin-top: 2px;
            font-size: 15px;
        }

        .btn-resend {
            width: 100%;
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

        .btn-resend:hover {
            color: #ffffff;
            background: linear-gradient(135deg, #650000, #a90000);
            box-shadow: 0 15px 27px rgba(170, 0, 0, 0.32);
            transform: translateY(-3px);
        }

        .btn-logout {
            width: 100%;
            height: 45px;
            margin-top: 12px;
            border: 1px solid rgba(145, 0, 0, 0.20);
            border-radius: 11px;
            color: #990000;
            background: #ffffff;
            font-size: 13px;
            font-weight: 650;
            transition: all 0.3s ease;
        }

        .btn-logout:hover {
            color: #ffffff;
            border-color: #8c0000;
            background: #8c0000;
            transform: translateY(-2px);
        }

        .help-text {
            margin-top: 18px;
            color: #999;
            font-size: 11px;
            line-height: 1.6;
            text-align: center;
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

        @keyframes iconPulse {
            0%,
            100% {
                transform: scale(1);
                box-shadow: 0 12px 25px rgba(170, 0, 0, 0.25);
            }

            50% {
                transform: scale(1.05);
                box-shadow: 0 15px 32px rgba(170, 0, 0, 0.34);
            }
        }

        @media (min-width: 992px) and (max-width: 1399.98px) {
            .verify-container {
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

            .verify-wrapper {
                max-width: 390px;
            }
        }

        @media (max-width: 991.98px) {
            body {
                padding: 20px;
                align-items: flex-start;
                overflow-y: auto;
            }

            .verify-container {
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

            .verify-wrapper {
                max-width: 410px;
            }
        }

        @media (max-width: 575.98px) {
            body {
                display: block;
                padding: 10px;
            }

            .verify-container {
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

            .verify-box {
                padding: 24px 18px;
                border-radius: 16px;
            }

            .icon-circle {
                width: 58px;
                height: 58px;
                margin-bottom: 16px;
                font-size: 24px;
            }

            .brand {
                font-size: 25px;
            }

            .subtitle {
                font-size: 12px;
            }

            .btn-resend,
            .btn-logout {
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

            .verify-box {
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

            .verify-container {
                min-height: 540px;
            }

            .logo-frame {
                max-width: 285px;
            }

            .verify-box {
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

    <main class="verify-container">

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
                    One Last Step
                </h2>

                <p class="left-text">
                    Verify your email address to secure your account and start
                    exploring beautifully curated gifts for every occasion.
                </p>

            </div>
        </section>

        <section class="right-side">
            <div class="verify-wrapper">

                <div class="verify-box">

                    <div class="icon-circle">
                        <i class="fa-regular fa-envelope-open"></i>
                    </div>

                    <div class="welcome-text">
                        Email Verification
                    </div>

                    <h1 class="brand">
                        Check Your <span>Inbox</span>
                    </h1>

                    <p class="subtitle">
                        Thanks for signing up. We have sent a verification link
                        to your registered email address. Click that link to
                        activate your account.
                    </p>

                    @if (session('status') == 'verification-link-sent')
                        <div class="status-message">
                            <i class="fa-solid fa-circle-check"></i>

                            <span>
                                A new verification link has been sent to the
                                email address you provided during registration.
                            </span>
                        </div>
                    @endif

                    <form
                        method="POST"
                        action="{{ route('verification.send') }}"
                    >
                        @csrf

                        <button
                            type="submit"
                            class="btn btn-resend"
                        >
                            <i class="fa-regular fa-paper-plane me-2"></i>
                            Resend Verification Email
                        </button>
                    </form>

                    <form
                        method="POST"
                        action="{{ route('logout') }}"
                    >
                        @csrf

                        <button
                            type="submit"
                            class="btn btn-logout"
                        >
                            <i class="fa-solid fa-right-from-bracket me-2"></i>
                            Log Out
                        </button>
                    </form>

                    <p class="help-text">
                        Didn’t receive the email? Check your spam folder or
                        click the resend button above.
                    </p>

                </div>

                <div class="footer-text">
                    © {{ date('Y') }} Gifts & Wraps. All rights reserved.
                </div>

            </div>
        </section>

    </main>

</body>
</html>

