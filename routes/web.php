<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmailVerificationController;

Route::get('/', function () {
    return view('index');
})->name('home');


Route::get('/login', function () {
    return redirect()->route('home', ['auth' => 'login']);
})->name('login');

Route::get('/register', function () {
    return redirect()->route('home', ['auth' => 'register']);
})->name('register');

Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

Route::get('/email/verify/{id}/{hash}', EmailVerificationController::class)
    ->middleware(['signed', 'throttle:6,1'])
    ->name('verification.verify');

Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout.submit');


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
