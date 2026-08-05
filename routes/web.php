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
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Route;


Route::get('/start_template', function () {
    return view('admin.index');
})->name('start_template');
Route::get('/index', function () {
    return redirect()->route('home');
})->name('index');

Route::get('/', function () {
    $featuredProducts = Product::with('category')->where('is_featured', 1)->where('is_active', 1)->take(6)->get();
    if ($featuredProducts->isEmpty()) {
        $featuredProducts = Product::with('category')->where('is_active', 1)->take(6)->get();
    }
    $categories = Category::where('is_active', 1)->withCount('products')->take(8)->get();
    if ($categories->isEmpty()) {
        $categories = Category::withCount('products')->take(8)->get();
    }
    return view('welcome', compact('featuredProducts', 'categories'));
})->name('home');

// Category Routes
Route::resource('categories', CategoryController::class);

// Product Routes
Route::resource('products', ProductController::class);

// Cart Routes
Route::get('/cart', [CartItemController::class, 'index'])->name('cart.index');
Route::post('/cart', [CartItemController::class, 'store'])->name('cart.store');
Route::put('/cart/{cartItem}', [CartItemController::class, 'update'])->name('cart.update');
Route::delete('/cart/{cartItem}', [CartItemController::class, 'destroy'])->name('cart.destroy');
Route::delete('/cart-clear', [CartItemController::class, 'clear'])->name('cart.clear');

// Wishlist Routes
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
Route::delete('/wishlist/{wishlist}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');

// Customer Order Routes
Route::resource('orders', OrderController::class)->only(['index', 'store', 'show', 'destroy']);
Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');

// Razorpay Payment Routes
Route::post('/razorpay/initiate', [RazorpayController::class, 'initiatePayment'])->name('razorpay.initiate');
Route::post('/orders/{order}/razorpay/initiate', [RazorpayController::class, 'initiatePaymentForExistingOrder'])->name('razorpay.initiate-order');
Route::post('/razorpay/verify', [RazorpayController::class, 'verifyPayment'])->name('razorpay.verify');


// Admin Web Routes (Protected: Admin Only)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {

    Route::get('/orders', [AdminOrderController::class, 'index'])->name('admin.orders.index');
    Route::patch('/orders/{order}/update-status', [AdminOrderController::class, 'updateStatus'])->name('admin.orders.change-status');
    Route::delete('/orders/{order}', [AdminOrderController::class, 'destroy'])->name('admin.orders.destroy');

    Route::get('/reports', [AdminReportController::class, 'index'])->name('admin.reports.index');
    Route::patch('/orders/{order}/status', [AdminReportController::class, 'updateOrderStatus'])->name('admin.orders.update-status');

    Route::name('admin.')->group(function () {
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
        Route::patch('/users/{user}/roles', [AdminUserController::class, 'updateRoles'])->name('users.update-roles');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
        Route::post('/roles', [AdminUserController::class, 'storeRole'])->name('roles.store');
        Route::post('/permissions', [AdminUserController::class, 'storePermission'])->name('permissions.store');
    });
});


// Review Routes
Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

// Dashboard & Auth
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// Admin Dashboard
Route::get('/admin-dashboard', [AdminDashboardController::class, 'AdminDashboard'])->name('admin.dashboard');

// categories
Route::get('categories-view', [CategoriesController::class, 'Categoriesview'])->name('categories.view');
Route::get('categories-add', [CategoriesController::class, 'CategoriesAdd'])->name('categories.add');
Route::post('category-Store', [CategoriesController::class, 'CategorieStore'])->name('category.store');
Route::get('category-edit-{id}', [CategoriesController::class, 'CategorieEdit'])->name('category.edit');
Route::post('category-update/{id}', [CategoriesController::class, 'CategorieUpdate'])->name('category.update');
Route::get('category-delete/{id}', [CategoriesController::class, 'CategorieDelete'])->name('category.delete');


// Product Listing
Route::get('product-view', [ProductlistingController::class, 'Productview'])->name('product.view');
Route::get('product-add', [ProductlistingController::class, 'ProductAdd'])->name('product.add');
Route::post('product-Store', [ProductlistingController::class, 'ProductStore'])->name('product.store');
Route::get('product-edit-{id}', [ProductlistingController::class, 'ProductEdit'])->name('product.edit');
Route::post('product-update/{id}', [ProductlistingController::class, 'ProductUpdate'])->name('product.update');
Route::get('product-delete/{id}', [ProductlistingController::class, 'ProductDelete'])->name('product.delete');

require __DIR__ . '/auth.php';
