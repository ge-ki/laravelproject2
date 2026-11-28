<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\apicontroller;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/addtrainer', [apicontroller::class, 'addtrainer']);
Route::post('/addpackage', [apicontroller::class, 'addpackage']);
Route::post('/addequipment', [apicontroller::class, 'addequipmentapi']);