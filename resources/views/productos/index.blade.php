@extends('layouts.app')

@section('titulo', 'Productos')

@section('contenido')
    <div class="barra-titulo">
        <h1>Productos</h1>
        <a href="{{ route('productos.create') }}" class="boton">Nuevo producto</a>
    </div>

    <form method="GET" action="{{ route('productos.index') }}" class="filtros">
        <input type="search" name="q" value="{{ $busqueda }}" placeholder="Buscar por nombre…">
        <select name="categoria">
            <option value="">Todas las categorías</option>
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->id }}" @selected($categoriaId == $categoria->id)>{{ $categoria->nombre }}</option>
            @endforeach
        </select>
        <button type="submit" class="boton boton-secundario">Filtrar</button>
        @if ($busqueda || $categoriaId)
            <a href="{{ route('productos.index') }}">Quitar filtros</a>
        @endif
    </form>

    <table class="tabla">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Categoría</th>
                <th class="num">Precio</th>
                <th class="num">Stock</th>
                <th class="num">Mínimo</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($productos as $producto)
                <tr @class(['fila-alerta' => $producto->bajoMinimo()])>
                    <td>
                        {{ $producto->nombre }}
                        @if ($producto->bajoMinimo())
                            <span class="etiqueta">Reponer</span>
                        @endif
                    </td>
                    <td>{{ $producto->categoria->nombre }}</td>
                    <td class="num">{{ number_format($producto->precio, 2, ',', '.') }} €</td>
                    <td class="num">{{ $producto->stock }}</td>
                    <td class="num">{{ $producto->stock_minimo }}</td>
                    <td class="acciones">
                        <a href="{{ route('productos.edit', $producto) }}" class="boton boton-secundario">Editar</a>
                        <form method="POST" action="{{ route('productos.destroy', $producto) }}"
                              data-confirmar="¿Borrar el producto «{{ $producto->nombre }}»?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="boton boton-peligro">Borrar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="vacio">No hay productos que coincidan.</td></tr>
            @endforelse
        </tbody>
    </table>

    @include('partials.paginacion', ['paginador' => $productos])
@endsection
