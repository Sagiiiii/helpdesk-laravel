<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titulo'      => 'required|string|max:255',
            'descripcion' => 'required|string',
            'prioridad'   => 'in:baja,media,alta',
        ];
    }

    public function messages(): array
    {
        return [
            'titulo.required'      => 'El título es obligatorio',
            'descripcion.required' => 'La descripción es obligatoria',
            'prioridad.in'         => 'La prioridad debe ser baja, media o alta',
        ];
    }
}
