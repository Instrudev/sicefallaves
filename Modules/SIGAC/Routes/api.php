<?php

use Illuminate\Http\Request;
use Modules\BIENESTAR\Http\Controllers\AuthController;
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
Route::get('/instructors',[ReportController::class,'instructors_search_Api']);  
});
