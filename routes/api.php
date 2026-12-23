<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// Routes d'authentification : 5 requêtes/minute
Route::middleware('throttle:5,1')->group(function () {

    Route::post('/signup', [AuthController::class, 'register']);

    Route::post('/signin', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {

        Route::get('/me', [AuthController::class, 'me']);

        Route::post('/refresh', [AuthController::class, 'refresh']);

        Route::post('/signout', [AuthController::class, 'logout']);
    });
});

Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {

    
    // Routes accessibles aux utilisateurs authentifiés

    Route::put('/user/password', [AuthController::class, 'updatePassword']);
});