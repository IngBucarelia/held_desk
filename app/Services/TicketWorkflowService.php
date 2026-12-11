<?php

namespace App\Services;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class TicketWorkflowService
{
    public function __construct(
        private readonly TicketHistoryService $histories,
        private readonly TicketNotificationService $notifications,
    ) {
    }

    /**
     * Actualiza los datos editables del ticket, incluidos estado y prioridad.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function updateDetails(Ticket $ticket, User $actor, array $attributes): Ticket
    {
        $previousStatus = $ticket->status;

        $updated = DB::transaction(function () use ($ticket, $actor, $attributes) {
            $before = $this->histories->snapshot($ticket);

            if (array_key_exists('status', $attributes)) {
                $this->applyStatus($ticket, TicketStatus::from($attributes['status']));
                unset($attributes['status']);
            }

            $ticket->fill($attributes);
            $ticket->save();

            $this->histories->recordChanges($ticket, $actor, $before);

            return $ticket;
        });

        $this->notifications->notifyStatusChange($updated, $previousStatus, $updated->status, $actor);

        return $updated;
    }

    public function take(Ticket $ticket, User $actor): Ticket
    {
        $previousStatus = $ticket->status;

        $updated = DB::transaction(function () use ($ticket, $actor) {
            $before = $this->histories->snapshot($ticket);

            $ticket->assigned_to = $actor->id;

            if ($ticket->status === TicketStatus::Abierto) {
                $this->applyStatus($ticket, TicketStatus::EnProgreso);
            }

            $ticket->save();

            $this->histories->recordChanges($ticket, $actor, $before);

            return $ticket;
        });

        $this->notifications->notifyStatusChange($updated, $previousStatus, $updated->status, $actor);

        return $updated;
    }

    public function reassign(Ticket $ticket, User $actor, ?int $assignedTo): Ticket
    {
        $previousAssignedTo = $ticket->assigned_to !== null ? (int) $ticket->assigned_to : null;

        $updated = DB::transaction(function () use ($ticket, $actor, $assignedTo) {
            $before = $this->histories->snapshot($ticket);

            $ticket->assigned_to = $assignedTo;
            $ticket->save();

            $this->histories->recordChanges($ticket, $actor, $before);

            return $ticket;
        });

        $this->notifications->notifyAssignment($updated, $actor, $previousAssignedTo);

        return $updated;
    }

    public function updateManagement(
        Ticket $ticket,
        User $actor,
        TicketStatus $status,
        TicketPriority $priority
    ): Ticket {
        $previousStatus = $ticket->status;

        $updated = DB::transaction(function () use ($ticket, $actor, $status, $priority) {
            $before = $this->histories->snapshot($ticket);

            $this->applyStatus($ticket, $status);
            $ticket->priority = $priority;
            $ticket->save();

            $this->histories->recordChanges($ticket, $actor, $before);

            return $ticket;
        });

        $this->notifications->notifyStatusChange($updated, $previousStatus, $updated->status, $actor);

        return $updated;
    }

    public function closeAsCreator(Ticket $ticket, User $actor): Ticket
    {
        $previousStatus = $ticket->status;

        $updated = DB::transaction(function () use ($ticket, $actor) {
            $before = $this->histories->snapshot($ticket);

            $this->applyStatus($ticket, TicketStatus::Cerrado);
            $ticket->save();

            $this->histories->recordChanges($ticket, $actor, $before);

            return $ticket;
        });

        $this->notifications->notifyStatusChange($updated, $previousStatus, $updated->status, $actor);

        return $updated;
    }

    public function reopenAsCreator(Ticket $ticket, User $actor): Ticket
    {
        $previousStatus = $ticket->status;

        $updated = DB::transaction(function () use ($ticket, $actor) {
            $before = $this->histories->snapshot($ticket);

            $status = $ticket->assigned_to
                ? TicketStatus::EnProgreso
                : TicketStatus::Abierto;

            $this->applyStatus($ticket, $status);
            $ticket->save();

            $this->histories->recordChanges($ticket, $actor, $before);

            return $ticket;
        });

        $this->notifications->notifyStatusChange($updated, $previousStatus, $updated->status, $actor);

        return $updated;
    }

    public function rateAndClose(Ticket $ticket, User $actor, int $rating, ?string $comment): Ticket
    {
        $previousStatus = $ticket->status;

        $updated = DB::transaction(function () use ($ticket, $actor, $rating, $comment) {
            $before = $this->histories->snapshot($ticket);

            $ticket->rating = $rating;
            $cleanComment = $comment !== null ? trim($comment) : '';
            $ticket->rating_comment = $cleanComment !== '' ? $cleanComment : null;

            if ($ticket->status !== TicketStatus::Cerrado) {
                $this->applyStatus($ticket, TicketStatus::Cerrado);
            } elseif ($ticket->closed_at === null) {
                $ticket->closed_at = now();
            }

            $ticket->save();

            $this->histories->recordChanges($ticket, $actor, $before);
            $this->histories->recordRating($ticket, $actor, $rating);

            return $ticket;
        });

        $this->notifications->notifyStatusChange($updated, $previousStatus, $updated->status, $actor);

        return $updated;
    }

    /**
     * Sincroniza el estado con sus fechas de resolución y cierre.
     */
    public function applyStatus(Ticket $ticket, TicketStatus $status): void
    {
        if ($status === TicketStatus::Cerrado) {
            $ticket->resolved_at ??= now();
            $ticket->closed_at ??= now();
        } elseif ($status === TicketStatus::Resuelto) {
            $ticket->resolved_at ??= now();
            $ticket->closed_at = null;
        } else {
            $ticket->resolved_at = null;
            $ticket->closed_at = null;
        }

        $ticket->status = $status;
    }
}
