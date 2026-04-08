<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PlaceApiController;
use App\Http\Controllers\Api\FavoriteApiController;
use App\Http\Controllers\Api\ChatApiController;
use App\Http\Controllers\Api\SessionApiController;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\ReviewApiController;
use App\Http\Controllers\Api\PreferenceApiController;

// Public API
Route::get('/places', [PlaceApiController::class, 'index']);
Route::get('/places/nearby', [PlaceApiController::class, 'nearby']);
Route::get('/reviews', [ReviewApiController::class, 'index']);
Route::get('/session', [SessionApiController::class, 'index']);
Route::post('/session', [SessionApiController::class, 'setLang']);

// Auth API
Route::post('/auth/login', [AuthApiController::class, 'login']);
Route::post('/auth/register', [AuthApiController::class, 'register']);

// Authenticated API
Route::middleware('auth')->group(function () {
    Route::post('/auth/logout', [AuthApiController::class, 'logout']);
    Route::get('/favorites', [FavoriteApiController::class, 'index']);
    Route::post('/favorites/add', [FavoriteApiController::class, 'store']);
    Route::post('/favorites/remove', [FavoriteApiController::class, 'destroy']);
    Route::post('/chat', [ChatApiController::class, 'chat']);
    Route::post('/reviews', [ReviewApiController::class, 'store']);
    Route::post('/reviews/delete', [ReviewApiController::class, 'destroy']);
    Route::get('/places/recommended', [PlaceApiController::class, 'recommended']);
    Route::get('/preferences', [PreferenceApiController::class, 'index']);
    Route::post('/preferences', [PreferenceApiController::class, 'store']);
});
