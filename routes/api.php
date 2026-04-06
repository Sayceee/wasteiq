<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BinController;
use App\Http\Controllers\ReadingController;
use App\Http\Controllers\AlertController;

// Public login
Route::post('/auth/login', [AuthController::class, 'login']);

// Device-only route (ESP32)
Route::post('/readings', [ReadingController::class, 'store'])
    ->middleware('device.auth');

// Dashboard routes (require token)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/bins', [BinController::class, 'index']);
    Route::post('/bins', [BinController::class, 'store']);
    Route::get('/bins/{id}', [BinController::class, 'show']);
    Route::patch('/bins/{id}', [BinController::class, 'update']);
    Route::get('/bins/{id}/readings', [ReadingController::class, 'history']);

    Route::get('/alerts', [AlertController::class, 'index']);
    Route::patch('/alerts/{id}', [AlertController::class, 'resolve']);

    Route::get('/stats', [BinController::class, 'stats']);
});