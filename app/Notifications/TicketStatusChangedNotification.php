<?php

namespace App\Notifications;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TicketStatusChangedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public readonly Ticket $ticket,
        public readonly TicketStatus $previousStatus,
        public readonly TicketStatus $newStatus,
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
            'title' => 'Estado actualizado: ' . $this->ticket->code,
            'message' => $this->actor->name
                . ' cambió el estado de «' . $this->ticket->title . '» de '
                . $this->previousStatus->label() . ' a ' . $this->newStatus->label() . '.',
            'url' => route('tickets.index', ['ticket' => $this->ticket->id], false),
            'actor_name' => $this->actor->name,
            'type' => 'status_changed',
        ];
    }
}
