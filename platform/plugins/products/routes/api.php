<?php

use Illuminate\Support\Facades\Route;
use Botble\Products\Http\Controllers\API\BrandController;

Route::prefix('v1')->middleware('api')->group(function () {
    Route::get('search', [BrandController::class, 'getSearch']);
    Route::get('brand', [BrandController::class, 'index']);
    // admin-only routes (requires admin login/session)
    Route::middleware(['web', 'auth'])->group(function () {
        Route::post('brand/store', [BrandController::class, 'store']);
        Route::post('brand/{brand}', [BrandController::class, 'update']);
    });

    Route::get('brand/filters', [BrandController::class, 'getFilters']);
    Route::get('brand/{slug}', [BrandController::class, 'findBySlug']);
});


