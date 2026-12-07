<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\PaymentController;

// 1. PUBLIC ROUTES
Route::get('/', [HomeController::class, 'index']);
Route::get('/menu', [MenuController::class, 'index']);
Route::get('/menu/table/{token}', [MenuController::class, 'scanQr']);
Route::get('/menu/{id}', [MenuController::class, 'show']);

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout']);

// 2. PUBLIC ORDERING & RESERVATION ROUTES
Route::get('/cart', [CartController::class, 'index']);
Route::get('/cart/json', [CartController::class, 'getCartJson']);
Route::post('/cart/add', [CartController::class, 'add']);
Route::post('/cart/update', [CartController::class, 'update']);
Route::post('/cart/remove', [CartController::class, 'remove']);
Route::get('/cart/clear', [CartController::class, 'clear']);

Route::get('/checkout', [CartController::class, 'checkoutForm']);
Route::post('/checkout/store', [OrderController::class, 'store']);

Route::get('/reservation', [ReservationController::class, 'create']);
Route::post('/reservation/store', [ReservationController::class, 'store']);
Route::get('/reservations/history', [ReservationController::class, 'history']);
Route::post('/reservations/{id}/cancel', [ReservationController::class, 'cancel']);

// Guest & Customer Order Tracker
Route::get('/orders/track', [OrderController::class, 'track']);

// Midtrans Payment Gateway Webhook Notification Callback
Route::post('/midtrans/notification', [App\Http\Controllers\MidtransWebhookController::class, 'handle']);
Route::post('/api/midtrans/notification', [App\Http\Controllers\MidtransWebhookController::class, 'handle']);

// Customer Routes (Requires Auth)
Route::middleware(['auth'])->group(function () {
    Route::get('/customer/reservations', [ReservationController::class, 'index']);
    Route::post('/customer/reservations/{id}/cancel', [ReservationController::class, 'cancel']);
    
    Route::get('/customer/orders', [OrderController::class, 'index']);
    Route::get('/customer/orders/{id}', [OrderController::class, 'show']);
});

// Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index']);
    
    // Users CRUD
    Route::get('/users', [App\Http\Controllers\Admin\UserController::class, 'index']);
    Route::get('/users/create', [App\Http\Controllers\Admin\UserController::class, 'create']);
    Route::post('/users', [App\Http\Controllers\Admin\UserController::class, 'store']);
    Route::get('/users/{id}/edit', [App\Http\Controllers\Admin\UserController::class, 'edit']);
    Route::post('/users/{id}', [App\Http\Controllers\Admin\UserController::class, 'update']);
    Route::post('/users/{id}/delete', [App\Http\Controllers\Admin\UserController::class, 'destroy']);

    // Categories CRUD
    Route::get('/categories', [App\Http\Controllers\Admin\CategoryController::class, 'index']);
    Route::get('/categories/create', [App\Http\Controllers\Admin\CategoryController::class, 'create']);
    Route::post('/categories', [App\Http\Controllers\Admin\CategoryController::class, 'store']);
    Route::get('/categories/{id}/edit', [App\Http\Controllers\Admin\CategoryController::class, 'edit']);
    Route::post('/categories/{id}', [App\Http\Controllers\Admin\CategoryController::class, 'update']);
    Route::post('/categories/{id}/delete', [App\Http\Controllers\Admin\CategoryController::class, 'destroy']);

    // Menus CRUD
    Route::get('/menus', [App\Http\Controllers\Admin\MenuController::class, 'index']);
    Route::get('/menus/create', [App\Http\Controllers\Admin\MenuController::class, 'create']);
    Route::post('/menus', [App\Http\Controllers\Admin\MenuController::class, 'store']);
    Route::get('/menus/{id}/edit', [App\Http\Controllers\Admin\MenuController::class, 'edit']);
    Route::post('/menus/{id}', [App\Http\Controllers\Admin\MenuController::class, 'update']);
    Route::post('/menus/{id}/delete', [App\Http\Controllers\Admin\MenuController::class, 'destroy']);

    // Tables CRUD
    Route::get('/tables', [App\Http\Controllers\Admin\TableController::class, 'index']);
    Route::get('/tables/create', [App\Http\Controllers\Admin\TableController::class, 'create']);
    Route::post('/tables', [App\Http\Controllers\Admin\TableController::class, 'store']);
    Route::get('/tables/{id}/edit', [App\Http\Controllers\Admin\TableController::class, 'edit']);
    Route::post('/tables/{id}', [App\Http\Controllers\Admin\TableController::class, 'update']);
    Route::post('/tables/{id}/delete', [App\Http\Controllers\Admin\TableController::class, 'destroy']);

    // QR Codes
    Route::get('/qr-codes', [App\Http\Controllers\Admin\QrCodeController::class, 'index']);
    Route::post('/qr-codes/{id}/regenerate', [App\Http\Controllers\Admin\QrCodeController::class, 'regenerate']);
    Route::get('/qr-codes/{id}/download', [App\Http\Controllers\Admin\QrCodeController::class, 'download']);

    // Reservations
    Route::get('/reservations', [App\Http\Controllers\Admin\ReservationController::class, 'index']);
    Route::post('/reservations/{id}/status', [App\Http\Controllers\Admin\ReservationController::class, 'updateStatus']);

    // Orders
    Route::get('/orders', [App\Http\Controllers\Admin\OrderController::class, 'index']);
    Route::get('/orders/{id}', [App\Http\Controllers\Admin\OrderController::class, 'show']);
    Route::post('/orders/{id}/status', [App\Http\Controllers\Admin\OrderController::class, 'updateStatus']);

    // Payments
    Route::get('/payments', [App\Http\Controllers\Admin\PaymentController::class, 'index']);
    Route::post('/payments/{id}/status', [App\Http\Controllers\Admin\PaymentController::class, 'updateStatus']);

    // Reports
    Route::get('/reports', [App\Http\Controllers\Admin\ReportController::class, 'index']);
    Route::get('/reports/print', [App\Http\Controllers\Admin\ReportController::class, 'print']);

    // Settings
    Route::get('/settings', [App\Http\Controllers\Admin\SettingController::class, 'index']);
    Route::post('/settings/update', [App\Http\Controllers\Admin\SettingController::class, 'update']);
});

// 3. ROLE SPECIFIC ROUTES

// Kasir
Route::middleware(['auth', 'role:kasir'])->prefix('kasir')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Cashier\DashboardController::class, 'index']);
    Route::get('/orders/{id}', [App\Http\Controllers\Cashier\DashboardController::class, 'showOrder']);
    Route::post('/orders/{id}/pay', [App\Http\Controllers\Cashier\DashboardController::class, 'confirmPayment']);
    Route::get('/orders/{id}/receipt', [App\Http\Controllers\Cashier\DashboardController::class, 'receipt']);
});

// Dapur
Route::middleware(['auth', 'role:dapur'])->prefix('dapur')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Kitchen\DashboardController::class, 'index']);
    Route::post('/orders/{id}/status', [App\Http\Controllers\Kitchen\DashboardController::class, 'updateStatus']);
});
