<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// loads data for dashboard cards.
Route::get('/', [HomeController::class, 'index'])->name('home');

// guest routes for not logged in.
Route::middleware('guest.only')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// logged-in routes go here.
Route::middleware('login.required')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
