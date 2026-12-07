<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\MyOrdersController;
use App\Http\Controllers\CustomerProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CustomerController;

// Homepage
Route::get('/', [ProductController::class, 'index']);

// Products
Route::get('/products/search', [ProductController::class, 'search'])
    ->name('products.search');

Route::get('/products/{id}', [ProductController::class, 'show']);

Route::post('/products/{productId}/reviews', [ReviewController::class, 'store'])
    ->name('reviews.store');

// Cart
Route::get('/cart', [CartController::class, 'index'])
    ->name('cart.index');

Route::post('/cart/add/{id}', [CartController::class, 'add'])
    ->name('cart.add');

Route::post('/cart/remove/{id}', [CartController::class, 'remove'])
    ->name('cart.remove');

Route::post('/cart/update/{id}', [CartController::class, 'update'])
    ->name('cart.update');

// Checkout
Route::get('/checkout', [CheckoutController::class, 'index'])
    ->name('checkout.index');

Route::post('/checkout', [CheckoutController::class, 'store'])
    ->name('checkout.store');

// Wishlist
Route::get('/wishlist', [WishlistController::class, 'index'])
    ->name('wishlist.index');

Route::post('/wishlist/add/{id}', [WishlistController::class, 'add'])
    ->name('wishlist.add');

Route::post('/wishlist/remove/{id}', [WishlistController::class, 'remove'])
    ->name('wishlist.remove');

// Admin Login
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.submit');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// Admin Protected Routes
Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->name('admin.dashboard');

    Route::get('/admin/customers', [CustomerController::class, 'index'])
    ->name('admin.customers.index');

Route::get('/admin/customers/{id}', [CustomerController::class, 'show'])
    ->name('admin.customers.show');

    Route::get('/admin/orders', [OrderController::class, 'index'])
        ->name('admin.orders.index');

    Route::get('/admin/orders/{id}', [OrderController::class, 'show'])
        ->name('admin.orders.show');

    Route::post('/admin/orders/{id}/status', [OrderController::class, 'updateStatus'])
        ->name('admin.orders.updateStatus');

    Route::resource('/admin/products', AdminProductController::class)
        ->except(['show'])
        ->names('admin.products');
});

// Customer Registration
Route::get('/register', [CustomerAuthController::class, 'showRegister'])
    ->name('customer.register');

Route::post('/register', [CustomerAuthController::class, 'register'])
    ->name('customer.register.submit');

// Customer Login
Route::get('/customer-login', [CustomerAuthController::class, 'showLogin'])
    ->name('customer.login');

Route::post('/customer-login', [CustomerAuthController::class, 'login'])
    ->name('customer.login.submit');

// Customer Logout
Route::post('/customer-logout', [CustomerAuthController::class, 'logout'])
    ->name('customer.logout');

Route::get('/my-orders', [MyOrdersController::class, 'index'])
    ->middleware('auth')
    ->name('customer.orders');

// Customer Profile
Route::middleware('auth')->group(function () {
    Route::get('/my-account', [CustomerProfileController::class, 'index'])
        ->name('customer.profile');

    Route::post('/my-account/update', [CustomerProfileController::class, 'update'])
        ->name('customer.profile.update');

    Route::post('/my-account/password', [CustomerProfileController::class, 'updatePassword'])
        ->name('customer.password.update');
});
