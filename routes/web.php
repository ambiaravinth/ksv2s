<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
})->name('home');

Route::get('/products', function () {
    return view('products');
})->name('products');

Route::get('/login', function () {
    return redirect()->route('home', ['auth' => 'login']);
})->name('login');

Route::get('/register', function () {
    return redirect()->route('home', ['auth' => 'register']);
})->name('register');
