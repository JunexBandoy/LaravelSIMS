<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentAPIController;
use App\Http\Controllers\Auth\APIAuthController;


// Public routes
Route::post('/login', [APIAuthController::class, 'login']);


// Protected routes
Route::middleware('auth:sanctum')->group(function () {

    Route::apiResource('list', StudentAPIController::class);

    // Logout
    Route::post('/logout', [APIAuthController::class, 'logout']);

    // Authenticated user
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Student API


});
