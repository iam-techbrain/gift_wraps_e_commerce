<footer class="footer-luxury text-white pt-5 pb-4 position-relative overflow-hidden" style="background: linear-gradient(180deg, #11070e 0%, #080206 100%); border-top: 3px solid #8e2a4e;">
    <div class="container-max position-relative" style="z-index: 2;">
        <div class="row g-4 lg:g-5 pb-5 border-bottom border-white/10">
            <!-- Brand Column -->
            <div class="col-lg-4 col-md-6">
                <a class="d-inline-block mb-3 p-2.5 bg-white/10 rounded-2xl border border-white/20 shadow-sm text-decoration-none" href="{{ route('home') }}">
                    <img src="{{ \App\Models\SiteSetting::get('site_logo') ? asset(\App\Models\SiteSetting::get('site_logo')) : asset('assets/users/images/gifts-and-wraps-logo.png') }}" alt="Gifts and Wraps" style="height: 48px; width: auto; object-fit: contain;" />
                </a>
                <p class="text-slate-300 font-medium text-sm mb-4 max-w-sm leading-relaxed">
                    Crafting unforgettable moments with luxury handcrafted gift hampers, artisan wrapping, and personalized keepsakes delivered straight to their doorstep.
                </p>
                <div class="d-flex align-items-center gap-2">
                    <a href="#" class="social-icon-btn rounded-circle d-flex align-items-center justify-content-center text-white text-decoration-none" title="Instagram">
                        <i class="fa-brands fa-instagram fs-6"></i>
                    </a>
                    <a href="#" class="social-icon-btn rounded-circle d-flex align-items-center justify-content-center text-white text-decoration-none" title="Facebook">
                        <i class="fa-brands fa-facebook-f fs-6"></i>
                    </a>
                    <a href="#" class="social-icon-btn rounded-circle d-flex align-items-center justify-content-center text-white text-decoration-none" title="Pinterest">
                        <i class="fa-brands fa-pinterest-p fs-6"></i>
                    </a>
                    <a href="https://wa.me/" target="_blank" class="social-icon-btn rounded-circle d-flex align-items-center justify-content-center text-white text-decoration-none" title="WhatsApp">
                        <i class="fa-brands fa-whatsapp fs-6"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6 col-6">
                <h5 class="text-white font-extrabold mb-3.5 fs-6 uppercase tracking-wider text-amber-300">
                    Explore
                </h5>
                <ul class="list-unstyled footer-links mb-0 d-flex flex-column gap-2.5 text-sm font-medium">
                    <li><a href="{{ route('products.index') }}" class="text-slate-300 hover:text-white text-decoration-none transition-all">All Gift Hampers</a></li>
                    <li><a href="{{ route('categories.index') }}" class="text-slate-300 hover:text-white text-decoration-none transition-all">Gift Categories</a></li>
                    <li><a href="{{ route('products.index') }}?featured=1" class="text-slate-300 hover:text-white text-decoration-none transition-all">Featured Gifts</a></li>
                    <li><a href="{{ route('services.index') }}" class="text-slate-300 hover:text-white text-decoration-none transition-all">Custom Wrapping</a></li>
                </ul>
            </div>

            <!-- Customer Care -->
            <div class="col-lg-3 col-md-6 col-6">
                <h5 class="text-white font-extrabold mb-3.5 fs-6 uppercase tracking-wider text-amber-300">
                    Customer Care
                </h5>
                <ul class="list-unstyled footer-links mb-0 d-flex flex-column gap-2.5 text-sm font-medium">
                    <li><a href="{{ route('orders.index') }}" class="text-slate-300 hover:text-white text-decoration-none transition-all"><i class="fa-solid fa-box-archive me-1.5 text-rose-400"></i> My Orders</a></li>
                    <li><a href="{{ route('wishlist.index') }}" class="text-slate-300 hover:text-white text-decoration-none transition-all"><i class="fa-solid fa-heart me-1.5 text-rose-400"></i> Saved Favourites</a></li>
                    <li><a href="{{ route('cart.index') }}" class="text-slate-300 hover:text-white text-decoration-none transition-all"><i class="fa-solid fa-bag-shopping me-1.5 text-rose-400"></i> Shopping Bag</a></li>
                    <li><a href="{{ route('profile.index') }}" class="text-slate-300 hover:text-white text-decoration-none transition-all"><i class="fa-solid fa-user me-1.5 text-rose-400"></i> My Account</a></li>
                </ul>
            </div>

            <!-- Newsletter & Support -->
            <div class="col-lg-3 col-md-6">
                <h5 class="text-white font-extrabold mb-3.5 fs-6 uppercase tracking-wider text-amber-300">
                    Stay Connected
                </h5>
                <p class="text-slate-300 font-medium text-sm mb-3">
                    Subscribe for exclusive offers, new hampers & gift inspiration.
                </p>
                <form id="footer-newsletter-form" class="mb-3" onsubmit="event.preventDefault(); if(window.showLuxuryToast) showLuxuryToast('Newsletter Subscribed! 💌', 'Thank you for joining Gifts & Wraps club.', 'success', ''); this.reset();">
                    <div class="input-group">
                        <input type="email" class="form-control bg-white/10 border-white/20 text-white rounded-start-pill px-3.5 py-2 text-sm placeholder:text-slate-400 focus:bg-white/20 focus:border-pink-500" placeholder="Enter your email" required>
                        <button class="btn btn-gradient rounded-end-pill px-4 font-bold text-xs" type="submit">
                            JOIN
                        </button>
                    </div>
                </form>
                <div class="text-slate-400 text-xs font-semibold d-flex flex-column gap-1.5">
                    <div><i class="fa-solid fa-phone me-1.5 text-rose-400"></i> Support: +91 99342 89023</div>
                    <div><i class="fa-solid fa-envelope me-1.5 text-rose-400"></i> Email: giftsandwraps26@gmail.com</div>
                </div>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="d-flex flex-column flex-md-row align-items-center justify-content-between pt-4 gap-3 text-xs text-slate-400 font-semibold">
            <div>
                © {{ date('Y') }} Gifts & Wraps. Handcrafted with <i class="fa-solid fa-heart text-rose-500 mx-0.5"></i> All rights reserved.
            </div>
            <div>
                Design by <a href="https://www.digiritual.com/" target="_blank" rel="noopener noreferrer" class="text-amber-300 text-decoration-none hover:text-white transition-all">Digi Ritual</a>
            </div>
            <div class="d-flex align-items-center gap-3 fs-5 text-slate-300">
                <i class="fa-brands fa-cc-visa" title="Visa"></i>
                <i class="fa-brands fa-cc-mastercard" title="Mastercard"></i>
                <i class="fa-solid fa-credit-card" title="Razorpay / Cards"></i>
                <i class="fa-solid fa-wallet" title="UPI & Wallet"></i>
                <i class="fa-solid fa-truck-fast" title="Cash on Delivery"></i>
            </div>
        </div>
    </div>
</footer>

<style>
    .social-icon-btn {
        width: 36px;
        height: 36px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.15);
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .social-icon-btn:hover {
        background: #8e2a4e;
        border-color: #8e2a4e;
        transform: translateY(-3px) scale(1.08);
        color: #ffffff !important;
        box-shadow: 0 6px 16px rgba(142, 42, 78, 0.4);
    }
    .footer-links a:hover {
        color: #f472b6 !important;
        transform: translateX(4px);
        display: inline-block;
    }
</style>
