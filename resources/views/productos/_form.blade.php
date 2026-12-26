@csrf

<div class="campo">
    <label for="nombre">Nombre</label>
    <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $producto->nombre) }}">
    @error('nombre') <p class="error">{{ $message }}</p> @enderror
</div>

<div class="campo">
    <label for="categoria_id">Categoría</label>
    <select id="categoria_id" name="categoria_id">
        <option value="">— Elige una categoría —</option>
        @foreach ($categorias as $categoria)
            <option value="{{ $categoria->id }}" @selected(old('categoria_id', $producto->categoria_id) == $categoria->id)>
                {{ $categoria->nombre }}
            </option>
        @endforeach
    </select>
    @error('categoria_id') <p class="error">{{ $message }}</p> @enderror
</div>

<div class="fila-campos">
    <div class="campo">
        <label for="precio">Precio de compra (€)</label>
        <input type="number" id="precio" name="precio" step="0.01" value="{{ old('precio', $producto->precio) }}">
        @error('precio') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div class="campo">
        <label for="stock">Stock (unidades)</label>
        <input type="number" id="stock" name="stock" value="{{ old('stock', $producto->stock) }}">
        @error('stock') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div class="campo">
        <label for="stock_minimo">Stock mínimo</label>
        <input type="number" id="stock_minimo" name="stock_minimo" value="{{ old('stock_minimo', $producto->stock_minimo) }}">
        @error('stock_minimo') <p class="error">{{ $message }}</p> @enderror
    </div>
</div>

<div class="botones">
    <button type="submit" class="boton">Guardar</button>
    <a href="{{ route('productos.index') }}" class="boton boton-secundario">Cancelar</a>
</div>
