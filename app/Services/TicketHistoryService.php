<?php

namespace App\Services;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\User;

class TicketHistoryService
{
    /**
     * Captura los valores auditables antes de modificar el ticket.
     *
     * @return array<string, mixed>
     */
    public function snapshot(Ticket $ticket): array
    {
        $ticket->loadMissing(['assignee', 'category']);

        return [
            'status' => $ticket->status?->value,
            'priority' => $ticket->priority?->value,
            'assigned_to' => $ticket->assigned_to,
            'category_id' => $ticket->category_id,
            'assignee_name' => $ticket->assignee?->name ?? 'Sin asignar',
            'category_name' => $ticket->category?->name ?? 'Sin categoría',
        ];
    }

    /**
     * Registra el evento inicial del ticket.
     */
    public function recordCreation(Ticket $ticket, User $actor): void
    {
        $ticket->histories()->create([
            'user_id' => $actor->id,
            'field' => 'created',
            'old_value' => null,
            'new_value' => $ticket->status?->label() ?? '—',
        ]);
    }

    /**
     * Registra únicamente los campos que realmente cambiaron.
     *
     * @param  array<string, mixed>  $before
     */
    public function recordChanges(Ticket $ticket, User $actor, array $before): void
    {
        // Fuerza la recarga de las relaciones para obtener los nombres nuevos.
        $ticket->load(['assignee', 'category']);

        $after = $this->snapshot($ticket);

        $this->storeChange(
            $ticket,
            $actor,
            'status',
            $this->statusLabel($before['status']),
            $this->statusLabel($after['status']),
            $before['status'] !== $after['status']
        );

        $this->storeChange(
            $ticket,
            $actor,
            'priority',
            $this->priorityLabel($before['priority']),
            $this->priorityLabel($after['priority']),
            $before['priority'] !== $after['priority']
        );

        $this->storeChange(
            $ticket,
            $actor,
            'assigned_to',
            $before['assignee_name'],
            $after['assignee_name'],
            (string) ($before['assigned_to'] ?? '') !== (string) ($after['assigned_to'] ?? '')
        );

        $this->storeChange(
            $ticket,
            $actor,
            'category_id',
            $before['category_name'],
            $after['category_name'],
            (string) ($before['category_id'] ?? '') !== (string) ($after['category_id'] ?? '')
        );
    }

    /**
     * Registra la calificación de satisfacción del ticket.
     */
    public function recordRating(Ticket $ticket, User $actor, int $rating): void
    {
        $ticket->histories()->create([
            'user_id' => $actor->id,
            'field' => 'rating',
            'old_value' => 'Sin calificar',
            'new_value' => $rating . '/5 ' . ($rating === 1 ? 'estrella' : 'estrellas'),
        ]);
    }

    private function storeChange(
        Ticket $ticket,
        User $actor,
        string $field,
        ?string $oldValue,
        ?string $newValue,
        bool $changed
    ): void {
        if (! $changed) {
            return;
        }

        $ticket->histories()->create([
            'user_id' => $actor->id,
            'field' => $field,
            'old_value' => $oldValue,
            'new_value' => $newValue,
        ]);
    }

    private function statusLabel(?string $value): ?string
    {
        return $value
            ? (TicketStatus::tryFrom($value)?->label() ?? $value)
            : null;
    }

    private function priorityLabel(?string $value): ?string
    {
        return $value
            ? (TicketPriority::tryFrom($value)?->label() ?? $value)
            : null;
    }
}
