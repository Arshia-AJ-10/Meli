<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReviewController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    
    Route::prefix('/cart')->group(function () {
    });

    Route::prefix('/orders')->group(function () {
    });

    Route::prefix('admin')->middleware(['admin'])->group(function () {
        Route::prefix('/categories')->group(function () {
        });
        Route::prefix('/products')->group(function () {

        });
    });
});
