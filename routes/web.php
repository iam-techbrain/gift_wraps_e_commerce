<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartItemController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\RazorpayController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\ProductlistingController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\SiteSettingController;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\AdminCartController;
use App\Http\Controllers\SitemapController;
use App\Models\Product;
use App\Models\Category;
use App\Models\Banner;
use Illuminate\Support\Facades\Route;

use Inertia\Inertia;

// SEO & Sitemap Route
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// Public Storefront Routes
Route::get('/index', function () {
    return redirect()->route('home');
})->name('index');

Route::get('/', function () {
    $featuredProducts = Product::with('category')->where('is_featured', 1)->where('is_active', 1)->paginate(12)->withQueryString();
    if ($featuredProducts->isEmpty()) {
        $featuredProducts = Product::with('category')->where('is_active', 1)->paginate(12)->withQueryString();
    }
    $categories = Category::where('is_active', 1)->withCount('products')->take(14)->get();
    if ($categories->isEmpty()) {
        $categories = Category::withCount('products')->take(14)->get();
    }
    $banners = Banner::where('is_active', true)->latest()->get();
    return Inertia::render('Home', compact('featuredProducts', 'categories', 'banners'));
})->name('home');

// Public Category & Product Catalog Routes
Route::resource('categories', CategoryController::class);
Route::resource('products', ProductController::class);
Route::get('/services', [ServiceController::class, 'frontendIndex'])->name('services.index');

// Public Informational, Legal & Policy Pages
Route::get('/about', function () {
    return Inertia::render('About');
})->name('about');

Route::get('/contact', function () {
    return Inertia::render('Contact');
})->name('contact');

Route::get('/returns', function () {
    return Inertia::render('Returns');
})->name('returns');

Route::get('/refund-policy', function () {
    return redirect()->route('returns');
});

Route::get('/faqs', function () {
    return Inertia::render('Faqs');
})->name('faqs');

Route::get('/faq', function () {
    return redirect()->route('faqs');
});

Route::get('/privacy-policy', function () {
    return Inertia::render('PrivacyPolicy');
})->name('privacy-policy');

Route::get('/terms-and-conditions', function () {
    return Inertia::render('TermsAndConditions');
})->name('terms-and-conditions');

Route::get('/privacy', function () {
    return redirect()->route('privacy-policy');
});

Route::get('/terms', function () {
    return redirect()->route('terms-and-conditions');
});

// Public Cart & Wishlist Routes (Works for both Guests and Auth users)
Route::get('/cart', [CartItemController::class, 'index'])->name('cart.index');
Route::post('/cart', [CartItemController::class, 'store'])->name('cart.store');
Route::put('/cart/{cartItem}', [CartItemController::class, 'update'])->name('cart.update');
Route::delete('/cart/{cartItem}', [CartItemController::class, 'destroy'])->name('cart.destroy');
Route::delete('/cart-clear', [CartItemController::class, 'clear'])->name('cart.clear');

Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
Route::delete('/wishlist/{wishlist}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');

// Customer Protected Routes (Requires Login)
Route::middleware('auth')->group(function () {
    // Dashboard & Profile
    Route::get('/dashboard', function () {
        $user = auth()->user();
        $ordersCount = \App\Models\Order::where('user_id', $user->id)->count();
        $recentOrders = \App\Models\Order::where('user_id', $user->id)->with('items.product')->latest()->take(5)->get();
        $wishCount = \App\Models\Wishlist::where('user_id', $user->id)->count();
        $cartCount = \App\Models\CartItem::where('user_id', $user->id)->sum('quantity');
        $serviceInquiries = \App\Models\ServiceInquiry::where('user_id', $user->id)->latest()->take(5)->get();
        return Inertia::render('Dashboard', compact('ordersCount', 'recentOrders', 'wishCount', 'cartCount', 'serviceInquiries'));
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Customer Order Routes
    Route::resource('orders', OrderController::class)->only(['index', 'store', 'show', 'destroy']);
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');

    // Razorpay Payment Routes
    Route::get('/razorpay-checkout', [RazorpayController::class, 'checkoutDemo'])->name('razorpay.demo');
    Route::post('/razorpay/initiate', [RazorpayController::class, 'initiatePayment'])->name('razorpay.initiate');
    Route::post('/orders/{order}/razorpay/initiate', [RazorpayController::class, 'initiatePaymentForExistingOrder'])->name('razorpay.initiate-order');
    Route::post('/razorpay/verify', [RazorpayController::class, 'verifyPayment'])->name('razorpay.verify');
    Route::post('/razorpay/failed', [RazorpayController::class, 'handlePaymentFailed'])->name('razorpay.failed');
    Route::post('/razorpay/webhook', [RazorpayController::class, 'handleWebhook'])->name('razorpay.webhook');

    // Review Routes
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});


// Admin Protected Web Routes (Requires Login AND Admin Role)
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/start_template', function () {
        return view('admin.index');
    })->name('start_template');

    // Admin Dashboard
    Route::get('/admin-dashboard', [AdminDashboardController::class, 'AdminDashboard'])->name('admin.dashboard');

    // Admin Profile Routes
    Route::get('/admin/profile', [AdminProfileController::class, 'index'])->name('admin.profile.view');
    Route::post('/admin/profile/update', [AdminProfileController::class, 'update'])->name('admin.profile.update');
    Route::post('/admin/profile/password', [AdminProfileController::class, 'updatePassword'])->name('admin.profile.password');

    // Admin Orders & Reports
    Route::get('/admin/orders', [AdminOrderController::class, 'index'])->name('admin.orders.index');
    Route::patch('/admin/orders/{order}/update-status', [AdminOrderController::class, 'updateStatus'])->name('admin.orders.change-status');
    Route::delete('/admin/orders/{order}', [AdminOrderController::class, 'destroy'])->name('admin.orders.destroy');

    // Customer Shopping Carts (Live & Abandoned Bags)
    Route::get('/admin/carts', [AdminCartController::class, 'index'])->name('admin.cart.index');
    Route::delete('/admin/carts/{cartItem}', [AdminCartController::class, 'destroy'])->name('admin.cart.destroy');
    Route::delete('/admin/carts-clear-guests', [AdminCartController::class, 'clearOldGuests'])->name('admin.cart.clear-guests');

    Route::get('/admin/reports', [AdminReportController::class, 'index'])->name('admin.reports.index');
    Route::patch('/admin/orders/{order}/status', [AdminReportController::class, 'updateOrderStatus'])->name('admin.orders.update-status');

    // Users & Permissions Management
    Route::name('admin.')->prefix('admin')->group(function () {
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
        Route::patch('/users/{user}/roles', [AdminUserController::class, 'updateRoles'])->name('users.update-roles');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
        Route::post('/roles', [AdminUserController::class, 'storeRole'])->name('roles.store');
        Route::post('/permissions', [AdminUserController::class, 'storePermission'])->name('permissions.store');
    });

    // Categories Management (Admin)
    Route::get('categories-view', [CategoriesController::class, 'Categoriesview'])->name('categories.view');
    Route::get('categories-add', [CategoriesController::class, 'CategoriesAdd'])->name('categories.add');
    Route::post('category-Store', [CategoriesController::class, 'CategorieStore'])->name('category.store');
    Route::get('category-edit-{id}', [CategoriesController::class, 'CategorieEdit'])->name('category.edit');
    Route::post('category-update/{id}', [CategoriesController::class, 'CategorieUpdate'])->name('category.update');
    Route::get('category-toggle-status/{id}', [CategoriesController::class, 'CategorieToggleStatus'])->name('category.toggle-status');
    Route::get('category-delete/{id}', [CategoriesController::class, 'CategorieDelete'])->name('category.delete');

    // Product Listing Management (Admin)
    Route::get('product-view', [ProductlistingController::class, 'Productview'])->name('product.view');
    Route::get('product-add', [ProductlistingController::class, 'ProductAdd'])->name('product.add');
    Route::post('product-Store', [ProductlistingController::class, 'ProductStore'])->name('product.store');
    Route::get('product-edit-{id}', [ProductlistingController::class, 'ProductEdit'])->name('product.edit');
    Route::post('product-update/{id}', [ProductlistingController::class, 'ProductUpdate'])->name('product.update');
    Route::get('product-toggle-status/{id}', [ProductlistingController::class, 'ProductToggleStatus'])->name('product.toggle-status');
    Route::post('product-quick-update/{id}', [ProductlistingController::class, 'ProductQuickUpdate'])->name('product.quick-update');
    Route::get('product-delete/{id}', [ProductlistingController::class, 'ProductDelete'])->name('product.delete');

    // Product Excel Import Routes
    Route::get('product-import', [ProductlistingController::class, 'ProductImportIndex'])->name('product.import.index');
    Route::get('product-import/sample', [ProductlistingController::class, 'ProductImportDownloadTemplate'])->name('product.import.sample');
    Route::post('product-import/parse', [ProductlistingController::class, 'ProductImportParse'])->name('product.import.parse');
    Route::get('product-import/staging', [ProductlistingController::class, 'ProductImportStaging'])->name('product.import.staging');
    Route::post('product-import/process', [ProductlistingController::class, 'ProductImportProcess'])->name('product.import.process');

    // Banner Management (Admin)
    Route::get('banners-view', [BannerController::class, 'index'])->name('banners.view');
    Route::get('banners-add', [BannerController::class, 'create'])->name('banners.add');
    Route::post('banners-store', [BannerController::class, 'store'])->name('banners.store');
    Route::get('banners-edit/{id}', [BannerController::class, 'edit'])->name('banners.edit');
    Route::post('banners-update/{id}', [BannerController::class, 'update'])->name('banners.update');
    Route::get('banners-delete/{id}', [BannerController::class, 'delete'])->name('banners.delete');

    // Header Notice & Site Settings (Admin)
    Route::get('settings-view', [SiteSettingController::class, 'index'])->name('settings.view');
    Route::post('settings-update', [SiteSettingController::class, 'update'])->name('settings.update');

    // Services Management (Admin)
    Route::get('services-view', [ServiceController::class, 'index'])->name('services.view');
    Route::get('services-add', [ServiceController::class, 'create'])->name('services.add');
    Route::post('services-store', [ServiceController::class, 'store'])->name('services.store');
    Route::get('services-edit/{id}', [ServiceController::class, 'edit'])->name('services.edit');
    Route::post('services-update/{id}', [ServiceController::class, 'update'])->name('services.update');
    Route::get('services-delete/{id}', [ServiceController::class, 'delete'])->name('services.delete');

    // Service Inquiries Management (Admin)
    Route::get('services/inquiries', [\App\Http\Controllers\ServiceInquiryController::class, 'adminIndex'])->name('services.inquiries.index');
    Route::post('services/inquiries/{id}/reply', [\App\Http\Controllers\ServiceInquiryController::class, 'adminReply'])->name('services.inquiries.reply');
    Route::delete('services/inquiries/{id}', [\App\Http\Controllers\ServiceInquiryController::class, 'adminDestroy'])->name('services.inquiries.destroy');

    // Coupon Management (Admin)
    Route::get('coupons-view', [\App\Http\Controllers\CouponController::class, 'adminIndex'])->name('admin.coupons.index');
    Route::post('coupons-store', [\App\Http\Controllers\CouponController::class, 'adminStore'])->name('admin.coupons.store');
    Route::get('coupons-toggle/{id}', [\App\Http\Controllers\CouponController::class, 'adminToggle'])->name('admin.coupons.toggle');
    Route::delete('coupons/{id}', [\App\Http\Controllers\CouponController::class, 'adminDestroy'])->name('admin.coupons.destroy');
});

// Public Service Inquiry Submission
Route::post('/service-inquiry', [\App\Http\Controllers\ServiceInquiryController::class, 'store'])->name('service.inquiry.store');

// Public Coupon Code Apply & Remove
Route::post('/coupon/apply', [\App\Http\Controllers\CouponController::class, 'apply'])->name('coupon.apply');
Route::post('/coupon/remove', [\App\Http\Controllers\CouponController::class, 'remove'])->name('coupon.remove');


require __DIR__ . '/auth.php';
