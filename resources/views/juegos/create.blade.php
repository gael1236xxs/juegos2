<form action="{{ route('juegos.store') }}" method="POST">
    @csrf
    <label for="nombre">Nombre:</label>
    <input type="text" name="nombre" id="nombre" required>

    <label for="descripcion">Descripción:</label>
    <textarea name="descripcion" id="descripcion" required></textarea>

    <label for="precio">Precio:</label>
    <input type="number" name="precio" id="precio" step="0.01" required>

    <button type="submit">Guardar</button>
</form>
