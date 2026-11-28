<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MonitorController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:5,1')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

Route::middleware('throttle:60,1')->group(function () {
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);

        Route::get('monitors', [MonitorController::class, 'index']);
        Route::post('monitors', [MonitorController::class, 'store']);
        Route::get('monitors/{monitor}', [MonitorController::class, 'show']);
        Route::put('monitors/{monitor}', [MonitorController::class, 'update']);
        Route::delete('monitors/{monitor}', [MonitorController::class, 'destroy']);

        Route::get('monitors/{monitor}/checks', [MonitorController::class, 'checks']);
        Route::get('monitors/{monitor}/incidents', [MonitorController::class, 'incidents']);
    });
});
