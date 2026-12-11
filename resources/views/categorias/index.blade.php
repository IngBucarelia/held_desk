@extends('layouts.admin')

@section('pageTitle', 'Categorías')

@section('body')
    @php
        $modalCreacion = 'modal-nueva-categoria';
        $creacionActiva = old('_modal') === $modalCreacion;
        $modalReabrir = old('_modal');
    @endphp

    <div class="space-y-6 fade-in">

        <!-- Encabezado -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Categorías</h1>
                <p class="text-sm text-gray-500 mt-1">Administra las categorías disponibles para clasificar los tickets de soporte.</p>
            </div>
            <button type="button" data-modal-open="{{ $modalCreacion }}"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-empresa-900 text-white font-semibold text-sm shadow-lg shadow-empresa-900/15 hover:bg-empresa-800 transition-all active:scale-[0.98]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                Nueva categoría
            </button>
        </div>

        <!-- Tabla -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="bg-gray-50/80 border-b border-gray-100">
                            <th class="px-6 py-4 text-left text-[11px] font-bold text-gray-400 uppercase tracking-wider">Categoría</th>
                            <th class="px-6 py-4 text-left text-[11px] font-bold text-gray-400 uppercase tracking-wider">Descripción</th>
                            <th class="px-6 py-4 text-left text-[11px] font-bold text-gray-400 uppercase tracking-wider">Tickets</th>
                            <th class="px-6 py-4 text-left text-[11px] font-bold text-gray-400 uppercase tracking-wider">Estado</th>
                            <th class="px-6 py-4 text-right text-[11px] font-bold text-gray-400 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach ($categorias as $categoria)
                            <tr class="hover:bg-empresa-50/30 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl bg-empresa-50 text-empresa-600 flex items-center justify-center border border-empresa-100 shrink-0">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-sm font-semibold text-gray-900">{{ $categoria->name }}</p>
                                            <p class="text-[11px] text-gray-400">{{ $categoria->slug }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-sm text-gray-500 max-w-md">
                                        {{ $categoria->description ? \Illuminate\Support\Str::limit($categoria->description, 90) : '—' }}
                                    </p>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold border bg-gray-50 text-gray-600 border-gray-200">
                                        {{ $categoria->tickets_count }} {{ $categoria->tickets_count === 1 ? 'ticket' : 'tickets' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($categoria->is_active)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold border bg-empresa-50 text-empresa-700 border-empresa-100">
                                            <span class="w-1.5 h-1.5 rounded-full bg-empresa-500"></span>
                                            Activa
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold border bg-gray-100 text-gray-500 border-gray-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                                            Inactiva
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <div class="inline-flex items-center gap-1">
                                        <button type="button" data-modal-open="modal-editar-categoria-{{ $categoria->id }}"
                                                class="p-2 rounded-lg cursor-pointer text-gray-400 hover:text-empresa-700 hover:bg-empresa-50 transition-colors"
                                                title="Editar" aria-label="Editar la categoría {{ $categoria->name }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/>
                                            </svg>
                                        </button>
                                        <button type="button"
                                                data-confirm-delete
                                                data-delete-action="{{ route('categorias.destroy', $categoria) }}"
                                                data-delete-title="¿Eliminar la categoría {{ $categoria->name }}?"
                                                data-delete-message="Solo se eliminará si no tiene tickets asociados. Esta acción no se puede deshacer."
                                                class="p-2 rounded-lg cursor-pointer text-gray-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                                                title="Eliminar" aria-label="Eliminar la categoría {{ $categoria->name }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($categorias->isEmpty())
                <div class="p-12 text-center">
                    <div class="w-14 h-14 rounded-2xl bg-empresa-50 text-empresa-500 flex items-center justify-center mx-auto mb-4 border border-empresa-100">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z"/>
                        </svg>
                    </div>
                    <p class="text-sm font-semibold text-gray-700">No hay categorías registradas</p>
                    <p class="text-xs text-gray-400 mt-1">Crea la primera categoría para clasificar los tickets.</p>
                </div>
            @endif

            @if($categorias->hasPages())
                <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/40">
                    {{ $categorias->links() }}
                </div>
            @endif
        </div>

    </div>

    <!-- Modal: nueva categoría -->
    <x-modal id="{{ $modalCreacion }}" title="Nueva categoría" width="max-w-xl">
        @if ($errors->any() && ($creacionActiva || ! old('_modal')))
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl mb-5 text-sm" role="alert">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('categorias.store') }}" class="space-y-5">
            @csrf
            <input type="hidden" name="_modal" value="{{ $modalCreacion }}">

            <div>
                <label for="new_category_name" class="block text-sm font-medium text-gray-700 mb-1.5">Nombre de la categoría</label>
                <input id="new_category_name" type="text" name="name" value="{{ $creacionActiva ? old('name') : '' }}" required
                       class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50/50 text-gray-900 placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none transition-all"
                       placeholder="Ej. Redes y Conectividad">
                <p class="mt-1.5 text-xs text-gray-400">El slug se generará automáticamente a partir del nombre.</p>
            </div>

            <div>
                <label for="new_category_description" class="block text-sm font-medium text-gray-700 mb-1.5">
                    Descripción <span class="text-gray-400 font-normal">(opcional)</span>
                </label>
                <textarea id="new_category_description" name="description" rows="4"
                          class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50/50 text-gray-900 placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none transition-all resize-none"
                          placeholder="Describe brevemente qué tipo de solicitudes agrupa esta categoría...">{{ $creacionActiva ? old('description') : '' }}</textarea>
            </div>

            <div>
                <input type="hidden" name="is_active" value="0">
                <label class="flex items-start gap-3 p-4 rounded-xl border border-gray-200 bg-gray-50/50 cursor-pointer hover:bg-gray-50 transition-colors">
                    <input type="checkbox" name="is_active" value="1" @checked($creacionActiva ? old('is_active', true) : true)
                           class="w-4 h-4 mt-0.5 text-empresa-600 border-gray-300 rounded focus:ring-empresa-500">
                    <span>
                        <span class="block text-sm font-medium text-gray-800">Categoría activa</span>
                        <span class="block text-xs text-gray-400 mt-0.5">Solo las categorías activas estarán disponibles para nuevos tickets.</span>
                    </span>
                </label>
            </div>

            <div class="pt-4 flex items-center gap-3 border-t border-gray-100">
                <button type="submit"
                        class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-empresa-900 text-white font-semibold text-sm shadow-lg shadow-empresa-900/15 hover:bg-empresa-800 transition-all active:scale-[0.98]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                    </svg>
                    Guardar categoría
                </button>
                <button type="button" data-modal-close
                        class="px-6 py-3 rounded-xl border border-gray-200 bg-white text-gray-600 font-semibold text-sm hover:bg-gray-50 transition-all">
                    Cancelar
                </button>
            </div>
        </form>
    </x-modal>

    @foreach ($categorias as $categoria)
        @php
            $modalEdicion = 'modal-editar-categoria-' . $categoria->id;
            $edicionActiva = old('_modal') === $modalEdicion;
        @endphp

        <!-- Modal: editar categoría -->
        <x-modal id="{{ $modalEdicion }}" title="Editar categoría" width="max-w-xl">
            <div class="flex items-center gap-3 pb-5 border-b border-gray-100">
                <span class="w-10 h-10 rounded-xl bg-empresa-50 text-empresa-600 flex items-center justify-center border border-empresa-100 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z"/>
                    </svg>
                </span>
                <div class="min-w-0">
                    <h4 class="text-base font-bold text-gray-900 truncate">{{ $categoria->name }}</h4>
                    <p class="text-xs text-gray-400 truncate">{{ $categoria->slug }}</p>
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

            <form method="POST" action="{{ route('categorias.update', $categoria) }}" class="space-y-5 mt-5">
                @csrf
                @method('PUT')
                <input type="hidden" name="_modal" value="{{ $modalEdicion }}">

                <div>
                    <label for="edit_category_name_{{ $categoria->id }}" class="block text-sm font-medium text-gray-700 mb-1.5">Nombre de la categoría</label>
                    <input id="edit_category_name_{{ $categoria->id }}" type="text" name="name"
                           value="{{ $edicionActiva ? old('name') : $categoria->name }}" required
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50/50 text-gray-900 placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none transition-all">
                </div>

                <div>
                    <label for="edit_category_slug_{{ $categoria->id }}" class="block text-sm font-medium text-gray-700 mb-1.5">Slug actual</label>
                    <input id="edit_category_slug_{{ $categoria->id }}" type="text" value="{{ $categoria->slug }}" readonly disabled
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-100 text-gray-500 cursor-not-allowed outline-none">
                    <p class="mt-1.5 text-xs text-gray-400">El slug se actualiza automáticamente si cambias el nombre.</p>
                </div>

                <div>
                    <label for="edit_category_description_{{ $categoria->id }}" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Descripción <span class="text-gray-400 font-normal">(opcional)</span>
                    </label>
                    <textarea id="edit_category_description_{{ $categoria->id }}" name="description" rows="4"
                              class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50/50 text-gray-900 placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none transition-all resize-none"
                              placeholder="Describe brevemente qué tipo de solicitudes agrupa esta categoría...">{{ $edicionActiva ? old('description') : $categoria->description }}</textarea>
                </div>

                <div>
                    <input type="hidden" name="is_active" value="0">
                    <label class="flex items-start gap-3 p-4 rounded-xl border border-gray-200 bg-gray-50/50 cursor-pointer hover:bg-gray-50 transition-colors">
                        <input type="checkbox" name="is_active" value="1" @checked($edicionActiva ? old('is_active', $categoria->is_active) : $categoria->is_active)
                               class="w-4 h-4 mt-0.5 text-empresa-600 border-gray-300 rounded focus:ring-empresa-500">
                        <span>
                            <span class="block text-sm font-medium text-gray-800">Categoría activa</span>
                            <span class="block text-xs text-gray-400 mt-0.5">Solo las categorías activas estarán disponibles para nuevos tickets.</span>
                        </span>
                    </label>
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
