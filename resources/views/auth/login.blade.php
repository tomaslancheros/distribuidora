@extends('layouts.app')

@section('titulo', 'Iniciar sesión - Distribuidora Tomás Lancheros')

@section('contenido')
<section class="login-contenedor">
    <div class="login-tarjeta">
        <div class="login-encabezado">
            <div class="logo">TL</div>
            <span class="categoria">Acceso administrativo</span>
            <h1>Bienvenido</h1>
            <p>Ingresa tus credenciales para continuar al panel.</p>
        </div>

        <form method="POST" action="{{ route('login.authenticate') }}" class="login-formulario">
            @csrf

            <label for="email">Correo electrónico</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   autocomplete="username" required autofocus>
            @error('email')
                <span class="login-error">{{ $message }}</span>
            @enderror

            <label for="password">Contraseña</label>
            <input id="password" type="password" name="password"
                   autocomplete="current-password" required>
            @error('password')
                <span class="login-error">{{ $message }}</span>
            @enderror

            <label class="login-recordar" for="remember">
                <input id="remember" type="checkbox" name="remember" value="1">
                Mantener la sesión iniciada
            </label>

            <button type="submit" class="btn login-boton">Iniciar sesión</button>
        </form>

        <a class="login-volver" href="{{ route('register') }}">¿No tienes cuenta? Regístrate</a>
        <a class="login-volver" href="{{ route('inicio') }}">Volver al catálogo</a>
    </div>
</section>
@endsection
