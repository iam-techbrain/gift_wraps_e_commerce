{{-- <x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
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

    <title>Register | Gifts & Wraps</title>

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
                radial-gradient(circle at top left, rgba(170, 0, 0, 0.10), transparent 30%),
                linear-gradient(135deg, #f6eeee, #ffffff);
        }

        .register-container {
            width: 100%;
            max-width: 1180px;
            min-height: 680px;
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
            padding: 38px;
            background:
                radial-gradient(circle at top right, rgba(185, 0, 0, 0.07), transparent 34%),
                #fffdfd;
        }

        .register-wrapper {
            width: 100%;
            max-width: 390px;
            animation: formEntry 1s ease forwards;
        }

        .register-box {
            width: 100%;
            padding: 30px;
            border: 1px solid rgba(130, 0, 0, 0.09);
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.96);
            box-shadow: 0 18px 45px rgba(86, 0, 0, 0.11);
            transition: transform 0.35s ease, box-shadow 0.35s ease;
        }

        .register-box:hover {
            transform: translateY(-4px);
            box-shadow: 0 24px 52px rgba(86, 0, 0, 0.16);
        }

        .welcome-text {
            margin-bottom: 5px;
            color: #a10000;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .brand {
            margin-bottom: 6px;
            color: #8d0000;
            font-size: 29px;
            font-weight: 750;
        }

        .brand span {
            color: #d19a19;
        }

        .subtitle {
            margin-bottom: 20px;
            color: #777;
            font-size: 13px;
            line-height: 1.55;
        }

        .form-label {
            margin-bottom: 6px;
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
            height: 45px;
            padding: 9px 42px;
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

        .login-link {
            color: #a00000;
            font-size: 13px;
            font-weight: 650;
            text-decoration: none;
        }

        .login-link:hover {
            color: #d29c1e;
        }

        .btn-register {
            height: 46px;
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

        .btn-register:hover {
            color: #ffffff;
            background: linear-gradient(135deg, #650000, #a90000);
            box-shadow: 0 15px 27px rgba(170, 0, 0, 0.32);
            transform: translateY(-3px);
        }

        .error-message {
            display: block;
            margin-top: 5px;
            color: #dc3545;
            font-size: 12px;
        }

        .footer-text {
            margin-top: 16px;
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

        @media (min-width: 992px) and (max-width: 1399.98px) {
            .register-container {
                max-width: 1050px;
                min-height: 630px;
            }

            .left-side,
            .right-side {
                padding: 32px;
            }

            .logo-frame {
                max-width: 325px;
            }

            .register-wrapper {
                max-width: 370px;
            }

            .register-box {
                padding: 26px;
            }
        }

        @media (max-width: 991.98px) {
            body {
                padding: 20px;
                align-items: flex-start;
                overflow-y: auto;
            }

            .register-container {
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

            .register-wrapper {
                max-width: 400px;
            }
        }

        @media (max-width: 575.98px) {
            body {
                display: block;
                padding: 10px;
            }

            .register-container {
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

            .register-box {
                padding: 23px 18px;
                border-radius: 16px;
            }

            .brand {
                font-size: 25px;
            }

            .subtitle {
                font-size: 12px;
            }

            .form-control {
                height: 44px;
                font-size: 12px;
            }

            .btn-register {
                height: 44px;
                font-size: 13px;
            }

            .bottom-area {
                flex-direction: column;
                gap: 12px;
                align-items: stretch !important;
            }

            .login-link {
                text-align: center;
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

            .register-box {
                padding: 20px 14px;
            }

            .brand {
                font-size: 22px;
            }
        }

        @media (min-width: 992px) and (max-height: 760px) {
            body {
                padding: 14px;
            }

            .register-container {
                min-height: 610px;
            }

            .logo-frame {
                max-width: 290px;
            }

            .register-box {
                padding: 23px 26px;
            }

            .form-control {
                height: 42px;
            }

            .mb-3 {
                margin-bottom: 0.75rem !important;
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

    <main class="register-container">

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
                    Create Beautiful Memories
                </h2>

                <p class="left-text">
                    Join Gifts & Wraps and discover thoughtfully curated gifts
                    for celebrations, milestones and memorable occasions.
                </p>

            </div>
        </section>

        <section class="right-side">
            <div class="register-wrapper">

                <div class="register-box">

                    <div class="welcome-text">
                        Create Account
                    </div>

                    <h1 class="brand">
                        Gifts <span>& Wraps</span>
                    </h1>

                    <p class="subtitle">
                        Register your account and start exploring premium gifts.
                    </p>

                    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
                        @csrf

                        <!-- Name -->
                        <div class="mb-3">

                            <label for="name" class="form-label">
                                Full Name
                            </label>

                            <div class="input-wrapper">

                                <i class="fa-regular fa-user input-icon"></i>

                                <input
                                    id="name"
                                    type="text"
                                    name="name"
                                    value="{{ old('name') }}"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Enter your full name"
                                    autocomplete="name"
                                    required
                                    autofocus
                                >

                            </div>

                            @error('name')
                                <span class="error-message">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>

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
                                >

                            </div>

                            @error('email')
                                <span class="error-message">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>

                        <!-- Profile Photo (Optional) -->
                        <div class="mb-3">

                            <label for="profile_photo" class="form-label">
                                Profile Photo <span class="text-muted fw-normal">(Optional)</span>
                            </label>

                            <div class="input-wrapper">

                                <i class="fa-regular fa-image input-icon"></i>

                                <input
                                    id="profile_photo"
                                    type="file"
                                    name="profile_photo"
                                    class="form-control @error('profile_photo') is-invalid @enderror"
                                    accept="image/*"
                                >

                            </div>

                            @error('profile_photo')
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
                                    placeholder="Create a password"
                                    autocomplete="new-password"
                                    required
                                >

                                <button
                                    type="button"
                                    class="password-toggle"
                                    data-password-target="password"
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

                        <!-- Confirm Password -->
                        <div class="mb-4">

                            <label for="password_confirmation" class="form-label">
                                Confirm Password
                            </label>

                            <div class="input-wrapper">

                                <i class="fa-solid fa-shield-halved input-icon"></i>

                                <input
                                    id="password_confirmation"
                                    type="password"
                                    name="password_confirmation"
                                    class="form-control @error('password_confirmation') is-invalid @enderror"
                                    placeholder="Confirm your password"
                                    autocomplete="new-password"
                                    required
                                >

                                <button
                                    type="button"
                                    class="password-toggle"
                                    data-password-target="password_confirmation"
                                    aria-label="Show or hide confirm password"
                                >
                                    <i class="fa-regular fa-eye"></i>
                                </button>

                            </div>

                            @error('password_confirmation')
                                <span class="error-message">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>

                        <div class="bottom-area d-flex align-items-center justify-content-between gap-3">

                            <a
                                href="{{ route('login') }}"
                                class="login-link"
                            >
                                Already registered?
                            </a>

                            <button
                                type="submit"
                                class="btn btn-register px-4"
                            >
                                <i class="fa-solid fa-user-plus me-2"></i>
                                Register
                            </button>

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
        document.querySelectorAll('.password-toggle').forEach(function (button) {
            button.addEventListener('click', function () {
                const targetId = this.getAttribute('data-password-target');
                const passwordInput = document.getElementById(targetId);
                const icon = this.querySelector('i');
                const isHidden = passwordInput.type === 'password';

                passwordInput.type = isHidden ? 'text' : 'password';

                icon.classList.toggle('fa-eye', !isHidden);
                icon.classList.toggle('fa-eye-slash', isHidden);
            });
        });
    </script>

</body>
</html>
