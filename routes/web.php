<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\StockController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\SaleController;
use Illuminate\Support\Facades\Route;

// ---------- E-catalog publik (tanpa login) ----------
Route::get('/', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/produk/{product:slug}', [CatalogController::class, 'show'])->name('catalog.show');

// ---------- Autentikasi ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:login')->name('login.store');
});
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

// ---------- Area internal ----------
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Modul POS: pemilik dan kasir
    Route::middleware('role:owner,cashier')->group(function () {
        Route::get('/pos', [PosController::class, 'create'])->name('pos.create');
        Route::post('/pos', [PosController::class, 'store'])->name('pos.store');

        Route::get('/transaksi', [SaleController::class, 'index'])->name('sales.index');
        Route::get('/transaksi/{sale}', [SaleController::class, 'show'])->name('sales.show');
    });

    // Pengelolaan produk, stok, laporan: hanya pemilik
    Route::middleware('role:owner')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('kategori', CategoryController::class)
            ->parameters(['kategori' => 'category'])
            ->except('show')
            ->names('categories');

        Route::resource('produk', ProductController::class)
            ->parameters(['produk' => 'product'])
            ->except('show')
            ->names('products');

        Route::get('/stok', [StockController::class, 'index'])->name('stock.index');
        Route::get('/stok/riwayat', [StockController::class, 'history'])->name('stock.history');
        Route::get('/stok/{product}', [StockController::class, 'edit'])->name('stock.edit');
        Route::post('/stok/{product}', [StockController::class, 'update'])->name('stock.update');

        Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
    });
});
