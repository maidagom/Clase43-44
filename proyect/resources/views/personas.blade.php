@extends("layouts.app")

@section("contenido")

@if (session("exitoso"))
    <div class="bg-white text-lime-500 gap-4 rounded-md text-center text-xl">
        <strong>Mensaje:</strong>{{ session("exitoso") }}
    </div>
@endif

@if (session("Borrado"))
    <div class="bg-white text-red-500 gap-4 rounded-md text-center text-xl">
        <strong>Mensaje:</strong>{{ session("Borrado") }}
    </div>
@endif

        <h1 class="text-3xl font-bold mb-4">Lista de Personas</h1>
        <form action="/eliminar" method="post">
            @method("delete")
            @csrf
        <ul class="list-disc pl-5 mb-4">
           @foreach ($personas as $persona)
           <li class="flex justify-between mb-2">{{ $persona->nombre }} {{ $persona->apellido }}
            <input type="checkbox" name="eliminados[]" value="{{ $persona->id }}">
            </li>
           @endforeach
        </ul>
        <button class="bg-red-700 rounded-sm p-1">Eliminar seleccionados</button>
        </form>
@endsection