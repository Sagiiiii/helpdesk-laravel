<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'descripcion',
        'prioridad',
        'estado',
        'user_id',
        'asignado_a',
    ];

    // Relación: ticket pertenece a un usuario (quien lo creó)
    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relación: ticket pertenece a un agente de soporte
    public function agente()
    {
        return $this->belongsTo(User::class, 'asignado_a');
    }
}
