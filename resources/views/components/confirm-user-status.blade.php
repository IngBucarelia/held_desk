<div id="modal-estado-usuario" data-modal class="fixed inset-0 z-[70] hidden" role="alertdialog" aria-modal="true" aria-labelledby="estado-titulo" aria-describedby="estado-mensaje">
    <div class="absolute inset-0 bg-empresa-950/60 backdrop-blur-sm" data-modal-overlay></div>

    <div class="relative min-h-full flex items-center justify-center p-4 sm:p-6">
        <div class="relative w-full max-w-md bg-white rounded-3xl shadow-2xl border border-gray-100 overflow-hidden fade-in">
            <div id="estado-barra" class="h-1.5 w-full bg-gradient-to-r from-amber-400 via-amber-500 to-orange-500"></div>

            <div class="p-6 sm:p-8 text-center">
                <div id="estado-icono-caja" class="w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-amber-50 to-amber-100 text-amber-500 flex items-center justify-center ring-8 ring-amber-50/60">
                    <svg id="estado-icono-suspender" class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25v13.5m-7.5-13.5v13.5"/>
                    </svg>
                    <svg id="estado-icono-activar" class="w-8 h-8 hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.347a1.125 1.125 0 010 1.972l-11.54 6.347a1.125 1.125 0 01-1.667-.986V5.653z"/>
                    </svg>
                </div>

                <h3 id="estado-titulo" class="mt-5 text-lg font-bold text-gray-900">¿Suspender este usuario?</h3>
                <p id="estado-mensaje" class="mt-2 text-sm text-gray-500 leading-relaxed">
                    El usuario no podrá iniciar sesión mientras esté suspendido. No se eliminará ningún dato.
                </p>

                <div class="mt-7 grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <button type="button" data-modal-close
                            class="w-full px-5 py-3 rounded-xl border border-gray-200 bg-white text-gray-600 font-semibold text-sm hover:bg-gray-50 transition-all">
                        Cancelar
                    </button>

                    <form id="form-estado" method="POST" action="{{ url()->current() }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" id="estado-confirmar"
                                class="w-full px-5 py-3 rounded-xl bg-amber-500 text-white font-semibold text-sm shadow-lg shadow-amber-500/20 hover:bg-amber-600 transition-all active:scale-[0.98]">
                            Sí, suspender
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
