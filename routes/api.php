<?php

use App\Http\Controllers\Api\ApiApplicationController;
use App\Http\Controllers\Api\ApiCandidateController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\OpportunityController;
use Illuminate\Support\Facades\Route;

// name('v1.') keeps these route names different from the web ones.
Route::prefix('v1')->name('v1.')->group(function () {
    Route::post('auth/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::apiResource('opportunities', OpportunityController::class)->only(['index', 'show']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('auth/logout', [AuthController::class, 'logout']);
        Route::apiResource('opportunities', OpportunityController::class)->except(['index', 'show']);
        Route::get('candidate/profile', [ApiCandidateController::class, 'show']);
        Route::put('candidate/profile', [ApiCandidateController::class, 'update']);
        Route::post('opportunities/{opportunity}/apply', [ApiApplicationController::class, 'store']);
        Route::get('applications', [ApiApplicationController::class, 'index']);
    });
});