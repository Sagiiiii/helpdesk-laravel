<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TicketRequest;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    // GET /api/tickets — listar tickets
    public function index()
    {
        $user = auth('api')->user();

        // Admin y soporte ven todos los tickets
        if ($user->hasRole('admin') || $user->hasRole('soporte')) {
            $tickets = Ticket::with(['usuario', 'agente'])->latest()->get();
        } else {
            // Usuario normal solo ve sus propios tickets
            $tickets = Ticket::with(['usuario', 'agente'])
                ->where('user_id', $user->id)
                ->latest()
                ->get();
        }

        return response()->json($tickets);
    }

    // POST /api/tickets — crear ticket
    public function store(TicketRequest $request)
    {
        $ticket = Ticket::create([
            'titulo'      => $request->titulo,
            'descripcion' => $request->descripcion,
            'prioridad'   => $request->prioridad ?? 'media',
            'estado'      => 'abierto',
            'user_id'     => auth('api')->id(),
        ]);

        return response()->json([
            'message' => 'Ticket creado correctamente',
            'ticket'  => $ticket->load('usuario'),
        ], 201);
    }

    // GET /api/tickets/{id} — ver un ticket
    public function show($id)
    {
        $ticket = Ticket::with(['usuario', 'agente'])->findOrFail($id);
        $user   = auth('api')->user();

        // Usuario solo puede ver sus propios tickets
        if ($user->hasRole('usuario') && $ticket->user_id !== $user->id) {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        return response()->json($ticket);
    }

    // PUT /api/tickets/{id} — actualizar ticket
    public function update(Request $request, $id)
    {
        $ticket = Ticket::findOrFail($id);
        $user   = auth('api')->user();

        // Solo admin o soporte pueden actualizar estado y asignación
        if ($user->hasRole('usuario') && $ticket->user_id !== $user->id) {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        $ticket->update($request->only([
            'titulo', 'descripcion', 'prioridad', 'estado', 'asignado_a'
        ]));

        return response()->json([
            'message' => 'Ticket actualizado',
            'ticket'  => $ticket->load(['usuario', 'agente']),
        ]);
    }

    // DELETE /api/tickets/{id} — eliminar ticket
    public function destroy($id)
    {
        $user   = auth('api')->user();
        $ticket = Ticket::findOrFail($id);

        // Solo admin puede eliminar
        if (!$user->hasRole('admin')) {
            return response()->json(['error' => 'Solo el admin puede eliminar tickets'], 403);
        }

        $ticket->delete();

        return response()->json(['message' => 'Ticket eliminado']);
    }
}
