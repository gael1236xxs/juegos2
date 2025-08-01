<!-- resources/views/juegos/show.blade.php -->
<h1>{{ $juego->nombre }}</h1>
<p>{{ $juego->descripcion }}</p>
<p>Precio: ${{ $juego->precio }}</p>
<a href="{{ route('juegos.index') }}">Volver a la lista de juegos</a>
