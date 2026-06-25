<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');
Route::get('/pokemon', [App\Http\Controllers\API\ApiController::class, 'getPokemon']);