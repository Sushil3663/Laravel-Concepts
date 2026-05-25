<?php

use App\Http\Controllers\APIController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/app', [APIController::class, 'get']);

Route::get('/test', function () {
    return DB::table('students')->get();
});

Route::post('/add', [APIController::class, 'post']);
Route::put('/app/update/{id}', [APIController::class, 'put']);
Route::delete('/app/delete/{id}', [APIController::class, 'delete']);