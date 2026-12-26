@csrf

<div class="fila-campos">
    <div class="campo">
        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $coctel->nombre) }}">
        @error('nombre') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div class="campo">
        <label for="precio">Precio de venta (€)</label>
        <input type="number" id="precio" name="precio" step="0.01" value="{{ old('precio', $coctel->precio) }}">
        @error('precio') <p class="error">{{ $message }}</p> @enderror
    </div>
</div>

<fieldset class="ingredientes">
    <legend>Receta <span class="ayuda">(escribe los ml de cada ingrediente; deja en blanco los que no lleva)</span></legend>
    @error('ingredientes') <p class="error">{{ $message }}</p> @enderror

    @foreach ($productosPorCategoria as $nombreCategoria => $productos)
        <h3>{{ $nombreCategoria }}</h3>
        <div class="rejilla-ingredientes">
            @foreach ($productos as $producto)
                <div class="ingrediente">
                    <label for="ing-{{ $producto->id }}">{{ $producto->nombre }}</label>
                    <input type="number" id="ing-{{ $producto->id }}" name="ingredientes[{{ $producto->id }}]"
                           min="1" placeholder="ml"
                           value="{{ old('ingredientes.' . $producto->id, $cantidades[$producto->id] ?? '') }}">
                    @error('ingredientes.' . $producto->id) <p class="error">{{ $message }}</p> @enderror
                </div>
            @endforeach
        </div>
    @endforeach
</fieldset>

<div class="botones">
    <button type="submit" class="boton">Guardar</button>
    <a href="{{ route('cocteles.index') }}" class="boton boton-secundario">Cancelar</a>
</div>
