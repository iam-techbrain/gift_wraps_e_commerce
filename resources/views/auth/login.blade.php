{{-- <x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800" name="remember">
                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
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

    <title>Login | Gifts & Wraps</title>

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
            padding: 28px;
            overflow-x: hidden;
            font-family: "Segoe UI", sans-serif;
            background:
                radial-gradient(circle at top left, rgba(170, 0, 0, 0.10), transparent 30%),
                linear-gradient(135deg, #f5eeee, #ffffff);
        }

        /* Main compact container */
        .login-container {
            width: 100%;
            max-width: 1180px;
            min-height: 650px;
            display: flex;
            overflow: hidden;
            border: 1px solid rgba(120, 0, 0, 0.08);
            border-radius: 28px;
            background: #ffffff;
            box-shadow: 0 28px 70px rgba(76, 0, 0, 0.18);
            animation: containerEntry 0.9s ease forwards;
        }

        /* Exact half-half layout */
        .left-side,
        .right-side {
            width: 50%;
        }

        /* Left side */
        .left-side {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            padding: 45px;
            background:
                radial-gradient(circle at top left, rgba(255, 255, 255, 0.14), transparent 32%),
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
            animation: leftContentEntry 1s ease forwards;
        }

        .logo-frame {
            width: 100%;
            max-width: 380px;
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

        /* Right side */
        .right-side {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 45px;
            background:
                radial-gradient(circle at top right, rgba(185, 0, 0, 0.07), transparent 34%),
                #fffdfd;
        }

        .login-wrapper {
            width: 100%;
            max-width: 370px;
            animation: loginEntry 1s ease forwards;
        }

        .login-box {
            width: 100%;
            padding: 32px;
            border: 1px solid rgba(130, 0, 0, 0.09);
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 18px 45px rgba(86, 0, 0, 0.11);
            transition: transform 0.35s ease, box-shadow 0.35s ease;
        }

        .login-box:hover {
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
            font-size: 30px;
            font-weight: 750;
        }

        .brand span {
            color: #d19a19;
        }

        .subtitle {
            margin-bottom: 24px;
            color: #777;
            font-size: 13px;
            line-height: 1.6;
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

        .form-control:focus {
            border-color: #a30000;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(163, 0, 0, 0.08);
            transform: translateY(-1px);
        }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: 14px;
            z-index: 5;
            padding: 0;
            border: none;
            color: #888;
            background: transparent;
            transform: translateY(-50%);
        }

        .password-toggle:hover {
            color: #a00000;
        }

        .form-check-input:checked {
            border-color: #a00000;
            background-color: #a00000;
        }

        .form-check-label {
            color: #666;
            font-size: 12px;
        }

        .forgot-link {
            color: #a00000;
            font-size: 12px;
            font-weight: 650;
            text-decoration: none;
        }

        .forgot-link:hover {
            color: #d29c1e;
        }

        .btn-login {
            height: 47px;
            border: none;
            border-radius: 11px;
            color: #ffffff;
            background: linear-gradient(135deg, #820000, #c40000);
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.4px;
            box-shadow: 0 11px 22px rgba(170, 0, 0, 0.22);
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            color: #ffffff;
            background: linear-gradient(135deg, #650000, #a90000);
            box-shadow: 0 15px 27px rgba(170, 0, 0, 0.32);
            transform: translateY(-3px);
        }

        .btn-register-link {
            height: 45px;
            border: 1.5px solid #820000;
            border-radius: 11px;
            color: #820000;
            background: #ffffff;
            font-size: 13.5px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-register-link:hover {
            color: #ffffff;
            background: linear-gradient(135deg, #820000, #c40000);
            border-color: transparent;
            box-shadow: 0 11px 22px rgba(170, 0, 0, 0.22);
            transform: translateY(-2px);
        }

        .footer-text {
            margin-top: 18px;
            color: #999;
            font-size: 11px;
            text-align: center;
        }

        .error-message {
            display: block;
            margin-top: 5px;
            color: #dc3545;
            font-size: 12px;
        }

        /* Animations */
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

        @keyframes leftContentEntry {
            from {
                opacity: 0;
                transform: translateX(-45px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes loginEntry {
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
                transform: translateY(0) rotate(0deg);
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

        /* Tablet and mobile */
        @media (max-width: 991.98px) {
            body {
                padding: 20px;
                align-items: flex-start;
            }

            .login-container {
                max-width: 650px;
                min-height: auto;
                flex-direction: column;
            }

            .left-side,
            .right-side {
                width: 100%;
            }

            .left-side {
                min-height: 390px;
                padding: 35px 25px;
            }

            .right-side {
                padding: 38px 22px;
            }

            .logo-frame {
                max-width: 300px;
            }

            .left-heading {
                margin-top: 22px;
                font-size: 23px;
            }
        }

        @media (max-width: 575.98px) {
            body {
                padding: 12px;
            }

            .login-container {
                border-radius: 20px;
            }

            .left-side {
                min-height: 315px;
                padding: 28px 18px;
            }

            .logo-frame {
                max-width: 235px;
                padding: 8px;
            }

            .left-heading {
                font-size: 20px;
            }

            .left-text {
                font-size: 12px;
            }

            .right-side {
                padding: 28px 16px;
            }

            .login-box {
                padding: 26px 21px;
            }

            .brand {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PPDCMHGJ"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

    <main class="login-container">

        <!-- Left half -->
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
                    Make Every Moment Memorable
                </h2>

                <p class="left-text">
                    Discover beautifully curated gifts and premium wraps
                    designed to make every celebration feel extra special.
                </p>

            </div>
        </section>

        <!-- Right half -->
        <section class="right-side">
            <div class="login-wrapper">

                <div class="login-box">

                    <div class="welcome-text">
                        Welcome Back
                    </div>

                    <h1 class="brand">
                        Gifts <span>& Wraps</span>
                    </h1>

                    <p class="subtitle">
                        Sign in to manage your account and continue shopping.
                    </p>

                    <x-auth-session-status
                        class="alert alert-success mb-3"
                        :status="session('status')"
                    />

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <!-- Email -->
                        <div class="mb-3">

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
                                    placeholder="Enter your email"
                                    autocomplete="username"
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

                        <!-- Password -->
                        <div class="mb-3">

                            <label for="password" class="form-label">
                                Password
                            </label>

                            <div class="input-wrapper">

                                <i class="fa-solid fa-lock input-icon"></i>

                                <input
                                    id="password"
                                    type="password"
                                    name="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Enter your password"
                                    autocomplete="current-password"
                                    required
                                >

                                <button
                                    type="button"
                                    class="password-toggle"
                                    id="togglePassword"
                                    aria-label="Show or hide password"
                                >
                                    <i class="fa-regular fa-eye"></i>
                                </button>

                            </div>

                            @error('password')
                                <span class="error-message">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>

                        <!-- Remember and forgot password -->
                        <div class="d-flex align-items-center justify-content-between mb-4">

                            <div class="form-check">

                                <input
                                    id="remember_me"
                                    type="checkbox"
                                    class="form-check-input"
                                    name="remember"
                                >

                                <label
                                    for="remember_me"
                                    class="form-check-label"
                                >
                                    Remember me
                                </label>

                            </div>

                            @if (Route::has('password.request'))
                                <a
                                    href="{{ route('password.request') }}"
                                    class="forgot-link"
                                >
                                    Forgot password?
                                </a>
                            @endif

                        </div>

                        <button type="submit" class="btn btn-login w-100">
                            <i class="fa-solid fa-right-to-bracket me-2"></i>
                            Log In
                        </button>

                        <!-- Register Option -->
                        <div class="register-prompt-box text-center mt-3 pt-3 border-top" style="border-color: rgba(142, 42, 78, 0.12) !important;">
                            <p class="mb-2 text-muted" style="font-size: 13px;">Don't have an account yet?</p>
                            <a href="{{ route('register') }}" class="btn-register-link w-100">
                                <i class="fa-solid fa-user-plus"></i>
                                <span>Create New Account / Register</span>
                            </a>
                        </div>

                    </form>

                </div>

                <div class="footer-text">
                    © {{ date('Y') }} Gifts & Wraps. All rights reserved.
                </div>

            </div>
        </section>

    </main>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const passwordIcon = togglePassword.querySelector('i');

        togglePassword.addEventListener('click', function () {
            const isHidden = passwordInput.type === 'password';

            passwordInput.type = isHidden ? 'text' : 'password';

            passwordIcon.classList.toggle('fa-eye', !isHidden);
            passwordIcon.classList.toggle('fa-eye-slash', isHidden);
        });
    </script>

</body>
</html>
