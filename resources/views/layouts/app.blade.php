<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Help Desk' }} · Mesa de Ayuda</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 antialiased">

    <!-- Navbar superior -->
    <nav class="sticky top-0 z-40 bg-white/80 backdrop-blur-md border-b border-gray-200/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-2">
                    <img src="{{ asset('img/logo_portada.png') }}"
                         alt="Logo"
                         class="h-8 w-auto">
                    <span class="font-semibold tracking-tight text-empresa-700">Help<span class="text-empresa-500">Desk</span></span>
                </div>

                <div class="hidden md:flex items-center gap-4">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="text-sm font-medium text-gray-600 hover:text-empresa-600 transition-colors">
                            Panel
                        </a>
                        @if(auth()->user()?->isAdmin())
                            <a href="{{ route('usuarios.index') }}"
                               class="text-sm font-medium text-gray-600 hover:text-empresa-600 transition-colors">
                                Usuarios
                            </a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit"
                                    class="text-sm font-medium text-gray-600 hover:text-red-600 transition-colors">
                                Cerrar sesión
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                           class="text-sm font-medium text-empresa-600 hover:text-empresa-700 transition-colors">
                            Iniciar sesión
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main>
        @if (session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-4">
                <div class="bg-empresa-50 border border-empresa-100 text-empresa-900 px-4 py-3 rounded-lg text-sm" role="alert">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-4">
                <div class="bg-red-50 border border-red-100 text-red-900 px-4 py-3 rounded-lg text-sm" role="alert">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        {{ $slot ?? $content ?? '' }}
    </main>

</body>
</html>
