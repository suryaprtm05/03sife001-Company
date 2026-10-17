<?php

use App\Http\Controllers\SkincareController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SkincareController::class, 'home'])->name('home');
Route::get('/about', [SkincareController::class, 'about'])->name('about');
Route::get('/products', [SkincareController::class, 'products'])->name('products');
Route::get('/products/{id}', [SkincareController::class, 'show'])->name('products.show'); // Route Detail Produk
Route::get('/contact', [SkincareController::class, 'contact'])->name('contact');