<?php

namespace App\Policies;

use App\Models\TicketComment;
use App\Models\User;

class TicketCommentPolicy
{
    /**
     * Un colaborador nunca puede leer notas internas, ni siquiera si
     * conoce el identificador del comentario.
     */
    public function view(User $user, TicketComment $comment): bool
    {
        if ($comment->is_internal
            && ! $user->isAdmin()
            && ! $user->hasRole('soporte_tecnico')) {
            return false;
        }

        $ticket = $comment->ticket;

        return $ticket !== null && $user->can('view', $ticket);
    }
}
