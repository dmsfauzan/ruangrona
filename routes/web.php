<?php

use App\Http\Controllers\Frontend\DashboardController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang-kami', [PageController::class, 'about'])->name('about');
Route::get('/kontak', [PageController::class, 'contact'])->name('contact');
Route::get('/paket', [ProductController::class, 'index'])->name('products.index');
Route::get('/paket/{product}', [ProductController::class, 'show'])->name('products.show');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('verified')->group(function () {
        Route::get('/status-order', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/status-order/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::get('/status-order/{order}/bukti-pembayaran', [OrderController::class, 'bukti'])->name('orders.payment-proof');
        Route::post('/status-order/{order}/bukti-pembayaran', [OrderController::class, 'uploadProof'])->name('orders.payment-proof.store');
        Route::post('/paket/{product}/pesan', [OrderController::class, 'store'])->name('orders.store');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
