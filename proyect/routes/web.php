<?php

use App\Http\Controllers\PersonaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/personas', [PersonaController::class, 'index']);

Route::get('/crear_persona', [PersonaController::class,'formularioEdit']);

Route::post('/guardar', [PersonaController::class,'save']);

Route::delete('/eliminar', [PersonaController::class,'eliminar']);










Route::get('/datos', function () {
    return [
        [
            'nombre' => 'Juan',
            'apellido' => 'Pérez',
            'edad' => 30
        ],
        [
            'nombre' => 'María',
            'apellido' => 'Gómez',
            'edad' => 25
        ]
    ];
});

