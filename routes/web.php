<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminGalleryController;
use App\Http\Controllers\SkincareController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminProjectController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminSkincareController;
use App\Http\Controllers\AdminArticleController;
use App\Http\Controllers\AdminProfileController;
use App\Models\Skincare;
use App\Models\Article;
use App\Models\Project;
use App\Models\User;
use App\Models\Gallery;
use App\Models\CompanyProfile;

// --- HALAMAN PUBLIK (COMPANY PROFILE) ---
Route::get('/', [SkincareController::class, 'home'])->name('home');
Route::get('/about', [SkincareController::class, 'about'])->name('about');
Route::get('/contact', [SkincareController::class, 'contact'])->name('contact');
Route::get('/products', [SkincareController::class, 'products'])->name('products');
Route::get('/products/{id}', [SkincareController::class, 'show'])->name('products.show');
Route::get('/articles/{id}', [SkincareController::class, 'showArticle'])->name('articles.show');

// --- AUTENTIKASI MANUAL ---
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- PANEL ADMIN (DILINDUNGI MIDDLEWARE AUTH) ---
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard dengan Ringkasan Jumlah Data
    Route::get('/', function () {
        return view('admin.dashboard', [
            'totalProduk'  => Skincare::count(),
            'totalArtikel' => Article::count(),
            'totalProject' => Project::count(),
            'totalUser'    => User::count(),
            'totalGaleri'  => Gallery::count(),
        ]);
    })->name('dashboard');

    // Profil Perusahaan
    Route::get('/profile', [AdminProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile', [AdminProfileController::class, 'update'])->name('profile.update');

    // CRUD Produk Skincare + PDF
    Route::get('/skincares/pdf', [AdminSkincareController::class, 'exportPdf'])->name('skincares.pdf');
    Route::resource('skincares', AdminSkincareController::class)->except(['show']);

    // CRUD Artikel / Berita
    Route::resource('articles', AdminArticleController::class)->except(['show']);

    // CRUD Gallery
    Route::resource('galleries', AdminGalleryController::class)->except(['show']);

    // CRUD Data Users
    Route::resource('users', AdminUserController::class)->except(['show']);
});