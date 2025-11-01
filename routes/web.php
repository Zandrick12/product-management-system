<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController; // Import the new controller
use App\Http\Controllers\ProductController;

// 1. The root URL (/) now goes to the new DashboardController
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// 2. The Products resource handles the CRUD operations and the Inventory List
// The 'View Products' link will point to Route::get('products', ...) which is products.index
Route::resource('products', ProductController::class);
