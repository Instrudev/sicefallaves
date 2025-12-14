<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::middleware(['lang'])->group(function () {

Route::prefix('sc')->group(function () {
    Route::get('/index', 'SCController@index')->name('cefa.sc.index');
    Route::get('/admin/dashboard', 'SCController@admin')->name('sc.admin.dashboard');
});

});