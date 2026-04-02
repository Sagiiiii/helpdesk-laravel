<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HelpDesk TI — @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .sidebar { min-height: 100vh; background: #2d3748; }
        .sidebar a { color: #a0aec0; text-decoration: none; display: block; padding: 10px 20px; }
        .sidebar a:hover { background: #4a5568; color: white; }
        .badge-abierto     { background: #48bb78; color: white; }
        .badge-en_progreso { background: #ed8936; color: white; }
        .badge-resuelto    { background: #4299e1; color: white; }
        .badge-cerrado     { background: #718096; color: white; }
    </style>
</head>
<body class="bg-light">
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar p-0">
            <div class="p-3 text-white fw-bold border-bottom border-secondary">
                🎫 HelpDesk TI
            </div>
            <a href="{{ route('dashboard') }}">📊 Dashboard</a>
            <a href="{{ route('tickets.index') }}">🎫 Tickets</a>
            <a href="{{ route('tickets.create') }}">➕ Nuevo Ticket</a>
            @if(auth()->user()->hasRole('admin'))
                <a href="{{ route('admin.usuarios') }}">👥 Usuarios</a>
            @endif
            <hr class="border-secondary">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-link" style="color:#a0aec0; padding: 10px 20px;">
                    🚪 Cerrar sesión
                </button>
            </form>
        </div>

        <!-- Contenido principal -->
        <div class="col-md-10 p-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @yield('content')
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
