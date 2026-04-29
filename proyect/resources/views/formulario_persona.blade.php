@extends("layouts.app")

@section("contenido")
    <form action="/guardar" method="post" class="grid grid-cols-1 gap-4">
        @csrf
        <div class="grid grid-cols-1 gap-2 text-2xl font-bold">
            <label for="nombre">Nombre</label><input type="text" name="nombre" placeholder="Ej: Maria" class="bg-white text-slate-400 border-1 rounded-sm">
            <label for="apellido">Apellido</label><input type="text" name="apellido" placeholder="Ej: Martinez" class="bg-white text-slate-400 border-1 rounded-sm">
            <label for="fecha_nacimiento">Fecha_nacimiento</label><input type="date" name="fecha_nacimiento" value="2000-01-01" class="bg-white text-slate-400 border-1 rounded-sm">
            <label for="progreso">Progreso</label><input type="number" name="progreso" min="0" max="15" value="0" class="bg-white text-slate-400 border-1 rounded-sm">
        </div>
        <button class="rounded-sm bg-indigo-200 text-lg text-black p-2 m-4">Agregar</button>
    </form>
@endsection