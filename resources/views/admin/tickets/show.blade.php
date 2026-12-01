@extends('layouts.app')

@section('title', 'Gestionar solicitud #' . $ticket->id)

@section('content')
    <div class="page-head">
        <div>
            <h1>{{ $ticket->title }}</h1>
            <p class="muted">
                Solicitud #{{ $ticket->id }} · {{ $ticket->created_at->format('d/m/Y H:i') }}
            </p>
        </div>
        <a class="btn btn-outline" href="{{ route('admin.tickets.index') }}">Volver al panel</a>
    </div>

    <div class="grid-2">
        <div class="card">
            <h2>Detalle</h2>
            <dl class="detail-list">
                <div>
                    <dt>Estado actual</dt>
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
                    <dt>Última actualización</dt>
                    <dd>{{ $ticket->updated_at->format('d/m/Y H:i') }}</dd>
                </div>
            </dl>

            <h2 style="margin-top:1.5rem">Descripción</h2>
            <div class="description">{{ $ticket->description }}</div>
        </div>

        <div>
            <div class="card">
                <h2>Solicitante</h2>
                <dl class="detail-list">
                    <div><dt>Nombre</dt><dd>{{ $ticket->user->name }}</dd></div>
                    <div><dt>Correo</dt><dd>{{ $ticket->user->email }}</dd></div>
                    <div><dt>Rol</dt><dd>{{ $ticket->user->role === 'admin' ? 'Administrador' : 'Usuario' }}</dd></div>
                    <div><dt>Registrado</dt><dd>{{ $ticket->user->created_at->format('d/m/Y') }}</dd></div>
                </dl>
            </div>

            <div class="card">
                <h2>Cambiar estado</h2>
                <form method="POST" action="{{ route('admin.tickets.status', $ticket) }}">
                    @csrf
                    @method('PATCH')

                    <div class="field">
                        <label for="status">Nuevo estado</label>
                        <select id="status" name="status">
                            @foreach (App\Models\SupportTicket::STATUSES as $key => $label)
                                <option value="{{ $key }}" @selected($ticket->status === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('status')
                            <p class="error">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Actualizar estado</button>
                </form>
            </div>
        </div>
    </div>
@endsection
