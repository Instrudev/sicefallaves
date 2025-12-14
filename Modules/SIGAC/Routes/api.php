<?php

use Illuminate\Support\Facades\Route;
use Modules\BIENESTAR\Http\Controllers\AuthController;
use Modules\SIGAC\Http\Controllers\BiometricDispenseController;
use Modules\SIGAC\Http\Controllers\ReportController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

/* Genera el token al momento de realizar el login  */
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
});

Route::middleware('auth:sanctum')->prefix('sigac')->group(function () {
    Route::get('/instructors', [ReportController::class, 'instructors_search_Api']);

    Route::post('/biometric/auth', [BiometricDispenseController::class, 'authenticate']);
    Route::post('/dispense/confirm', [BiometricDispenseController::class, 'confirm']);
    Route::post('/keys/return', [BiometricDispenseController::class, 'returnKey']);
});
