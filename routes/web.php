<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImageSearchController;

Route::get('/search-images', [ImageSearchController::class, 'showSearchForm']);
Route::post('/search-images', [ImageSearchController::class, 'search']);
