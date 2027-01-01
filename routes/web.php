<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\MerchantController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('login');
})->name('home');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Protected Admin & Merchant Panel Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin,merchant'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('merchants', MerchantController::class)->except(['show']);
    Route::resource('menus', MenuController::class)->except(['show']);

    Route::resource('orders', OrderController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
    Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');

    Route::resource('reviews', ReviewController::class)->only(['index', 'destroy']);

    // Reports & PDF
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/orders/pdf', [ReportController::class, 'ordersPdf'])->name('orders.pdf');
        Route::get('/menus/pdf', [ReportController::class, 'menusPdf'])->name('menus.pdf');
        Route::get('/recap', [ReportController::class, 'recap'])->name('recap');
        Route::get('/recap/pdf', [ReportController::class, 'recapPdf'])->name('recap.pdf');
    });

    // Admin-only Master Data & User Management
    Route::middleware('role:admin')->group(function () {
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('tags', TagController::class)->except(['show']);
        Route::resource('users', UserController::class)->except(['show']);
    });
});
