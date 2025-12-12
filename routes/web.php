<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StokMasukController;
use App\Http\Controllers\StokKeluarController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Products - accessible to all auth users, but CRUD protected in controller
    Route::get('products', [ProductController::class, 'index'])->name('products.index');
    Route::get('products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('products', [ProductController::class, 'store'])->name('products.store');
    Route::get('products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    // Stok Masuk - accessible to all auth users, but create/store only for admin
    Route::get('stok-masuk', [StokMasukController::class, 'index'])->name('stok_masuk.index');
    Route::get('stok-masuk/create', [StokMasukController::class, 'create'])->name('stok_masuk.create');
    Route::post('stok-masuk', [StokMasukController::class, 'store'])->name('stok_masuk.store');

    // Stok Keluar - accessible to all auth users, but create/store only for admin
    Route::get('stok-keluar', [StokKeluarController::class, 'index'])->name('stok_keluar.index');
    Route::get('stok-keluar/create', [StokKeluarController::class, 'create'])->name('stok_keluar.create');
    Route::post('stok-keluar', [StokKeluarController::class, 'store'])->name('stok_keluar.store');
});

require __DIR__.'/auth.php';
