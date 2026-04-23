<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/product/{product}', [ProductController::class, 'show'])->name('product.show');

Route::middleware(['auth'])->group(function () {
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::patch('/cart/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{id}', [CartController::class, 'remove'])->name('cart.remove');

    Route::post('/product/{product}/review', [ReviewController::class, 'store'])->name('reviews.store');

    Route::post('/order/place', [OrderController::class, 'store'])->name('order.store');
    Route::get('/profile', [OrderController::class, 'profile'])->name('profile');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/ma-boutique', [ProductController::class, 'mystore'])->name('products.mystore');
    Route::get('/produit/creer', [ProductController::class, 'create'])->name('products.create');
    Route::post('/produit/creer', [ProductController::class, 'store'])->name('products.store');
    Route::get('/produit/{product}/editer', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/produit/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/produit/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
});

Auth::routes(['verify' => true]);
