<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\OpportunityController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('auth/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

    // Anyone can read jobs.
    Route::apiResource('opportunities', OpportunityController::class)->only(['index', 'show']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('auth/logout', [AuthController::class, 'logout']);
        Route::apiResource('opportunities', OpportunityController::class)->except(['index', 'show']);
    });
});