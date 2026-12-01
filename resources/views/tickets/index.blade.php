@extends('layouts.app')

@section('title', 'Mis solicitudes')

@section('content')
    <div class="page-head">
        <div>
            <h1>Mis solicitudes</h1>
            <p class="muted">Solicitudes de soporte registradas por {{ auth()->user()->name }}.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('tickets.create') }}">+ Nueva solicitud</a>
    </div>

    <div class="card">
        @if ($tickets->isEmpty())
            <div class="empty">
                <h2>Aún no tienes solicitudes</h2>
                <p>Cuando reportes un problema aparecerá en esta lista.</p>
                <a class="btn btn-primary" href="{{ route('tickets.create') }}">Registrar la primera</a>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Solicitud</th>
                            <th class="col-optional">Categoría</th>
                            <th>Prioridad</th>
                            <th>Estado</th>
                            <th class="col-optional">Registrada</th>
                            <th class="actions">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tickets as $ticket)
                            <tr>
                                <td>
                                    <a class="cell-title" href="{{ route('tickets.show', $ticket) }}">{{ $ticket->title }}</a>
                                    <span class="cell-sub">{{ Str::limit($ticket->description, 70) }}</span>
                                </td>
                                <td class="col-optional">{{ $ticket->categoryLabel() }}</td>
                                <td><span class="badge priority-{{ $ticket->priority }}">{{ $ticket->priorityLabel() }}</span></td>
                                <td><span class="badge status-{{ $ticket->status }}">{{ $ticket->statusLabel() }}</span></td>
                                <td class="small muted col-optional">{{ $ticket->created_at->format('d/m/Y') }}</td>
                                <td class="actions">
                                    <a class="btn btn-sm btn-outline" href="{{ route('tickets.show', $ticket) }}">Ver</a>
                                    <a class="btn btn-sm" href="{{ route('tickets.edit', $ticket) }}">Editar</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $tickets->links('components.pagination') }}
        @endif
    </div>
@endsection
