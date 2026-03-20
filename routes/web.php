<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard Route
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');

// Categories Routes
Route::resource('/categories', App\Http\Controllers\CategoryController::class)->middleware('auth');

// Products Routes
Route::resource('/products', App\Http\Controllers\ProductController::class)->middleware('auth');

//show
Route::get('/products/{product}', [App\Http\Controllers\ProductController::class, 'show'])->middleware('auth')->name('products.show');
Route::get('/categories/{category}', [App\Http\Controllers\CategoryController::class, 'show'])->middleware('auth')->name('categories.show');