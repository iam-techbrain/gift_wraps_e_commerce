<!doctype html>
<html lang="en">

<head>
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-PPDCMHGJ');</script>
    <!-- End Google Tag Manager -->

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-HWBZTPR60V"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'G-HWBZTPR60V');
    </script>

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-18551488392"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'AW-18551488392');
    </script>

    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Gifts and Wraps | Luxury Gifts & Hampers')</title>

    <meta name="title" content="@yield('meta_title', 'Gifts and Wraps | Luxury Gifts & Hampers')" />
    <meta name="description" content="@yield('meta_description', 'Discover luxury gift hampers, personalized keepsakes, flowers, and custom gift wrapping for all special occasions at Gifts and Wraps.')" />
    <meta name="robots" content="@yield('meta_robots', 'index, follow')" />

    <!-- Canonical URL & Sitemap -->
    <link rel="canonical" href="{{ url()->current() }}" />
    <link rel="sitemap" type="application/xml" title="Sitemap" href="{{ url('/sitemap.xml') }}" />

    <!-- Open Graph / Meta Tags for WhatsApp & Social Sharing -->
    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:title" content="@yield('meta_title', 'Gifts and Wraps | Luxury Gifts & Hampers')" />
    <meta property="og:description" content="@yield('meta_description', 'Discover luxury gift hampers, personalized keepsakes, flowers, and custom gift wrapping for all special occasions at Gifts and Wraps.')" />
    <meta property="og:image" content="@yield('og_image', asset('assets/users/images/gifts-and-wraps-logo.png'))" />
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />
    <meta property="og:site_name" content="Gifts and Wraps" />

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:url" content="{{ url()->current() }}" />
    <meta name="twitter:title" content="@yield('meta_title', 'Gifts and Wraps | Luxury Gifts & Hampers')" />
    <meta name="twitter:description" content="@yield('meta_description', 'Discover luxury gift hampers, personalized keepsakes, flowers, and custom gift wrapping for all special occasions at Gifts and Wraps.')" />
    <meta name="twitter:image" content="@yield('og_image', asset('assets/users/images/gifts-and-wraps-logo.png'))" />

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
            transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: inline-block;
        }

        .badge-cart.pop-badge {
            transform: scale(1.4) !important;
        }

        .luxury-toast {
            background: #ffffff !important;
            color: #0f172a !important;
            border: 1px solid #e2e8f0 !important;
            border-left: 5px solid #8e2a4e !important;
            border-radius: 16px !important;
            padding: 14px 18px !important;
            box-shadow: 0 14px 35px rgba(0, 0, 0, 0.12) !important;
            display: flex;
            align-items: center;
            gap: 14px;
            transform: translateX(120%);
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            pointer-events: auto;
            max-width: 380px;
        }

        .luxury-toast.show {
            transform: translateX(0);
        }
    </style>
    @stack('styles')
</head>

<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PPDCMHGJ"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

    {{-- Toast Notification Container --}}
    <div id="luxury-toast-container" class="position-fixed top-0 end-0 p-3" style="z-index: 99999; margin-top: 70px; pointer-events: none;"></div>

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

    <script>
        // Global Luxury Toast System
        window.showLuxuryToast = function(title, text, type = 'success', viewBagUrl = '{{ route('cart.index') }}') {
            const container = document.getElementById('luxury-toast-container');
            if (!container) return;

            const toast = document.createElement('div');
            toast.className = 'luxury-toast mb-2';
            toast.innerHTML = `
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; background: #fdf2f8; color: #8e2a4e;">
                    <i class="fa-solid ${type === 'success' ? 'fa-bag-shopping' : 'fa-circle-info'} fs-5"></i>
                </div>
                <div class="flex-grow-1" style="min-width: 140px;">
                    <h6 class="font-extrabold mb-0 text-slate-900" style="font-size: 13.5px;">${title}</h6>
                    ${text ? `<p class="text-slate-500 mb-0 small text-truncate" style="max-width: 200px;">${text}</p>` : ''}
                </div>
                ${viewBagUrl ? `<a href="${viewBagUrl}" class="btn btn-sm btn-gradient rounded-pill px-3 py-1 font-bold flex-shrink-0 text-decoration-none" style="font-size: 11px;">View Bag</a>` : ''}
            `;

            container.appendChild(toast);
            setTimeout(() => toast.classList.add('show'), 50);

            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 400);
            }, 3500);
        };

        // Global Add-to-Cart AJAX Handler
        document.addEventListener('DOMContentLoaded', function() {
            document.addEventListener('submit', function(e) {
                const form = e.target;
                if (form.action && form.action.includes('/cart') && !form.action.includes('/cart/') && form.method.toUpperCase() === 'POST') {
                    e.preventDefault();

                    const submitBtn = form.querySelector('button[type="submit"]');
                    const originalBtnContent = submitBtn ? submitBtn.innerHTML : '';

                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Adding...';
                    }

                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                    const formData = new FormData(form);

                    fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            // Update header cart count badge
                            const countBadges = document.querySelectorAll('[data-cart-count]');
                            countBadges.forEach(badge => {
                                badge.textContent = data.cart_count;
                                badge.classList.remove('d-none');
                                badge.classList.add('pop-badge');
                                setTimeout(() => badge.classList.remove('pop-badge'), 400);
                            });

                            // Show Luxury Toast
                            showLuxuryToast("Added to Shopping Bag! 🛍️", data.product_name || "Item added successfully", "success");

                            if (submitBtn) {
                                submitBtn.innerHTML = '<i class="fa-solid fa-check me-1"></i> Added';
                                setTimeout(() => {
                                    submitBtn.disabled = false;
                                    submitBtn.innerHTML = originalBtnContent;
                                }, 1500);
                            }
                        } else {
                            alert(data.message || 'Could not add item to cart');
                            if (submitBtn) {
                                submitBtn.disabled = false;
                                submitBtn.innerHTML = originalBtnContent;
                            }
                        }
                    })
                    .catch(err => {
                        console.error('Cart AJAX error:', err);
                        if (submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = originalBtnContent;
                        }
                        // Fallback submit if AJAX fails
                        form.submit();
                    });
                }
            });

            // Global Wishlist AJAX Handler
            document.addEventListener('click', function(e) {
                const wishBtn = e.target.closest('[data-action="wishlist"], .wish-btn');
                if (!wishBtn) return;

                e.preventDefault();
                e.stopPropagation();

                const productId = wishBtn.dataset.productId || wishBtn.closest('[data-id]')?.dataset.id;
                if (!productId) return;

                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

                fetch('{{ route('wishlist.toggle') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ product_id: productId })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const icon = wishBtn.querySelector('i');
                        if (data.status === 'added') {
                            wishBtn.classList.remove('btn-light');
                            wishBtn.classList.add('btn-danger', 'active');
                            if (icon) {
                                icon.className = 'fa-solid fa-heart text-white';
                            }
                            showLuxuryToast("Saved to Wishlist! ❤️", data.message, "success", "{{ route('wishlist.index') }}");
                        } else {
                            wishBtn.classList.remove('btn-danger', 'active');
                            wishBtn.classList.add('btn-light');
                            if (icon) {
                                icon.className = 'fa-regular fa-heart text-danger';
                            }
                            showLuxuryToast("Removed from Wishlist", data.message, "info", "{{ route('wishlist.index') }}");
                        }

                        // Update header wishlist count badge
                        const wishBadges = document.querySelectorAll('[data-wish-count]');
                        wishBadges.forEach(badge => {
                            badge.textContent = data.count;
                            if (data.count > 0) {
                                badge.classList.remove('d-none');
                            } else {
                                badge.classList.add('d-none');
                            }
                            badge.classList.add('pop-badge');
                            setTimeout(() => badge.classList.remove('pop-badge'), 400);
                        });
                    }
                })
                .catch(err => console.error('Wishlist error:', err));
            });
        });
    </script>
    @stack('scripts')

</body>

</html>
