@extends('layouts.app')

@section('titulo', 'Nuevo cóctel')

@section('contenido')
    <h1>Nuevo cóctel</h1>

    <form method="POST" action="{{ route('cocteles.store') }}" class="formulario tarjeta" novalidate>
        @include('cocteles._form')
    </form>
@endsection
