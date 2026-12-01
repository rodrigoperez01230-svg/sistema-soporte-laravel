@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
    <section class="hero">
        <h1>Gestión de solicitudes de soporte técnico</h1>
        <p>
            Plataforma para estudiantes y docentes: registra tus incidencias de hardware,
            software o red y da seguimiento a cada caso hasta su resolución.
        </p>

        <div class="hero-actions">
            @auth
                <a class="btn btn-primary" href="{{ route('tickets.index') }}">Ir a mis solicitudes</a>
                @if (auth()->user()->isAdmin())
                    <a class="btn btn-outline" href="{{ route('admin.tickets.index') }}">Panel administrativo</a>
                @endif
            @else
                <a class="btn btn-primary" href="{{ route('login') }}">Iniciar sesión</a>
                <a class="btn btn-outline" href="{{ route('register') }}">Crear cuenta</a>
            @endauth
        </div>

        <div class="grid-2 features">
            <div class="feature">
                <h3>Registro con seguimiento</h3>
                <p>Cada solicitud guarda título, descripción, categoría, prioridad y estado.</p>
            </div>
            <div class="feature">
                <h3>Acceso privado</h3>
                <p>Solo el propietario puede editar o eliminar su solicitud; el administrador supervisa el resto.</p>
            </div>
            <div class="feature">
                <h3>Panel administrativo</h3>
                <p>Filtra por estado, consulta el autor de cada caso y actualiza su avance.</p>
            </div>
        </div>
    </section>
@endsection
