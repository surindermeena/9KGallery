<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\VideoGalleryController;

Route::get('/', [VideoGalleryController::class, 'index']);
Route::resource('posts', PostController::class);
