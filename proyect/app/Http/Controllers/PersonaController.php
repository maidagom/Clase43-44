<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use Illuminate\Http\Request;

class PersonaController extends Controller
{
    //
    public function index() {
        $personas = Persona::all();
        return view("personas", ["personas" => $personas]);
    }

    public function formularioEdit() {
        return view("formulario_persona");
    }
    public function save(Request $peticion) {
        //dd($peticion->all());
        $nombre = $peticion->input("nombre");
        $apellido = $peticion->input("apellido");
        $fecha = $peticion->input("fecha_nacimiento");
        $progreso = $peticion->input("progreso");
        Persona::create(
            [
                "nombre"=> $nombre,
                "apellido"=> $apellido, 
                "fecha_nacimiento"=> $fecha, 
                "progreso"=> $progreso
            ]);
        return redirect("/personas")->with("exitoso", "Persona {$nombre} creada exitosamente");
    }

    public function eliminar(Request $request) {
        $ids = $request->input('eliminados', []);
        
        if (!empty($ids)) {
            Persona::whereIn('id', $ids)->delete();
            $cantidad = count($ids);
            return redirect("/personas")->with("Borrado", "$cantidad persona(s) eliminada(s) exitosamente");
        }
        
        return redirect("/personas")->with("Borrado", "No se seleccionaron registros para eliminar");
    }
}
