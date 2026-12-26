@extends('layouts.app')

@section('titulo', 'Categorías')

@section('contenido')
    <div class="barra-titulo">
        <h1>Categorías</h1>
        <a href="{{ route('categorias.create') }}" class="boton">Nueva categoría</a>
    </div>

    <table class="tabla">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Descripción</th>
                <th class="num">Productos</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categorias as $categoria)
                <tr>
                    <td>{{ $categoria->nombre }}</td>
                    <td>{{ $categoria->descripcion }}</td>
                    <td class="num">{{ $categoria->productos_count }}</td>
                    <td class="acciones">
                        <a href="{{ route('categorias.edit', $categoria) }}" class="boton boton-secundario">Editar</a>
                        <form method="POST" action="{{ route('categorias.destroy', $categoria) }}"
                              data-confirmar="¿Borrar la categoría «{{ $categoria->nombre }}»?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="boton boton-peligro">Borrar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="vacio">Todavía no hay categorías.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
