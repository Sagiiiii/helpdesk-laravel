<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\User;
use App\Http\Requests\TicketRequest;
use Illuminate\Http\Request;

class WebTicketController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();

        $query = $user->hasRole('usuario')
            ? Ticket::where('user_id', $user->id)
            : Ticket::query();

        $stats = [
            'abiertos'    => (clone $query)->where('estado', 'abierto')->count(),
            'en_progreso' => (clone $query)->where('estado', 'en_progreso')->count(),
            'resueltos'   => (clone $query)->where('estado', 'resuelto')->count(),
            'cerrados'    => (clone $query)->where('estado', 'cerrado')->count(),
        ];

        $tickets = (clone $query)->with('usuario')->latest()->take(10)->get();

        return view('dashboard', compact('stats', 'tickets'));
    }

    public function index(Request $request)
    {
        $user  = auth()->user();
        $query = $user->hasRole('usuario')
            ? Ticket::where('user_id', $user->id)
            : Ticket::query();

        if ($request->estado)    $query->where('estado', $request->estado);
        if ($request->prioridad) $query->where('prioridad', $request->prioridad);

        $tickets = $query->with(['usuario', 'agente'])->latest()->get();

        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        return view('tickets.create');
    }

    public function store(TicketRequest $request)
    {
        Ticket::create([
            'titulo'      => $request->titulo,
            'descripcion' => $request->descripcion,
            'prioridad'   => $request->prioridad ?? 'media',
            'estado'      => 'abierto',
            'user_id'     => auth()->id(),
        ]);

        return redirect()->route('tickets.index')
                            ->with('success', 'Ticket creado correctamente');
    }

    public function show($id)
    {
        $ticket  = Ticket::with(['usuario', 'agente'])->findOrFail($id);
        $agentes = User::role(['admin', 'soporte'])->get();

        return view('tickets.show', compact('ticket', 'agentes'));
    }

    public function update(Request $request, $id)
    {
        $ticket = Ticket::findOrFail($id);
        $ticket->update($request->only(['estado', 'asignado_a']));

        return redirect()->route('tickets.show', $id)
                            ->with('success', 'Ticket actualizado');
    }
}
