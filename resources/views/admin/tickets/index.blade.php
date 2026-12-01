@extends('layouts.app')

@section('title', 'Panel administrativo')

@section('content')
    <div class="page-head">
        <div>
            <h1>Panel administrativo</h1>
            <p class="muted">Todas las solicitudes registradas en el sistema.</p>
        </div>
    </div>

    <div class="stats">
        @foreach ($summary as $item)
            <div class="stat {{ $item['key'] === 'pendiente' ? 'pending' : ($item['key'] === 'en_proceso' ? 'progress' : 'resolved') }}">
                <div class="stat-label">{{ $item['label'] }}</div>
                <div class="stat-value">{{ $item['total'] }}</div>
            </div>
        @endforeach
        <div class="stat total">
            <div class="stat-label">Total</div>
            <div class="stat-value">{{ $total }}</div>
        </div>
    </div>

    <div class="card">
        <form method="GET" action="{{ route('admin.tickets.index') }}" class="filter-bar" style="margin-bottom:1.25rem">
            <div class="field">
                <label for="status">Filtrar por estado</label>
                <select id="status" name="status">
                    <option value="">Todos los estados</option>
                    @foreach (App\Models\SupportTicket::STATUSES as $key => $label)
                        <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Aplicar filtro</button>
            @if ($status)
                <a class="btn btn-outline" href="{{ route('admin.tickets.index') }}">Limpiar</a>
            @endif
        </form>

        @if ($tickets->isEmpty())
            <div class="empty">
                <h2>Sin solicitudes</h2>
                <p>No hay registros que coincidan con el filtro seleccionado.</p>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th class="col-optional">#</th>
                            <th>Solicitud</th>
                            <th class="col-optional">Solicitante</th>
                            <th>Prioridad</th>
                            <th>Estado</th>
                            <th class="col-optional">Fecha</th>
                            <th class="actions">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tickets as $ticket)
                            <tr>
                                <td class="small muted col-optional">{{ $ticket->id }}</td>
                                <td>
                                    <a class="cell-title" href="{{ route('admin.tickets.show', $ticket) }}">{{ $ticket->title }}</a>
                                    <span class="cell-sub">{{ $ticket->categoryLabel() }}</span>
                                </td>
                                <td class="col-optional">
                                    <span class="cell-title">{{ $ticket->user->name }}</span>
                                    <span class="cell-sub">{{ $ticket->user->email }}</span>
                                </td>
                                <td><span class="badge priority-{{ $ticket->priority }}">{{ $ticket->priorityLabel() }}</span></td>
                                <td><span class="badge status-{{ $ticket->status }}">{{ $ticket->statusLabel() }}</span></td>
                                <td class="small muted col-optional">{{ $ticket->created_at->format('d/m/Y') }}</td>
                                <td class="actions">
                                    <a class="btn btn-sm btn-outline" href="{{ route('admin.tickets.show', $ticket) }}">Gestionar</a>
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
