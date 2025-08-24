<?php

use App\Http\Controllers\Api1\Controller as Api1Controller;
use App\Http\Controllers\Api2\Controller as Api2Controller;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::post('login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('1')->group(function() {
        Route::get('api-brands', [Api1Controller::class, 'getBrandsFromApi']);
        Route::get('brands', [Api1Controller::class, 'getBrandsFromDatabase']);
        Route::get('brands/{brandId}/models', [Api1Controller::class, 'getBrandModelsFromDatabase']);
        Route::put('brand-models/{modelId}', [Api1Controller::class, 'updateBrandModel']);
    });

    Route::prefix('2')->group(function() {
        Route::get('brands', [Api2Controller::class, 'getBrandsFromQueue']);
        Route::get('models', [Api2Controller::class, 'getModelsFromQueueBrands']);
        Route::post('store-brand-models', [Api2Controller::class, 'storeBrandModelsFromQueueBrands']);
    });
});