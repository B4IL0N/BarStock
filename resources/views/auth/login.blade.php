@extends('layouts.app')

@section('titulo', 'Iniciar sesión')

@section('contenido')
    <div class="tarjeta tarjeta-login">
        <h1>Bar Stock</h1>
        <p class="ayuda">Acceso para el encargado del bar.</p>

        <form method="POST" action="{{ route('login') }}" class="formulario">
            @csrf

            <div class="campo">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" autofocus>
                @error('email') <p class="error">{{ $message }}</p> @enderror
            </div>

            <div class="campo">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password">
                @error('password') <p class="error">{{ $message }}</p> @enderror
            </div>

            <label class="casilla">
                <input type="checkbox" name="recordar" value="1"> Recordarme
            </label>

            <button type="submit" class="boton">Entrar</button>
        </form>
    </div>
@endsection
