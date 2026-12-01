<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Acceso') · {{ config('app.name', 'Soporte Técnico') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="{{ route('home') }}">Soporte<span>Técnico</span></a>
        </div>
    </header>

    <main class="container narrow">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            @yield('content')
        </div>
    </main>

    <footer class="footer">
        Sistema de Gestión de Solicitudes de Soporte Técnico · Laravel
    </footer>
</body>
</html>
