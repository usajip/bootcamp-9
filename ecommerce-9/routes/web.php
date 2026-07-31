<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContohController;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index']);

Route::get('contoh', [ContohController::class, 'index']);

Route::get('/products', function () {
    echo 'Products page';
});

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