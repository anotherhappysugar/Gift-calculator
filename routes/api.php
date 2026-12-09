<?php

use App\Http\Controllers\Api;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    Route::post('/login', Api\TokenController::class);
    Route::post('/calculate', Api\CalculateController::class);
    Route::apiResource('upgrades', Api\UpgradeController::class)->only(['index', 'show']);

    Route::middleware(['auth:sanctum', 'admin'])->group(function () {
        Route::apiResource('upgrades', Api\UpgradeController::class)->only(['store', 'update', 'destroy']);
    });
});