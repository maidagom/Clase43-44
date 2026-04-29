<?php

use App\Models\figura;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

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

Route::post('/crear_figura', function (Request $peticion) {
    $nombre = $peticion->input("nombre");
    $nuevaFigura = figura::create([
        'nombre'=> $nombre,
        'imagen' => $peticion->input("imagen"),
        'precio' => $peticion->input("precio")
    ]);
    return $nuevaFigura;
});

Route::get('/figuras', function () {
    return figura::all();
});

Route::delete('/figura/{id}', function ($id) {
    $figura = figura::find($id);
    if ($figura) {
        $figura->delete();
        return response()->json(['message' => 'Figura eliminada']);
    } else {
        return response()->json(['message' => 'Figura no encontrada'], 404);
    }
});