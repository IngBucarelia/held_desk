<?php

namespace App\Http\Requests;

use App\Models\Ticket;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTicketCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $ticket = $this->route('ticket');

        return $ticket instanceof Ticket
            && ($this->user()?->can('comment', $ticket) ?? false);
    }

    /**
     * Un colaborador jamás puede publicar notas internas, aunque manipule
     * el formulario o envíe is_internal=1 manualmente.
     */
    protected function prepareForValidation(): void
    {
        if (! $this->user()?->isAdmin() && ! $this->user()?->hasRole('soporte_tecnico')) {
            $this->merge(['is_internal' => false]);
        }
    }

    public function rules(): array
    {
        return [
            'body' => [
                Rule::requiredIf(fn () => ! $this->hasFile('attachments')),
                'nullable',
                'string',
                'min:2',
                'max:5000',
            ],
            'is_internal' => ['sometimes', 'boolean'],
            'attachments' => ['nullable', 'array', 'max:5'],
            'attachments.*' => [
                'file',
                'max:5120',
                'mimes:jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx,txt,zip',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'body.required' => 'Escribe un comentario o adjunta al menos un archivo.',
            'body.string' => 'El comentario debe ser texto válido.',
            'body.min' => 'El comentario debe tener al menos 2 caracteres.',
            'body.max' => 'El comentario no puede superar los 5000 caracteres.',
            'is_internal.boolean' => 'El valor de la nota interna no es válido.',
            'attachments.array' => 'Los adjuntos no tienen un formato válido.',
            'attachments.max' => 'Puedes adjuntar como máximo 5 archivos por comentario.',
            'attachments.*.file' => 'Cada adjunto debe ser un archivo válido.',
            'attachments.*.max' => 'Cada adjunto no puede superar los 5 MB.',
            'attachments.*.mimes' => 'Solo se permiten archivos jpg, jpeg, png, webp, pdf, doc, docx, xls, xlsx, txt o zip.',
        ];
    }

    public function attributes(): array
    {
        return [
            'body' => 'comentario',
            'is_internal' => 'nota interna',
            'attachments' => 'adjuntos',
            'attachments.*' => 'adjunto',
        ];
    }
}
