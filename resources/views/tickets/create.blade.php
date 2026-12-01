@extends('layouts.app')

@section('title', 'Nueva solicitud')

@section('content')
    <div class="page-head">
        <div>
            <h1>Nueva solicitud</h1>
            <p class="muted">Describe el problema con el mayor detalle posible.</p>
        </div>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('tickets.store') }}">
            @csrf
            @include('tickets._form', ['ticket' => $ticket])

            <div style="display:flex; gap:.6rem; flex-wrap:wrap">
                <button type="submit" class="btn btn-primary">Registrar solicitud</button>
                <a class="btn btn-outline" href="{{ route('tickets.index') }}">Cancelar</a>
            </div>
        </form>
    </div>
@endsection
