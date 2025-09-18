<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

// Test route sederhana
Route::get('/test', function () {
    return 'Laravel is working!';
});

Route::get('/', [ProductController::class, 'index'])->name('products.index');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');
