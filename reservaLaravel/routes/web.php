<?php

use App\Http\Controllers\PeliculasController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/peliculas', [PeliculasController::class,'index']);
Route::post('/peliculas', [PeliculasController::class, 'store']);
