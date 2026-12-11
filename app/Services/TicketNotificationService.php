<?php

namespace App\Services;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\TicketComment;
use App\Models\User;
use App\Notifications\NewTicketCreatedNotification;
use App\Notifications\TicketAssignedNotification;
use App\Notifications\TicketCommentAddedNotification;
use App\Notifications\TicketStatusChangedNotification;
use Illuminate\Notifications\Notification as BaseNotification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Notification;
use Throwable;

class TicketNotificationService
{
    /**
     * Notifica al equipo de soporte y administración cuando se crea un nuevo ticket.
     */
    public function notifyNewTicket(Ticket $ticket, User $actor): void
    {
        $recipients = $this->activeStaffExcluding($actor);

        $this->sendSafely($recipients, new NewTicketCreatedNotification($ticket, $actor));
    }

    /**
     * Notifica al nuevo agente asignado cuando cambia la asignación y no es autoasignación.
     */
    public function notifyAssignment(Ticket $ticket, User $actor, ?int $previousAssignedTo): void
    {
        if ($ticket->assigned_to === null || (int) $ticket->assigned_to === (int) $previousAssignedTo) {
            return;
        }

        if ((int) $ticket->assigned_to === (int) $actor->id) {
            return;
        }

        $assignee = User::query()
            ->whereKey($ticket->assigned_to)
            ->where('is_active', true)
            ->first();

        if (! $assignee) {
            return;
        }

        $this->sendSafely(collect([$assignee]), new TicketAssignedNotification($ticket, $actor));
    }

    /**
     * Notifica al creador y al agente asignado cuando cambia el estado del ticket.
     */
    public function notifyStatusChange(
        Ticket $ticket,
        TicketStatus $previousStatus,
        TicketStatus $newStatus,
        User $actor
    ): void {
        if ($previousStatus === $newStatus) {
            return;
        }

        $ticket->loadMissing(['creator', 'assignee']);

        $recipients = $this->filterRecipients(
            collect([$ticket->creator, $ticket->assignee]),
            $actor
        );

        $this->sendSafely(
            $recipients,
            new TicketStatusChangedNotification($ticket, $previousStatus, $newStatus, $actor)
        );
    }

    /**
     * Notifica comentarios públicos a creador/asignado y notas internas solo a staff.
     */
    public function notifyCommentAdded(Ticket $ticket, TicketComment $comment, User $actor): void
    {
        $ticket->loadMissing(['creator', 'assignee']);

        if ($comment->is_internal) {
            $recipients = $this->activeStaffExcluding($actor);

            if ($ticket->assignee && ($ticket->assignee->isAdmin() || $ticket->assignee->hasRole('soporte_tecnico'))) {
                $recipients = $this->filterRecipients(
                    $recipients->push($ticket->assignee),
                    $actor
                );
            }
        } else {
            $recipients = $this->filterRecipients(
                collect([$ticket->creator, $ticket->assignee]),
                $actor
            );
        }

        $this->sendSafely($recipients, new TicketCommentAddedNotification($ticket, $comment, $actor));
    }

    /**
     * @return Collection<int, User>
     */
    private function activeStaffExcluding(User $actor): Collection
    {
        return User::query()
            ->with('role')
            ->where('is_active', true)
            ->whereKeyNot($actor->id)
            ->whereHas('role', fn ($query) => $query->whereIn('slug', ['admin', 'soporte_tecnico']))
            ->get();
    }

    /**
     * @param  Collection<int, User|null>  $candidates
     * @return Collection<int, User>
     */
    private function filterRecipients(Collection $candidates, User $actor): Collection
    {
        return $candidates
            ->filter(fn ($user) => $user instanceof User && $user->is_active && (int) $user->id !== (int) $actor->id)
            ->unique('id')
            ->values();
    }

    /**
     * @param  Collection<int, User>  $recipients
     */
    private function sendSafely(Collection $recipients, BaseNotification $notification): void
    {
        if ($recipients->isEmpty()) {
            return;
        }

        try {
            Notification::send($recipients, $notification);
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
