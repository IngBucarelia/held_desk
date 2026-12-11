<div id="modal-eliminar" data-modal class="fixed inset-0 z-[70] hidden" role="alertdialog" aria-modal="true" aria-labelledby="eliminar-titulo" aria-describedby="eliminar-mensaje">
    <div class="absolute inset-0 bg-empresa-950/60 backdrop-blur-sm" data-modal-overlay></div>

    <div class="relative min-h-full flex items-center justify-center p-4 sm:p-6">
        <div class="relative w-full max-w-md bg-white rounded-3xl shadow-2xl border border-gray-100 overflow-hidden fade-in">
            <div class="h-1.5 w-full bg-gradient-to-r from-red-400 via-red-500 to-rose-500"></div>

            <div class="p-6 sm:p-8 text-center">
                <div class="w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-red-50 to-red-100 text-red-500 flex items-center justify-center ring-8 ring-red-50/60">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                    </svg>
                </div>

                <h3 id="eliminar-titulo" class="mt-5 text-lg font-bold text-gray-900">¿Eliminar este registro?</h3>
                <p id="eliminar-mensaje" class="mt-2 text-sm text-gray-500 leading-relaxed">
                    Esta acción es permanente y no se puede deshacer.
                </p>

                <div class="mt-7 grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <button type="button" data-modal-close
                            class="w-full px-5 py-3 rounded-xl border border-gray-200 bg-white text-gray-600 font-semibold text-sm hover:bg-gray-50 transition-all">
                        Cancelar
                    </button>

                    <form id="form-eliminar" method="POST" action="{{ url()->current() }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full px-5 py-3 rounded-xl bg-red-600 text-white font-semibold text-sm shadow-lg shadow-red-600/20 hover:bg-red-700 transition-all active:scale-[0.98]">
                            Sí, eliminar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
