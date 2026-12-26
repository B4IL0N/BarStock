@extends('layouts.app')

@section('titulo', 'Editar producto')

@section('contenido')
    <h1>Editar producto</h1>

    <form method="POST" action="{{ route('productos.update', $producto) }}" class="formulario tarjeta" novalidate>
        @method('PUT')
        @include('productos._form')
    </form>
@endsection
