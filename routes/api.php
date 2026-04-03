<?php
use App\Http\Controllers\Api;
use Illuminate\Support\Facades\Route;

// Public API
Route::prefix('v1')->group(function () {
    Route::get('/formations', [Api\FormationApiController::class, 'index']);
    Route::get('/formations/{formation}', [Api\FormationApiController::class, 'show']);
    Route::get('/categories', [Api\FormationApiController::class, 'categories']);

    // Auth
    Route::post('/auth/login', [Api\AuthApiController::class, 'login']);
});

// Protected API
Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [Api\AuthApiController::class, 'logout']);
    Route::get('/auth/profile', [Api\AuthApiController::class, 'profile']);
    Route::put('/auth/profile', [Api\AuthApiController::class, 'updateProfile']);

    Route::get('/enrollments', [Api\EnrollmentApiController::class, 'index']);
    Route::post('/enrollments', [Api\EnrollmentApiController::class, 'store']);
});
