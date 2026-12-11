@extends('layouts.admin')

@section('pageTitle', 'Panel General')

@section('body')
    @php
        $dias = ['domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'];
        $meses = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
        $fechaHoy = ucfirst($dias[now()->dayOfWeek]) . ', ' . now()->day . ' de ' . $meses[now()->month - 1];
    @endphp

    <div class="space-y-8 fade-in">

        <!-- ================= HERO ================= -->
        <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-empresa-900 via-empresa-800 to-empresa-700 p-6 sm:p-8 lg:p-10 text-white shadow-xl shadow-empresa-900/15">
            <div class="absolute inset-0 hero-pattern"></div>
            <div class="absolute -top-24 -right-16 w-80 h-80 rounded-full bg-lima-400/10 blur-3xl"></div>
            <div class="absolute -bottom-32 -left-16 w-96 h-96 rounded-full bg-empresa-500/20 blur-3xl"></div>

            <div class="relative flex flex-col xl:flex-row xl:items-center xl:justify-between gap-6">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/15 text-[10px] sm:text-[11px] font-semibold tracking-[0.16em] uppercase text-lima-300">
                        <span class="w-1.5 h-1.5 rounded-full bg-lima-400" aria-hidden="true"></span>
                        Mesa de ayuda corporativa &middot; Held Desk
                    </span>

                    <h1 class="mt-4 text-2xl sm:text-3xl lg:text-4xl font-bold tracking-tight">
                        Hola, {{ auth()->user()->name }}
                    </h1>
                    <p class="mt-2 text-white/75 text-sm sm:text-base leading-relaxed">
                        @if ($rolVista === 'admin')
                            Resumen global de operación, niveles de servicio, satisfacción y carga del equipo de soporte.
                        @elseif ($rolVista === 'soporte_tecnico')
                            Tu cola operativa, tickets sin asignar en espera y calificación de atención recibida.
                        @else
                            Consulta el estado de tus solicitudes, confirma tickets resueltos o crea uno nuevo.
                        @endif
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/10 border border-white/15 text-xs sm:text-sm backdrop-blur-sm">
                        {{ $fechaHoy }}
                    </span>
                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/10 border border-white/15 text-xs sm:text-sm backdrop-blur-sm">
                        {{ auth()->user()->role?->name ?? 'Sin rol' }}
                    </span>
                    <a href="{{ route('tickets.index') }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-lima-400 text-empresa-950 font-semibold text-xs sm:text-sm hover:bg-lima-300 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white transition-colors">
                        Ir a Tickets
                    </a>
                    @if ($rolVista === 'admin')
                        <a href="{{ route('reportes.index') }}"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/15 border border-white/20 text-white font-semibold text-xs sm:text-sm hover:bg-white/25 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white transition-colors">
                            Reportes y CSV
                        </a>
                    @endif
                </div>
            </div>
        </section>

        @if ($rolVista === 'colaborador')
            <!-- ================= DASHBOARD COLABORADOR ================= -->
            <section aria-label="Métricas de tus tickets" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total creados</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ $metricas['total'] }}</p>
                    <p class="mt-1 text-xs text-gray-500">Solicitudes registradas por ti</p>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <p class="text-xs font-semibold text-blue-600 uppercase tracking-wider">Abiertos / En progreso</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ $metricas['activos'] }}</p>
                    <p class="mt-1 text-xs text-gray-500">En atención o espera de respuesta</p>
                </div>

                <div class="bg-white rounded-2xl border border-emerald-200 bg-emerald-50/30 shadow-sm p-5">
                    <p class="text-xs font-semibold text-emerald-700 uppercase tracking-wider">Por confirmar cierre</p>
                    <p class="mt-2 text-3xl font-bold text-emerald-900">{{ $metricas['resueltos'] }}</p>
                    <p class="mt-1 text-xs text-emerald-700/80">Resueltos listos para calificar</p>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Cerrados</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ $metricas['cerrados'] }}</p>
                    <p class="mt-1 text-xs text-gray-500">Tickets finalizados</p>
                </div>
            </section>

            <section class="bg-white rounded-2xl border border-gray-200/80 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 id="colaborador-tickets-title" class="text-base font-bold text-gray-900">Tus últimos tickets</h2>
                        <p class="text-xs text-gray-500">Acceso directo al detalle o creación de una nueva solicitud</p>
                    </div>
                    <a href="{{ route('tickets.index', ['crear' => 1]) }}"
                       class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-empresa-600 hover:bg-empresa-700 text-white text-xs font-semibold transition-colors">
                        + Nuevo ticket
                    </a>
                </div>

                @if ($metricas['ultimosTickets']->isEmpty())
                    <div class="px-6 py-10 text-center text-sm text-gray-500">
                        Aún no has creado ningún ticket.
                    </div>
                @else
                    <div tabindex="0" role="region" aria-labelledby="colaborador-tickets-title" class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-100 text-sm">
                            <caption class="sr-only">Listado breve de los últimos tickets del colaborador</caption>
                            <thead class="bg-gray-50 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                <tr>
                                    <th scope="col" class="px-5 py-3">Código</th>
                                    <th scope="col" class="px-5 py-3">Título</th>
                                    <th scope="col" class="px-5 py-3">Categoría</th>
                                    <th scope="col" class="px-5 py-3">Estado</th>
                                    <th scope="col" class="px-5 py-3">Agente</th>
                                    <th scope="col" class="px-5 py-3 text-right">Acción</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                @foreach ($metricas['ultimosTickets'] as $ticket)
                                    <tr class="hover:bg-gray-50/70">
                                        <td class="px-5 py-3 font-mono text-xs font-semibold text-gray-700 whitespace-nowrap">{{ $ticket->code }}</td>
                                        <td class="px-5 py-3 font-medium text-gray-900 max-w-xs truncate">{{ $ticket->title }}</td>
                                        <td class="px-5 py-3 text-gray-600 whitespace-nowrap">{{ $ticket->category?->name ?? '—' }}</td>
                                        <td class="px-5 py-3 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">
                                                {{ $ticket->status->label() }}
                                            </span>
                                        </td>
                                        <td class="px-5 py-3 text-gray-600 whitespace-nowrap">{{ $ticket->assignee?->name ?? 'Sin asignar' }}</td>
                                        <td class="px-5 py-3 text-right whitespace-nowrap">
                                            <a href="{{ route('tickets.index', ['ticket' => $ticket->id]) }}"
                                               class="text-xs font-semibold text-empresa-700 hover:underline">
                                                Ver detalle
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        @elseif ($rolVista === 'soporte_tecnico')
            <!-- ================= DASHBOARD SOPORTE ================= -->
            <section aria-label="Métricas operativas de soporte" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Asignados a ti</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ $metricas['asignadosTotal'] }}</p>
                    <p class="mt-1 text-xs text-gray-500">Total histórico bajo tu atención</p>
                </div>

                <div class="bg-white rounded-2xl border border-amber-200 bg-amber-50/30 shadow-sm p-5">
                    <p class="text-xs font-semibold text-amber-700 uppercase tracking-wider">Sin asignar en cola</p>
                    <p class="mt-2 text-3xl font-bold text-amber-900">{{ $metricas['sinAsignar'] }}</p>
                    <a href="{{ route('tickets.index', ['assigned_to' => 'unassigned']) }}"
                       class="mt-1 inline-block text-xs font-semibold text-amber-700 hover:underline">
                        Tomar tickets en cola &rarr;
                    </a>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <p class="text-xs font-semibold text-emerald-700 uppercase tracking-wider">Resueltos / Cerrados</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ $metricas['resueltos'] }}</p>
                    <p class="mt-1 text-xs text-gray-500">Atenciones completadas por ti</p>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Calificación promedio</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">
                        {{ $metricas['ratingPromedio'] !== null ? number_format($metricas['ratingPromedio'], 2) . ' / 5' : '—' }}
                    </p>
                    <p class="mt-1 text-xs text-gray-500">{{ $metricas['ratingTotal'] }} {{ $metricas['ratingTotal'] === 1 ? 'evaluación' : 'evaluaciones' }}</p>
                </div>
            </section>

            <section class="grid grid-cols-2 sm:grid-cols-5 gap-3" aria-label="Tus tickets por estado">
                @foreach (\App\Enums\TicketStatus::cases() as $estado)
                    <div class="bg-white rounded-xl border border-gray-100 p-4 shadow-sm">
                        <p class="text-xs font-medium text-gray-500">{{ $estado->label() }}</p>
                        <p class="mt-1 text-2xl font-bold text-gray-900">{{ $metricas['porEstado'][$estado->value] ?? 0 }}</p>
                    </div>
                @endforeach
            </section>

            <section class="bg-white rounded-2xl border border-gray-200/80 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 id="soporte-cola-title" class="text-base font-bold text-gray-900">Tu cola activa</h2>
                        <p class="text-xs text-gray-500">Últimos tickets asignados pendientes de cierre</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('tickets.index', ['assigned_to' => 'me']) }}"
                           class="px-3.5 py-2 rounded-xl bg-empresa-600 hover:bg-empresa-700 text-white text-xs font-semibold transition-colors">
                            Ver mi cola
                        </a>
                        <a href="{{ route('tickets.index', ['assigned_to' => 'unassigned']) }}"
                           class="px-3.5 py-2 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 text-gray-700 text-xs font-semibold transition-colors">
                            Sin asignar
                        </a>
                    </div>
                </div>

                @if ($metricas['colaActiva']->isEmpty())
                    <div class="px-6 py-10 text-center text-sm text-gray-500">
                        No tienes tickets activos asignados en este momento.
                    </div>
                @else
                    <div tabindex="0" role="region" aria-labelledby="soporte-cola-title" class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-100 text-sm">
                            <caption class="sr-only">Cola activa del agente de soporte</caption>
                            <thead class="bg-gray-50 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                <tr>
                                    <th scope="col" class="px-5 py-3">Código</th>
                                    <th scope="col" class="px-5 py-3">Título</th>
                                    <th scope="col" class="px-5 py-3">Solicitante</th>
                                    <th scope="col" class="px-5 py-3">Prioridad</th>
                                    <th scope="col" class="px-5 py-3">Estado</th>
                                    <th scope="col" class="px-5 py-3 text-right">Acción</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                @foreach ($metricas['colaActiva'] as $ticket)
                                    <tr class="hover:bg-gray-50/70">
                                        <td class="px-5 py-3 font-mono text-xs font-semibold text-gray-700 whitespace-nowrap">{{ $ticket->code }}</td>
                                        <td class="px-5 py-3 font-medium text-gray-900 max-w-xs truncate">{{ $ticket->title }}</td>
                                        <td class="px-5 py-3 text-gray-600 whitespace-nowrap">{{ $ticket->creator?->name ?? '—' }}</td>
                                        <td class="px-5 py-3 whitespace-nowrap">{{ $ticket->priority->label() }}</td>
                                        <td class="px-5 py-3 whitespace-nowrap">{{ $ticket->status->label() }}</td>
                                        <td class="px-5 py-3 text-right whitespace-nowrap">
                                            <a href="{{ route('tickets.index', ['ticket' => $ticket->id]) }}"
                                               class="text-xs font-semibold text-empresa-700 hover:underline">
                                                Atender
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        @else
            <!-- ================= DASHBOARD ADMIN ================= -->
            <section aria-label="Métricas globales" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total de tickets</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ $metricas['total'] }}</p>
                    <p class="mt-1 text-xs text-gray-500">Registrados en la mesa de ayuda</p>
                </div>

                <div class="bg-white rounded-2xl border border-amber-200 bg-amber-50/30 shadow-sm p-5">
                    <p class="text-xs font-semibold text-amber-700 uppercase tracking-wider">Sin asignar</p>
                    <p class="mt-2 text-3xl font-bold text-amber-900">{{ $metricas['sinAsignar'] }}</p>
                    <a href="{{ route('tickets.index', ['assigned_to' => 'unassigned']) }}"
                       class="mt-1 inline-block text-xs font-semibold text-amber-700 hover:underline">
                        Revisar cola &rarr;
                    </a>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <p class="text-xs font-semibold text-empresa-700 uppercase tracking-wider">Satisfacción promedio</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">
                        {{ $metricas['avgRating'] !== null ? number_format($metricas['avgRating'], 2) . ' / 5' : '—' }}
                    </p>
                    <p class="mt-1 text-xs text-gray-500">{{ $metricas['totalRatings'] }} {{ $metricas['totalRatings'] === 1 ? 'calificación' : 'calificaciones' }} recibidas</p>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex flex-col justify-between">
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Exportación</p>
                        <p class="mt-1 text-sm font-semibold text-gray-800">Reportes y CSV</p>
                    </div>
                    <a href="{{ route('reportes.index') }}"
                       class="mt-3 inline-flex items-center justify-center px-4 py-2 rounded-xl bg-empresa-600 hover:bg-empresa-700 text-white text-xs font-semibold transition-colors">
                        Abrir módulo de reportes
                    </a>
                </div>
            </section>

            <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Por estado -->
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <h2 class="text-base font-bold text-gray-900 mb-4">Tickets por estado</h2>
                    <div class="space-y-3">
                        @foreach (\App\Enums\TicketStatus::cases() as $estado)
                            @php
                                $count = $metricas['porEstado'][$estado->value] ?? 0;
                                $pct = $metricas['total'] > 0 ? round(($count / $metricas['total']) * 100) : 0;
                            @endphp
                            <div>
                                <div class="flex items-center justify-between text-xs font-medium text-gray-700 mb-1">
                                    <span>{{ $estado->label() }}</span>
                                    <span>{{ $count }} ({{ $pct }}%)</span>
                                </div>
                                <div class="w-full h-2 rounded-full bg-gray-100 overflow-hidden">
                                    <div class="h-full bg-empresa-600 rounded-full" style="width: {{ $pct }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Por prioridad -->
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <h2 class="text-base font-bold text-gray-900 mb-4">Tickets por prioridad</h2>
                    <div class="space-y-3">
                        @foreach (\App\Enums\TicketPriority::cases() as $prioridad)
                            @php
                                $count = $metricas['porPrioridad'][$prioridad->value] ?? 0;
                                $pct = $metricas['total'] > 0 ? round(($count / $metricas['total']) * 100) : 0;
                            @endphp
                            <div>
                                <div class="flex items-center justify-between text-xs font-medium text-gray-700 mb-1">
                                    <span>{{ $prioridad->label() }}</span>
                                    <span>{{ $count }} ({{ $pct }}%)</span>
                                </div>
                                <div class="w-full h-2 rounded-full bg-gray-100 overflow-hidden">
                                    <div class="h-full bg-lima-500 rounded-full" style="width: {{ $pct }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Desglose por categoría -->
                <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100">
                        <h2 id="admin-categorias-title" class="text-base font-bold text-gray-900">Desglose por categoría</h2>
                    </div>
                    <div tabindex="0" role="region" aria-labelledby="admin-categorias-title" class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-100 text-sm">
                            <caption class="sr-only">Cantidad de tickets por categoría</caption>
                            <thead class="bg-gray-50 text-left text-xs font-semibold text-gray-500 uppercase">
                                <tr>
                                    <th scope="col" class="px-5 py-3">Categoría</th>
                                    <th scope="col" class="px-5 py-3 text-right">Tickets</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse ($metricas['porCategoria'] as $cat)
                                    <tr>
                                        <td class="px-5 py-3 font-medium text-gray-800">{{ $cat->name }}</td>
                                        <td class="px-5 py-3 text-right font-semibold text-gray-900">{{ $cat->tickets_count }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="px-5 py-6 text-center text-gray-400">Sin categorías registradas.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Carga por agente de soporte -->
                <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100">
                        <h2 id="admin-agentes-title" class="text-base font-bold text-gray-900">Carga por agente de soporte</h2>
                    </div>
                    <div tabindex="0" role="region" aria-labelledby="admin-agentes-title" class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-100 text-sm">
                            <caption class="sr-only">Tickets activos y resueltos por agente de soporte</caption>
                            <thead class="bg-gray-50 text-left text-xs font-semibold text-gray-500 uppercase">
                                <tr>
                                    <th scope="col" class="px-5 py-3">Agente</th>
                                    <th scope="col" class="px-5 py-3 text-right">Activos</th>
                                    <th scope="col" class="px-5 py-3 text-right">Resueltos</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse ($metricas['cargaAgentes'] as $agente)
                                    <tr>
                                        <td class="px-5 py-3 font-medium text-gray-800">{{ $agente->name }}</td>
                                        <td class="px-5 py-3 text-right font-semibold text-amber-700">{{ $agente->activos_count }}</td>
                                        <td class="px-5 py-3 text-right font-semibold text-emerald-700">{{ $agente->resueltos_count }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-5 py-6 text-center text-gray-400">Sin agentes de soporte activos.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        @endif
    </div>
@endsection
