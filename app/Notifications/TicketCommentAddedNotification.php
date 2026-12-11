<?php

namespace App\Notifications;

use App\Models\Ticket;
use App\Models\TicketComment;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TicketCommentAddedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public readonly Ticket $ticket,
        public readonly TicketComment $comment,
        public readonly User $actor,
    ) {
    }

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $isInternal = (bool) $this->comment->is_internal;

        return [
            'ticket_id' => $this->ticket->id,
            'ticket_code' => $this->ticket->code,
            'title' => ($isInternal ? 'Nueva nota interna en ' : 'Nuevo comentario en ') . $this->ticket->code,
            'message' => $this->actor->name
                . ($isInternal ? ' agregó una nota interna' : ' comentó')
                . ' en «' . $this->ticket->title . '».',
            'url' => route('tickets.index', ['ticket' => $this->ticket->id], false),
            'actor_name' => $this->actor->name,
            'type' => $isInternal ? 'internal_note_added' : 'comment_added',
        ];
    }
}
