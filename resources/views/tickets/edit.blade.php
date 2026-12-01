@extends('layouts.app')

@section('title', 'Editar solicitud')

@section('content')
    <div class="page-head">
        <div>
            <h1>Editar solicitud</h1>
            <p class="muted">Actualiza la información de tu requerimiento.</p>
        </div>
        <a class="btn btn-outline" href="{{ route('tickets.show', $ticket) }}">Volver al detalle</a>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('tickets.update', $ticket) }}">
            @csrf
            @method('PUT')
            @include('tickets._form', ['ticket' => $ticket])

            <div style="display:flex; gap:.6rem; flex-wrap:wrap">
                <button type="submit" class="btn btn-primary">Guardar cambios</button>
                <a class="btn btn-outline" href="{{ route('tickets.show', $ticket) }}">Cancelar</a>
            </div>
        </form>
    </div>
@endsection
