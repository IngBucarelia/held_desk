<?php

namespace App\Http\Requests;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateTicketAssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $ticket = $this->route('ticket');

        return $ticket instanceof Ticket
            && ($this->user()?->can('reassign', $ticket) ?? false);
    }

    public function rules(): array
    {
        return [
            'assigned_to' => [
                $this->user()?->isAdmin() ? 'nullable' : 'required',
                'integer',
                'exists:users,id',
            ],
        ];
    }

    /**
     * Valida el rol y el estado del agente seleccionado.
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->has('assigned_to')) {
                    return;
                }

                $assignedTo = $this->input('assigned_to');

                if ($assignedTo === null || $assignedTo === '') {
                    return;
                }

                $agent = User::with('role')->find($assignedTo);

                if (! $agent || ! $agent->is_active) {
                    $validator->errors()->add('assigned_to', 'El agente seleccionado no está activo.');

                    return;
                }

                if (! $agent->isAdmin() && ! $agent->hasRole('soporte_tecnico')) {
                    $validator->errors()->add('assigned_to', 'El usuario seleccionado debe ser soporte o administrador.');

                    return;
                }

                if (! $this->user()?->isAdmin() && ! $agent->hasRole('soporte_tecnico')) {
                    $validator->errors()->add('assigned_to', 'Solo puedes reasignar tickets a un agente de soporte.');
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'assigned_to.required' => 'Debes seleccionar un agente de soporte.',
            'assigned_to.integer' => 'El agente seleccionado no es válido.',
            'assigned_to.exists' => 'El agente seleccionado no existe.',
        ];
    }

    public function attributes(): array
    {
        return [
            'assigned_to' => 'agente asignado',
        ];
    }
}
