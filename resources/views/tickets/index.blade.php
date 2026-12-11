@extends('layouts.admin')

@section('pageTitle', 'Tickets')

@section('body')
    @php
        $prioridades = \App\Enums\TicketPriority::cases();
        $estados = \App\Enums\TicketStatus::cases();
        $categoriasActivas = $categorias->where('is_active', true);
        $usuarioActual = auth()->user();
        $esAdmin = $usuarioActual->isAdmin();
        $esStaff = $esAdmin || $usuarioActual->hasRole('soporte_tecnico');
        $agentesAsignables = $esAdmin
            ? $agentes
            : $agentes->filter(fn ($agente) => $agente->hasRole('soporte_tecnico'))->values();
        $modalCreacion = 'modal-nuevo-ticket';
        $creacionActiva = old('_modal') === $modalCreacion;
        $modalReabrir = old('_modal');

        if (! $modalReabrir && session('open_ticket')) {
            $modalReabrir = 'modal-ticket-' . session('open_ticket');
        }

        if (! $modalReabrir && request()->filled('ticket')) {
            $modalReabrir = 'modal-ticket-' . request()->integer('ticket');
        }

        $inicialesDe = function (?string $nombre): string {
            $nombre = trim((string) $nombre);

            if ($nombre === '') {
                return 'U';
            }

            $partes = preg_split('/\s+/', $nombre);

            return strtoupper(substr($partes[0] ?? 'U', 0, 1) . substr($partes[1] ?? '', 0, 1));
        };
    @endphp

    <div class="space-y-6 fade-in">

        <!-- Encabezado -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Tickets</h1>
                <p class="text-sm text-gray-500 mt-1">
                    @if(auth()->user()->hasRole('colaborador'))
                        Consulta y da seguimiento a tus tickets de soporte.
                    @elseif(auth()->user()->hasRole('soporte_tecnico'))
                        Tickets asignados a ti y tickets pendientes de asignación.
                    @else
                        Administra todos los tickets registrados en el Help Desk.
                    @endif
                </p>
            </div>
            <button type="button" data-modal-open="{{ $modalCreacion }}"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-empresa-900 text-white font-semibold text-sm shadow-lg shadow-empresa-900/15 hover:bg-empresa-800 transition-all active:scale-[0.98]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                Nuevo ticket
            </button>
        </div>

        <!-- Filtros -->
        <form method="GET" action="{{ route('tickets.index') }}"
              class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-5">
            <div class="grid grid-cols-1 md:grid-cols-2 {{ $esStaff ? 'xl:grid-cols-6' : 'xl:grid-cols-5' }} gap-4 items-end">
                <div class="md:col-span-2 xl:col-span-2">
                    <label for="filter_q" class="block text-[11px] font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Buscar</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                            </svg>
                        </span>
                        <input id="filter_q" type="search" name="q" value="{{ $filtros['q'] }}"
                               placeholder="Código, título o descripción..."
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50/50 text-sm text-gray-900 placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none transition-all">
                    </div>
                </div>

                <div>
                    <label for="filter_status" class="block text-[11px] font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Estado</label>
                    <select id="filter_status" name="status"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 bg-gray-50/50 text-sm text-gray-900 focus:bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none transition-all">
                        <option value="" @selected(blank($filtros['status']))>Todos</option>
                        @foreach($estados as $estado)
                            <option value="{{ $estado->value }}" @selected($filtros['status'] === $estado->value)>
                                {{ $estado->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="filter_priority" class="block text-[11px] font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Prioridad</label>
                    <select id="filter_priority" name="priority"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 bg-gray-50/50 text-sm text-gray-900 focus:bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none transition-all">
                        <option value="" @selected(blank($filtros['priority']))>Todas</option>
                        @foreach($prioridades as $prioridad)
                            <option value="{{ $prioridad->value }}" @selected($filtros['priority'] === $prioridad->value)>
                                {{ $prioridad->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="filter_category" class="block text-[11px] font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Categoría</label>
                    <select id="filter_category" name="category_id"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 bg-gray-50/50 text-sm text-gray-900 focus:bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none transition-all">
                        <option value="" @selected(blank($filtros['category_id']))>Todas</option>
                        @foreach($categorias as $categoria)
                            <option value="{{ $categoria->id }}" @selected((string) $filtros['category_id'] === (string) $categoria->id)>
                                {{ $categoria->name }}@if(! $categoria->is_active) (inactiva)@endif
                            </option>
                        @endforeach
                    </select>
                </div>

                @if($esStaff)
                    <div>
                        <label for="filter_assigned" class="block text-[11px] font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Asignación</label>
                        <select id="filter_assigned" name="assigned_to"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 bg-gray-50/50 text-sm text-gray-900 focus:bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none transition-all">
                            <option value="" @selected(blank($filtros['assigned_to']))>Todos</option>
                            <option value="unassigned" @selected($filtros['assigned_to'] === 'unassigned')>Sin asignar</option>
                            <option value="me" @selected($filtros['assigned_to'] === 'me')>Asignados a mí</option>
                            @if($esAdmin)
                                <optgroup label="Agentes">
                                    @foreach($agentes as $agente)
                                        <option value="{{ $agente->id }}" @selected((string) $filtros['assigned_to'] === (string) $agente->id)>
                                            {{ $agente->name }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endif
                        </select>
                    </div>
                @endif
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mt-4 pt-4 border-t border-gray-100">
                <p class="text-xs text-gray-400">
                    {{ $tickets->total() }} {{ $tickets->total() === 1 ? 'ticket encontrado' : 'tickets encontrados' }}
                </p>
                <div class="flex items-center gap-2">
                    <a href="{{ route('tickets.index') }}"
                       class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-gray-200 bg-white text-gray-600 font-semibold text-xs hover:bg-gray-50 transition-all">
                        Limpiar
                    </a>
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-empresa-900 text-white font-semibold text-xs shadow-lg shadow-empresa-900/15 hover:bg-empresa-800 transition-all active:scale-[0.98]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 01-.659 1.591l-5.432 5.432a2.25 2.25 0 00-.659 1.591v2.927a2.25 2.25 0 01-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 00-.659-1.591L3.659 7.409A2.25 2.25 0 013 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0112 3z"/>
                        </svg>
                        Filtrar
                    </button>
                </div>
            </div>
        </form>

        <!-- Tabla -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="bg-gray-50/80 border-b border-gray-100">
                            <th class="px-6 py-4 text-left text-[11px] font-bold text-gray-400 uppercase tracking-wider">Ticket</th>
                            <th class="px-6 py-4 text-left text-[11px] font-bold text-gray-400 uppercase tracking-wider">Categoría</th>
                            <th class="px-6 py-4 text-left text-[11px] font-bold text-gray-400 uppercase tracking-wider">Prioridad</th>
                            <th class="px-6 py-4 text-left text-[11px] font-bold text-gray-400 uppercase tracking-wider">Estado</th>
                            <th class="px-6 py-4 text-left text-[11px] font-bold text-gray-400 uppercase tracking-wider">Creador</th>
                            <th class="px-6 py-4 text-left text-[11px] font-bold text-gray-400 uppercase tracking-wider">Asignado</th>
                            <th class="px-6 py-4 text-right text-[11px] font-bold text-gray-400 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach ($tickets as $ticket)
                            @php
                                $estadoClases = match($ticket->status->color()) {
                                    'emerald' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                                    'blue' => 'bg-blue-50 text-blue-700 border-blue-100',
                                    'amber' => 'bg-amber-50 text-amber-700 border-amber-100',
                                    'green' => 'bg-green-50 text-green-700 border-green-100',
                                    default => 'bg-gray-100 text-gray-600 border-gray-200',
                                };
                                $prioridadClases = match($ticket->priority->color()) {
                                    'blue' => 'bg-blue-50 text-blue-700 border-blue-100',
                                    'amber' => 'bg-amber-50 text-amber-700 border-amber-100',
                                    'red' => 'bg-red-50 text-red-700 border-red-100',
                                    default => 'bg-gray-100 text-gray-600 border-gray-200',
                                };
                            @endphp
                            <tr class="hover:bg-empresa-50/30 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl bg-empresa-50 text-empresa-600 flex items-center justify-center border border-empresa-100 shrink-0">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 010 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 010-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375z"/>
                                            </svg>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-[11px] font-semibold text-empresa-600">{{ $ticket->code }}</p>
                                            <p class="text-sm font-semibold text-gray-900 max-w-xs truncate">{{ $ticket->title }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <p class="text-sm text-gray-500">{{ $ticket->category?->name ?? '—' }}</p>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold border {{ $prioridadClases }}">
                                        {{ $ticket->priority->label() }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold border {{ $estadoClases }}">
                                        <span class="w-1.5 h-1.5 rounded-full bg-current opacity-70"></span>
                                        {{ $ticket->status->label() }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <p class="text-sm text-gray-600">{{ $ticket->creator?->name ?? '—' }}</p>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($ticket->assignee)
                                        <p class="text-sm text-gray-600">{{ $ticket->assignee->name }}</p>
                                    @else
                                        <span class="text-xs font-medium text-amber-600">Sin asignar</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <div class="inline-flex items-center gap-1">
                                        <button type="button" data-modal-open="modal-ticket-{{ $ticket->id }}"
                                                class="p-2 rounded-lg cursor-pointer text-gray-400 hover:text-empresa-700 hover:bg-empresa-50 transition-colors"
                                                title="Ver detalle" aria-label="Ver detalle del ticket {{ $ticket->code }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                        </button>
                                        @can('update', $ticket)
                                            <button type="button" data-modal-open="modal-editar-ticket-{{ $ticket->id }}"
                                                    class="p-2 rounded-lg cursor-pointer text-gray-400 hover:text-empresa-700 hover:bg-empresa-50 transition-colors"
                                                    title="Editar" aria-label="Editar el ticket {{ $ticket->code }}">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/>
                                                </svg>
                                            </button>
                                        @endcan
                                        @can('delete', $ticket)
                                            <button type="button"
                                                    data-confirm-delete
                                                    data-delete-action="{{ route('tickets.destroy', $ticket) }}"
                                                    data-delete-title="¿Eliminar el ticket {{ $ticket->code }}?"
                                                    data-delete-message="El ticket y su historial se eliminarán de forma permanente. Esta acción no se puede deshacer."
                                                    class="p-2 rounded-lg cursor-pointer text-gray-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                                                    title="Eliminar" aria-label="Eliminar el ticket {{ $ticket->code }}">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                                </svg>
                                            </button>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($tickets->isEmpty())
                <div class="p-12 text-center">
                    <div class="w-14 h-14 rounded-2xl bg-empresa-50 text-empresa-500 flex items-center justify-center mx-auto mb-4 border border-empresa-100">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 010 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 010-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375z"/>
                        </svg>
                    </div>
                    <p class="text-sm font-semibold text-gray-700">No hay tickets para mostrar</p>
                    <p class="text-xs text-gray-400 mt-1">Crea el primer ticket para comenzar.</p>
                </div>
            @endif

            @if($tickets->hasPages())
                <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/40">
                    {{ $tickets->links() }}
                </div>
            @endif
        </div>

    </div>

    <!-- Modal: nuevo ticket -->
    <x-modal id="{{ $modalCreacion }}" title="Nuevo ticket">
        @if ($errors->any() && ($creacionActiva || ! old('_modal')))
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl mb-5 text-sm" role="alert">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($categoriasActivas->isEmpty())
            <div class="bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3 rounded-xl mb-5 text-sm" role="alert">
                No hay categorías activas disponibles. Solicita a un administrador que active al menos una categoría antes de crear tickets.
            </div>
        @endif

        <form method="POST" action="{{ route('tickets.store') }}" class="space-y-5">
            @csrf
            <input type="hidden" name="_modal" value="{{ $modalCreacion }}">

            <div>
                <label for="new_ticket_title" class="block text-sm font-medium text-gray-700 mb-1.5">Título del ticket</label>
                <input id="new_ticket_title" type="text" name="title" value="{{ $creacionActiva ? old('title') : '' }}" required maxlength="150"
                       class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50/50 text-gray-900 placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none transition-all"
                       placeholder="Ej. No puedo conectarme a la red corporativa">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="new_ticket_category" class="block text-sm font-medium text-gray-700 mb-1.5">Categoría</label>
                    <select id="new_ticket_category" name="category_id" required
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50/50 text-gray-900 focus:bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none transition-all">
                        <option value="" disabled @selected(! $creacionActiva || old('category_id') === null)>Selecciona una categoría</option>
                        @foreach ($categoriasActivas as $categoria)
                            <option value="{{ $categoria->id }}" @selected($creacionActiva && (string) old('category_id') === (string) $categoria->id)>
                                {{ $categoria->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="new_ticket_priority" class="block text-sm font-medium text-gray-700 mb-1.5">Prioridad</label>
                    <select id="new_ticket_priority" name="priority" required
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50/50 text-gray-900 focus:bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none transition-all">
                        @foreach ($prioridades as $prioridad)
                            <option value="{{ $prioridad->value }}" @selected(($creacionActiva ? old('priority', \App\Enums\TicketPriority::Media->value) : \App\Enums\TicketPriority::Media->value) === $prioridad->value)>
                                {{ $prioridad->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="new_ticket_description" class="block text-sm font-medium text-gray-700 mb-1.5">Descripción</label>
                <textarea id="new_ticket_description" name="description" rows="6" required minlength="10"
                          class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50/50 text-gray-900 placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none transition-all resize-none"
                          placeholder="Describe el problema o la solicitud con el mayor detalle posible (mínimo 10 caracteres)...">{{ $creacionActiva ? old('description') : '' }}</textarea>
                <p class="mt-1.5 text-xs text-gray-400">El ticket se creará con estado <span class="font-semibold text-empresa-600">Abierto</span>.</p>
            </div>

            <div class="pt-4 flex items-center gap-3 border-t border-gray-100">
                <button type="submit" @disabled($categoriasActivas->isEmpty())
                        class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-empresa-900 text-white font-semibold text-sm shadow-lg shadow-empresa-900/15 hover:bg-empresa-800 transition-all active:scale-[0.98] disabled:opacity-50 disabled:cursor-not-allowed">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                    </svg>
                    Crear ticket
                </button>
                <button type="button" data-modal-close
                        class="px-6 py-3 rounded-xl border border-gray-200 bg-white text-gray-600 font-semibold text-sm hover:bg-gray-50 transition-all">
                    Cancelar
                </button>
            </div>
        </form>
    </x-modal>

    @foreach ($tickets as $ticket)
        @php
            $estadoClases = match($ticket->status->color()) {
                'emerald' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                'blue' => 'bg-blue-50 text-blue-700 border-blue-100',
                'amber' => 'bg-amber-50 text-amber-700 border-amber-100',
                'green' => 'bg-green-50 text-green-700 border-green-100',
                default => 'bg-gray-100 text-gray-600 border-gray-200',
            };
            $prioridadClases = match($ticket->priority->color()) {
                'blue' => 'bg-blue-50 text-blue-700 border-blue-100',
                'amber' => 'bg-amber-50 text-amber-700 border-amber-100',
                'red' => 'bg-red-50 text-red-700 border-red-100',
                default => 'bg-gray-100 text-gray-600 border-gray-200',
            };
            $modalEdicion = 'modal-editar-ticket-' . $ticket->id;
            $modalDetalle = 'modal-ticket-' . $ticket->id;
            $edicionActiva = old('_modal') === $modalEdicion;
            $comentarioActivo = old('_modal') === $modalDetalle;
            $puedeComentar = auth()->user()->can('comment', $ticket);
            $puedeComentarInterno = auth()->user()->can('commentInternally', $ticket);
            $puedeTomar = auth()->user()->can('take', $ticket);
            $puedeReasignar = auth()->user()->can('reassign', $ticket);
            $puedeGestionar = auth()->user()->can('manage', $ticket);
            $puedeCerrarCreador = auth()->user()->can('closeAsCreator', $ticket);
            $puedeReabrirCreador = auth()->user()->can('reopenAsCreator', $ticket);
            $puedeCalificar = auth()->user()->can('rate', $ticket);
            $calificacionActiva = old('_modal') === $modalDetalle && ($errors->has('rating') || $errors->has('rating_comment'));
            $puedeOperar = $puedeTomar || $puedeReasignar || $puedeGestionar;
        @endphp

        <!-- Modal: detalle de ticket -->
        <x-modal id="{{ $modalDetalle }}" title="Detalle del ticket" width="max-w-3xl">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 pb-5 border-b border-gray-100">
                <div class="min-w-0">
                    <p class="text-xs font-semibold text-empresa-600 tracking-wide">{{ $ticket->code }}</p>
                    <h4 class="text-lg font-bold text-gray-900 mt-1 break-words">{{ $ticket->title }}</h4>
                    <p class="text-sm text-gray-400 mt-1">{{ $ticket->category?->name ?? 'Sin categoría' }}</p>
                </div>
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold border {{ $prioridadClases }}">
                        Prioridad {{ $ticket->priority->label() }}
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold border {{ $estadoClases }}">
                        <span class="w-1.5 h-1.5 rounded-full bg-current opacity-70"></span>
                        {{ $ticket->status->label() }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-5">
                <div class="bg-gray-50/70 p-5 rounded-xl border border-gray-100">
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1.5">Categoría</p>
                    <p class="text-sm font-medium text-gray-800">{{ $ticket->category?->name ?? 'Sin categoría' }}</p>
                </div>
                <div class="bg-gray-50/70 p-5 rounded-xl border border-gray-100">
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1.5">Creador</p>
                    <p class="text-sm font-medium text-gray-800">{{ $ticket->creator?->name ?? '—' }}</p>
                </div>
                <div class="bg-gray-50/70 p-5 rounded-xl border border-gray-100">
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1.5">Agente asignado</p>
                    @if($ticket->assignee)
                        <p class="text-sm font-medium text-gray-800">{{ $ticket->assignee->name }}</p>
                    @else
                        <p class="text-sm font-medium text-amber-600">Sin asignar</p>
                    @endif
                </div>
                <div class="bg-gray-50/70 p-5 rounded-xl border border-gray-100">
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1.5">Prioridad</p>
                    <p class="text-sm font-medium text-gray-800">{{ $ticket->priority->label() }}</p>
                </div>
                <div class="bg-gray-50/70 p-5 rounded-xl border border-gray-100">
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1.5">Fecha de creación</p>
                    <p class="text-sm font-medium text-gray-800">{{ $ticket->created_at?->format('d/m/Y H:i') }}</p>
                </div>
                <div class="bg-gray-50/70 p-5 rounded-xl border border-gray-100">
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1.5">Última actualización</p>
                    <p class="text-sm font-medium text-gray-800">{{ $ticket->updated_at?->format('d/m/Y H:i') }}</p>
                </div>
                <div class="bg-gray-50/70 p-5 rounded-xl border border-gray-100">
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1.5">Resuelto el</p>
                    <p class="text-sm font-medium {{ $ticket->resolved_at ? 'text-gray-800' : 'text-gray-400' }}">
                        {{ $ticket->resolved_at?->format('d/m/Y H:i') ?? '—' }}
                    </p>
                </div>
                <div class="bg-gray-50/70 p-5 rounded-xl border border-gray-100">
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1.5">Cerrado el</p>
                    <p class="text-sm font-medium {{ $ticket->closed_at ? 'text-gray-800' : 'text-gray-400' }}">
                        {{ $ticket->closed_at?->format('d/m/Y H:i') ?? '—' }}
                    </p>
                </div>
            </div>

            @if($puedeOperar)
                <div class="mt-5 rounded-2xl border border-gray-100 bg-gray-50/40 p-5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Gestión del ticket</p>
                            <p class="text-xs text-gray-400 mt-1">Asignación, estado y prioridad según los permisos de tu rol.</p>
                        </div>

                        @if($puedeTomar)
                            <form method="POST" action="{{ route('tickets.tomar', $ticket) }}" class="shrink-0">
                                @csrf
                                <input type="hidden" name="_modal" value="{{ $modalDetalle }}">
                                <button type="submit"
                                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 text-white font-semibold text-sm shadow-lg shadow-emerald-600/15 hover:bg-emerald-700 transition-all active:scale-[0.98]">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                                    </svg>
                                    Tomar ticket
                                </button>
                            </form>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mt-4">
                        @if($puedeReasignar)
                            <form method="POST" action="{{ route('tickets.reasignar', $ticket) }}" class="rounded-xl border border-gray-100 bg-white p-4 space-y-3">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="_modal" value="{{ $modalDetalle }}">

                                <div>
                                    <label for="assign_ticket_{{ $ticket->id }}" class="block text-xs font-semibold text-gray-600 mb-1.5">Agente asignado</label>
                                    <select id="assign_ticket_{{ $ticket->id }}" name="assigned_to" @unless($esAdmin) required @endunless
                                            class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 bg-gray-50/50 text-sm text-gray-900 focus:bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none transition-all">
                                        @if($esAdmin)
                                            <option value="">Sin asignar</option>
                                        @else
                                            <option value="" disabled @selected(blank(old('assigned_to')) && is_null($ticket->assigned_to))>Selecciona un agente</option>
                                        @endif
                                        @foreach($agentesAsignables as $agente)
                                            <option value="{{ $agente->id }}" @selected((string) old('assigned_to', $ticket->assigned_to) === (string) $agente->id)>
                                                {{ $agente->name }}@if($agente->isAdmin()) (admin)@endif
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('assigned_to')
                                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <button type="submit"
                                        class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-gray-200 bg-white text-gray-700 font-semibold text-xs hover:bg-gray-50 transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5"/>
                                    </svg>
                                    Guardar asignación
                                </button>
                            </form>
                        @endif

                        @if($puedeGestionar)
                            <form method="POST" action="{{ route('tickets.gestion', $ticket) }}" class="rounded-xl border border-gray-100 bg-white p-4 space-y-3">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="_modal" value="{{ $modalDetalle }}">

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label for="manage_status_{{ $ticket->id }}" class="block text-xs font-semibold text-gray-600 mb-1.5">Estado</label>
                                        <select id="manage_status_{{ $ticket->id }}" name="status" required
                                                class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 bg-gray-50/50 text-sm text-gray-900 focus:bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none transition-all">
                                            @foreach($estados as $estado)
                                                <option value="{{ $estado->value }}" @selected(old('status', $ticket->status->value) === $estado->value)>
                                                    {{ $estado->label() }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('status')
                                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="manage_priority_{{ $ticket->id }}" class="block text-xs font-semibold text-gray-600 mb-1.5">Prioridad</label>
                                        <select id="manage_priority_{{ $ticket->id }}" name="priority" required
                                                class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 bg-gray-50/50 text-sm text-gray-900 focus:bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none transition-all">
                                            @foreach($prioridades as $prioridad)
                                                <option value="{{ $prioridad->value }}" @selected(old('priority', $ticket->priority->value) === $prioridad->value)>
                                                    {{ $prioridad->label() }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('priority')
                                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <button type="submit"
                                        class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-empresa-900 text-white font-semibold text-xs shadow-lg shadow-empresa-900/15 hover:bg-empresa-800 transition-all active:scale-[0.98]">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                    </svg>
                                    Actualizar gestión
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endif

            @if($puedeCerrarCreador || $puedeReabrirCreador)
                <div class="mt-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 rounded-xl border p-4 {{ $puedeCerrarCreador ? 'border-emerald-200 bg-emerald-50/60' : 'border-amber-200 bg-amber-50/60' }}">
                    <div>
                        @if($puedeCerrarCreador)
                            <p class="text-sm font-semibold text-emerald-800">¿El problema quedó resuelto?</p>
                            <p class="text-xs text-emerald-700/80 mt-0.5">Confirma el cierre para finalizar el ticket o reábrelo si necesitas más ayuda.</p>
                        @else
                            <p class="text-sm font-semibold text-amber-800">Este ticket está cerrado</p>
                            <p class="text-xs text-amber-700/80 mt-0.5">Si el problema volvió, reábrelo para que soporte continúe la atención.</p>
                        @endif
                    </div>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 shrink-0">
                        @if($puedeReabrirCreador)
                            <form method="POST" action="{{ route('tickets.reabrir', $ticket) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="_modal" value="{{ $modalDetalle }}">
                                <button type="submit"
                                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-amber-600 text-white font-semibold text-sm shadow-lg shadow-amber-600/15 hover:bg-amber-700 transition-all active:scale-[0.98]">
                                    {{ $puedeCerrarCreador ? 'El problema continúa' : 'Reabrir ticket' }}
                                </button>
                            </form>
                        @endif

                        @if($puedeCerrarCreador)
                            <form method="POST" action="{{ route('tickets.cerrar', $ticket) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="_modal" value="{{ $modalDetalle }}">
                                <button type="submit"
                                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 text-white font-semibold text-sm shadow-lg shadow-emerald-600/15 hover:bg-emerald-700 transition-all active:scale-[0.98]">
                                    Cerrar ticket
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endif

            @if($ticket->rating !== null)
                <div class="mt-5 rounded-xl border border-amber-200 bg-amber-50/50 p-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <p class="text-xs font-bold text-amber-900 uppercase tracking-wider">Calificación de atención</p>
                        <div class="flex items-center gap-1.5" aria-label="Calificación: {{ $ticket->rating }} de 5 estrellas">
                            @for($estrella = 1; $estrella <= 5; $estrella++)
                                <span aria-hidden="true" class="text-base leading-none {{ $estrella <= $ticket->rating ? 'text-amber-500' : 'text-gray-300' }}">&#9733;</span>
                            @endfor
                            <span class="ml-1 text-xs font-bold text-amber-900">{{ $ticket->rating }}/5</span>
                        </div>
                    </div>
                    @if($ticket->rating_comment)
                        <p class="mt-2 text-sm text-gray-700 whitespace-pre-line">{{ $ticket->rating_comment }}</p>
                    @endif
                </div>
            @elseif($puedeCalificar)
                <div class="mt-5 rounded-xl border border-empresa-200 bg-empresa-50/40 p-4">
                    <form method="POST" action="{{ route('tickets.calificar', $ticket) }}" class="space-y-3">
                        @csrf
                        <input type="hidden" name="_modal" value="{{ $modalDetalle }}">

                        @if($calificacionActiva && ($errors->has('rating') || $errors->has('rating_comment')))
                            <div class="rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs text-red-700" role="alert">
                                {{ $errors->first('rating') ?: $errors->first('rating_comment') }}
                            </div>
                        @endif

                        <fieldset>
                            <legend class="text-sm font-semibold text-gray-900">
                                Califica la atención recibida <span aria-hidden="true" class="text-red-600">*</span>
                            </legend>
                            <p class="text-xs text-gray-500 mt-0.5">
                                Selecciona de 1 a 5 estrellas. Al enviar, tu calificación quedará registrada y el ticket se cerrará.
                            </p>

                            <div class="mt-3 flex flex-wrap items-center gap-2">
                                @for($valor = 1; $valor <= 5; $valor++)
                                    <label class="inline-flex items-center gap-1.5 px-3 py-2 min-h-[44px] rounded-xl border border-gray-200 bg-white hover:border-amber-400 cursor-pointer text-xs font-semibold text-gray-700 has-[:checked]:border-amber-500 has-[:checked]:bg-amber-50 has-[:checked]:text-amber-900 has-[:focus-visible]:outline-2 has-[:focus-visible]:outline-offset-2 has-[:focus-visible]:outline-empresa-600 transition-colors">
                                        <input type="radio"
                                               name="rating"
                                               value="{{ $valor }}"
                                               required
                                               @checked($calificacionActiva && (int) old('rating') === $valor)
                                               class="accent-amber-500">
                                        <span aria-hidden="true" class="text-amber-500">&#9733;</span>
                                        <span>{{ $valor }}</span>
                                    </label>
                                @endfor
                            </div>
                        </fieldset>

                        <div>
                            <label for="rating_comment_{{ $ticket->id }}" class="block text-xs font-medium text-gray-700 mb-1">
                                Comentario opcional <span class="text-gray-400 font-normal">(máx. 500 caracteres)</span>
                            </label>
                            <textarea id="rating_comment_{{ $ticket->id }}"
                                      name="rating_comment"
                                      rows="2"
                                      maxlength="500"
                                      placeholder="Cuéntanos brevemente cómo fue la atención..."
                                      class="w-full px-3 py-2 rounded-xl border border-gray-200 bg-white text-sm text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none">{{ $calificacionActiva ? old('rating_comment') : '' }}</textarea>
                        </div>

                        <button type="submit"
                                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-empresa-600 hover:bg-empresa-700 text-white font-semibold text-sm shadow-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-empresa-600 transition-colors">
                            {{ $ticket->status === \App\Enums\TicketStatus::Cerrado ? 'Enviar calificación' : 'Enviar calificación y cerrar ticket' }}
                        </button>
                    </form>
                </div>
            @endif

            <div class="mt-5">
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-2">Descripción</p>
                <div class="bg-gray-50/70 p-5 rounded-xl border border-gray-100">
                    <p class="text-sm text-gray-700 whitespace-pre-line leading-relaxed">{{ $ticket->description }}</p>
                </div>
            </div>

            @if($ticket->attachments->isNotEmpty())
                <div class="mt-5">
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-2">Adjuntos del ticket</p>
                    <div class="space-y-2">
                        @foreach($ticket->attachments as $adjunto)
                            <x-attachment-link :attachment="$adjunto" />
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="mt-6 pt-5 border-t border-gray-100">
                <div class="flex items-center justify-between gap-3 mb-3">
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Historial de cambios</p>
                    <span class="text-[11px] font-medium text-gray-400">
                        {{ $ticket->histories->count() }} {{ $ticket->histories->count() === 1 ? 'evento' : 'eventos' }}
                    </span>
                </div>
                <x-ticket-history :histories="$ticket->histories" />
            </div>

            <div class="mt-6 pt-5 border-t border-gray-100">
                <div class="flex items-center justify-between gap-3 mb-3">
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Conversación</p>
                    <span class="text-[11px] font-medium text-gray-400">
                        {{ $ticket->comments->count() }} {{ $ticket->comments->count() === 1 ? 'mensaje' : 'mensajes' }}
                    </span>
                </div>

                @if($ticket->comments->isEmpty())
                    <div class="rounded-2xl border border-dashed border-gray-200 bg-gray-50/40 px-5 py-8 text-center">
                        <div class="w-11 h-11 rounded-xl bg-white text-gray-300 border border-gray-100 flex items-center justify-center mx-auto mb-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.076-4.076a1.526 1.526 0 011.037-.443 48.282 48.282 0 005.68-.494c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z"/>
                            </svg>
                        </div>
                        <p class="text-sm font-semibold text-gray-600">Todavía no hay mensajes</p>
                        <p class="text-xs text-gray-400 mt-1">Inicia la conversación con el equipo de soporte.</p>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach($ticket->comments as $comentario)
                            @can('view', $comentario)
                                <div class="rounded-2xl border p-4 {{ $comentario->is_internal ? 'bg-amber-50/60 border-amber-200' : 'bg-white border-gray-100' }}">
                                    <div class="flex flex-wrap items-start justify-between gap-3">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <div class="w-9 h-9 rounded-full flex items-center justify-center text-[11px] font-bold shrink-0 {{ $comentario->is_internal ? 'bg-amber-100 text-amber-800 ring-2 ring-amber-50' : 'bg-empresa-600 text-white ring-2 ring-empresa-100' }}">
                                                {{ $inicialesDe($comentario->user?->name) }}
                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-sm font-semibold text-gray-900 truncate">{{ $comentario->user?->name ?? 'Usuario' }}</p>
                                                <p class="text-[11px] text-gray-400">{{ $comentario->created_at?->format('d/m/Y H:i') }}</p>
                                            </div>
                                        </div>

                                        @if($comentario->is_internal)
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-100 text-amber-800 border border-amber-200 shrink-0">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                                                </svg>
                                                Nota interna — solo equipo
                                            </span>
                                        @endif
                                    </div>

                                    @if($comentario->body)
                                        <p class="mt-3 text-sm text-gray-700 whitespace-pre-line leading-relaxed">{{ $comentario->body }}</p>
                                    @endif

                                    @if($comentario->attachments->isNotEmpty())
                                        <div class="mt-3 space-y-2">
                                            @foreach($comentario->attachments as $adjunto)
                                                <x-attachment-link :attachment="$adjunto" />
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endcan
                        @endforeach
                    </div>
                @endif
            </div>

            @if ($errors->any() && $comentarioActivo)
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl mt-5 text-sm" role="alert">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mt-6 pt-5 border-t border-gray-100">
                @if($puedeComentar || $puedeComentarInterno)
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-3">Agregar al hilo</p>

                    <form method="POST" action="{{ route('tickets.comments.store', $ticket) }}" enctype="multipart/form-data" class="space-y-3">
                        @csrf
                        <input type="hidden" name="_modal" value="{{ $modalDetalle }}">
                        <input type="hidden" name="page" value="{{ old('page', request('page')) }}">

                        <div>
                            <label for="comment_body_{{ $ticket->id }}" class="sr-only">Comentario</label>
                            <textarea id="comment_body_{{ $ticket->id }}" name="body" rows="3" maxlength="5000"
                                      class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50/50 text-gray-900 placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none transition-all resize-none"
                                      placeholder="Escribe un comentario o adjunta un archivo...">{{ $comentarioActivo ? old('body') : '' }}</textarea>
                            <p class="mt-1.5 text-xs text-gray-400">Mínimo 2 caracteres. Puedes comentar solo con adjuntos.</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 items-start">
                            <div>
                                <label for="comment_attachments_{{ $ticket->id }}" class="block text-xs font-medium text-gray-600 mb-1.5">
                                    Adjuntos <span class="text-gray-400 font-normal">(opcional, máx. 5 · 5 MB c/u)</span>
                                </label>
                                <input id="comment_attachments_{{ $ticket->id }}" type="file" name="attachments[]" multiple
                                       accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx,.xls,.xlsx,.txt,.zip"
                                       class="block w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-empresa-50 file:text-empresa-700 hover:file:bg-empresa-100 cursor-pointer">
                            </div>

                            @if($puedeComentarInterno)
                                <div>
                                    <input type="hidden" name="is_internal" value="0">
                                    <label class="flex items-start gap-2.5 p-3 rounded-xl border border-amber-200 bg-amber-50/60 cursor-pointer hover:bg-amber-50 transition-colors">
                                        <input type="checkbox" name="is_internal" value="1" @checked($comentarioActivo && old('is_internal'))
                                               class="w-4 h-4 mt-0.5 text-amber-600 border-amber-300 rounded focus:ring-amber-500">
                                        <span>
                                            <span class="block text-xs font-semibold text-amber-800">Nota interna</span>
                                            <span class="block text-[11px] text-amber-700/70 mt-0.5">Solo la verá el equipo de soporte y administración.</span>
                                        </span>
                                    </label>
                                </div>
                            @endif
                        </div>

                        <button type="submit"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-empresa-900 text-white font-semibold text-sm shadow-lg shadow-empresa-900/15 hover:bg-empresa-800 transition-all active:scale-[0.98]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/>
                            </svg>
                            Enviar
                        </button>
                    </form>
                @else
                    <div class="flex items-start gap-3 p-4 rounded-xl bg-gray-50 border border-gray-100">
                        <svg class="w-5 h-5 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                        </svg>
                        <div>
                            <p class="text-sm font-semibold text-gray-700">El hilo está cerrado</p>
                            <p class="text-xs text-gray-400 mt-0.5">No se pueden agregar comentarios mientras el ticket esté cerrado.</p>
                        </div>
                    </div>
                @endif
            </div>

            <div class="mt-6 pt-5 border-t border-gray-100 flex flex-col sm:flex-row items-center gap-3">
                @can('update', $ticket)
                    <button type="button" data-modal-open="{{ $modalEdicion }}"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-empresa-900 text-white font-semibold text-sm shadow-lg shadow-empresa-900/15 hover:bg-empresa-800 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/>
                        </svg>
                        Editar ticket
                    </button>
                @endcan

                <button type="button" data-modal-close
                        class="w-full sm:w-auto inline-flex items-center justify-center px-5 py-2.5 rounded-xl border border-gray-200 bg-white text-gray-600 font-semibold text-sm hover:bg-gray-50 transition-all">
                    Cerrar
                </button>

                @can('delete', $ticket)
                    <button type="button"
                            data-confirm-delete
                            data-delete-action="{{ route('tickets.destroy', $ticket) }}"
                            data-delete-title="¿Eliminar el ticket {{ $ticket->code }}?"
                            data-delete-message="El ticket y su historial se eliminarán de forma permanente. Esta acción no se puede deshacer."
                            class="w-full sm:w-auto sm:ml-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl border border-red-200 bg-white text-red-600 font-semibold text-sm hover:bg-red-50 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                        </svg>
                        Eliminar ticket
                    </button>
                @endcan
            </div>
        </x-modal>

        @can('update', $ticket)
            <!-- Modal: editar ticket -->
            <x-modal id="{{ $modalEdicion }}" title="Editar ticket">
                <div class="flex items-center gap-3 pb-5 border-b border-gray-100">
                    <span class="w-10 h-10 rounded-xl bg-empresa-50 text-empresa-600 flex items-center justify-center border border-empresa-100 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 010 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 010-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375z"/>
                        </svg>
                    </span>
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-gray-900">{{ $ticket->code }}</p>
                        <p class="text-xs text-gray-400 truncate">{{ $ticket->creator?->name ?? '—' }} · {{ $ticket->created_at?->format('d/m/Y H:i') }}</p>
                    </div>
                </div>

                @if ($errors->any() && $edicionActiva)
                    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl mt-5 text-sm" role="alert">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('tickets.update', $ticket) }}" class="space-y-5 mt-5">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_modal" value="{{ $modalEdicion }}">

                    <div>
                        <label for="edit_ticket_title_{{ $ticket->id }}" class="block text-sm font-medium text-gray-700 mb-1.5">Título del ticket</label>
                        <input id="edit_ticket_title_{{ $ticket->id }}" type="text" name="title"
                               value="{{ $edicionActiva ? old('title') : $ticket->title }}" required maxlength="150"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50/50 text-gray-900 focus:bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none transition-all">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="edit_ticket_category_{{ $ticket->id }}" class="block text-sm font-medium text-gray-700 mb-1.5">Categoría</label>
                            <select id="edit_ticket_category_{{ $ticket->id }}" name="category_id" required
                                    class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50/50 text-gray-900 focus:bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none transition-all">
                                @foreach ($categorias as $categoria)
                                    <option value="{{ $categoria->id }}" @selected((string) ($edicionActiva ? old('category_id', $ticket->category_id) : $ticket->category_id) === (string) $categoria->id)>
                                        {{ $categoria->name }}@if(! $categoria->is_active) (inactiva)@endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="edit_ticket_priority_{{ $ticket->id }}" class="block text-sm font-medium text-gray-700 mb-1.5">Prioridad</label>
                            <select id="edit_ticket_priority_{{ $ticket->id }}" name="priority" required
                                    class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50/50 text-gray-900 focus:bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none transition-all">
                                @foreach ($prioridades as $prioridad)
                                    <option value="{{ $prioridad->value }}" @selected(($edicionActiva ? old('priority', $ticket->priority->value) : $ticket->priority->value) === $prioridad->value)>
                                        {{ $prioridad->label() }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="edit_ticket_status_{{ $ticket->id }}" class="block text-sm font-medium text-gray-700 mb-1.5">Estado</label>
                        <select id="edit_ticket_status_{{ $ticket->id }}" name="status" required
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50/50 text-gray-900 focus:bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none transition-all">
                            @foreach ($estados as $estado)
                                <option value="{{ $estado->value }}" @selected(($edicionActiva ? old('status', $ticket->status->value) : $ticket->status->value) === $estado->value)>
                                    {{ $estado->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="edit_ticket_description_{{ $ticket->id }}" class="block text-sm font-medium text-gray-700 mb-1.5">Descripción</label>
                        <textarea id="edit_ticket_description_{{ $ticket->id }}" name="description" rows="6" required minlength="10"
                                  class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50/50 text-gray-900 focus:bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none transition-all resize-none">{{ $edicionActiva ? old('description') : $ticket->description }}</textarea>
                    </div>

                    <div class="pt-4 flex items-center gap-3 border-t border-gray-100">
                        <button type="submit"
                                class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-empresa-900 text-white font-semibold text-sm shadow-lg shadow-empresa-900/15 hover:bg-empresa-800 transition-all active:scale-[0.98]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                            </svg>
                            Guardar cambios
                        </button>
                        <button type="button" data-modal-close
                                class="px-6 py-3 rounded-xl border border-gray-200 bg-white text-gray-600 font-semibold text-sm hover:bg-gray-50 transition-all">
                            Cancelar
                        </button>
                    </div>
                </form>
            </x-modal>
        @endcan
    @endforeach

    @if ($modalReabrir)
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                openModal(@json($modalReabrir));
            });
        </script>
    @elseif ($errors->any() || request()->boolean('crear'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                openModal(@json($modalCreacion));
            });
        </script>
    @endif
@endsection
