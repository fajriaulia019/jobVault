<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JobListingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('job-listings', JobListingController::class);
