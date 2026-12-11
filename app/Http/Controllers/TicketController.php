<?php

namespace App\Http\Controllers;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Http\Requests\StoreTicketRequest;
use App\Http\Requests\UpdateTicketRequest;
use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use App\Services\TicketHistoryService;
use App\Services\TicketNotificationService;
use App\Services\TicketWorkflowService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $this->authorize('viewAny', Ticket::class);

        $user = $request->user();
        $esStaff = $user->isAdmin() || $user->hasRole('soporte_tecnico');

        $q = is_string($request->input('q')) ? trim($request->input('q')) : '';

        $status = is_string($request->input('status'))
            ? TicketStatus::tryFrom($request->input('status'))
            : null;

        $priority = is_string($request->input('priority'))
            ? TicketPriority::tryFrom($request->input('priority'))
            : null;

        $categoryInput = $request->input('category_id');
        $categoryId = is_scalar($categoryInput) && ctype_digit((string) $categoryInput)
            ? (int) $categoryInput
            : null;

        $assignedTo = null;
        $assignedInput = $request->input('assigned_to');

        if ($esStaff && is_string($assignedInput)) {
            if (in_array($assignedInput, ['unassigned', 'me'], true)) {
                $assignedTo = $assignedInput;
            } elseif (ctype_digit($assignedInput)) {
                $assignedTo = (int) $assignedInput;
            }
        }

        $tickets = Ticket::with([
            'category',
            'creator',
            'assignee',
            'histories' => fn ($query) => $query->with('user')->orderBy('created_at')->orderBy('id'),
            'attachments' => fn ($query) => $query->whereNull('comment_id'),
            'comments' => function ($query) use ($esStaff) {
                $query->when(
                    ! $esStaff,
                    fn ($comments) => $comments->where('is_internal', false)
                )
                    ->with(['user', 'attachments'])
                    ->orderBy('created_at')
                    ->orderBy('id');
            },
        ])
            ->when($user->hasRole('colaborador'), function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->when($user->hasRole('soporte_tecnico'), function ($query) use ($user) {
                $query->where(function ($subquery) use ($user) {
                    $subquery->where('assigned_to', $user->id)
                        ->orWhereNull('assigned_to');
                });
            })
            ->when($q !== '', function ($query) use ($q) {
                $term = '%' . $q . '%';

                $query->where(function ($subquery) use ($term) {
                    $subquery->where('code', 'like', $term)
                        ->orWhere('title', 'like', $term)
                        ->orWhere('description', 'like', $term);
                });
            })
            ->when($status, fn ($query) => $query->where('status', $status->value))
            ->when($priority, fn ($query) => $query->where('priority', $priority->value))
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->when($assignedTo === 'unassigned', fn ($query) => $query->whereNull('assigned_to'))
            ->when($assignedTo === 'me', fn ($query) => $query->where('assigned_to', $user->id))
            ->when(is_int($assignedTo), fn ($query) => $query->where('assigned_to', $assignedTo))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Evita que la policy de comentarios consulte el ticket por cada mensaje.
        $tickets->getCollection()->each(function (Ticket $ticket) {
            $ticket->comments->each(function ($comment) use ($ticket) {
                $comment->setRelation('ticket', $ticket);
            });
        });

        $categorias = Category::orderBy('name')->get();

        $agentes = $esStaff
            ? User::with('role')
                ->where('is_active', true)
                ->whereHas('role', fn ($query) => $query->whereIn('slug', ['soporte_tecnico', 'admin']))
                ->orderBy('name')
                ->get()
            : collect();

        $filtros = [
            'q' => $q,
            'status' => $status?->value,
            'priority' => $priority?->value,
            'category_id' => $categoryId,
            'assigned_to' => $assignedTo,
        ];

        return view('tickets.index', compact('tickets', 'categorias', 'agentes', 'filtros'));
    }

    public function store(
        StoreTicketRequest $request,
        TicketHistoryService $history,
        TicketNotificationService $notifications
    ) {
        $this->authorize('create', Ticket::class);

        $ticket = Ticket::createWithUniqueCode([
            ...$request->validated(),
            'status' => TicketStatus::Abierto->value,
            'user_id' => $request->user()->id,
        ]);

        $history->recordCreation($ticket, $request->user());
        $notifications->notifyNewTicket($ticket, $request->user());

        return redirect()->route('tickets.index')
            ->with('success', 'Ticket ' . $ticket->code . ' creado correctamente.');
    }

    public function update(UpdateTicketRequest $request, Ticket $ticket, TicketWorkflowService $workflow)
    {
        $this->authorize('update', $ticket);

        $workflow->updateDetails($ticket, $request->user(), $request->validated());

        return redirect()->route('tickets.index')
            ->with('success', 'Ticket actualizado correctamente.');
    }

    public function destroy(Ticket $ticket)
    {
        $this->authorize('delete', $ticket);

        $ticket->delete();

        return redirect()->route('tickets.index')
            ->with('success', 'Ticket eliminado correctamente.');
    }
}
