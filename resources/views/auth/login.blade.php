<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Iniciar Sesión · Help Desk</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="login-bg min-h-screen flex items-center justify-center p-4 sm:p-6">

    <div class="w-full max-w-5xl bg-white rounded-3xl shadow-2xl shadow-black/30 overflow-hidden grid lg:grid-cols-2 fade-in">

        <!-- Panel de marca -->
        <div class="relative hidden lg:flex flex-col justify-between p-10 bg-gradient-to-br from-empresa-950 via-empresa-900 to-empresa-800 text-white overflow-hidden">
            <!-- Decoración -->
            <div class="absolute -top-24 -right-24 w-72 h-72 rounded-full bg-lima-400/10 blur-3xl"></div>
            <div class="absolute -bottom-28 -left-24 w-80 h-80 rounded-full bg-empresa-500/20 blur-3xl"></div>
            <div class="absolute inset-0 hero-pattern opacity-70"></div>

            <div class="relative">
                <div class="flex justify-center">
                    <img src="{{ asset('img/logo_portada.png') }}" alt="Logo" class="w-64 sm:w-80 max-w-full h-auto">
                </div>

                <div class="mt-16">
                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/15 text-[10px] font-semibold tracking-[0.18em] uppercase text-lima-300">
                        <span class="w-1.5 h-1.5 rounded-full bg-lima-400"></span>
                        Plataforma corporativa
                    </span>
                    <h1 class="mt-6 text-4xl font-bold leading-[1.15] tracking-tight">
                        Gestiona el soporte de tu empresa en un solo lugar.
                    </h1>
                    <p class="mt-4 text-white/70 text-sm leading-relaxed max-w-sm">
                        Centraliza usuarios, roles y solicitudes de soporte con una experiencia moderna, segura y alineada a la identidad de la compañía.
                    </p>
                </div>
            </div>

            <div class="relative mt-12 space-y-3 text-sm text-white/80">
                <div class="flex items-center gap-3">
                    <span class="w-6 h-6 rounded-full bg-lima-400/15 text-lima-300 flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                    </span>
                    Control de acceso por roles
                </div>
                <div class="flex items-center gap-3">
                    <span class="w-6 h-6 rounded-full bg-lima-400/15 text-lima-300 flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                    </span>
                    Gestión centralizada de usuarios
                </div>
                <div class="flex items-center gap-3">
                    <span class="w-6 h-6 rounded-full bg-lima-400/15 text-lima-300 flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                    </span>
                    Diseño alineado a la identidad corporativa
                </div>
            </div>

            <p class="relative mt-10 text-[11px] text-white/40">
                &copy; {{ date('Y') }} Held Desk &middot; Mesa de Ayuda Empresarial
            </p>
        </div>

        <!-- Formulario -->
        <div class="p-8 sm:p-10 lg:p-12 flex flex-col justify-center bg-white">
            <div class="mb-8">
                <p class="text-[11px] font-bold tracking-[0.2em] uppercase text-empresa-600 mb-2">Bienvenido</p>
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 tracking-tight">Inicia sesión</h2>
                <p class="text-sm text-gray-500 mt-2">Ingresa tus credenciales para acceder al panel de gestión.</p>
            </div>

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl mb-6 text-sm" role="alert">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl mb-6 text-sm" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">Correo electrónico</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400 pointer-events-none">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                            </svg>
                        </span>
                        <input id="email"
                               type="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               autofocus
                               autocomplete="email"
                               class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 bg-gray-50/60 text-gray-900 placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none transition-all"
                               placeholder="tucorreo@empresa.com">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">Contraseña</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400 pointer-events-none">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                            </svg>
                        </span>
                        <input id="password"
                               type="password"
                               name="password"
                               required
                               autocomplete="current-password"
                               class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 bg-gray-50/60 text-gray-900 placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none transition-all"
                               placeholder="••••••••">
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <label for="remember" class="flex items-center gap-2.5 cursor-pointer select-none">
                        <input id="remember" type="checkbox" name="remember"
                               class="w-4 h-4 text-empresa-600 border-gray-300 rounded focus:ring-empresa-500">
                        <span class="text-sm text-gray-600">Recordarme</span>
                    </label>
                </div>

                <button type="submit"
                        class="w-full flex items-center justify-center gap-2 py-3.5 px-4 rounded-xl bg-empresa-900 text-white font-semibold text-sm shadow-lg shadow-empresa-900/20 hover:bg-empresa-800 focus:outline-none focus:ring-2 focus:ring-empresa-600 focus:ring-offset-2 transition-all active:scale-[0.98]">
                    <span>Iniciar sesión</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                    </svg>
                </button>
            </form>

            <p class="mt-8 text-center text-xs text-gray-400">
                ¿Problemas para acceder? Contacta al administrador del sistema.
            </p>
        </div>
    </div>

</body>
</html>
