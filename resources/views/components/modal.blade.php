@props([
    'id',
    'title' => null,
    'width' => 'max-w-2xl',
])

<div id="{{ $id }}" data-modal class="fixed inset-0 z-[60] hidden" role="dialog" aria-modal="true" aria-label="{{ $title }}">
    <div class="absolute inset-0 bg-empresa-950/60 backdrop-blur-sm" data-modal-overlay></div>

    <div class="relative min-h-full flex items-center justify-center p-4 sm:p-6">
        <div class="relative w-full {{ $width }} max-h-[90vh] bg-white rounded-2xl shadow-2xl border border-gray-100 flex flex-col overflow-hidden fade-in">

            <div class="flex items-center justify-between gap-4 px-6 py-4 border-b border-gray-100 shrink-0">
                <h3 class="text-base font-bold text-gray-900">{{ $title }}</h3>
                <button type="button" data-modal-close
                        class="p-2 rounded-lg cursor-pointer text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors"
                        aria-label="Cerrar modal">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="p-6 overflow-y-auto">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>
