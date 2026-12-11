<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CityController;
use App\Http\Controllers\Api\DistrictController;
use App\Http\Controllers\Api\ProvinceController;

Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1');

    Route::post('/refresh', [AuthController::class, 'refresh']);

    Route::middleware('auth:api')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});

Route::middleware('auth:api')->group(function () {

    // Province (dari praktikum, tidak diubah)
    Route::apiResource('provinces', ProvinceController::class)
        ->only(['index', 'show']);

    Route::apiResource('provinces', ProvinceController::class)
        ->except(['index', 'show'])
        ->middleware('can:manage-provinces');

    // City
    Route::get('provinces/{province}/cities', [CityController::class, 'byProvince']);

    Route::apiResource('cities', CityController::class)
        ->only(['index', 'show']);

    Route::apiResource('cities', CityController::class)
        ->except(['index', 'show'])
        ->middleware('can:manage-provinces');

    // District
    Route::get('cities/{city}/districts', [DistrictController::class, 'byCity']);

    Route::apiResource('districts', DistrictController::class)
        ->only(['index', 'show']);

    Route::apiResource('districts', DistrictController::class)
        ->except(['index', 'show'])
        ->middleware('can:manage-provinces');
});