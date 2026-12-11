<?php

namespace App\Policies;

use App\Models\TicketAttachment;
use App\Models\User;

class TicketAttachmentPolicy
{
    /**
     * El adjunto solo puede descargarlo quien pueda ver el ticket.
     * Si pertenece a una nota interna, además debe ser soporte o admin.
     */
    public function download(User $user, TicketAttachment $attachment): bool
    {
        $ticket = $attachment->ticket;

        if ($ticket === null) {
            return false;
        }

        if ($attachment->comment?->is_internal
            && ! $user->isAdmin()
            && ! $user->hasRole('soporte_tecnico')) {
            return false;
        }

        return $user->can('view', $ticket);
    }
}
