@extends('layouts.app')

@section('titulo', 'Editar cóctel')

@section('contenido')
    <h1>Editar cóctel</h1>

    <form method="POST" action="{{ route('cocteles.update', $coctel) }}" class="formulario tarjeta" novalidate>
        @method('PUT')
        @include('cocteles._form')
    </form>
@endsection
