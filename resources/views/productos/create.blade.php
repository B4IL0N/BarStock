@extends('layouts.app')

@section('titulo', 'Nuevo producto')

@section('contenido')
    <h1>Nuevo producto</h1>

    <form method="POST" action="{{ route('productos.store') }}" class="formulario tarjeta" novalidate>
        @include('productos._form')
    </form>
@endsection
