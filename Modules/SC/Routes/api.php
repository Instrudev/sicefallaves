<?php

use Illuminate\Support\Facades\Route; // ← IMPORTANTE
use Modules\BIENESTAR\Http\Controllers\AuthController;
use Modules\SC\Http\Controllers\Api\PeopleController;

// Todo esto termina siendo /api/... porque tu RouteServiceProvider ya hace ->prefix('api')

Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
});

Route::middleware('auth:sanctum')->prefix('sc')->group(function () {
    Route::get('/people', [PeopleController::class, 'index']);   // GET /api/sc/people
});
