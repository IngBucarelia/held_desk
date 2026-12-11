<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('pageTitle', 'Panel') · Held Desk</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-superficie text-gray-900 antialiased">

    @php
        $usuarioAutenticado = auth()->user();
        $nombreUsuario = $usuarioAutenticado->name ?? 'Usuario';
        $partesNombre = preg_split('/\s+/', trim($nombreUsuario));
        $iniciales = strtoupper(substr($partesNombre[0] ?? 'U', 0, 1) . substr($partesNombre[1] ?? '', 0, 1));
        $notificacionesNoLeidasCount = $usuarioAutenticado ? $usuarioAutenticado->unreadNotifications()->count() : 0;
        $notificacionesRecientes = $usuarioAutenticado
            ? $usuarioAutenticado->notifications()->latest()->limit(6)->get()
            : collect();
    @endphp

    <div class="min-h-screen flex">

        <!-- ================= SIDEBAR ================= -->
        <aside id="sidebar"
               class="fixed inset-y-0 left-0 z-50 w-72 bg-empresa-950 text-white flex flex-col
                      -translate-x-full transition-transform duration-300
                      lg:translate-x-0 lg:static lg:z-auto shadow-2xl shadow-black/20">

            <!-- Logo -->
            <div class="relative h-24 shrink-0 flex flex-col items-center justify-center gap-1.5 px-5 border-b border-white/10">
                <img src="{{ asset('img/logo_portada.png') }}" alt="Logo" class="w-40 max-w-full h-auto">
                <span class="inline-flex px-2 py-0.5 rounded-full bg-white/10 border border-white/10 text-[9px] font-semibold tracking-[0.18em] text-lima-300 uppercase">
                    Admin
                </span>
                <button type="button" onclick="toggleSidebar()"
                        class="absolute right-3 top-3 lg:hidden p-1.5 rounded-lg text-white/50 hover:text-white hover:bg-white/10 transition-colors"
                        aria-label="Cerrar menú">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Navegación -->
            <nav class="flex-1 overflow-y-auto sidebar-scroll px-3 py-5">

                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all
                          {{ request()->routeIs('dashboard') ? 'bg-white/10 text-white border border-white/10 shadow-inner' : 'text-white/65 hover:bg-white/5 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75"/>
                    </svg>
                    <span>Panel General</span>
                </a>

                <p class="px-4 mt-7 mb-2 text-[10px] font-bold tracking-[0.18em] text-white/35 uppercase">
                    Operación y soporte
                </p>

                <a href="{{ route('tickets.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all
                          {{ request()->routeIs('tickets.*') ? 'bg-white/10 text-white border border-white/10 shadow-inner' : 'text-white/65 hover:bg-white/5 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 010 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 010-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375z"/>
                    </svg>
                    <span>Tickets</span>
                </a>

                @if(auth()->user()?->isAdmin())
                    <a href="{{ route('usuarios.index') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all
                              {{ request()->routeIs('usuarios.*') ? 'bg-white/10 text-white border border-white/10 shadow-inner' : 'text-white/65 hover:bg-white/5 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                        </svg>
                        <span>Usuarios y Roles</span>
                    </a>
                @endif

                <span class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-white/40 cursor-not-allowed">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/>
                    </svg>
                    <span>Base de Conocimiento</span>
                </span>

                <p class="px-4 mt-7 mb-2 text-[10px] font-bold tracking-[0.18em] text-white/35 uppercase">
                    Administración
                </p>

                @if(auth()->user()?->isAdmin())
                    <a href="{{ route('categorias.index') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all
                              {{ request()->routeIs('categorias.*') ? 'bg-white/10 text-white border border-white/10 shadow-inner' : 'text-white/65 hover:bg-white/5 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z"/>
                        </svg>
                        <span>Categorías</span>
                    </a>
                @endif

                @if(auth()->user()?->isAdmin())
                    <a href="{{ route('reportes.index') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all
                              {{ request()->routeIs('reportes.*') ? 'bg-white/10 text-white border border-white/10 shadow-inner' : 'text-white/65 hover:bg-white/5 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/>
                        </svg>
                        <span>Reportes</span>
                    </a>
                @endif

                <span class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-white/40 cursor-not-allowed">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.28z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Configuración</span>
                </span>
            </nav>

            <!-- Usuario en sidebar -->
            <div class="shrink-0 p-4 border-t border-white/10">
                <div class="flex items-center gap-3 px-3 py-2.5 rounded-xl bg-white/5 border border-white/10">
                    <div class="w-9 h-9 rounded-full bg-empresa-600 border border-white/20 flex items-center justify-center text-[11px] font-bold shrink-0">
                        {{ $iniciales }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-medium truncate leading-tight">{{ $nombreUsuario }}</p>
                        <p class="text-[11px] text-white/50 truncate">{{ auth()->user()->role?->name ?? 'Sin rol' }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="p-1.5 rounded-lg text-white/40 hover:text-white hover:bg-white/10 transition-colors" title="Cerrar sesión">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Overlay móvil -->
        <div id="sidebar-overlay" onclick="toggleSidebar()"
             class="fixed inset-0 bg-black/40 backdrop-blur-sm z-40 hidden lg:hidden"></div>

        <!-- ================= CONTENIDO ================= -->
        <div class="flex-1 min-w-0 flex flex-col">

            <!-- Header superior -->
            <header class="h-16 shrink-0 bg-white border-b border-gray-200/70 sticky top-0 z-30">
                <div class="h-full px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">

                    <div class="flex items-center gap-3 min-w-0">
                        <button type="button" onclick="toggleSidebar()"
                                class="lg:hidden p-2 rounded-lg text-gray-500 hover:bg-gray-100 transition-colors"
                                aria-label="Abrir menú">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                            </svg>
                        </button>

                        <span class="hidden sm:inline-flex items-center px-3 py-1 rounded-full bg-empresa-50 text-empresa-700 border border-empresa-100 text-[11px] font-semibold tracking-wide">
                            Help Desk
                        </span>

                        <div class="hidden md:flex items-center gap-2 text-sm text-gray-500 truncate">
                            <span class="font-medium text-gray-700">@yield('pageTitle', 'Panel General')</span>
                            <span class="text-gray-300">|</span>
                            <span class="text-gray-400">Held Desk</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        @auth
                            <div id="notifications-wrapper" class="relative">
                                <button id="notifications-trigger"
                                        type="button"
                                        aria-expanded="false"
                                        aria-controls="notifications-dropdown"
                                        aria-label="Notificaciones{{ $notificacionesNoLeidasCount > 0 ? ' (' . $notificacionesNoLeidasCount . ' sin leer)' : '' }}"
                                        class="relative inline-flex items-center justify-center w-10 h-10 rounded-xl text-gray-600 hover:text-empresa-700 hover:bg-empresa-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-empresa-600 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/>
                                    </svg>
                                    @if ($notificacionesNoLeidasCount > 0)
                                        <span aria-hidden="true"
                                              class="absolute -top-0.5 -right-0.5 min-w-[1.25rem] h-5 px-1 rounded-full bg-red-600 text-white text-[10px] font-bold flex items-center justify-center ring-2 ring-white">
                                            {{ $notificacionesNoLeidasCount > 99 ? '99+' : $notificacionesNoLeidasCount }}
                                        </span>
                                    @endif
                                </button>

                                <div id="notifications-dropdown"
                                     role="region"
                                     aria-labelledby="notifications-trigger"
                                     class="hidden absolute right-0 mt-2 w-80 sm:w-96 bg-white rounded-2xl border border-gray-200 shadow-xl z-50 overflow-hidden">
                                    <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between gap-2 bg-gray-50/70">
                                        <div>
                                            <p class="text-sm font-semibold text-gray-900">Notificaciones</p>
                                            <p class="text-[11px] text-gray-500">
                                                {{ $notificacionesNoLeidasCount > 0 ? $notificacionesNoLeidasCount . ' sin leer' : 'Todo al día' }}
                                            </p>
                                        </div>
                                        @if ($notificacionesNoLeidasCount > 0)
                                            <form method="POST" action="{{ route('notifications.read-all') }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        class="text-xs font-medium text-empresa-700 hover:text-empresa-800 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-empresa-600 rounded">
                                                    Marcar todas como leídas
                                                </button>
                                            </form>
                                        @endif
                                    </div>

                                    @if ($notificacionesRecientes->isEmpty())
                                        <div class="px-4 py-8 text-center text-sm text-gray-500">
                                            No tienes notificaciones por ahora.
                                        </div>
                                    @else
                                        <ul class="divide-y divide-gray-100 max-h-80 overflow-y-auto">
                                            @foreach ($notificacionesRecientes as $notificacion)
                                                @php
                                                    $noLeida = $notificacion->unread();
                                                    $datos = $notificacion->data;
                                                @endphp
                                                <li>
                                                    <a href="{{ route('notifications.read-and-redirect', $notificacion->id) }}"
                                                       class="flex items-start gap-3 px-4 py-3 text-left transition-colors hover:bg-gray-50 focus-visible:outline-2 focus-visible:outline-inset focus-visible:outline-empresa-600 {{ $noLeida ? 'bg-empresa-50/40' : '' }}">
                                                        <span aria-hidden="true"
                                                              class="mt-1.5 w-2 h-2 rounded-full shrink-0 {{ $noLeida ? 'bg-empresa-600' : 'bg-gray-300' }}"></span>
                                                        <div class="min-w-0 flex-1">
                                                            <p class="text-xs font-semibold text-gray-900 truncate">
                                                                {{ $datos['title'] ?? 'Notificación' }}
                                                            </p>
                                                            <p class="text-xs text-gray-600 line-clamp-2 mt-0.5">
                                                                {{ $datos['message'] ?? '' }}
                                                            </p>
                                                            <p class="text-[11px] text-gray-400 mt-1">
                                                                {{ $notificacion->created_at?->diffForHumans() }}
                                                            </p>
                                                        </div>
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif

                                    <div class="px-4 py-2.5 border-t border-gray-100 bg-gray-50/70 text-center">
                                        <a href="{{ route('notifications.index') }}"
                                           class="inline-flex items-center justify-center text-xs font-semibold text-empresa-700 hover:text-empresa-800 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-empresa-600 rounded">
                                            Ver todas las notificaciones
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endauth

                        <div class="hidden sm:block text-right">
                            <p class="text-sm font-semibold text-gray-800 leading-tight">{{ $nombreUsuario }}</p>
                            <p class="text-[11px] text-empresa-600">{{ auth()->user()->role?->name ?? 'Sin rol' }}</p>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-empresa-600 text-white flex items-center justify-center text-sm font-bold ring-2 ring-empresa-100 shrink-0">
                            {{ $iniciales }}
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8">

                @if (session('success'))
                    <div class="mb-5 flex items-start gap-3 bg-empresa-50 border border-empresa-200 text-empresa-900 px-4 py-3 rounded-xl text-sm fade-in" role="alert">
                        <svg class="w-5 h-5 text-empresa-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-5 flex items-start gap-3 bg-red-50 border border-red-200 text-red-900 px-4 py-3 rounded-xl text-sm fade-in" role="alert">
                        <svg class="w-5 h-5 text-red-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @yield('body')
            </main>
        </div>
    </div>

    <x-confirm-delete />

    <script>
        let modalAnteriorEliminar = null;

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }

        function openModal(id) {
            const modal = document.getElementById(id);
            if (!modal) return;

            document.querySelectorAll('[data-modal]:not(.hidden)').forEach(function (open) {
                if (open.id !== id) open.classList.add('hidden');
            });

            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            if (!modal) return;

            modal.classList.add('hidden');

            if (id === 'modal-eliminar' && modalAnteriorEliminar) {
                const anterior = modalAnteriorEliminar;
                modalAnteriorEliminar = null;
                openModal(anterior);
                return;
            }

            if (!document.querySelector('[data-modal]:not(.hidden)')) {
                document.body.classList.remove('overflow-hidden');
            }
        }

        document.addEventListener('click', function (event) {
            const deleteTrigger = event.target.closest('[data-confirm-delete]');
            if (deleteTrigger) {
                const modal = document.getElementById('modal-eliminar');
                const form = document.getElementById('form-eliminar');

                if (modal && form) {
                    const modalAbierto = document.querySelector('[data-modal]:not(.hidden)');
                    modalAnteriorEliminar = modalAbierto && modalAbierto.id !== 'modal-eliminar'
                        ? modalAbierto.id
                        : null;

                    form.action = deleteTrigger.getAttribute('data-delete-action') || '';
                    document.getElementById('eliminar-titulo').textContent = deleteTrigger.getAttribute('data-delete-title') || '¿Eliminar este registro?';
                    document.getElementById('eliminar-mensaje').textContent = deleteTrigger.getAttribute('data-delete-message') || 'Esta acción es permanente y no se puede deshacer.';
                    openModal('modal-eliminar');
                }

                return;
            }

            const opener = event.target.closest('[data-modal-open]');
            if (opener) {
                openModal(opener.getAttribute('data-modal-open'));
                return;
            }

            const closer = event.target.closest('[data-modal-close]');
            if (closer) {
                const modal = closer.closest('[data-modal]');
                if (modal) closeModal(modal.id);
                return;
            }

            if (event.target.hasAttribute('data-modal-overlay')) {
                const modal = event.target.closest('[data-modal]');
                if (modal) closeModal(modal.id);
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key !== 'Escape') return;

            const modal = document.querySelector('[data-modal]:not(.hidden)');
            if (modal) {
                closeModal(modal.id);
                return;
            }

            const dropdown = document.getElementById('notifications-dropdown');
            const trigger = document.getElementById('notifications-trigger');
            if (dropdown && !dropdown.classList.contains('hidden')) {
                dropdown.classList.add('hidden');
                if (trigger) {
                    trigger.setAttribute('aria-expanded', 'false');
                    trigger.focus();
                }
            }
        });

        (function () {
            const trigger = document.getElementById('notifications-trigger');
            const dropdown = document.getElementById('notifications-dropdown');
            const wrapper = document.getElementById('notifications-wrapper');

            if (!trigger || !dropdown || !wrapper) return;

            trigger.addEventListener('click', function () {
                const isHidden = dropdown.classList.toggle('hidden');
                trigger.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
            });

            document.addEventListener('click', function (event) {
                if (!dropdown.classList.contains('hidden') && !wrapper.contains(event.target)) {
                    dropdown.classList.add('hidden');
                    trigger.setAttribute('aria-expanded', 'false');
                }
            });
        })();
    </script>

</body>
</html>
