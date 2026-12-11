@extends('layouts.admin')

@section('pageTitle', 'Notificaciones')

@section('body')
    <div class="max-w-4xl mx-auto space-y-6 fade-in">

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Bandeja de notificaciones</h1>
                <p class="text-sm text-gray-500 mt-1">
                    @if ($unreadCount > 0)
                        Tienes <span class="font-semibold text-empresa-700">{{ $unreadCount }}</span>
                        {{ $unreadCount === 1 ? 'notificación sin leer' : 'notificaciones sin leer' }}.
                    @else
                        No tienes notificaciones pendientes por leer.
                    @endif
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('tickets.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-gray-200 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-empresa-600 transition-colors">
                    Ir a tickets
                </a>

                @if ($unreadCount > 0)
                    <form method="POST" action="{{ route('notifications.read-all') }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-empresa-600 hover:bg-empresa-700 text-white text-sm font-semibold shadow-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-empresa-600 transition-colors">
                            Marcar todas como leídas
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm overflow-hidden">
            @if ($notifications->isEmpty())
                <div class="px-6 py-14 text-center">
                    <p class="text-base font-semibold text-gray-800">Sin notificaciones registradas</p>
                    <p class="text-sm text-gray-500 mt-1">
                        Aquí aparecerán los avisos cuando se creen, asignen, comenten o actualicen tus tickets.
                    </p>
                </div>
            @else
                <ul class="divide-y divide-gray-100">
                    @foreach ($notifications as $notification)
                        @php
                            $isUnread = $notification->unread();
                            $data = $notification->data;
                        @endphp
                        <li class="p-4 sm:p-5 transition-colors {{ $isUnread ? 'bg-empresa-50/45' : 'bg-white' }}">
                            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                                <div class="flex items-start gap-3 min-w-0 flex-1">
                                    <span aria-hidden="true"
                                          class="mt-2 w-2.5 h-2.5 rounded-full shrink-0 {{ $isUnread ? 'bg-empresa-600' : 'bg-gray-300' }}"></span>

                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h2 class="text-sm font-semibold text-gray-900">
                                                {{ $data['title'] ?? 'Notificación' }}
                                            </h2>

                                            @if (! empty($data['ticket_code']))
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-gray-100 text-gray-700 text-[11px] font-mono font-medium">
                                                    {{ $data['ticket_code'] }}
                                                </span>
                                            @endif

                                            @if ($isUnread)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-empresa-100 text-empresa-800 text-[11px] font-semibold">
                                                    Nueva
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-gray-100 text-gray-500 text-[11px] font-medium">
                                                    Leída
                                                </span>
                                            @endif
                                        </div>

                                        <p class="text-sm text-gray-600 mt-1">
                                            {{ $data['message'] ?? '' }}
                                        </p>

                                        <div class="flex flex-wrap items-center gap-3 text-xs text-gray-400 mt-2">
                                            @if (! empty($data['actor_name']))
                                                <span>Por {{ $data['actor_name'] }}</span>
                                                <span aria-hidden="true">·</span>
                                            @endif
                                            <time datetime="{{ $notification->created_at?->toIso8601String() }}">
                                                {{ $notification->created_at?->diffForHumans() }}
                                            </time>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2 shrink-0 sm:pt-0.5">
                                    <a href="{{ route('notifications.read-and-redirect', $notification->id) }}"
                                       class="inline-flex items-center px-3 py-1.5 rounded-lg bg-empresa-600 hover:bg-empresa-700 text-white text-xs font-semibold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-empresa-600 transition-colors">
                                        Abrir ticket
                                    </a>

                                    @if ($isUnread)
                                        <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="inline-flex items-center px-3 py-1.5 rounded-lg border border-gray-200 bg-white hover:bg-gray-50 text-gray-700 text-xs font-medium focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-empresa-600 transition-colors">
                                                Marcar leída
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>

                @if ($notifications->hasPages())
                    <div class="px-5 py-4 border-t border-gray-100 bg-gray-50/50">
                        {{ $notifications->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
@endsection
