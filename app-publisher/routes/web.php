<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\RatingController;

Route::get('/', [LandingController::class, 'index']);
Route::get('/download/{slug}', [DownloadController::class, 'download']);
Route::get('/ratings', [RatingController::class, 'index']);
Route::post('/ratings', [RatingController::class, 'store']);

