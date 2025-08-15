<?php

use App\Http\Controllers\BlogController;

Route::get('/', [BlogController::class, 'index']);
Route::resource('blogs', BlogController::class);