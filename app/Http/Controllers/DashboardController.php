<?php

namespace App\Http\Controllers;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $user->loadMissing('role');

        if ($user->isAdmin()) {
            return view('dashboard', [
                'rolVista' => 'admin',
                'metricas' => $this->adminMetrics(),
            ]);
        }

        if ($user->hasRole('soporte_tecnico')) {
            return view('dashboard', [
                'rolVista' => 'soporte_tecnico',
                'metricas' => $this->soporteMetrics($user),
            ]);
        }

        return view('dashboard', [
            'rolVista' => 'colaborador',
            'metricas' => $this->colaboradorMetrics($user),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function colaboradorMetrics(User $user): array
    {
        $resumen = Ticket::query()
            ->where('user_id', $user->id)
            ->selectRaw('COUNT(*) as total')
            ->selectRaw(
                'SUM(CASE WHEN status IN (?, ?, ?) THEN 1 ELSE 0 END) as activos',
                [
                    TicketStatus::Abierto->value,
                    TicketStatus::EnProgreso->value,
                    TicketStatus::EsperandoUsuario->value,
                ]
            )
            ->selectRaw(
                'SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as resueltos',
                [TicketStatus::Resuelto->value]
            )
            ->selectRaw(
                'SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as cerrados',
                [TicketStatus::Cerrado->value]
            )
            ->first();

        $ultimosTickets = Ticket::query()
            ->with(['category', 'assignee'])
            ->where('user_id', $user->id)
            ->latest()
            ->limit(5)
            ->get();

        return [
            'total' => (int) ($resumen->total ?? 0),
            'activos' => (int) ($resumen->activos ?? 0),
            'resueltos' => (int) ($resumen->resueltos ?? 0),
            'cerrados' => (int) ($resumen->cerrados ?? 0),
            'ultimosTickets' => $ultimosTickets,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function soporteMetrics(User $user): array
    {
        $porEstadoRaw = Ticket::query()
            ->where('assigned_to', $user->id)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $porEstado = [];
        foreach (TicketStatus::cases() as $status) {
            $porEstado[$status->value] = (int) ($porEstadoRaw[$status->value] ?? 0);
        }

        $sinAsignar = Ticket::query()
            ->whereNull('assigned_to')
            ->where('status', '!=', TicketStatus::Cerrado->value)
            ->count();

        $calificacion = Ticket::query()
            ->where('assigned_to', $user->id)
            ->whereNotNull('rating')
            ->selectRaw('AVG(rating) as promedio, COUNT(rating) as total')
            ->first();

        $colaActiva = Ticket::query()
            ->with(['category', 'creator'])
            ->where('assigned_to', $user->id)
            ->whereNotIn('status', [TicketStatus::Cerrado->value])
            ->latest()
            ->limit(5)
            ->get();

        return [
            'asignadosTotal' => array_sum($porEstado),
            'porEstado' => $porEstado,
            'resueltos' => $porEstado[TicketStatus::Resuelto->value] + $porEstado[TicketStatus::Cerrado->value],
            'sinAsignar' => $sinAsignar,
            'ratingPromedio' => $calificacion && $calificacion->promedio !== null
                ? round((float) $calificacion->promedio, 2)
                : null,
            'ratingTotal' => (int) ($calificacion->total ?? 0),
            'colaActiva' => $colaActiva,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function adminMetrics(): array
    {
        $resumen = Ticket::query()
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN assigned_to IS NULL THEN 1 ELSE 0 END) as sin_asignar')
            ->selectRaw('AVG(rating) as avg_rating')
            ->selectRaw('COUNT(rating) as total_ratings')
            ->first();

        $porEstadoRaw = Ticket::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $porEstado = [];
        foreach (TicketStatus::cases() as $status) {
            $porEstado[$status->value] = (int) ($porEstadoRaw[$status->value] ?? 0);
        }

        $porPrioridadRaw = Ticket::query()
            ->selectRaw('priority, COUNT(*) as total')
            ->groupBy('priority')
            ->pluck('total', 'priority');

        $porPrioridad = [];
        foreach (TicketPriority::cases() as $priority) {
            $porPrioridad[$priority->value] = (int) ($porPrioridadRaw[$priority->value] ?? 0);
        }

        $porCategoria = Category::query()
            ->withCount('tickets')
            ->orderByDesc('tickets_count')
            ->orderBy('name')
            ->limit(6)
            ->get();

        $cargaAgentes = User::query()
            ->where('is_active', true)
            ->whereHas('role', fn ($query) => $query->where('slug', 'soporte_tecnico'))
            ->withCount([
                'assignedTickets as activos_count' => fn ($query) => $query->whereNotIn(
                    'status',
                    [TicketStatus::Cerrado->value]
                ),
                'assignedTickets as resueltos_count' => fn ($query) => $query->whereIn(
                    'status',
                    [TicketStatus::Resuelto->value, TicketStatus::Cerrado->value]
                ),
            ])
            ->orderByDesc('activos_count')
            ->orderBy('name')
            ->limit(6)
            ->get();

        return [
            'total' => (int) ($resumen->total ?? 0),
            'sinAsignar' => (int) ($resumen->sin_asignar ?? 0),
            'avgRating' => $resumen && $resumen->avg_rating !== null
                ? round((float) $resumen->avg_rating, 2)
                : null,
            'totalRatings' => (int) ($resumen->total_ratings ?? 0),
            'porEstado' => $porEstado,
            'porPrioridad' => $porPrioridad,
            'porCategoria' => $porCategoria,
            'cargaAgentes' => $cargaAgentes,
        ];
    }
}
