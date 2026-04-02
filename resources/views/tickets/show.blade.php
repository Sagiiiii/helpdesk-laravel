@extends('layouts.helpdesk')
@extends('layouts.helpdesk')
@section('title', 'Ticket #' . $ticket->id)
@section('content')

<div class="row">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white d-flex justify-content-between">
                <h5 class="mb-0">Ticket #{{ $ticket->id }}</h5>
                <span class="badge badge-{{ $ticket->estado }} fs-6">
                    {{ ucfirst(str_replace('_', ' ', $ticket->estado)) }}
                </span>
            </div>
            <div class="card-body">
                <h4>{{ $ticket->titulo }}</h4>
                <p class="text-muted">{{ $ticket->descripcion }}</p>
                <hr>
                <div class="row text-sm">
                    <div class="col-md-4">
                        <strong>Prioridad:</strong>
                        <span class="badge bg-{{ $ticket->prioridad === 'alta' ? 'danger' : ($ticket->prioridad === 'media' ? 'warning' : 'secondary') }}">
                            {{ ucfirst($ticket->prioridad) }}
                        </span>
                    </div>
                    <div class="col-md-4">
                        <strong>Creado por:</strong> {{ $ticket->usuario->name }}
                    </div>
                    <div class="col-md-4">
                        <strong>Asignado a:</strong> {{ $ticket->agente->name ?? 'Sin asignar' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Panel de acciones (solo admin/soporte) -->
    @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('soporte'))
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white"><h6 class="mb-0">⚙️ Gestionar Ticket</h6></div>
            <div class="card-body">
                <form method="POST" action="{{ route('tickets.update', $ticket->id) }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Estado</label>
                        <select name="estado" class="form-select">
                            <option value="abierto"     {{ $ticket->estado == 'abierto'     ? 'selected' : '' }}>Abierto</option>
                            <option value="en_progreso" {{ $ticket->estado == 'en_progreso' ? 'selected' : '' }}>En Progreso</option>
                            <option value="resuelto"    {{ $ticket->estado == 'resuelto'    ? 'selected' : '' }}>Resuelto</option>
                            <option value="cerrado"     {{ $ticket->estado == 'cerrado'     ? 'selected' : '' }}>Cerrado</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Asignar a</label>
                        <select name="asignado_a" class="form-select">
                            <option value="">Sin asignar</option>
                            @foreach($agentes as $agente)
                            <option value="{{ $agente->id }}" {{ $ticket->asignado_a == $agente->id ? 'selected' : '' }}>
                                {{ $agente->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Actualizar</button>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
