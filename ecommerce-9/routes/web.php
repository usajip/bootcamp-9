<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/products', function () {
    echo 'Products page';
});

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