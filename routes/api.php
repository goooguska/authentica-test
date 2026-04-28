<?php

declare(strict_types=1);

use App\Http\Controllers\Product\CreateController;
use Illuminate\Support\Facades\Route;

Route::middleware('api')->group(function () {
    Route::prefix('products')->group(function () {
        Route::post('/', CreateController::class);
    });
});