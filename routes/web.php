<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\InstrumentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AuthController;

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard/chart-data', [DashboardController::class, 'chartData'])->name('dashboard.chartData');

Route::prefix('persediaan')->name('inventory.')->group(function () {
    Route::get('/', [InventoryController::class, 'index'])->name('index');
    
    Route::get('/masuk', [InventoryController::class, 'inboundForm'])->name('inbound');
    Route::post('/masuk', [InventoryController::class, 'storeInbound'])->name('inbound.store');
    
    Route::get('/keluar', [InventoryController::class, 'outboundForm'])->name('outbound');
    Route::post('/keluar', [InventoryController::class, 'storeOutbound'])->name('outbound.store');
});

Route::prefix('master')->name('master.')->group(function () {
    
    Route::prefix('instruments')->name('instruments.')->group(function () {
        Route::get('/', [InstrumentController::class, 'index'])->name('index');
        Route::get('/create', [InstrumentController::class, 'create'])->name('create');
        Route::post('/', [InstrumentController::class, 'store'])->name('store');
        Route::get('/{id}', [InstrumentController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [InstrumentController::class, 'edit'])->name('edit');
        Route::put('/{id}', [InstrumentController::class, 'update'])->name('update');
        Route::delete('/{id}', [InstrumentController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('categories')->name('categories.')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('index');
        Route::get('/create', [CategoryController::class, 'create'])->name('create');
        Route::post('/', [CategoryController::class, 'store'])->name('store');
        Route::get('/{id}', [CategoryController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [CategoryController::class, 'edit'])->name('edit');
        Route::put('/{id}', [CategoryController::class, 'update'])->name('update');
        Route::delete('/{id}', [CategoryController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{id}', [UserController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('/{id}', [UserController::class, 'destroy'])->name('destroy');
    });
});

    Route::get('/laporan', [ReportController::class, 'index'])->name('reports');
});
