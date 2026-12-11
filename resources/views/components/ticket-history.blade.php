@props(['histories'])

@php
    $etiquetas = [
        'created' => 'Creación',
        'status' => 'Estado',
        'priority' => 'Prioridad',
        'assigned_to' => 'Agente asignado',
        'category_id' => 'Categoría',
        'rating' => 'Calificación',
    ];
@endphp

<div>
    @if($histories->isEmpty())
        <div class="rounded-xl border border-dashed border-gray-200 bg-gray-50/40 px-5 py-6 text-center">
            <p class="text-sm font-medium text-gray-500">Sin cambios registrados todavía.</p>
            <p class="text-xs text-gray-400 mt-1">El historial aparecerá cuando se modifiquen estado, prioridad, agente o categoría.</p>
        </div>
    @else
        <div class="max-h-64 overflow-auto rounded-xl border border-gray-100">
            <table class="min-w-full text-left">
                <thead class="sticky top-0 bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-[11px] font-bold text-gray-400 uppercase tracking-wider">Fecha</th>
                        <th class="px-4 py-3 text-[11px] font-bold text-gray-400 uppercase tracking-wider">Autor</th>
                        <th class="px-4 py-3 text-[11px] font-bold text-gray-400 uppercase tracking-wider">Campo</th>
                        <th class="px-4 py-3 text-[11px] font-bold text-gray-400 uppercase tracking-wider">Cambio</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 bg-white">
                    @foreach($histories as $history)
                        <tr class="hover:bg-gray-50/60 transition-colors">
                            <td class="px-4 py-3 whitespace-nowrap text-xs text-gray-400">
                                {{ $history->created_at?->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-xs font-medium text-gray-600">
                                {{ $history->user?->name ?? 'Sistema' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-xs font-semibold text-gray-700">
                                {{ $etiquetas[$history->field] ?? $history->field }}
                            </td>
                            <td class="px-4 py-3 text-xs text-gray-500">
                                <span class="inline-flex items-center gap-1.5 flex-wrap">
                                    <span class="px-2 py-0.5 rounded-md bg-gray-100 text-gray-500">{{ $history->old_value ?? '—' }}</span>
                                    <svg class="w-3 h-3 text-gray-300 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12l-7.5 7.5M21 12H3"/>
                                    </svg>
                                    <span class="px-2 py-0.5 rounded-md bg-empresa-50 text-empresa-700 font-medium">{{ $history->new_value ?? '—' }}</span>
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
