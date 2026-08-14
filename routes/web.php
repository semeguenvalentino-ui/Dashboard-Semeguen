<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EstudianteController;

// Ruta principal
Route::get('/', function () {
    return view('welcome');
});

// Ruta para la vista de usuarios
Route::get('/usuarios', function () {
    return view('users.index');
});

// Rutas resource para estudiantes
Route::resource('estudiantes', EstudianteController::class);