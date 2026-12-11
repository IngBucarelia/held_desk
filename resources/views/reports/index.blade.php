@extends('layouts.admin')

@section('pageTitle', 'Reportes')

@section('body')
    <div class="space-y-6 fade-in">

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Reportes de tickets</h1>
                <p class="text-sm text-gray-500 mt-1">
                    Filtra por estado, prioridad, categoría, agente o rango de fechas y exporta el resultado a CSV para Excel.
                </p>
            </div>

            <a href="{{ route('reportes.export-csv', request()->query()) }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-empresa-600 hover:bg-empresa-700 text-white text-sm font-semibold shadow-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-empresa-600 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                </svg>
                Exportar CSV
            </a>
        </div>

        <section class="bg-white rounded-2xl border border-gray-200/80 shadow-sm p-5">
            <search>
                <form method="GET" action="{{ route('reportes.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <label for="rep_q" class="block text-xs font-semibold text-gray-600 mb-1">Buscar</label>
                        <input id="rep_q" type="search" name="q" value="{{ $filtros['q'] }}"
                               placeholder="Código, título o descripción..."
                               class="w-full px-3 py-2 rounded-xl border border-gray-200 text-sm text-gray-900 focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none">
                    </div>

                    <div>
                        <label for="rep_status" class="block text-xs font-semibold text-gray-600 mb-1">Estado</label>
                        <select id="rep_status" name="status"
                                class="w-full px-3 py-2 rounded-xl border border-gray-200 text-sm text-gray-900 bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none">
                            <option value="">Todos</option>
                            @foreach (\App\Enums\TicketStatus::cases() as $estado)
                                <option value="{{ $estado->value }}" @selected($filtros['status'] === $estado->value)>
                                    {{ $estado->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="rep_priority" class="block text-xs font-semibold text-gray-600 mb-1">Prioridad</label>
                        <select id="rep_priority" name="priority"
                                class="w-full px-3 py-2 rounded-xl border border-gray-200 text-sm text-gray-900 bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none">
                            <option value="">Todas</option>
                            @foreach (\App\Enums\TicketPriority::cases() as $prioridad)
                                <option value="{{ $prioridad->value }}" @selected($filtros['priority'] === $prioridad->value)>
                                    {{ $prioridad->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="rep_category" class="block text-xs font-semibold text-gray-600 mb-1">Categoría</label>
                        <select id="rep_category" name="category_id"
                                class="w-full px-3 py-2 rounded-xl border border-gray-200 text-sm text-gray-900 bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none">
                            <option value="">Todas</option>
                            @foreach ($categorias as $categoria)
                                <option value="{{ $categoria->id }}" @selected($filtros['category_id'] === $categoria->id)>
                                    {{ $categoria->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="rep_assigned" class="block text-xs font-semibold text-gray-600 mb-1">Agente asignado</label>
                        <select id="rep_assigned" name="assigned_to"
                                class="w-full px-3 py-2 rounded-xl border border-gray-200 text-sm text-gray-900 bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none">
                            <option value="">Todos</option>
                            <option value="unassigned" @selected($filtros['assigned_to'] === 'unassigned')>Sin asignar</option>
                            @foreach ($agentes as $agente)
                                <option value="{{ $agente->id }}" @selected($filtros['assigned_to'] === $agente->id)>
                                    {{ $agente->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="rep_from" class="block text-xs font-semibold text-gray-600 mb-1">Desde</label>
                        <input id="rep_from" type="date" name="from" value="{{ $filtros['from'] }}"
                               class="w-full px-3 py-2 rounded-xl border border-gray-200 text-sm text-gray-900 focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none">
                    </div>

                    <div>
                        <label for="rep_to" class="block text-xs font-semibold text-gray-600 mb-1">Hasta</label>
                        <input id="rep_to" type="date" name="to" value="{{ $filtros['to'] }}"
                               class="w-full px-3 py-2 rounded-xl border border-gray-200 text-sm text-gray-900 focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none">
                    </div>

                    <div class="flex items-end gap-2">
                        <button type="submit"
                                class="flex-1 px-4 py-2 rounded-xl bg-empresa-900 hover:bg-empresa-800 text-white text-sm font-semibold transition-colors">
                            Filtrar
                        </button>
                        <a href="{{ route('reportes.index') }}"
                           class="px-4 py-2 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 text-gray-700 text-sm font-medium transition-colors">
                            Limpiar
                        </a>
                    </div>
                </form>
            </search>
        </section>

        <section class="bg-white rounded-2xl border border-gray-200/80 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 id="reports-table-title" class="text-base font-bold text-gray-900">Vista previa del reporte</h2>
                <span class="text-xs font-medium text-gray-500">{{ $tickets->total() }} {{ $tickets->total() === 1 ? 'registro' : 'registros' }}</span>
            </div>

            <div tabindex="0" role="region" aria-labelledby="reports-table-title" class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100 text-sm">
                    <caption class="sr-only">Listado de tickets filtrados para exportación CSV</caption>
                    <thead class="bg-gray-50 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                        <tr>
                            <th scope="col" class="px-4 py-3">Código</th>
                            <th scope="col" class="px-4 py-3">Título</th>
                            <th scope="col" class="px-4 py-3">Categoría</th>
                            <th scope="col" class="px-4 py-3">Prioridad</th>
                            <th scope="col" class="px-4 py-3">Estado</th>
                            <th scope="col" class="px-4 py-3">Solicitante</th>
                            <th scope="col" class="px-4 py-3">Agente</th>
                            <th scope="col" class="px-4 py-3">Calificación</th>
                            <th scope="col" class="px-4 py-3">Creación</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @forelse ($tickets as $ticket)
                            <tr class="hover:bg-gray-50/70">
                                <td class="px-4 py-3 font-mono text-xs font-semibold text-gray-700 whitespace-nowrap">{{ $ticket->code }}</td>
                                <td class="px-4 py-3 font-medium text-gray-900 max-w-xs truncate">{{ $ticket->title }}</td>
                                <td class="px-4 py-3 text-gray-600 whitespace-nowrap">{{ $ticket->category?->name ?? '—' }}</td>
                                <td class="px-4 py-3 text-gray-600 whitespace-nowrap">{{ $ticket->priority->label() }}</td>
                                <td class="px-4 py-3 text-gray-600 whitespace-nowrap">{{ $ticket->status->label() }}</td>
                                <td class="px-4 py-3 text-gray-600 whitespace-nowrap">{{ $ticket->creator?->name ?? '—' }}</td>
                                <td class="px-4 py-3 text-gray-600 whitespace-nowrap">{{ $ticket->assignee?->name ?? 'Sin asignar' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ $ticket->rating !== null ? $ticket->rating . '/5' : '—' }}
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-500 whitespace-nowrap">{{ $ticket->created_at?->format('d/m/Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-6 py-10 text-center text-gray-500">
                                    No se encontraron tickets con los filtros seleccionados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($tickets->hasPages())
                <div class="px-5 py-4 border-t border-gray-100 bg-gray-50/50">
                    {{ $tickets->links() }}
                </div>
            @endif
        </section>
    </div>
@endsection
