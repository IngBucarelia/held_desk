<?php

namespace App\Policies;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin')
            || $user->hasRole('soporte_tecnico')
            || $user->hasRole('colaborador');
    }

    public function view(User $user, Ticket $ticket): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->hasRole('soporte_tecnico')) {
            return (int) $ticket->assigned_to === (int) $user->id
                || is_null($ticket->assigned_to);
        }

        if ($user->hasRole('colaborador')) {
            return (int) $ticket->user_id === (int) $user->id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    /**
     * Determina si el usuario puede publicar un comentario público en el ticket.
     */
    public function comment(User $user, Ticket $ticket): bool
    {
        if ($ticket->status === TicketStatus::Cerrado) {
            return false;
        }

        if (! $this->view($user, $ticket)) {
            return false;
        }

        return $user->isAdmin()
            || $user->hasRole('soporte_tecnico')
            || (int) $ticket->user_id === (int) $user->id;
    }

    /**
     * Solo soporte y administración pueden crear notas internas.
     */
    public function commentInternally(User $user, Ticket $ticket): bool
    {
        if ($ticket->status === TicketStatus::Cerrado) {
            return false;
        }

        return ($user->isAdmin() || $user->hasRole('soporte_tecnico'))
            && $this->view($user, $ticket);
    }

    /**
     * Permite a soporte o administración tomar un ticket libre.
     */
    public function take(User $user, Ticket $ticket): bool
    {
        return ($user->isAdmin() || $user->hasRole('soporte_tecnico'))
            && $ticket->status !== TicketStatus::Cerrado
            && is_null($ticket->assigned_to)
            && $this->view($user, $ticket);
    }

    /**
     * Permite reasignar el ticket a otro agente autorizado.
     */
    public function reassign(User $user, Ticket $ticket): bool
    {
        return ($user->isAdmin() || $user->hasRole('soporte_tecnico'))
            && $this->view($user, $ticket);
    }

    /**
     * Permite cambiar estado y prioridad desde la gestión rápida.
     */
    public function manage(User $user, Ticket $ticket): bool
    {
        return ($user->isAdmin() || $user->hasRole('soporte_tecnico'))
            && $this->view($user, $ticket);
    }

    /**
     * El creador solo puede cerrar su ticket cuando está resuelto.
     */
    public function closeAsCreator(User $user, Ticket $ticket): bool
    {
        return $user->hasRole('colaborador')
            && (int) $ticket->user_id === (int) $user->id
            && $ticket->status === TicketStatus::Resuelto;
    }

    public function reopenAsCreator(User $user, Ticket $ticket): bool
    {
        return $user->hasRole('colaborador')
            && (int) $ticket->user_id === (int) $user->id
            && in_array($ticket->status, [TicketStatus::Resuelto, TicketStatus::Cerrado], true);
    }

    /**
     * Permite calificar una única vez cuando el ticket está resuelto o cerrado.
     */
    public function rate(User $user, Ticket $ticket): bool
    {
        if ($ticket->rating !== null) {
            return false;
        }

        if (! in_array($ticket->status, [TicketStatus::Resuelto, TicketStatus::Cerrado], true)) {
            return false;
        }

        return (int) $ticket->user_id === (int) $user->id || $user->isAdmin();
    }

    public function update(User $user, Ticket $ticket): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->hasRole('soporte_tecnico') && $this->view($user, $ticket);
    }

    public function delete(User $user, Ticket $ticket): bool
    {
        return $user->isAdmin();
    }

    public function restore(User $user, Ticket $ticket): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, Ticket $ticket): bool
    {
        return $user->isAdmin();
    }
}
