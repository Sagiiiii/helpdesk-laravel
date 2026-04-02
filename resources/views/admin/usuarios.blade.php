@extends('layouts.helpdesk')
@extends('layouts.helpdesk')
@section('title', 'Usuarios')
@section('content')
<h2 class="mb-4">👥 Usuarios del sistema</h2>
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>#</th><th>Nombre</th><th>Email</th><th>Rol</th><th>Registro</th></tr>
            </thead>
            <tbody>
                @foreach($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario->id }}</td>
                    <td>{{ $usuario->name }}</td>
                    <td>{{ $usuario->email }}</td>
                    <td>
                        <span class="badge bg-{{ $usuario->hasRole('admin') ? 'danger' : ($usuario->hasRole('soporte') ? 'warning' : 'primary') }}">
                            {{ $usuario->roles->first()->name ?? 'sin rol' }}
                        </span>
                    </td>
                    <td>{{ $usuario->created_at->diffForHumans() }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
