<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::view('/', 'dashboard')->name('dashboard');

Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');

Route::get('/products/create', [ProductController::class, 'create'])
    ->middleware('admin.demo')
    ->name('products.create');

Route::post('/products', [ProductController::class, 'store'])
    ->middleware('admin.demo')
    ->name('products.store');

Route::view('/about', 'about')->name('about');