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

            <div class="relative">
                <div class="flex flex-col xl:flex-row xl:items-start xl:justify-between gap-8">
                    <div class="max-w-2xl">
                        <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/15 text-[10px] sm:text-[11px] font-semibold tracking-[0.16em] uppercase text-lima-300">
                            <span class="w-1.5 h-1.5 rounded-full bg-lima-400"></span>
                            Mesa de ayuda corporativa &middot; Held Desk
                        </span>

                        <h1 class="mt-5 text-3xl sm:text-4xl font-bold tracking-tight">
                            ¿Qué deseas gestionar hoy?
                        </h1>
                        <p class="mt-3 text-white/70 text-sm sm:text-base leading-relaxed">
                            Bienvenido, {{ auth()->user()->name }}. Accede de forma directa a tus módulos,
                            usuarios y configuraciones del sistema.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-start gap-3">
                        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/10 border border-white/15 text-xs sm:text-sm backdrop-blur-sm">
                            <svg class="w-4 h-4 text-lima-300" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                            </svg>
                            {{ $fechaHoy }}
                        </span>
                        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/10 border border-white/15 text-xs sm:text-sm backdrop-blur-sm">
                            <svg class="w-4 h-4 text-lima-300" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                            </svg>
                            {{ auth()->user()->role?->name ?? 'Sin rol' }}
                        </span>
                    </div>
                </div>

                <!-- Buscador decorativo -->
                <div class="mt-8 max-w-2xl">
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-white/50 pointer-events-none">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                            </svg>
                        </span>
                        <input type="text"
                               placeholder="Buscar módulo o acción (usuarios, roles, tickets...)"
                               class="w-full pl-11 pr-4 py-3.5 rounded-xl bg-white/10 border border-white/15 text-sm text-white placeholder-white/50 backdrop-blur-sm focus:outline-none focus:ring-2 focus:ring-lima-400/60 focus:bg-white/15 transition-all">
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= ACCESOS RÁPIDOS ================= -->
        <section>
            <div class="flex items-end justify-between mb-4">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">Accesos Rápidos</h2>
                    <p class="text-sm text-gray-500">Consulta inmediata de uso diario</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                @if(auth()->user()?->isAdmin())
                    <a href="{{ route('usuarios.index', ['crear' => 1]) }}"
                       class="group bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all p-5 flex items-center gap-4">
                        <span class="w-12 h-12 rounded-xl bg-empresa-50 text-empresa-600 flex items-center justify-center border border-empresa-100 group-hover:bg-empresa-100 transition-colors shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM3 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 019.374 21c-2.331 0-4.512-.645-6.374-1.766z"/>
                            </svg>
                        </span>
                        <div>
                            <p class="font-semibold text-gray-900 text-sm">Nuevo Usuario</p>
                            <p class="text-xs text-gray-400">Registrar colaborador</p>
                        </div>
                    </a>

                    <a href="{{ route('usuarios.index') }}"
                       class="group bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all p-5 flex items-center gap-4">
                        <span class="w-12 h-12 rounded-xl bg-empresa-50 text-empresa-600 flex items-center justify-center border border-empresa-100 group-hover:bg-empresa-100 transition-colors shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                            </svg>
                        </span>
                        <div>
                            <p class="font-semibold text-gray-900 text-sm">Usuarios y Roles</p>
                            <p class="text-xs text-gray-400">Gestionar accesos</p>
                        </div>
                    </a>
                @endif

                <span class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex items-center gap-4 opacity-60 cursor-not-allowed">
                    <span class="w-12 h-12 rounded-xl bg-empresa-50 text-empresa-600 flex items-center justify-center border border-empresa-100 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 010 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 010-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375z"/>
                        </svg>
                    </span>
                    <div>
                        <p class="font-semibold text-gray-900 text-sm">Tickets</p>
                        <p class="text-xs text-gray-400">Disponible próximamente</p>
                    </div>
                </span>

                <form method="POST" action="{{ route('logout') }}" class="h-full">
                    @csrf
                    <button type="submit"
                            class="w-full h-full group bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all p-5 flex items-center gap-4 text-left">
                        <span class="w-12 h-12 rounded-xl bg-red-50 text-red-500 flex items-center justify-center border border-red-100 group-hover:bg-red-100 transition-colors shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/>
                            </svg>
                        </span>
                        <div>
                            <p class="font-semibold text-gray-900 text-sm">Cerrar Sesión</p>
                            <p class="text-xs text-gray-400">Salir del sistema</p>
                        </div>
                    </button>
                </form>
            </div>
        </section>

        <!-- ================= MÓDULOS ADMINISTRATIVOS ================= -->
        <section>
            <div class="flex items-end justify-between mb-4">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">Módulos Administrativos</h2>
                    <p class="text-sm text-gray-500">Herramientas disponibles para la gestión</p>
                </div>
                <span class="hidden sm:block text-xs text-gray-400">3 módulos disponibles</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">

                <!-- Usuarios y Roles -->
                @if(auth()->user()?->isAdmin())
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 flex flex-col">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="w-11 h-11 rounded-xl bg-empresa-50 text-empresa-600 flex items-center justify-center border border-empresa-100 shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                                </svg>
                            </span>
                            <h3 class="font-bold text-gray-900">Usuarios y Roles</h3>
                        </div>
                        <div class="border-t border-gray-100 pt-1">
                            <a href="{{ route('usuarios.index') }}" class="flex items-center justify-between py-2.5 text-sm text-gray-600 hover:text-empresa-700 group transition-colors">
                                <span>Listar usuarios</span>
                                <span class="text-gray-300 group-hover:text-empresa-500">&rsaquo;</span>
                            </a>
                            <a href="{{ route('usuarios.index', ['crear' => 1]) }}" class="flex items-center justify-between py-2.5 text-sm text-gray-600 hover:text-empresa-700 group transition-colors border-t border-gray-50">
                                <span>Crear usuario</span>
                                <span class="text-gray-300 group-hover:text-empresa-500">&rsaquo;</span>
                            </a>
                            <a href="{{ route('usuarios.index') }}" class="flex items-center justify-between py-2.5 text-sm text-gray-600 hover:text-empresa-700 group transition-colors border-t border-gray-50">
                                <span>Administrar roles</span>
                                <span class="text-gray-300 group-hover:text-empresa-500">&rsaquo;</span>
                            </a>
                        </div>
                    </div>
                @endif

                <!-- Seguridad -->
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 flex flex-col">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-11 h-11 rounded-xl bg-empresa-50 text-empresa-600 flex items-center justify-center border border-empresa-100 shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                            </svg>
                        </span>
                        <h3 class="font-bold text-gray-900">Seguridad</h3>
                    </div>
                    <div class="border-t border-gray-100 pt-1">
                        <div class="flex items-center justify-between py-2.5 text-sm text-gray-600">
                            <span>Sesión activa</span>
                            <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-empresa-600">
                                <span class="w-1.5 h-1.5 rounded-full bg-empresa-500"></span> En línea
                            </span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="border-t border-gray-50">
                            @csrf
                            <button type="submit" class="w-full flex items-center justify-between py-2.5 text-sm text-gray-600 hover:text-red-600 group transition-colors">
                                <span>Cerrar sesión</span>
                                <span class="text-gray-300 group-hover:text-red-400">&rsaquo;</span>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Soporte -->
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 flex flex-col">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-11 h-11 rounded-xl bg-empresa-50 text-empresa-600 flex items-center justify-center border border-empresa-100 shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 010 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 010-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375z"/>
                            </svg>
                        </span>
                        <h3 class="font-bold text-gray-900">Soporte Técnico</h3>
                    </div>
                    <div class="border-t border-gray-100 pt-1">
                        <span class="flex items-center justify-between py-2.5 text-sm text-gray-400 cursor-not-allowed">
                            <span>Tickets de soporte</span>
                            <span class="text-[9px] px-1.5 py-0.5 rounded-md bg-gray-100 text-gray-400">Pronto</span>
                        </span>
                        <span class="flex items-center justify-between py-2.5 text-sm text-gray-400 cursor-not-allowed border-t border-gray-50">
                            <span>Base de conocimiento</span>
                            <span class="text-[9px] px-1.5 py-0.5 rounded-md bg-gray-100 text-gray-400">Pronto</span>
                        </span>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= RESUMEN ================= -->
        @if(auth()->user()?->isAdmin())
            <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <div class="flex items-center justify-between mb-3">
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Usuarios registrados</p>
                        <span class="w-9 h-9 rounded-lg bg-empresa-50 text-empresa-600 flex items-center justify-center border border-empresa-100">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                            </svg>
                        </span>
                    </div>
                    <p class="text-3xl font-bold text-gray-900">{{ $usuariosTotales ?? 0 }}</p>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <div class="flex items-center justify-between mb-3">
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Administradores</p>
                        <span class="w-9 h-9 rounded-lg bg-empresa-50 text-empresa-600 flex items-center justify-center border border-empresa-100">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                            </svg>
                        </span>
                    </div>
                    <p class="text-3xl font-bold text-gray-900">{{ $adminTotales ?? 0 }}</p>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <div class="flex items-center justify-between mb-3">
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Soporte Técnico</p>
                        <span class="w-9 h-9 rounded-lg bg-empresa-50 text-empresa-600 flex items-center justify-center border border-empresa-100">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437l1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008z"/>
                            </svg>
                        </span>
                    </div>
                    <p class="text-3xl font-bold text-gray-900">{{ $soporteTotales ?? 0 }}</p>
                </div>
            </section>
        @endif

    </div>
@endsection
