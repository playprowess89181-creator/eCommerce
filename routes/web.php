<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('prototype.home');
})->name('home');

Route::get('/products', function () {
    return view('prototype.listing');
})->name('products');

Route::get('/product', function () {
    return view('prototype.detail');
})->name('product.detail');

Route::get('/cart', function () {
    return view('prototype.cart');
})->name('cart');

Route::get('/checkout', function () {
    return view('prototype.checkout');
})->name('checkout');

Route::get('/auth', function () {
    return view('prototype.auth');
})->name('auth');
