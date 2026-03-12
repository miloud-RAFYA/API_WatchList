<?php

use Illuminate\Http\Request;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MovieController;
use App\Http\Controllers\Api\MovieListeController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:6,1')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('/movies', MovieController::class);
    Route::apiResource('/movieListes', MovieListeController::class);
    Route::post('/Listes/{movie_listes}', [MovieListeController::class, 'addMovies']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});
