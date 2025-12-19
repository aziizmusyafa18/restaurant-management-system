<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\TableController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Customer\HomeController as CustomerHomeController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Customer\CartController;
use Illuminate\Support\Facades\Route;

// Customer Routes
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

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('categories', CategoryController::class);
    Route::resource('menus', MenuController::class);
    Route::resource('tables', TableController::class);
    Route::resource('orders', OrderController::class);
    Route::resource('payments', PaymentController::class);
});

// Redirect root to customer
Route::get('/', function () {
    return redirect()->route('customer.home');
});
