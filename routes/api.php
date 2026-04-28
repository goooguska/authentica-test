<?php

declare(strict_types=1);

use App\Http\Controllers\Product\CreateController;
use App\Http\Controllers\Product\DeleteController;
use App\Http\Controllers\Product\ListController;
use App\Http\Controllers\Product\UpdateController;
use Illuminate\Support\Facades\Route;

Route::middleware('api')->group(function () {
    Route::prefix('products')->group(function () {
        Route::post('/', CreateController::class);
        Route::get('/', ListController::class);
        Route::put('/{productId}', UpdateController::class);
        Route::delete('/{productId}', DeleteController::class);
    });
});