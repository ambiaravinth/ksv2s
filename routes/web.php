<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
})->name('home');

Route::get('/products', function () {
    return view('products');
})->name('products');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::get('/users', function () {
        return view('admin.users');
    })->name('users');

    Route::get('/products', function () {
        return view('admin.products');
    })->name('products');

    Route::get('/orders', function () {
        return view('admin.orders');
    })->name('orders');

    Route::get('/stocks', function () {
        return view('admin.stocks');
    })->name('stocks');

    Route::get('/website', function () {
        return view('admin.website');
    })->name('website');
});

Route::get('/login', function () {
    return redirect()->route('home', ['auth' => 'login']);
})->name('login');

Route::get('/register', function () {
    return redirect()->route('home', ['auth' => 'register']);
})->name('register');
