<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IdeaController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SellerController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('produk', [ProductController::class, 'index'])->name('products.index');
Route::get('produk/{product:slug}', [ProductController::class, 'show'])->name('products.show');

Route::get('ide', [IdeaController::class, 'index'])->name('ideas.index');
Route::get('ide/buat', [IdeaController::class, 'create'])->middleware('auth')->name('ideas.create');
Route::post('ide', [IdeaController::class, 'store'])->middleware('auth')->name('ideas.store');
Route::get('ide/{idea:slug}', [IdeaController::class, 'show'])->name('ideas.show');
Route::post('ide/{idea:slug}/suka', [IdeaController::class, 'like'])
    ->middleware('throttle:30,1')
    ->name('ideas.like');

Route::get('umkm', [SellerController::class, 'index'])->name('sellers.index');
Route::get('umkm/{seller:slug}', [SellerController::class, 'show'])->name('sellers.show');

Route::get('tentang', AboutController::class)->name('about');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
