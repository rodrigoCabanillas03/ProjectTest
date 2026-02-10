<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\operacionController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/movie', function () {
    return view('nextMovieMarvel');
});

Route::get('/catalogo', function () {
    return view('catalogo');
});

//----------------------Enrutadores de la vista de operaciones------------------------
Route::get('/operacion', [operacionController::class, 'index']);
Route::post('/operacion', [operacionController::class, 'operaciones']);