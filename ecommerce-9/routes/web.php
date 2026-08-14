<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContohController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;

Route::get('/', [HomeController::class, 'index']);
Route::get('contoh', [ContohController::class, 'index']);

Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');

Route::post('/final-skor', [HomeController::class, 'finalSkor'])->name('final-skor');

Route::get('cart', function () {
    echo 'Cart page';
});

Route::get('checkout', function () {
    echo 'Checkout page';
});


Route::get('/about', function () {
   return view('about');
});

Route::get('/contacts', function () {
    return view('contact');
});

Route::prefix('contact')->group(function () {
    Route::get('/create', function () {
        return view('contact.email');
    });

    Route::get('/update', function () {
        return view('contact.phone');
    });
});

Route::middleware('throttle:5,1')->group(function () {
    Route::get('/products', function () {
        echo 'Products page';
    });
});

Route::prefix('dashboard')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

    Route::resource('products', ProductController::class)->middleware(['auth', 'verified']);
    Route::resource('product-categories', ProductCategoryController::class)
    // ->except(['show', 'create'])
    ->middleware(['auth', 'verified']);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';



// Daftar Halaman
// - Home/Beranda
// - Deskripsi Product
// - Order List

// Admin:
// - Dashboard
// - CRUD Product
// - CRUD Product Category
// - Transaction Management

// Login & Registrasi