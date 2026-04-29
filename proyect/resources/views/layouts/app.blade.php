<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Personas</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="grid grid-cols-1 gap-2 bg-indigo-800 text-slate-100 items-center justify-items-center h-screen">
    <header class="w-full max-w-md">
        <nav class="flex justify-center">
            <ul class="flex gap-6">
                <li><a href="/personas" class="text-2xl font-bold hover:text-sky-400">Personas</a></li>
                <li><a href="/crear_persona" class="text-2xl font-bold hover:text-sky-400">Agregar</a></li>
            </ul>
        </nav>
    </header>
    <main class="bg-indigo-600 p-6 rounded-lg shadow-lg w-full max-w-md">
        @yield('contenido', "esto es un valor por defecto")
    </main>
    <footer></footer>
</body>
</html>