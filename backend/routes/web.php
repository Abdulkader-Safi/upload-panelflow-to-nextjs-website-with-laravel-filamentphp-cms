<?php

use App\Http\Controllers\SlideshowPreviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/slideshow/{slug}/preview', [SlideshowPreviewController::class, 'preview'])
    ->name('slideshow.preview');
