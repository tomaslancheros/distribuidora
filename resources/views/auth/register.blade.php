@extends('layouts.app')

@section('titulo', 'Crear cuenta - Distribuidora Tomás Lancheros')

@section('contenido')
<section class="login-contenedor">
    <div class="login-tarjeta">
        <div class="login-encabezado">
            <div class="logo">TL</div>
            <span class="categoria">Registro de cliente</span>
            <h1>Crear cuenta</h1>
            <p>Regístrate para acceder a tu cuenta de cliente.</p>
        </div>

        <form method="POST" action="{{ route('register.store') }}" class="login-formulario">
            @csrf

            <label for="name">Nombre completo</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}"
                   autocomplete="name" required autofocus>
            @error('name')
                <span class="login-error">{{ $message }}</span>
            @enderror

            <label for="email">Correo electrónico</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   autocomplete="email" required>
            @error('email')
                <span class="login-error">{{ $message }}</span>
            @enderror

            <label for="password">Contraseña</label>
            <input id="password" type="password" name="password"
                   autocomplete="new-password" required>
            @error('password')
                <span class="login-error">{{ $message }}</span>
            @enderror

            <label for="password_confirmation">Confirmar contraseña</label>
            <input id="password_confirmation" type="password" name="password_confirmation"
                   autocomplete="new-password" required>

            <button type="submit" class="btn login-boton">Crear cuenta</button>
        </form>

        <a class="login-volver" href="{{ route('login') }}">Ya tengo una cuenta</a>
    </div>
</section>
@endsection
