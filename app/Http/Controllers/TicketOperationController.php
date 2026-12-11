<?php

namespace App\Http\Controllers;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Http\Requests\StoreTicketRatingRequest;
use App\Http\Requests\UpdateTicketAssignmentRequest;
use App\Http\Requests\UpdateTicketManagementRequest;
use App\Models\Ticket;
use App\Services\TicketWorkflowService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class TicketOperationController extends Controller
{
    use AuthorizesRequests;

    public function take(Request $request, Ticket $ticket, TicketWorkflowService $workflow)
    {
        $this->authorize('take', $ticket);

        $workflow->take($ticket, $request->user());

        return $this->backToDetail($ticket, 'Te asignaste el ticket ' . $ticket->code . '.');
    }

    public function reassign(
        UpdateTicketAssignmentRequest $request,
        Ticket $ticket,
        TicketWorkflowService $workflow
    ) {
        $assignedTo = $request->validated('assigned_to');
        $assignedTo = $assignedTo !== null ? (int) $assignedTo : null;

        $workflow->reassign($ticket, $request->user(), $assignedTo);

        return $this->backToDetail(
            $ticket,
            $assignedTo
                ? 'Ticket reasignado correctamente.'
                : 'El ticket quedó sin asignar.'
        );
    }

    public function manage(
        UpdateTicketManagementRequest $request,
        Ticket $ticket,
        TicketWorkflowService $workflow
    ) {
        $workflow->updateManagement(
            $ticket,
            $request->user(),
            TicketStatus::from($request->validated('status')),
            TicketPriority::from($request->validated('priority')),
        );

        return $this->backToDetail($ticket, 'Estado y prioridad actualizados.');
    }

    public function close(Request $request, Ticket $ticket, TicketWorkflowService $workflow)
    {
        $this->authorize('closeAsCreator', $ticket);

        $workflow->closeAsCreator($ticket, $request->user());

        return $this->backToDetail($ticket, 'Ticket cerrado. Gracias por confirmar.');
    }

    public function reopen(Request $request, Ticket $ticket, TicketWorkflowService $workflow)
    {
        $this->authorize('reopenAsCreator', $ticket);

        $workflow->reopenAsCreator($ticket, $request->user());

        return $this->backToDetail($ticket, 'Ticket reabierto. El equipo de soporte continuará la atención.');
    }

    public function rate(
        StoreTicketRatingRequest $request,
        Ticket $ticket,
        TicketWorkflowService $workflow
    ) {
        $workflow->rateAndClose(
            $ticket,
            $request->user(),
            (int) $request->validated('rating'),
            $request->validated('rating_comment'),
        );

        return $this->backToDetail($ticket, '¡Gracias! Tu calificación fue registrada y el ticket quedó cerrado.');
    }

    private function backToDetail(Ticket $ticket, string $message)
    {
        return back()
            ->with('success', $message)
            ->with('open_ticket', $ticket->id);
    }
}
