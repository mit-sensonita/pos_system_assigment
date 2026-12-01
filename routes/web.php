<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Cashier\POSController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Auth Routes
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout',[AuthController::class, 'logout'])->name('logout');

// ─── ADMIN ROUTES ────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware('auth')->middleware('role:admin')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Products
    Route::resource('products', ProductController::class);

    // Orders
    Route::get('/orders',         [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');

    // Users / Cashiers
    Route::resource('users', UserController::class);

    // Reports
    Route::get('/reports',         [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export',  [ReportController::class, 'export'])->name('reports.export');
});

// ─── CASHIER (POS) ROUTES ────────────────────────────────────────────
Route::prefix('cashier')->name('cashier.')->middleware('auth')->middleware('role:cashier,admin')->group(function () {
    Route::get('/pos',              [POSController::class, 'index'])->name('pos');
    Route::post('/orders',          [POSController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}/receipt', [POSController::class, 'receipt'])->name('receipt');
});
