<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KasirDashboardController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\TableController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Customer\HomeController as CustomerHomeController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Customer\CartController;
use Illuminate\Support\Facades\Route;

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Customer Routes (Public - No Authentication Required)
Route::prefix('customer')->name('customer.')->group(function () {
    Route::get('/', [CustomerHomeController::class, 'home'])->name('home');
    Route::get('/menu', [CustomerHomeController::class, 'menu'])->name('menu');
    Route::get('/select-table', [CustomerHomeController::class, 'selectTable'])->name('select-table');

    // Cart Routes
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::put('/cart/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');
    Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');

    // Order Routes
    Route::get('/checkout', [CustomerOrderController::class, 'checkout'])->name('checkout');
    Route::post('/order', [CustomerOrderController::class, 'store'])->name('order.store');
    Route::get('/order/{order}/success', [CustomerOrderController::class, 'success'])->name('order.success');
    Route::get('/track/{orderNumber}', [CustomerOrderController::class, 'track'])->name('track');
});

// Kasir Dashboard Route
Route::get('/kasir/dashboard', [KasirDashboardController::class, 'index'])
    ->middleware(['auth', 'role:kasir'])
    ->name('kasir.dashboard');

// Admin Routes (Requires Authentication & Role)
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Admin & Kasir can access all these routes
    Route::middleware(['role:admin,kasir'])->group(function () {
        Route::resource('categories', CategoryController::class);
        Route::resource('menus', MenuController::class);
        Route::resource('orders', OrderController::class);
        Route::get('orders/{order}/print', [OrderController::class, 'print'])->name('orders.print');
        Route::resource('payments', PaymentController::class);

        // Reports Routes
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/orders/pdf', [ReportController::class, 'exportOrdersPDF'])->name('reports.orders.pdf');
        Route::get('reports/orders/csv', [ReportController::class, 'exportOrdersCSV'])->name('reports.orders.csv');
        Route::get('reports/payments/pdf', [ReportController::class, 'exportPaymentsPDF'])->name('reports.payments.pdf');
        Route::get('reports/payments/csv', [ReportController::class, 'exportPaymentsCSV'])->name('reports.payments.csv');
    });

    // Admin only routes
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('users', UserController::class);
    });
});

// Redirect root to customer
Route::get('/', function () {
    return redirect()->route('customer.home');
});
