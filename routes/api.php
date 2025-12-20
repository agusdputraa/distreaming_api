<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MovieCategoryController;
use App\Http\Controllers\Api\MovieController;
use App\Http\Controllers\Api\AuthController;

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
    // Auth Routes
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login', [AuthController::class, 'login']);

    // Public Movie Categories Routes (Read Only)
    Route::get('/categories', [MovieCategoryController::class, 'index']);
    Route::get('/categories/{category}', [MovieCategoryController::class, 'show']);

    // Public Movies Routes (Read Only)
    Route::get('/movies', [MovieController::class, 'index']);
    Route::get('/movies/{movie}', [MovieController::class, 'show']);

    // Protected Routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/auth/me', [AuthController::class, 'me']);

        // Protected Movie Categories Routes (Write)
        Route::post('/categories', [MovieCategoryController::class, 'store']);
        Route::put('/categories/{category}', [MovieCategoryController::class, 'update']);
        Route::delete('/categories/{category}', [MovieCategoryController::class, 'destroy']);

        // Protected Movies Routes (Write)
        Route::post('/movies', [MovieController::class, 'store']);
        Route::put('/movies/{movie}', [MovieController::class, 'update']);
        Route::delete('/movies/{movie}', [MovieController::class, 'destroy']);
    });
});
