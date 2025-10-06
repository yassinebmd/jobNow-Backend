<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\JobVacancyController;
use App\Http\Controllers\Api\JobApplicationController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

// Public API routes
Route::prefix('api/v1')->group(function () {
    // Authentication routes
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    
    // Public job vacancies (for job seekers to browse)
    Route::get('job-vacancies', [JobVacancyController::class, 'index']);
    Route::get('job-vacancies/{id}', [JobVacancyController::class, 'show']);
});

// Protected API routes
Route::prefix('api/v1')->middleware('auth:sanctum')->group(function () {
    // User routes
    Route::get('user', [UserController::class, 'me']);
    Route::put('user', [UserController::class, 'update']);
    Route::post('logout', [AuthController::class, 'logout']);
    
    // Job application routes (for job seekers)
    Route::post('job-vacancies/{id}/apply', [JobApplicationController::class, 'store']);
    Route::get('my-applications', [JobApplicationController::class, 'myApplications']);
    
    // Company/Admin routes
    Route::middleware('role:company-owner,admin')->group(function () {
        Route::apiResource('job-vacancies', JobVacancyController::class)->except(['index', 'show']);
        Route::get('my-job-applications', [JobApplicationController::class, 'index']);
        Route::put('job-applications/{id}', [JobApplicationController::class, 'update']);
    });
});

