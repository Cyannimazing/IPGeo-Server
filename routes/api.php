<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\GeoController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::prefix('geo')->group(function () {
        Route::get('/current', [GeoController::class, 'current']);
        Route::post('/search', [GeoController::class, 'search']);
        Route::get('/history', [GeoController::class, 'history']);
        Route::get('/history/{history}', [GeoController::class, 'showHistory']);
        Route::delete('/history', [GeoController::class, 'deleteHistories']);
    });
});
