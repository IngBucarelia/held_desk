<?php

namespace App\Notifications;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TicketAssignedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public readonly Ticket $ticket,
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
        return [
            'ticket_id' => $this->ticket->id,
            'ticket_code' => $this->ticket->code,
            'title' => 'Ticket asignado: ' . $this->ticket->code,
            'message' => $this->actor->name . ' te asignó el ticket «' . $this->ticket->title . '».',
            'url' => route('tickets.index', ['ticket' => $this->ticket->id], false),
            'actor_name' => $this->actor->name,
            'type' => 'ticket_assigned',
        ];
    }
}
