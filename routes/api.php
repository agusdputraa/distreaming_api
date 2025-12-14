<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MovieCategoryController;
use App\Http\Controllers\Api\MovieController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application.
| These routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// API Version 1
Route::prefix('v1')->group(function () {
    // Movie Categories Routes
    Route::apiResource('categories', MovieCategoryController::class);

    // Movies Routes
    Route::apiResource('movies', MovieController::class);
});
