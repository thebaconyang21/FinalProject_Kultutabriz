<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\DashboardController as AdminController;
use App\Http\Controllers\Artisan\ProductController as ArtisanController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// Product browsing
Route::get('/products', [HomeController::class, 'products'])->name('products.index');
Route::get('/products/{slug}', [HomeController::class, 'productShow'])->name('products.show');

// Cultural stories
Route::get('/cultural-stories', [HomeController::class, 'culturalStories'])->name('cultural.index');
Route::get('/cultural-stories/{slug}', [HomeController::class, 'culturalStoryShow'])->name('cultural.show');

// Artisan public profile
Route::get('/artisan/{id}', [HomeController::class, 'artisanProfile'])->name('artisan.profile');

/*
|--------------------------------------------------------------------------
| AUTHENTICATION ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| CART ROUTES (Authenticated)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{productId}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/update/{productId}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{productId}', [CartController::class, 'remove'])->name('cart.remove');
    Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
});

/*
|--------------------------------------------------------------------------
| ORDER / CHECKOUT ROUTES (Authenticated)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/checkout/place', [OrderController::class, 'placeOrder'])->name('orders.place');
    Route::get('/orders/confirmation/{orderId}', [OrderController::class, 'confirmation'])->name('orders.confirmation');
    Route::get('/orders/my-orders', [OrderController::class, 'myOrders'])->name('orders.mine');
    Route::get('/orders/track/{orderId}', [OrderController::class, 'track'])->name('orders.track');
    Route::post('/orders/{orderId}/review/{productId}', [OrderController::class, 'review'])->name('orders.review');
});

/*
|--------------------------------------------------------------------------
| ARTISAN ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'artisan'])->prefix('artisan')->name('artisan.')->group(function () {
    Route::get('/dashboard', [ArtisanController::class, 'dashboard'])->name('dashboard');

    // Product management
    Route::get('/products', [ArtisanController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ArtisanController::class, 'create'])->name('products.create');
    Route::post('/products', [ArtisanController::class, 'store'])->name('products.store');
    Route::get('/products/{id}/edit', [ArtisanController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [ArtisanController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [ArtisanController::class, 'destroy'])->name('products.destroy');

    // Orders
    Route::get('/orders', [ArtisanController::class, 'orders'])->name('orders');
    Route::patch('/orders/{orderId}/status', [ArtisanController::class, 'updateOrderStatus'])->name('orders.status');
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    // User management
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::patch('/users/{id}/approve', [AdminController::class, 'approveArtisan'])->name('users.approve');
    Route::patch('/users/{id}/reject', [AdminController::class, 'rejectArtisan'])->name('users.reject');
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('users.delete');

    // Product management
    Route::get('/products', [AdminController::class, 'products'])->name('products');
    Route::delete('/products/{id}', [AdminController::class, 'deleteProduct'])->name('products.delete');

    // Category management
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::delete('/categories/{id}', [AdminController::class, 'deleteCategory'])->name('categories.delete');

    // Order management
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::patch('/orders/{id}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.status');
});