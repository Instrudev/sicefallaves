<?php

use Illuminate\Http\Request;
use Modules\BIENESTAR\Http\Controllers\AuthController;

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

Route::post('/Api/login', [AuthController::class, 'login']);
Route::post('/Api/logout', [AuthController::class, 'logout']);

Route::middleware('auth:sanctum')->prefix('sica')->group(function(){
 
});