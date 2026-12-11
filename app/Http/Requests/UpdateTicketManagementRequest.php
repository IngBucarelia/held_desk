<?php

namespace App\Http\Requests;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTicketManagementRequest extends FormRequest
{
    public function authorize(): bool
    {
        $ticket = $this->route('ticket');

        return $ticket instanceof Ticket
            && ($this->user()?->can('manage', $ticket) ?? false);
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(TicketStatus::class)],
            'priority' => ['required', Rule::enum(TicketPriority::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Selecciona un estado para el ticket.',
            'status.enum' => 'El estado seleccionado no es válido.',
            'priority.required' => 'Selecciona una prioridad para el ticket.',
            'priority.enum' => 'La prioridad seleccionada no es válida.',
        ];
    }

    public function attributes(): array
    {
        return [
            'status' => 'estado',
            'priority' => 'prioridad',
        ];
    }
}
