@extends('layouts.app')

@section('titulo', 'Nueva categoría')

@section('contenido')
    <h1>Nueva categoría</h1>

    <form method="POST" action="{{ route('categorias.store') }}" class="formulario tarjeta" novalidate>
        @include('categorias._form')
    </form>
@endsection
