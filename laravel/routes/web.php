<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\TimelineController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\AdminController;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/welcome', [HomeController::class, 'welcome'])->name('welcome');
Route::get('/about', [AboutController::class, 'index'])->name('about');

// Auth routes (guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/map', [MapController::class, 'index'])->name('map');
    Route::get('/timeline', [TimelineController::class, 'index'])->name('timeline');
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites');
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::post('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.profile');
    Route::post('/settings/password', [SettingsController::class, 'changePassword'])->name('settings.password');
    Route::post('/settings/preferences', [SettingsController::class, 'updatePreferences'])->name('settings.preferences');

    // Admin routes
    Route::middleware('admin')->group(function () {
        Route::get('/admin', [AdminController::class, 'index'])->name('admin');
        Route::post('/admin/places', [AdminController::class, 'storePlace'])->name('admin.places.store');
        Route::post('/admin/places/update', [AdminController::class, 'updatePlace'])->name('admin.places.update');
        Route::post('/admin/places/delete', [AdminController::class, 'deletePlace'])->name('admin.places.delete');
        Route::post('/admin/users/update', [AdminController::class, 'updateUser'])->name('admin.users.update');
        Route::post('/admin/users/delete', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
        Route::post('/admin/reviews/delete', [AdminController::class, 'deleteReview'])->name('admin.reviews.delete');
    });
});
