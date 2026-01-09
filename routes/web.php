<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Tampilkan produk di halaman utama
Route::get('/', [HomeController::class, 'index']);

// Routes login & register default Laravel
Auth::routes();

// Keranjang (hanya user login)
Route::middleware(['auth'])->group(function () {
    Route::post('/cart/add/{id}', [App\Http\Controllers\CartController::class, 'add'])->name('cart.add');
    Route::get('/cart', [App\Http\Controllers\CartController::class, 'index'])->name('cart.index');
    Route::patch('/cart/update/{id}', [App\Http\Controllers\CartController::class, 'update'])->name('cart.update');
    Route::post('/checkout', [App\Http\Controllers\CartController::class, 'checkout'])->name('cart.checkout');
});

// Admin Route
Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::get('/admin/orders', [App\Http\Controllers\AdminController::class, 'index'])->name('admin.orders.index');

    // User Management
    Route::get('/admin/users', [App\Http\Controllers\Admin\UserManagementController::class, 'index'])->name('admin.users.index');
    Route::patch('/admin/users/{id}/role', [App\Http\Controllers\Admin\UserManagementController::class, 'updateRole'])->name('admin.users.updateRole');
    Route::delete('/admin/users/{id}', [App\Http\Controllers\Admin\UserManagementController::class, 'destroy'])->name('admin.users.destroy');
});
