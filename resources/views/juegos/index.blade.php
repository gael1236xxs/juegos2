<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <title>Lista de Juegos</title>
</head>
<body>
    <h1>Lista de Juegos</h1>
    <a href="{{ route('juegos.create') }}">Crear Nuevo Juego</a>
    <ul>
        @foreach ($juegos as $juego)
            <li>
                {{ $juego->nombre }} - {{ $juego->precio }}
                <a href="{{ route('juegos.show', $juego->id) }}">Ver</a>
                <a href="{{ route('juegos.edit', $juego->id) }}">Editar</a>
                <form action="{{ route('juegos.destroy', $juego->id) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Eliminar</button>
                </form>
            </li>
        @endforeach
    </ul>
</body>
</html>
