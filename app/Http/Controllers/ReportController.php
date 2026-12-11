<?php

namespace App\Http\Controllers;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $filtros = $this->extractFilters($request);

        $tickets = $this->buildFilteredQuery($filtros)
            ->with(['category', 'creator', 'assignee'])
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $categorias = Category::orderBy('name')->get();
        $agentes = User::query()
            ->whereHas('role', fn ($query) => $query->whereIn('slug', ['soporte_tecnico', 'admin']))
            ->orderBy('name')
            ->get();

        return view('reports.index', compact('tickets', 'categorias', 'agentes', 'filtros'));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $filtros = $this->extractFilters($request);
        $filename = 'reporte-tickets-' . now()->format('Ymd-His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-store, no-cache',
        ];

        return response()->streamDownload(function () use ($filtros) {
            $handle = fopen('php://output', 'w');

            if ($handle === false) {
                return;
            }

            // BOM UTF-8 para compatibilidad con Excel en español
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Código',
                'Título',
                'Categoría',
                'Prioridad',
                'Estado',
                'Solicitante',
                'Agente asignado',
                'Calificación',
                'Comentario de calificación',
                'Fecha de creación',
                'Fecha de resolución',
                'Fecha de cierre',
            ]);

            $this->buildFilteredQuery($filtros)
                ->with(['category', 'creator', 'assignee'])
                ->orderBy('id')
                ->chunkById(200, function ($tickets) use ($handle) {
                    foreach ($tickets as $ticket) {
                        fputcsv($handle, [
                            $this->sanitizeCsvCell($ticket->code),
                            $this->sanitizeCsvCell($ticket->title),
                            $this->sanitizeCsvCell($ticket->category?->name ?? 'Sin categoría'),
                            $this->sanitizeCsvCell($ticket->priority?->label() ?? ''),
                            $this->sanitizeCsvCell($ticket->status?->label() ?? ''),
                            $this->sanitizeCsvCell($ticket->creator?->name ?? ''),
                            $this->sanitizeCsvCell($ticket->assignee?->name ?? 'Sin asignar'),
                            $ticket->rating !== null ? $ticket->rating . '/5' : 'Sin calificar',
                            $this->sanitizeCsvCell($ticket->rating_comment ?? ''),
                            $ticket->created_at?->format('Y-m-d H:i:s') ?? '',
                            $ticket->resolved_at?->format('Y-m-d H:i:s') ?? '',
                            $ticket->closed_at?->format('Y-m-d H:i:s') ?? '',
                        ]);
                    }
                });

            fclose($handle);
        }, $filename, $headers);
    }

    /**
     * @return array<string, mixed>
     */
    private function extractFilters(Request $request): array
    {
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
        if (is_string($assignedInput)) {
            if ($assignedInput === 'unassigned') {
                $assignedTo = 'unassigned';
            } elseif (ctype_digit($assignedInput)) {
                $assignedTo = (int) $assignedInput;
            }
        }

        $from = $this->parseDate($request->input('from'));
        $to = $this->parseDate($request->input('to'));

        return [
            'q' => $q,
            'status' => $status?->value,
            'priority' => $priority?->value,
            'category_id' => $categoryId,
            'assigned_to' => $assignedTo,
            'from' => $from?->format('Y-m-d'),
            'to' => $to?->format('Y-m-d'),
        ];
    }

    /**
     * @param  array<string, mixed>  $filtros
     */
    private function buildFilteredQuery(array $filtros): Builder
    {
        return Ticket::query()
            ->when($filtros['q'] !== '', function (Builder $query) use ($filtros) {
                $term = '%' . $filtros['q'] . '%';
                $query->where(function (Builder $subquery) use ($term) {
                    $subquery->where('code', 'like', $term)
                        ->orWhere('title', 'like', $term)
                        ->orWhere('description', 'like', $term);
                });
            })
            ->when($filtros['status'], fn (Builder $query, $status) => $query->where('status', $status))
            ->when($filtros['priority'], fn (Builder $query, $priority) => $query->where('priority', $priority))
            ->when($filtros['category_id'], fn (Builder $query, $categoryId) => $query->where('category_id', $categoryId))
            ->when($filtros['assigned_to'] === 'unassigned', fn (Builder $query) => $query->whereNull('assigned_to'))
            ->when(is_int($filtros['assigned_to']), fn (Builder $query) => $query->where('assigned_to', $filtros['assigned_to']))
            ->when($filtros['from'], fn (Builder $query, $from) => $query->whereDate('created_at', '>=', $from))
            ->when($filtros['to'], fn (Builder $query, $to) => $query->whereDate('created_at', '<=', $to));
    }

    private function parseDate(mixed $value): ?Carbon
    {
        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        try {
            return Carbon::createFromFormat('Y-m-d', trim($value)) ?: null;
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Neutraliza fórmulas potenciales en celdas CSV (CSV Injection).
     */
    private function sanitizeCsvCell(string $value): string
    {
        if ($value === '') {
            return '';
        }

        if (preg_match('/^[=+\-@\t\r]/', $value) === 1) {
            return "'" . $value;
        }

        return $value;
    }
}
