<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\PostController;
use App\Http\Controllers\API\ImagesController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    Route::prefix('/post')->group(function () {
        Route::get('/', [PostController::class, 'list']);
        Route::post('/', [PostController::class, 'store']);
        Route::patch('/{id}', [PostController::class, 'edit']);
        Route::delete('/{id}', [PostController::class, 'delet']);
    });

    Route::prefix('/images')->group(function () {
        Route::post('/', [ImagesController::class, 'store']);
        Route::get('/', [ImagesController::class, 'list']);
    });

});