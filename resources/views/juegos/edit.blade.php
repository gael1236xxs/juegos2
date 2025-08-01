<!-- resources/views/juegos/edit.blade.php -->
<form action="{{ route('juegos.update', $juego->id) }}" method="POST">
    @csrf
    @method('PUT')
    <label for="nombre">Nombre:</label>
    <input type="text" name="nombre" id="nombre" value="{{ $juego->nombre }}" required>

    <label for="descripcion">Descripción:</label>
    <textarea name="descripcion" id="descripcion" required>{{ $juego->descripcion }}</textarea>

    <label for="precio">Precio:</label>
    <input type="number" name="precio" id="precio" step="0.01" value="{{ $juego->precio }}" required>

    <button type="submit">Actualizar</button>
</form>
