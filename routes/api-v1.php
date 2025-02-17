<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Messages\MessageController;
use App\Http\Controllers\Users\UserController;
use Illuminate\Support\Facades\Route;

// Authentication

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/verify-email', [AuthController::class, 'verifyEmail']);

Route::middleware('auth:sanctum')->group(function () {

    // Authentication
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Messages
    Route::prefix('messages')->group(function () {
        Route::get('/', [MessageController::class, 'index']);
        Route::post('/', [MessageController::class, 'store']);
        Route::patch('{message}/like', [MessageController::class, 'like'])
            ->can('like', 'message');
        Route::put('{message}', [MessageController::class, 'update'])
            ->can('update','message');
        Route::delete('{message}', [MessageController::class, 'destroy'])
            ->can('delete', 'message');
    });

    Route::prefix('users')->group(function () {
        Route::get('/', [UserController::class, 'index']);
        Route::post('{user}/subscribe', [UserController::class, 'subscribe']);
    });
});
