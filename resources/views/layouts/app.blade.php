<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo') · Bar Stock</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    @auth
        <header class="cabecera">
            <a href="{{ route('productos.index') }}" class="marca">Bar Stock</a>
            <nav class="menu">
                <a href="{{ route('productos.index') }}" @class(['activo' => request()->routeIs('productos.*')])>Productos</a>
                <a href="{{ route('categorias.index') }}" @class(['activo' => request()->routeIs('categorias.*')])>Categorías</a>
                <a href="{{ route('cocteles.index') }}" @class(['activo' => request()->routeIs('cocteles.*')])>Cócteles</a>
            </nav>
            <form method="POST" action="{{ route('logout') }}" class="sesion">
                @csrf
                <span>{{ auth()->user()->name }}</span>
                <button type="submit" class="boton boton-secundario">Cerrar sesión</button>
            </form>
        </header>
    @endauth

    <main class="contenido">
        @if (session('ok'))
            <div class="aviso aviso-ok">{{ session('ok') }}</div>
        @endif
        @if (session('error'))
            <div class="aviso aviso-error">{{ session('error') }}</div>
        @endif

        @yield('contenido')
    </main>

    <script>
        document.querySelectorAll('form[data-confirmar]').forEach(function (formulario) {
            formulario.addEventListener('submit', function (evento) {
                if (!confirm(formulario.dataset.confirmar)) {
                    evento.preventDefault();
                }
            });
        });
    </script>
</body>
</html>
