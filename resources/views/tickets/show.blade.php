@extends('layouts.app')

@section('title', $ticket->title)

@section('content')
    <div class="page-head">
        <div>
            <h1>{{ $ticket->title }}</h1>
            <p class="muted">
                Solicitud #{{ $ticket->id }} · registrada {{ $ticket->created_at->diffForHumans() }}
            </p>
        </div>

        <div style="display:flex; gap:.5rem; flex-wrap:wrap">
            <a class="btn btn-outline" href="{{ route('tickets.index') }}">Volver</a>
            <a class="btn" href="{{ route('tickets.edit', $ticket) }}">Editar</a>
            <form method="POST" action="{{ route('tickets.destroy', $ticket) }}"
                  onsubmit="return confirm('¿Seguro que deseas eliminar esta solicitud?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Eliminar</button>
            </form>
        </div>
    </div>

    <div class="card">
        <dl class="detail-list">
            <div>
                <dt>Estado</dt>
                <dd><span class="badge status-{{ $ticket->status }}">{{ $ticket->statusLabel() }}</span></dd>
            </div>
            <div>
                <dt>Categoría</dt>
                <dd>{{ $ticket->categoryLabel() }}</dd>
            </div>
            <div>
                <dt>Prioridad</dt>
                <dd><span class="badge priority-{{ $ticket->priority }}">{{ $ticket->priorityLabel() }}</span></dd>
            </div>
            <div>
                <dt>Solicitante</dt>
                <dd>{{ $ticket->user->name }} &lt;{{ $ticket->user->email }}&gt;</dd>
            </div>
            <div>
                <dt>Última actualización</dt>
                <dd>{{ $ticket->updated_at->format('d/m/Y H:i') }}</dd>
            </div>
        </dl>

        <h2 style="margin-top:1.75rem">Descripción del problema</h2>
        <div class="description">{{ $ticket->description }}</div>
    </div>
@endsection
