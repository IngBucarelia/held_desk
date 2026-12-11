<?php

namespace App\Http\Requests;

use App\Enums\TicketPriority;
use App\Models\Ticket;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Ticket::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where('is_active', true),
            ],
            'priority' => ['required', Rule::enum(TicketPriority::class)],
            'description' => ['required', 'string', 'min:10'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'El título del ticket es obligatorio.',
            'title.string' => 'El título debe ser texto válido.',
            'title.max' => 'El título no puede superar los 150 caracteres.',
            'category_id.required' => 'Debes seleccionar una categoría.',
            'category_id.exists' => 'La categoría seleccionada no existe o no está activa.',
            'priority.required' => 'La prioridad es obligatoria.',
            'priority.enum' => 'La prioridad seleccionada no es válida.',
            'description.required' => 'La descripción es obligatoria.',
            'description.string' => 'La descripción debe ser texto válido.',
            'description.min' => 'La descripción debe tener al menos 10 caracteres.',
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'título',
            'category_id' => 'categoría',
            'priority' => 'prioridad',
            'description' => 'descripción',
        ];
    }
}
