@props(['attachment'])

@php
    $extension = strtoupper(pathinfo($attachment->original_name, PATHINFO_EXTENSION)) ?: 'ARCHIVO';
@endphp

<a href="{{ route('tickets.attachments.download', $attachment) }}"
   class="group flex items-center gap-3 p-3 rounded-xl border border-gray-100 bg-gray-50/70 hover:bg-white hover:border-empresa-200 transition-colors"
   title="Descargar {{ $attachment->original_name }}">
    <span class="w-9 h-9 rounded-lg bg-white text-empresa-600 border border-gray-100 flex items-center justify-center shrink-0 group-hover:border-empresa-200 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M18.375 12.739l-7.693 7.693a4.5 4.5 0 01-6.364-6.364l10.94-10.94A3 3 0 1119.5 7.372L8.552 18.32m.009-.01l-.01.01m5.699-9.941l-7.81 7.81a1.5 1.5 0 002.112 2.13"/>
        </svg>
    </span>

    <span class="min-w-0 flex-1">
        <span class="block text-sm font-medium text-gray-800 truncate">{{ $attachment->original_name }}</span>
        <span class="block text-[11px] text-gray-400">
            {{ $extension }} · {{ \Illuminate\Support\Number::fileSize($attachment->file_size) }}
        </span>
    </span>

    <svg class="w-4 h-4 text-gray-400 group-hover:text-empresa-600 transition-colors shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
    </svg>
</a>
