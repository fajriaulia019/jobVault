<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JobListingController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::view('/register', 'auth.register')->name('register');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::view('/change-password', 'auth.change-password')->name('password.edit');
    Route::resource('job-listings', JobListingController::class);
});
