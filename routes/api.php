<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\UserController;

// Public routes (no auth needed)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes (require valid token)
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Task CRUD
    Route::apiResource('tasks', TaskController::class);

    // User profile update & delete
    Route::put('/user', [UserController::class, 'update']);   // Change name/email/password
    Route::delete('/user', [UserController::class, 'destroy']); // Delete account
});