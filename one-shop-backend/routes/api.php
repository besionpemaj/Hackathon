<?php

use App\Http\Controllers\Api\ProductApiController;
use Illuminate\Support\Facades\Route;

Route::get('/products', [ProductApiController::class, 'index']);
Route::get('/products/{product}', [ProductApiController::class, 'show']);
Route::get('/categories', [ProductApiController::class, 'categories']);
Route::get('/offers', [ProductApiController::class, 'offers']);
Route::get('/featured', [ProductApiController::class, 'featured']);
Route::get('/banners', [ProductApiController::class, 'banners']);
Route::get('/images', [ProductApiController::class, 'imageManifest']);
Route::get('/users', [ProductApiController::class, 'demoUsers']);
Route::get('/users/{user}', [ProductApiController::class, 'userProfile'])->where('user', '[0-9]+');
