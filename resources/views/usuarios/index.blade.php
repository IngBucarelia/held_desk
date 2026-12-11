@extends('layouts.admin')

@section('pageTitle', 'Usuarios y Roles')

@section('body')
    @php
        $modalCreacion = 'modal-nuevo-usuario';
        $creacionActiva = old('_modal') === $modalCreacion;
        $modalReabrir = old('_modal');
    @endphp

    <div class="space-y-6 fade-in">

        <!-- Encabezado -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Usuarios y Roles</h1>
                <p class="text-sm text-gray-500 mt-1">Administra los usuarios del sistema y asigna sus roles de acceso.</p>
            </div>
            <button type="button" data-modal-open="{{ $modalCreacion }}"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-empresa-900 text-white font-semibold text-sm shadow-lg shadow-empresa-900/15 hover:bg-empresa-800 transition-all active:scale-[0.98]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                Nuevo usuario
            </button>
        </div>

        <!-- Tabla -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="bg-gray-50/80 border-b border-gray-100">
                            <th class="px-6 py-4 text-left text-[11px] font-bold text-gray-400 uppercase tracking-wider">Usuario</th>
                            <th class="px-6 py-4 text-left text-[11px] font-bold text-gray-400 uppercase tracking-wider">Correo</th>
                            <th class="px-6 py-4 text-left text-[11px] font-bold text-gray-400 uppercase tracking-wider">Rol</th>
                            <th class="px-6 py-4 text-left text-[11px] font-bold text-gray-400 uppercase tracking-wider">Estado</th>
                            <th class="px-6 py-4 text-right text-[11px] font-bold text-gray-400 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach ($usuarios as $usuario)
                            @php
                                $rolClases = match($usuario->role?->slug) {
                                    'admin' => 'bg-gray-100 text-gray-700 border-gray-200',
                                    'soporte_tecnico' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                                    default => 'bg-empresa-50 text-empresa-700 border-empresa-100',
                                };
                                $partes = preg_split('/\s+/', trim($usuario->name));
                                $inicialesUsuario = strtoupper(substr($partes[0] ?? 'U', 0, 1) . substr($partes[1] ?? '', 0, 1));
                            @endphp
                            <tr class="hover:bg-empresa-50/30 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-empresa-600 text-white flex items-center justify-center text-[11px] font-bold shrink-0">
                                            {{ $inicialesUsuario }}
                                        </div>
                                        <div>
                                            <p class="text-sm font-semibold text-gray-900">{{ $usuario->name }}</p>
                                            @if($usuario->id === auth()->id())
                                                <p class="text-[11px] text-empresa-500 font-medium">Tú</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <p class="text-sm text-gray-500">{{ $usuario->email }}</p>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold border {{ $rolClases }}">
                                        {{ $usuario->role?->name ?? 'Sin rol' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($usuario->is_active)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold border bg-empresa-50 text-empresa-700 border-empresa-100">
                                            <span class="w-1.5 h-1.5 rounded-full bg-empresa-500"></span>
                                            Activo
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold border bg-amber-50 text-amber-700 border-amber-100">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                            Suspendido
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <div class="inline-flex items-center gap-1">
                                        <button type="button" data-modal-open="modal-usuario-{{ $usuario->id }}"
                                                class="p-2 rounded-lg cursor-pointer text-gray-400 hover:text-empresa-700 hover:bg-empresa-50 transition-colors"
                                                title="Ver detalle" aria-label="Ver detalle de {{ $usuario->name }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                        </button>
                                        <button type="button" data-modal-open="modal-editar-usuario-{{ $usuario->id }}"
                                                class="p-2 rounded-lg cursor-pointer text-gray-400 hover:text-empresa-700 hover:bg-empresa-50 transition-colors"
                                                title="Editar" aria-label="Editar a {{ $usuario->name }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/>
                                            </svg>
                                        </button>
                                        @if($usuario->id !== auth()->id())
                                            @if($usuario->is_active)
                                                <button type="button"
                                                        data-confirm-status
                                                        data-status-tone="suspender"
                                                        data-status-action="{{ route('usuarios.estado', $usuario) }}"
                                                        data-status-title="¿Suspender a {{ $usuario->name }}?"
                                                        data-status-message="El usuario no podrá iniciar sesión ni usar el sistema mientras esté suspendido. No se eliminará ningún dato."
                                                        data-status-confirm="Sí, suspender"
                                                        class="p-2 rounded-lg cursor-pointer text-gray-400 hover:text-amber-600 hover:bg-amber-50 transition-colors"
                                                        title="Suspender" aria-label="Suspender a {{ $usuario->name }}">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25v13.5m-7.5-13.5v13.5"/>
                                                    </svg>
                                                </button>
                                            @else
                                                <button type="button"
                                                        data-confirm-status
                                                        data-status-tone="activar"
                                                        data-status-action="{{ route('usuarios.estado', $usuario) }}"
                                                        data-status-title="¿Reactivar a {{ $usuario->name }}?"
                                                        data-status-message="El usuario recuperará el acceso al sistema inmediatamente. Sus datos y su historial se conservan."
                                                        data-status-confirm="Sí, reactivar"
                                                        class="p-2 rounded-lg cursor-pointer text-gray-400 hover:text-emerald-600 hover:bg-emerald-50 transition-colors"
                                                        title="Reactivar" aria-label="Reactivar a {{ $usuario->name }}">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.347a1.125 1.125 0 010 1.972l-11.54 6.347a1.125 1.125 0 01-1.667-.986V5.653z"/>
                                                    </svg>
                                                </button>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($usuarios->isEmpty())
                <div class="p-12 text-center">
                    <div class="w-14 h-14 rounded-2xl bg-empresa-50 text-empresa-500 flex items-center justify-center mx-auto mb-4 border border-empresa-100">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                        </svg>
                    </div>
                    <p class="text-sm font-semibold text-gray-700">No hay usuarios registrados</p>
                    <p class="text-xs text-gray-400 mt-1">Crea el primer usuario para comenzar.</p>
                </div>
            @endif

            @if($usuarios->hasPages())
                <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/40">
                    {{ $usuarios->links() }}
                </div>
            @endif
        </div>

    </div>

    <!-- Modal: nuevo usuario -->
    <x-modal id="{{ $modalCreacion }}" title="Nuevo usuario">
        @if ($errors->any() && ($creacionActiva || ! old('_modal')))
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl mb-5 text-sm" role="alert">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('usuarios.store') }}" class="space-y-5">
            @csrf
            <input type="hidden" name="_modal" value="{{ $modalCreacion }}">

            <div>
                <label for="new_user_name" class="block text-sm font-medium text-gray-700 mb-1.5">Nombre completo</label>
                <input id="new_user_name" type="text" name="name" value="{{ $creacionActiva ? old('name') : '' }}" required
                       class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50/50 text-gray-900 placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none transition-all"
                       placeholder="Ej. María Fernanda Gómez">
            </div>

            <div>
                <label for="new_user_email" class="block text-sm font-medium text-gray-700 mb-1.5">Correo electrónico</label>
                <input id="new_user_email" type="email" name="email" value="{{ $creacionActiva ? old('email') : '' }}" required
                       class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50/50 text-gray-900 placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none transition-all"
                       placeholder="usuario@empresa.com">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="new_user_password" class="block text-sm font-medium text-gray-700 mb-1.5">Contraseña</label>
                    <input id="new_user_password" type="password" name="password" required minlength="8" autocomplete="new-password"
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50/50 text-gray-900 focus:bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none transition-all"
                           placeholder="Mínimo 8 caracteres">
                </div>
                <div>
                    <label for="new_user_password_confirmation" class="block text-sm font-medium text-gray-700 mb-1.5">Confirmar contraseña</label>
                    <input id="new_user_password_confirmation" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password"
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50/50 text-gray-900 focus:bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none transition-all"
                           placeholder="Repite la contraseña">
                </div>
            </div>

            <div>
                <label for="new_user_role" class="block text-sm font-medium text-gray-700 mb-1.5">Rol del usuario</label>
                <select id="new_user_role" name="role_id" required
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50/50 text-gray-900 focus:bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none transition-all">
                    <option value="" disabled @selected(! $creacionActiva || old('role_id') === null)>Selecciona un rol</option>
                    @foreach ($roles as $rol)
                        <option value="{{ $rol->id }}" @selected($creacionActiva && (string) old('role_id') === (string) $rol->id)>
                            {{ $rol->name }}
                        </option>
                    @endforeach
                </select>
                <p class="mt-1.5 text-xs text-gray-400">El rol define los permisos y accesos del usuario.</p>
            </div>

            <div class="pt-4 flex items-center gap-3 border-t border-gray-100">
                <button type="submit"
                        class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-empresa-900 text-white font-semibold text-sm shadow-lg shadow-empresa-900/15 hover:bg-empresa-800 transition-all active:scale-[0.98]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                    </svg>
                    Guardar usuario
                </button>
                <button type="button" data-modal-close
                        class="px-6 py-3 rounded-xl border border-gray-200 bg-white text-gray-600 font-semibold text-sm hover:bg-gray-50 transition-all">
                    Cancelar
                </button>
            </div>
        </form>
    </x-modal>

    @foreach ($usuarios as $usuario)
        @php
            $rolClases = match($usuario->role?->slug) {
                'admin' => 'bg-gray-100 text-gray-700 border-gray-200',
                'soporte_tecnico' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                default => 'bg-empresa-50 text-empresa-700 border-empresa-100',
            };
            $partes = preg_split('/\s+/', trim($usuario->name));
            $inicialesUsuario = strtoupper(substr($partes[0] ?? 'U', 0, 1) . substr($partes[1] ?? '', 0, 1));
            $modalEdicion = 'modal-editar-usuario-' . $usuario->id;
            $edicionActiva = old('_modal') === $modalEdicion;
        @endphp

        <!-- Modal: detalle de usuario -->
        <x-modal id="modal-usuario-{{ $usuario->id }}" title="Detalle del usuario" width="max-w-lg">
            <div class="flex items-center gap-4 pb-5 border-b border-gray-100">
                <div class="w-14 h-14 rounded-full bg-empresa-600 text-white flex items-center justify-center text-lg font-bold shrink-0 ring-2 ring-empresa-100">
                    {{ $inicialesUsuario }}
                </div>
                <div class="min-w-0">
                    <h4 class="text-lg font-bold text-gray-900 truncate">{{ $usuario->name }}</h4>
                    <p class="text-sm text-gray-400 truncate">{{ $usuario->email }}</p>
                    <div class="mt-2">
                        @if($usuario->is_active)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold border bg-empresa-50 text-empresa-700 border-empresa-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-empresa-500"></span>
                                Activo
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold border bg-amber-50 text-amber-700 border-amber-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                Suspendido
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-5">
                <div class="bg-gray-50/70 p-5 rounded-xl border border-gray-100">
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1.5">Rol asignado</p>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold border {{ $rolClases }}">
                        {{ $usuario->role?->name ?? 'Sin rol' }}
                    </span>
                </div>
                <div class="bg-gray-50/70 p-5 rounded-xl border border-gray-100">
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1.5">Fecha de registro</p>
                    <p class="text-sm font-medium text-gray-800">{{ $usuario->created_at?->format('d/m/Y H:i') }}</p>
                </div>
            </div>

            <div class="mt-6 pt-5 border-t border-gray-100 flex flex-col sm:flex-row items-center gap-3">
                <button type="button" data-modal-open="{{ $modalEdicion }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-empresa-900 text-white font-semibold text-sm shadow-lg shadow-empresa-900/15 hover:bg-empresa-800 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/>
                    </svg>
                    Editar usuario
                </button>
                <button type="button" data-modal-close
                        class="w-full sm:w-auto inline-flex items-center justify-center px-5 py-2.5 rounded-xl border border-gray-200 bg-white text-gray-600 font-semibold text-sm hover:bg-gray-50 transition-all">
                    Cerrar
                </button>
            </div>
        </x-modal>

        <!-- Modal: editar usuario -->
        <x-modal id="{{ $modalEdicion }}" title="Editar usuario">
            <div class="flex items-center gap-4 pb-5 border-b border-gray-100">
                <div class="w-12 h-12 rounded-full bg-empresa-600 text-white flex items-center justify-center text-sm font-bold shrink-0 ring-2 ring-empresa-100">
                    {{ $inicialesUsuario }}
                </div>
                <div class="min-w-0">
                    <h4 class="text-base font-bold text-gray-900 truncate">{{ $usuario->name }}</h4>
                    <p class="text-xs text-gray-400 truncate">{{ $usuario->email }}</p>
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

            <form method="POST" action="{{ route('usuarios.update', $usuario) }}" class="space-y-5 mt-5">
                @csrf
                @method('PUT')
                <input type="hidden" name="_modal" value="{{ $modalEdicion }}">

                <div>
                    <label for="edit_user_name_{{ $usuario->id }}" class="block text-sm font-medium text-gray-700 mb-1.5">Nombre completo</label>
                    <input id="edit_user_name_{{ $usuario->id }}" type="text" name="name"
                           value="{{ $edicionActiva ? old('name') : $usuario->name }}" required
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50/50 text-gray-900 focus:bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none transition-all">
                </div>

                <div>
                    <label for="edit_user_email_{{ $usuario->id }}" class="block text-sm font-medium text-gray-700 mb-1.5">Correo electrónico</label>
                    <input id="edit_user_email_{{ $usuario->id }}" type="email" name="email"
                           value="{{ $edicionActiva ? old('email') : $usuario->email }}" required
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50/50 text-gray-900 focus:bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none transition-all">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="edit_user_password_{{ $usuario->id }}" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Nueva contraseña <span class="text-gray-400 font-normal">(opcional)</span>
                        </label>
                        <input id="edit_user_password_{{ $usuario->id }}" type="password" name="password" minlength="8" autocomplete="new-password"
                               placeholder="Deja vacío para no cambiarla"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50/50 text-gray-900 focus:bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none transition-all">
                    </div>
                    <div>
                        <label for="edit_user_password_confirmation_{{ $usuario->id }}" class="block text-sm font-medium text-gray-700 mb-1.5">Confirmar contraseña</label>
                        <input id="edit_user_password_confirmation_{{ $usuario->id }}" type="password" name="password_confirmation" minlength="8" autocomplete="new-password"
                               placeholder="Repite la nueva contraseña"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50/50 text-gray-900 focus:bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none transition-all">
                    </div>
                </div>

                <div>
                    <label for="edit_user_role_{{ $usuario->id }}" class="block text-sm font-medium text-gray-700 mb-1.5">Rol del usuario</label>
                    <select id="edit_user_role_{{ $usuario->id }}" name="role_id" required
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50/50 text-gray-900 focus:bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none transition-all">
                        @foreach ($roles as $rol)
                            <option value="{{ $rol->id }}" @selected((string) ($edicionActiva ? old('role_id', $usuario->role_id) : $usuario->role_id) === (string) $rol->id)>
                                {{ $rol->name }}
                            </option>
                        @endforeach
                    </select>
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

    <x-confirm-user-status />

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

    <script>
        (function () {
            const clasesBarra = ['bg-gradient-to-r', 'from-amber-400', 'via-amber-500', 'to-orange-500', 'from-emerald-400', 'via-emerald-500', 'to-green-500'];
            const clasesCaja = ['bg-gradient-to-br', 'from-amber-50', 'to-amber-100', 'text-amber-500', 'ring-amber-50/60', 'from-emerald-50', 'to-emerald-100', 'text-emerald-600', 'ring-emerald-50/60'];
            const clasesBoton = ['bg-amber-500', 'shadow-amber-500/20', 'hover:bg-amber-600', 'bg-emerald-600', 'shadow-emerald-600/20', 'hover:bg-emerald-700'];

            const tonos = {
                suspender: {
                    barra: ['bg-gradient-to-r', 'from-amber-400', 'via-amber-500', 'to-orange-500'],
                    caja: ['bg-gradient-to-br', 'from-amber-50', 'to-amber-100', 'text-amber-500', 'ring-amber-50/60'],
                    boton: ['bg-amber-500', 'shadow-amber-500/20', 'hover:bg-amber-600'],
                },
                activar: {
                    barra: ['bg-gradient-to-r', 'from-emerald-400', 'via-emerald-500', 'to-green-500'],
                    caja: ['bg-gradient-to-br', 'from-emerald-50', 'to-emerald-100', 'text-emerald-600', 'ring-emerald-50/60'],
                    boton: ['bg-emerald-600', 'shadow-emerald-600/20', 'hover:bg-emerald-700'],
                },
            };

            function aplicarTono(elemento, todas, seleccionadas) {
                elemento.classList.remove(...todas);
                elemento.classList.add(...seleccionadas);
            }

            document.addEventListener('click', function (event) {
                const trigger = event.target.closest('[data-confirm-status]');
                if (!trigger) return;

                const modal = document.getElementById('modal-estado-usuario');
                const form = document.getElementById('form-estado');
                if (!modal || !form) return;

                const tono = trigger.getAttribute('data-status-tone') === 'activar' ? 'activar' : 'suspender';

                form.action = trigger.getAttribute('data-status-action') || '';
                document.getElementById('estado-titulo').textContent = trigger.getAttribute('data-status-title') || '¿Cambiar el estado de este usuario?';
                document.getElementById('estado-mensaje').textContent = trigger.getAttribute('data-status-message') || 'El acceso del usuario cambiará de inmediato.';
                document.getElementById('estado-confirmar').textContent = trigger.getAttribute('data-status-confirm') || 'Confirmar';

                document.getElementById('estado-icono-suspender').classList.toggle('hidden', tono !== 'suspender');
                document.getElementById('estado-icono-activar').classList.toggle('hidden', tono !== 'activar');

                aplicarTono(document.getElementById('estado-barra'), clasesBarra, tonos[tono].barra);
                aplicarTono(document.getElementById('estado-icono-caja'), clasesCaja, tonos[tono].caja);
                aplicarTono(document.getElementById('estado-confirmar'), clasesBoton, tonos[tono].boton);

                openModal('modal-estado-usuario');
            });
        })();
    </script>
@endsection
