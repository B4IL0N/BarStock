@extends('layouts.app')

@section('titulo', 'Cócteles')

@section('contenido')
    <div class="barra-titulo">
        <h1>Cócteles</h1>
        <a href="{{ route('cocteles.create') }}" class="boton">Nuevo cóctel</a>
    </div>

    <table class="tabla">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Receta</th>
                <th class="num">Precio</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($cocteles as $coctel)
                <tr>
                    <td>{{ $coctel->nombre }}</td>
                    <td>
                        <ul class="receta">
                            @foreach ($coctel->productos as $producto)
                                <li>{{ $producto->pivot->cantidad_ml }} ml · {{ $producto->nombre }}</li>
                            @endforeach
                        </ul>
                    </td>
                    <td class="num">{{ number_format($coctel->precio, 2, ',', '.') }} €</td>
                    <td class="acciones">
                        <a href="{{ route('cocteles.edit', $coctel) }}" class="boton boton-secundario">Editar</a>
                        <form method="POST" action="{{ route('cocteles.destroy', $coctel) }}"
                              data-confirmar="¿Borrar el cóctel «{{ $coctel->nombre }}» y su receta?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="boton boton-peligro">Borrar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="vacio">Todavía no hay cócteles.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
