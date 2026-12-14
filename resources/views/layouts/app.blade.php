<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Distribuidora Tomás Lancheros')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    <header class="navbar">
        <a href="{{ route('inicio') }}" class="marca">
            <div class="logo">TL</div>
            <div class="marca-texto">
                <strong>Distribuidora Tomás Lancheros</strong>
                <span>Repuestos Bajaj NS 200</span>
            </div>
        </a>

        <nav class="nav-links">
            <a href="{{ route('inicio') }}" class="activo">Catálogo</a>
            @auth
                @if (auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}">Panel administrativo</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-cerrar-sesion">Cerrar sesión</button>
                </form>
            @else
                <a href="{{ route('login') }}">Iniciar sesión</a>
            @endauth
        </nav>
    </header>

    <main class="contenedor">
        @yield('contenido')
    </main>

    <footer class="pie">
        © {{ date('Y') }} Distribuidora Tomás Lancheros · Precios en pesos colombianos (COP)
    </footer>

</body>
</html>
