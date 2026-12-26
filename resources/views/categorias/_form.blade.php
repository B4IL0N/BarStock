@csrf

<div class="campo">
    <label for="nombre">Nombre</label>
    <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $categoria->nombre) }}">
    @error('nombre') <p class="error">{{ $message }}</p> @enderror
</div>

<div class="campo">
    <label for="descripcion">Descripción <span class="ayuda">(opcional)</span></label>
    <input type="text" id="descripcion" name="descripcion" value="{{ old('descripcion', $categoria->descripcion) }}">
    @error('descripcion') <p class="error">{{ $message }}</p> @enderror
</div>

<div class="botones">
    <button type="submit" class="boton">Guardar</button>
    <a href="{{ route('categorias.index') }}" class="boton boton-secundario">Cancelar</a>
</div>
