<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImageDownloadController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/download-images', [ImageDownloadController::class, 'downloadImage']);

Route::get('/colored-download-images', [ImageDownloadController::class, 'downloadColoredImages']);
