<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sistema de Soporte') · {{ config('app.name', 'Soporte Técnico') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="{{ route('home') }}">Soporte<span>Técnico</span></a>

            @auth
                <nav class="nav">
                    <a href="{{ route('tickets.index') }}" class="{{ request()->routeIs('tickets.*') ? 'active' : '' }}">Mis solicitudes</a>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.tickets.index') }}" class="{{ request()->routeIs('admin.*') ? 'active' : '' }}">Panel administrativo</a>
                    @endif
                </nav>

                <div class="userbox">
                    <span class="user-name">{{ auth()->user()->name }}</span>
                    <span class="role-badge">{{ auth()->user()->isAdmin() ? 'Administrador' : 'Usuario' }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-ghost btn-sm">Cerrar sesión</button>
                    </form>
                </div>
            @else
                <div class="userbox">
                    <a class="btn btn-ghost btn-sm" href="{{ route('login') }}">Iniciar sesión</a>
                    <a class="btn btn-primary btn-sm" href="{{ route('register') }}">Registrarse</a>
                </div>
            @endauth
        </div>
    </header>

    <main class="container">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="footer">
        Sistema de Gestión de Solicitudes de Soporte Técnico · Laravel
    </footer>
</body>
</html>
