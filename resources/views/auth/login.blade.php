@extends('layouts.guest')

@section('title', 'Iniciar sesión')

@section('content')
    <h1>Iniciar sesión</h1>
    <p class="muted">Accede para consultar y gestionar tus solicitudes.</p>

    <form method="POST" action="{{ route('login') }}" novalidate>
        @csrf

        <div class="field">
            <label for="email">Correo electrónico</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   autocomplete="username" required autofocus>
            @error('email')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="password">Contraseña</label>
            <input id="password" type="password" name="password"
                   autocomplete="current-password" required>
            @error('password')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <label class="checkbox">
            <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
            Recordarme
        </label>

        <button type="submit" class="btn btn-primary btn-block">Entrar</button>
    </form>

    <p class="center small muted" style="margin-top:1.25rem">
        ¿No tienes cuenta? <a href="{{ route('register') }}">Regístrate</a>
    </p>
@endsection
