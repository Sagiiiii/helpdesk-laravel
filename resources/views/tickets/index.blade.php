@extends('layouts.helpdesk')
@section('title', 'Tickets')
@section('content')


<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>🎫 Tickets</h2>
    <a href="{{ route('tickets.create') }}" class="btn btn-primary">+ Nuevo Ticket</a>
</div>

<!-- Filtros -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <select name="estado" class="form-select" onchange="this.form.submit()">
                    <option value="">Todos los estados</option>
                    <option value="abierto"     {{ request('estado') == 'abierto'     ? 'selected' : '' }}>Abierto</option>
                    <option value="en_progreso" {{ request('estado') == 'en_progreso' ? 'selected' : '' }}>En Progreso</option>
                    <option value="resuelto"    {{ request('estado') == 'resuelto'    ? 'selected' : '' }}>Resuelto</option>
                    <option value="cerrado"     {{ request('estado') == 'cerrado'     ? 'selected' : '' }}>Cerrado</option>
                </select>
            </div>
            <div class="col-md-4">
                <select name="prioridad" class="form-select" onchange="this.form.submit()">
                    <option value="">Todas las prioridades</option>
                    <option value="alta"  {{ request('prioridad') == 'alta'  ? 'selected' : '' }}>Alta</option>
                    <option value="media" {{ request('prioridad') == 'media' ? 'selected' : '' }}>Media</option>
                    <option value="baja"  {{ request('prioridad') == 'baja'  ? 'selected' : '' }}>Baja</option>
                </select>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th><th>Título</th><th>Prioridad</th>
                    <th>Estado</th><th>Asignado a</th><th>Fecha</th><th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($tickets as $ticket)
                <tr>
                    <td>{{ $ticket->id }}</td>
                    <td>{{ $ticket->titulo }}</td>
                    <td>
                        <span class="badge bg-{{ $ticket->prioridad === 'alta' ? 'danger' : ($ticket->prioridad === 'media' ? 'warning' : 'secondary') }}">
                            {{ ucfirst($ticket->prioridad) }}
                        </span>
                    </td>
                    <td>
                        <span class="badge badge-{{ $ticket->estado }}">
                            {{ ucfirst(str_replace('_', ' ', $ticket->estado)) }}
                        </span>
                    </td>
                    <td>{{ $ticket->agente->name ?? 'Sin asignar' }}</td>
                    <td>{{ $ticket->created_at->diffForHumans() }}</td>
                    <td>
                        <a href="{{ route('tickets.show', $ticket->id) }}" class="btn btn-sm btn-outline-primary">Ver</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No hay tickets</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
