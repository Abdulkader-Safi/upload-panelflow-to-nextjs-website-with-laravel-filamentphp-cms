<?php

use App\Http\Controllers\Api\SlideshowController;
use Illuminate\Support\Facades\Route;

Route::prefix('slideshows')->group(function () {
    Route::get('/', [SlideshowController::class, 'index']);
    Route::get('/{slug}', [SlideshowController::class, 'show']);
});
