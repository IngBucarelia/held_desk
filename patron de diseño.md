# Patrón de diseño — Held Desk

Documento de referencia para mantener la interfaz del Help Desk consistente. Toda pantalla nueva debe reutilizar las reglas, clases y componentes descritos aquí.

---

## 1. Principios de diseño

- **Corporativo y limpio:** fondo claro, tarjetas blancas, sidebar verde oscuro y acentos verdes.
- **Operaciones sin recargar páginas:** crear, ver, editar, suspender y eliminar se resuelven con modales sobre el listado.
- **Consistencia ante todo:** mismas medidas, radios, sombras, tipografías y estados de hover en todos los módulos.
- **Tecnología simple:** Blade, Tailwind CSS 4 y JavaScript vanilla. No se agregan paquetes de UI, iconos ni alertas.
- **Español en la interfaz:** títulos, textos, rutas y nombres de dominio están en español (`usuarios`, `categorias`, `tickets`).
- **Accesible por defecto:** etiquetas visibles, `aria-label` en iconos, cierre con `Escape`, foco y contraste adecuados.

---

## 2. Paleta de colores

Los colores viven en `resources/css/app.css` dentro de `@theme`. Tailwind 4 no usa `tailwind.config.js`.

### 2.1 Verde corporativo `empresa-*`

| Token | Hex | Uso principal |
|---|---|---|
| `empresa-50` | `#f0fdf4` | Fondos suaves, badges, hover de iconos |
| `empresa-100` | `#dcfce7` | Bordes de badges y tarjetas de iconos |
| `empresa-200` | `#bbf7d0` | Bordes de mensajes de éxito |
| `empresa-300` | `#86efac` | Detalles decorativos |
| `empresa-400` | `#4ade80` | Acentos |
| `empresa-500` | `#22a35a` | Puntos de estado, focos |
| `empresa-600` | `#15803d` | Avatares, iconos activos, enlaces |
| `empresa-700` | `#166534` | Texto de badges |
| `empresa-800` | `#14532d` | Hover de botones primarios |
| `empresa-900` | `#0b3b26` | Fondo de botón primario, degradados |
| `empresa-950` | `#072418` | Sidebar, overlays de modales |

### 2.2 Lima decorativa `lima-*`

| Token | Hex | Uso |
|---|---|---|
| `lima-300` | `#dbe98f` | Texto de acento sobre fondos oscuros |
| `lima-400` | `#c9da72` | Acentos del hero y del login |
| `lima-500` | `#b5c95c` | Detalles |
| `lima-600` | `#9db34a` | Detalles |

### 2.3 Superficies y neutrales

| Token / clase | Valor | Uso |
|---|---|---|
| `superficie` | `#f5f7f5` | Fondo general del contenido |
| `bg-white` | `#ffffff` | Tarjetas, tablas, modales |
| `gray-50` | — | Cabeceras de tabla, bloques de detalle |
| `gray-100` | — | Bordes suaves, separadores |
| `gray-200` | — | Bordes de controles |
| `gray-400` | — | Texto secundario, iconos en reposo |
| `gray-500` | — | Texto de apoyo |
| `gray-700` | — | Etiquetas de formulario |
| `gray-900` | — | Títulos y texto principal |

### 2.4 Colores semánticos

| Estado | Fondo | Texto | Borde |
|---|---|---|---|
| Éxito / activo | `bg-empresa-50` | `text-empresa-700` | `border-empresa-100` |
| Error / eliminar | `bg-red-50` | `text-red-600` | `border-red-200` |
| Advertencia | `bg-amber-50` | `text-amber-700` | `border-amber-200` |
| Información | `bg-blue-50` | `text-blue-700` | `border-blue-100` |
| Neutro | `bg-gray-100` | `text-gray-600` | `border-gray-200` |

### 2.5 Badges de rol

| Rol | Clases |
|---|---|
| `admin` | `bg-gray-100 text-gray-700 border-gray-200` |
| `soporte_tecnico` | `bg-emerald-50 text-emerald-700 border-emerald-100` |
| `colaborador` y demás | `bg-empresa-50 text-empresa-700 border-empresa-100` |

### 2.6 Utilidades personalizadas

Definidas en `resources/css/app.css`:

| Utilidad | Uso |
|---|---|
| `.glass` | Tarjeta translúcida con desenfoque y sombra verde suave |
| `.glass-panel` | Panel con degradado blanco translúcido y desenfoque |
| `.fade-in` | Animación de entrada con opacidad y desplazamiento vertical |
| `.sidebar-scroll` | Scrollbar delgado para el sidebar oscuro |
| `.hero-pattern` | Patrón radial decorativo del hero del dashboard |
| `.login-bg` | Fondo verde degradado con patrones para el login |

### 2.7 Prioridad de ticket

Se obtiene con `TicketPriority::color()` y se traduce a clases completas:

| Prioridad | Color | Clases |
|---|---|---|
| Baja | gray | `bg-gray-100 text-gray-600 border-gray-200` |
| Media | blue | `bg-blue-50 text-blue-700 border-blue-100` |
| Alta | amber | `bg-amber-50 text-amber-700 border-amber-100` |
| Urgente | red | `bg-red-50 text-red-700 border-red-100` |

### 2.8 Estado de ticket

Se obtiene con `TicketStatus::color()`:

| Estado | Color | Clases |
|---|---|---|
| Abierto | emerald | `bg-emerald-50 text-emerald-700 border-emerald-100` |
| En progreso | blue | `bg-blue-50 text-blue-700 border-blue-100` |
| Esperando usuario | amber | `bg-amber-50 text-amber-700 border-amber-100` |
| Resuelto | green | `bg-green-50 text-green-700 border-green-100` |
| Cerrado | gray | `bg-gray-100 text-gray-600 border-gray-200` |

> **Importante:** nunca construir clases dinámicamente con concatenación. Tailwind solo detecta clases literales. Usa `match` con las clases completas, como en los listados actuales.

---

## 3. Tipografía

- Fuente base: **Instrument Sans** (`--font-sans` en `app.css`).
- El body usa `antialiased`.
- Títulos de página: `text-2xl font-bold text-gray-900 tracking-tight`.
- Subtítulo de página: `text-sm text-gray-500 mt-1`.
- Título de sección o tarjeta: `text-lg font-bold text-gray-900` o `text-base font-bold`.
- Encabezado de tabla: `text-[11px] font-bold text-gray-400 uppercase tracking-wider`.
- Texto de tabla: `text-sm text-gray-500` o `text-sm font-semibold text-gray-900` para el dato principal.
- Etiquetas de formulario: `text-sm font-medium text-gray-700 mb-1.5`.
- Texto de ayuda: `text-xs text-gray-400` o `text-[11px]`.
- Etiquetas internas de tarjetas de detalle: `text-[11px] font-bold text-gray-400 uppercase tracking-wider`.

---

## 4. Layout general

Archivo: `resources/views/layouts/admin.blade.php`.

```
<body class="bg-superficie text-gray-900 antialiased">
    sidebar oscuro fijo (w-72)
    contenido flexible
        header sticky (h-16)
        main (p-4 sm:p-6 lg:p-8)
            mensajes flash
            @yield('body')
```

### 4.1 Sidebar

- Fondo: `bg-empresa-950 text-white`.
- Ancho: `w-72`.
- Logo en cabecera de `h-24` con etiqueta `Admin`.
- Enlaces normales: `text-white/65 hover:bg-white/5 hover:text-white`.
- Enlace activo: `bg-white/10 text-white border border-white/10 shadow-inner`.
- Títulos de grupo: `text-[10px] font-bold tracking-[0.18em] text-white/35 uppercase`.
- En móvil se oculta con `-translate-x-full` y se abre con overlay.

### 4.2 Header superior

- `h-16 bg-white border-b border-gray-200/70 sticky top-0 z-30`.
- Muestra el nombre de la página, el rol y el avatar del usuario.
- Incluye el botón de menú en móvil.

### 4.3 Contenido

- Fondo `bg-superficie`.
- Separación vertical entre bloques: `space-y-6` (listados) o `space-y-8` (dashboard).
- Animación de entrada: `fade-in`.
- En listados, el contenedor principal es:
  `<div class="space-y-6 fade-in">...</div>`.

---

## 5. Medidas, radios y sombras

| Elemento | Medidas |
|---|---|
| Tarjetas | `rounded-2xl border border-gray-100 shadow-sm bg-white` |
| Modales | `rounded-2xl shadow-2xl border border-gray-100` |
| Modal de eliminación | `rounded-3xl shadow-2xl` |
| Inputs, selects y textareas | `rounded-xl` |
| Botones | `rounded-xl` |
| Badges | `rounded-full` |
| Iconos de acción | `p-2 rounded-lg` |
| Iconos de tarjeta | `w-9 h-9` o `w-11 h-11 rounded-xl` |
| Avatares | `w-9 h-9`, `w-10 h-10`, `w-12 h-12`, `w-14 h-14` con `rounded-full` |
| Separación interna de tarjetas | `p-5`, `p-6` o `p-6 sm:p-8` |
| Transiciones | `transition-all` o `transition-colors` |
| Feedback al pulsar | `active:scale-[0.98]` en botones principales |

Sombras:

- Tarjetas: `shadow-sm`.
- Botón primario: `shadow-lg shadow-empresa-900/15`.
- Botón de eliminar: `shadow-lg shadow-red-600/20`.
- Modales: `shadow-2xl`.

---

## 6. Componentes

### 6.1 Encabezado de página

```blade
<div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Título</h1>
        <p class="text-sm text-gray-500 mt-1">Descripción breve del módulo.</p>
    </div>

    <button type="button" data-modal-open="modal-nuevo-registro"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-empresa-900 text-white font-semibold text-sm shadow-lg shadow-empresa-900/15 hover:bg-empresa-800 transition-all active:scale-[0.98]">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
        </svg>
        Nuevo registro
    </button>
</div>
```

### 6.2 Botones

**Primario**

```blade
<button type="submit"
        class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-empresa-900 text-white font-semibold text-sm shadow-lg shadow-empresa-900/15 hover:bg-empresa-800 transition-all active:scale-[0.98]">
    Guardar cambios
</button>
```

**Secundario / cancelar**

```blade
<button type="button" data-modal-close
        class="px-6 py-3 rounded-xl border border-gray-200 bg-white text-gray-600 font-semibold text-sm hover:bg-gray-50 transition-all">
    Cancelar
</button>
```

**Peligro**

```blade
<button type="submit"
        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-red-600 text-white font-semibold text-sm shadow-lg shadow-red-600/20 hover:bg-red-700 transition-all active:scale-[0.98]">
    Eliminar
</button>
```

**Acción de tabla con icono**

```blade
<button type="button" data-modal-open="modal-editar-usuario-{{ $usuario->id }}"
        class="p-2 rounded-lg cursor-pointer text-gray-400 hover:text-empresa-700 hover:bg-empresa-50 transition-colors"
        title="Editar" aria-label="Editar a {{ $usuario->name }}">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
        <!-- Heroicon -->
    </svg>
</button>
```

Reglas de las acciones:

- Solo iconos, nunca texto “Editar” o “Eliminar” en la tabla.
- Siempre incluir `title` y `aria-label` con el nombre del registro.
- Icono de ver: ojo. Editar: lápiz. Eliminar: papelera.
- Editar y ver usan hover verde. Eliminar usa hover rojo.
- Si la acción abre un modal, usar `<button type="button">`; si navega, `<a href>`.

### 6.3 Badges

Base:

```blade
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold border ...">
    Texto
</span>
```

Los badges de estado pueden incluir un punto:

```blade
<span class="w-1.5 h-1.5 rounded-full bg-current opacity-70"></span>
```

### 6.4 Formularios

**Input de texto**

```blade
<input type="text" name="name" value="{{ old('name') }}" required
       class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50/50 text-gray-900 placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none transition-all"
       placeholder="Texto de ejemplo">
```

**Select**

```blade
<select name="role_id" required
        class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50/50 text-gray-900 focus:bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none transition-all">
    ...
</select>
```

**Textarea**

```blade
<textarea name="description" rows="5"
          class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50/50 text-gray-900 placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-empresa-500 focus:border-empresa-500 outline-none transition-all resize-none"></textarea>
```

**Checkbox tipo tarjeta**

```blade
<div>
    <input type="hidden" name="is_active" value="0">
    <label class="flex items-start gap-3 p-4 rounded-xl border border-gray-200 bg-gray-50/50 cursor-pointer hover:bg-gray-50 transition-colors">
        <input type="checkbox" name="is_active" value="1"
               class="w-4 h-4 mt-0.5 text-empresa-600 border-gray-300 rounded focus:ring-empresa-500">
        <span>
            <span class="block text-sm font-medium text-gray-800">Activo</span>
            <span class="block text-xs text-gray-400 mt-0.5">Texto de ayuda.</span>
        </span>
    </label>
</div>
```

**Resumen de errores de validación**

Se muestra dentro del modal que originó el error:

```blade
@if ($errors->any() && $edicionActiva)
    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm" role="alert">
        <ul class="list-disc list-inside space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
```

Para conservar los valores enviados, cada formulario incluye un campo oculto `_modal` con el ID del modal. Así se reabre el modal correcto y se rellenan solo sus campos.

### 6.5 Tablas

Estructura base:

```blade
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full">
            <thead>
                <tr class="bg-gray-50/80 border-b border-gray-100">
                    <th class="px-6 py-4 text-left text-[11px] font-bold text-gray-400 uppercase tracking-wider">Columna</th>
                    <th class="px-6 py-4 text-right text-[11px] font-bold text-gray-400 uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <tr class="hover:bg-empresa-50/30 transition-colors">
                    <td class="px-6 py-4 text-sm text-gray-500">Contenido</td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        <div class="inline-flex items-center gap-1">
                            <!-- Botones de acción -->
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    @if ($registros->isEmpty())
        <div class="p-12 text-center">
            <div class="w-14 h-14 rounded-2xl bg-empresa-50 text-empresa-500 flex items-center justify-center mx-auto mb-4 border border-empresa-100">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <!-- Icono representativo -->
                </svg>
            </div>
            <p class="text-sm font-semibold text-gray-700">No hay registros</p>
            <p class="text-xs text-gray-400 mt-1">Crea el primero para comenzar.</p>
        </div>
    @endif

    @if ($registros->hasPages())
        <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/40">
            {{ $registros->links() }}
        </div>
    @endif
</div>
```

Reglas:

- Cabecera gris muy suave, texto pequeño en mayúsculas.
- Filas con `hover:bg-empresa-50/30`.
- Usar `whitespace-nowrap` en columnas cortas y acciones.
- La primera columna puede llevar un icono en caja `w-9 h-9 rounded-xl bg-empresa-50 text-empresa-600 border border-empresa-100`.
- Mantener la tabla dentro de `overflow-x-auto` para móvil.
- Paginación siempre al pie, con fondo `bg-gray-50/40`.

---

## 7. Sistema de modales

### 7.1 Componente base

Archivo: `resources/views/components/modal.blade.php`.

```blade
<x-modal id="modal-nuevo-usuario" title="Nuevo usuario" width="max-w-2xl">
    <!-- Contenido -->
</x-modal>
```

Props:

| Prop | Requerida | Valor por defecto | Descripción |
|---|---|---|---|
| `id` | Sí | — | Identificador único del modal |
| `title` | No | `null` | Título de la cabecera |
| `width` | No | `max-w-2xl` | Ancho máximo del panel |

Características:

- Overlay `bg-empresa-950/60 backdrop-blur-sm`.
- Panel blanco `rounded-2xl shadow-2xl border border-gray-100`.
- Altura máxima `max-h-[90vh]`.
- Cabecera fija con título y botón de cierre.
- Cuerpo con `overflow-y-auto`.
- `role="dialog"`, `aria-modal="true"` y `aria-label`.
- Z-index `z-[60]`.

### 7.2 Apertura y cierre

El layout define `openModal(id)` y `closeModal(id)`.

| Atributo | Función |
|---|---|
| `data-modal-open="modal-id"` | Abre el modal indicado |
| `data-modal-close` | Cierra el modal que lo contiene |
| `data-modal-overlay` | Identifica el fondo clicable para cerrar |

Comportamiento global:

- Solo se muestra un modal a la vez.
- Clic en el fondo cierra el modal.
- `Escape` cierra el modal visible.
- El scroll del `body` se bloquea mientras haya un modal abierto.
- Al cerrar el último modal, se restaura el scroll.
- Al cancelar `modal-eliminar`, se vuelve al modal de detalle que estaba abierto.

### 7.3 Tipos de modal usados

| Tipo | ID sugerido | Uso |
|---|---|---|
| Creación | `modal-nuevo-usuario`, `modal-nuevo-ticket`, `modal-nueva-categoria` | Formulario de alta desde el listado |
| Detalle | `modal-usuario-{id}`, `modal-ticket-{id}` | Vista de solo lectura con acciones |
| Edición | `modal-editar-usuario-{id}`, `modal-editar-ticket-{id}`, `modal-editar-categoria-{id}` | Formulario de actualización |
| Cambio de estado | `modal-estado-usuario` | Confirmación para suspender o reactivar usuarios |
| Eliminación | `modal-eliminar` | Confirmación global |

### 7.4 Reapertura tras errores de validación

Cada formulario incluye:

```blade
<input type="hidden" name="_modal" value="{{ $modalEdicion }}">
```

Al final del listado:

```blade
@php
    $modalReabrir = old('_modal');
@endphp

@if ($modalReabrir)
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            openModal(@json($modalReabrir));
        });
    </script>
@elseif ($errors->any() || request()->boolean('crear'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            openModal('modal-nuevo-usuario');
        });
    </script>
@endif
```

- Si falla una edición, se reabre exactamente ese modal de edición.
- Si falla una creación, se reabre el modal de creación.
- El atajo `?crear=1` abre el modal de creación (usado por el dashboard).
- Los valores `old()` se consultan solo si `_modal` coincide, para no contaminar otros formularios del mismo listado.

### 7.5 Modales de detalle

- Ancho recomendado: `max-w-lg` para usuarios, `max-w-3xl` para tickets.
- Cabecera con avatar o icono, título y dato secundario.
- Bloques de información en `grid grid-cols-1 sm:grid-cols-2 gap-4`, cada uno con `bg-gray-50/70 p-5 rounded-xl border border-gray-100`.
- Etiqueta interna en mayúsculas y valor en `text-sm font-medium text-gray-800`.
- Al pie: acción principal (editar), cerrar y, si aplica, eliminar.

### 7.6 Hilo de conversación y adjuntos

El hilo vive dentro del modal de detalle del ticket (`modal-ticket-{id}`), debajo de la descripción. No se crea una página `tickets.show`.

- Los comentarios se listan en orden cronológico, con avatar de iniciales, autor y fecha.
- Comentarios públicos: fondo blanco y `border-gray-100`.
- Notas internas: fondo `bg-amber-50/60`, borde `border-amber-200` y badge “Nota interna — solo equipo” con candado.
- El colaborador nunca recibe notas internas: se filtran en la consulta del listado y, como segunda barrera, en `TicketCommentPolicy@view`.
- El formulario de respuesta solo aparece si la policy `comment` o `commentInternally` lo permite. En tickets cerrados se muestra un aviso en su lugar.
- El checkbox de nota interna solo se renderiza para `admin` y `soporte_tecnico`; el `FormRequest` fuerza `is_internal = false` para el resto.
- Adjuntos del ticket y de cada comentario con `<x-attachment-link>`: nombre original, extensión, tamaño legible y descarga autorizada.
- La subida es múltiple (`attachments[]`), máximo 5 archivos de 5 MB cada uno, con extensiones seguras.
- El formulario incluye `_modal` y `page` para reabrir el detalle y conservar la página del listado.
- Los archivos se guardan en el disco privado `local` (`storage/app/private/ticket-attachments/{ticket_id}`) y se descargan con `tickets.attachments.download`, que valida la policy antes de servir el archivo.
- Al enviar un comentario con éxito, la redirección usa `?ticket={id}` para reabrir el modal de detalle.

### 7.7 Gestión, historial y filtros de tickets

La operación de soporte también vive en el modal de detalle, sin una vista `tickets.show` independiente.

- **Gestión del ticket:** bloque `bg-gray-50/40` con borde suave, visible si el usuario tiene alguna de las abilities `take`, `reassign` o `manage`.
- **Tomar ticket:** formulario `POST tickets.tomar` con `_modal`. Solo aparece para admin/soporte cuando el ticket está sin asignar y no está cerrado. Si estaba `abierto`, el servicio lo pasa a `en_progreso` y registra ambos cambios.
- **Reasignar:** formulario `PATCH tickets.reasignar` con un `select` de agentes activos. Admin puede elegir “Sin asignar”; soporte solo puede elegir agentes de soporte. La validación de rol, estado activo y autorización vive en `UpdateTicketAssignmentRequest`.
- **Gestión rápida:** formulario `PATCH tickets.gestion` con estado y prioridad. Admin y soporte lo ven según la policy `manage`. Las fechas `resolved_at` y `closed_at` se sincronizan en `TicketWorkflowService`.
- **Creador:** aviso independiente del bloque de gestión. Si el ticket está `resuelto`, el colaborador puede cerrarlo (`PATCH tickets.cerrar`) o reabrirlo; si está `cerrado`, puede reabrirlo (`PATCH tickets.reabrir`). La reapertura deja el ticket en `en_progreso` si tiene agente o en `abierto` si no.
- **Historial:** componente `resources/views/components/ticket-history.blade.php` dentro del detalle, después de los adjuntos. Muestra fecha, autor, campo y valores anterior/nuevo en orden cronológico. Se alimenta de `ticket_histories` y nunca incluye notas internas.
- **Filtros del listado:** formulario `GET` en `tickets.index` con `q` (código, título o descripción), `status`, `priority`, `category_id` y `assigned_to` (`unassigned`, `me` o agente para staff). La consulta usa bindings parametrizados, conserva los parámetros con `withQueryString()` y ofrece “Limpiar”.
- La barra de filtros y el contador de resultados usan las mismas tarjetas, radios y controles que el resto del sistema.

---

## 8. Modal de confirmación para eliminar

No se usa `confirm()` del navegador ni librerías externas. El sistema es un modal propio con apariencia tipo SweetAlert.

### 8.1 Componente

Archivo: `resources/views/components/confirm-delete.blade.php`. Se incluye una sola vez en `layouts/admin.blade.php`:

```blade
<x-confirm-delete />
```

Diseño:

- Overlay verde oscuro con desenfoque.
- Tarjeta `max-w-md`, `rounded-3xl`, centrada.
- Barra superior degradada roja.
- Icono de papelera en caja roja suave con anillo.
- Título dinámico, mensaje dinámico.
- Botones “Cancelar” y “Sí, eliminar”.
- Formulario con `@csrf` y `@method('DELETE')`.
- Z-index `z-[70]`, por encima de los demás modales.

### 8.2 Cómo se dispara

```blade
<button type="button"
        data-confirm-delete
        data-delete-action="{{ route('categorias.destroy', $categoria) }}"
        data-delete-title="¿Eliminar la categoría {{ $categoria->name }}?"
        data-delete-message="Solo se eliminará si no tiene tickets asociados. Esta acción no se puede deshacer."
        class="p-2 rounded-lg cursor-pointer text-gray-400 hover:text-red-600 hover:bg-red-50 transition-colors"
        title="Eliminar" aria-label="Eliminar la categoría {{ $categoria->name }}">
    <!-- Icono de papelera -->
</button>
```

| Atributo | Obligatorio | Descripción |
|---|---|---|
| `data-confirm-delete` | Sí | Activa el modal de confirmación |
| `data-delete-action` | Sí | URL del `DELETE` |
| `data-delete-title` | No | Título. Por defecto: “¿Eliminar este registro?” |
| `data-delete-message` | No | Mensaje descriptivo |

El JavaScript del layout copia la acción al formulario, actualiza los textos y abre `modal-eliminar`.

Si el modal se abrió desde un detalle, al cancelar se vuelve a ese detalle. Si se confirma, el formulario se envía y el servidor elimina el registro.

> La confirmación es solo experiencia de usuario. La autorización real siempre vive en el controlador y en las policies.

### 8.3 Mensajes recomendados

- Categoría: “Solo se eliminará si no tiene tickets asociados. Esta acción no se puede deshacer.”
- Ticket: “El ticket y su historial se eliminarán de forma permanente. Esta acción no se puede deshacer.”

### 8.4 Suspensión de usuarios (sin eliminar)

Los usuarios **no se eliminan** desde la interfaz: borrarlos podría dejar registros huérfanos o eliminar en cascada tickets, comentarios e historiales. En su lugar se cambia el estado `is_active`.

- Componente: `resources/views/components/confirm-user-status.blade.php`.
- Se incluye solo en `resources/views/usuarios/index.blade.php`.
- La tabla muestra un icono de pausa (suspender) para usuarios activos y uno de reproducción (reactivar) para suspendidos.
- El modal se adapta según la acción: tono ámbar para suspender y verde para reactivar. El título, el mensaje y el texto del botón se leen de atributos `data-status-*`.
- El formulario envía `PATCH` a `usuarios.estado` con `@csrf` y `@method('PATCH')`.
- El usuario suspendido no puede iniciar sesión. Si tenía una sesión abierta, el middleware `EnsureUserIsActive` la cierra en la siguiente petición.
- Un administrador no puede suspender su propio usuario.
- El estado se muestra con un badge: `Activo` en verde y `Suspendido` en ámbar.

Contrato del disparador:

```blade
<button type="button"
        data-confirm-status
        data-status-tone="suspender"
        data-status-action="{{ route('usuarios.estado', $usuario) }}"
        data-status-title="¿Suspender a {{ $usuario->name }}?"
        data-status-message="El usuario no podrá iniciar sesión ni usar el sistema mientras esté suspendido. No se eliminará ningún dato."
        data-status-confirm="Sí, suspender"
        class="p-2 rounded-lg cursor-pointer text-gray-400 hover:text-amber-600 hover:bg-amber-50 transition-colors"
        title="Suspender" aria-label="Suspender a {{ $usuario->name }}">
    <!-- Icono de pausa -->
</button>
```

| Atributo | Obligatorio | Descripción |
|---|---|---|
| `data-confirm-status` | Sí | Activa el modal de estado |
| `data-status-action` | Sí | URL del `PATCH` |
| `data-status-tone` | No | `suspender` (ámbar) o `activar` (verde) |
| `data-status-title` | No | Título dinámico |
| `data-status-message` | No | Mensaje dinámico |
| `data-status-confirm` | No | Texto del botón de confirmación |

> Los usuarios nunca se borran desde la interfaz. Sus tickets creados, tickets asignados, comentarios e historial se conservan intactos.

---

## 9. Iconografía

- Iconos **Heroicons outline** inline en SVG.
- Sin librerías de iconos ni fuentes externas.
- Tamaños: `w-4 h-4` en tablas y botones pequeños, `w-5 h-5` en cabeceras, `w-6 h-6`/`w-7 h-7`/`w-8 h-8` en estados vacíos y confirmaciones.
- Trazo: `stroke-width="1.8"` para iconos de contenido, `2` para acciones y cierres.
- Siempre `fill="none" stroke="currentColor"`.

Iconos de acción:

| Acción | Icono |
|---|---|
| Ver | Ojo |
| Editar | Lápiz |
| Suspender | Pausa |
| Reactivar | Reproducir |
| Eliminar | Papelera |
| Crear | Más |
| Cerrar | X |
| Guardar | Check |

Todo botón que solo muestra un icono debe tener `title` y `aria-label`.

---

## 10. Accesibilidad

- Los modales usan `role="dialog"` o `role="alertdialog"` y `aria-modal="true"`.
- El modal de eliminación y el de estado de usuario usan `aria-labelledby` y `aria-describedby`.
- Los iconos de acción llevan `aria-label` con el registro afectado.
- Los campos tienen `<label for="...">` y un `id` único, incluso cuando se repiten por cada fila.
- Los errores se anuncian con `role="alert"`.
- `Escape` y clic en el fondo cierran los modales.
- El scroll del documento se bloquea mientras hay un modal abierto.
- Los botones deshabilitados usan `disabled:opacity-50 disabled:cursor-not-allowed`.
- No usar solo color para comunicar estado: los badges incluyen texto.

---

## 11. Convenciones de código

- Vistas: `@extends('layouts.admin')`, `@section('pageTitle', '...')`, `@section('body')`.
- Rutas con nombres en español: `usuarios.index`, `usuarios.store`, `usuarios.update` y `usuarios.estado` (suspender/reactivar); `categorias` y `tickets` usan `index`, `store`, `update` y `destroy`.
- La operación de tickets usa `tickets.tomar`, `tickets.reasignar`, `tickets.gestion`, `tickets.cerrar` y `tickets.reabrir`; todas validan la policy correspondiente.
- Los filtros del listado viajan por `GET` y la paginación usa `withQueryString()` para no perderlos.
- El hilo usa `tickets.comments.store` y la descarga privada `tickets.attachments.download`.
- Los usuarios no tienen ruta `destroy`: su estado se alterna con `PATCH usuarios/{usuario}/estado`.
- No existen páginas separadas de creación, detalle ni edición para usuarios, tickets y categorías: todo ocurre en el `index` mediante modales.
- Los controladores `index` entregan las colecciones que necesitan los modales (roles, categorías, etc.).
- `store` y `update` redirigen al `index` con `->with('success', '...')`.
- Usar `route(...)` en lugar de URLs escritas a mano.
- Usar `@csrf` y `@method(...)` en formularios de actualización, cambio de estado y eliminación.
- Usar los enums `TicketStatus` y `TicketPriority` con `label()` y `color()`.
- No usar `alert()`, `confirm()` ni `prompt()`.
- No agregar dependencias de UI.
- Tailwind 4: los nuevos colores y utilidades se declaran en `resources/css/app.css`; después ejecutar `npm run build`.
- Mantener las clases completas y literales para que Tailwind las compile.

---

## 12. Flujo CRUD de referencia

1. El encabezado del `index` tiene un botón que abre el modal de creación.
2. La tabla muestra los registros y las acciones con iconos.
3. El ojo abre el modal de detalle.
4. El lápiz abre el modal de edición.
5. La papelera abre la confirmación de eliminación. En usuarios, el icono de pausa o reproducción abre la confirmación de estado.
6. Los formularios de creación y edición incluyen `_modal` para reabrirse si fallan.
7. `store` y `update` redirigen al listado con mensaje flash.
8. `destroy` elimina y redirige con mensaje flash; si no se puede, devuelve un error.
9. En usuarios, `toggleStatus` cambia `is_active` y redirige con un mensaje flash; nunca borra el registro.

---

## 13. Checklist para una nueva pantalla CRUD

- [ ] Rutas `index`, `store`, `update` y `destroy` (o `estado` si el registro se suspende en lugar de borrarse).
- [ ] Controlador con `index`, `store`, `update` y `destroy` (o `toggleStatus`).
- [ ] El `index` entrega todos los datos que necesitan los modales.
- [ ] Encabezado de página con título, subtítulo y botón primario.
- [ ] Tabla con cabecera, hover, estado vacío y paginación.
- [ ] Acciones de tabla solo con iconos y `aria-label`.
- [ ] Modal de creación con resumen de errores y `_modal`.
- [ ] Modal de detalle si el registro tiene información extensa.
- [ ] Modal de edición por registro, con valores `old()` aislados por `_modal`.
- [ ] Botón de eliminar con `data-confirm-delete` o de suspender/reactivar con `data-confirm-status`.
- [ ] Script de reapertura de modal al final del listado.
- [ ] Verificar que no queden enlaces a rutas `create`, `show` o `edit`.
- [ ] Ejecutar `npm run build` si se agregaron clases nuevas.
- [ ] Revisión manual de flujos en los tres roles.

---

## 14. Archivos clave

| Archivo | Responsabilidad |
|---|---|
| `resources/css/app.css` | Tokens de color, tipografía, utilidades glass y animaciones |
| `resources/views/layouts/admin.blade.php` | Sidebar, header, flash messages, JS de modales y confirmación |
| `resources/views/components/modal.blade.php` | Modal reutilizable de creación, detalle y edición |
| `resources/views/components/confirm-delete.blade.php` | Confirmación global de eliminación |
| `resources/views/components/confirm-user-status.blade.php` | Confirmación de suspensión y reactivación de usuarios |
| `app/Http/Middleware/EnsureUserIsActive.php` | Cierra la sesión de usuarios suspendidos |
| `database/migrations/2026_12_10_000007_add_is_active_to_users_table.php` | Campo `is_active` en usuarios |
| `resources/views/usuarios/index.blade.php` | Listado y modales de usuarios |
| `resources/views/categorias/index.blade.php` | Listado y modales de categorías |
| `resources/views/tickets/index.blade.php` | Listado, filtros, modales de tickets, gestión, historial, hilo de conversación y adjuntos |
| `resources/views/components/attachment-link.blade.php` | Enlace seguro de descarga con tipo y tamaño legible |
| `resources/views/components/ticket-history.blade.php` | Línea de tiempo de cambios del ticket |
| `app/Http/Controllers/TicketController.php` | Listado con filtros, alta y edición de tickets con historial |
| `app/Http/Controllers/TicketOperationController.php` | Tomar, reasignar, gestionar, cerrar y reabrir tickets |
| `app/Services/TicketWorkflowService.php` | Transiciones de estado, fechas de resolución/cierre e historial |
| `app/Services/TicketHistoryService.php` | Auditoría de campos y evento inicial del ticket |
| `app/Http/Requests/UpdateTicketAssignmentRequest.php` | Validación de reasignación y agentes autorizados |
| `app/Http/Requests/UpdateTicketManagementRequest.php` | Validación de estado y prioridad de gestión rápida |
| `app/Policies/TicketPolicy.php` | Autorización de lectura, edición y operación de tickets |
| `app/Http/Controllers/TicketCommentController.php` | Alta de comentarios públicos y notas internas |
| `app/Http/Controllers/TicketAttachmentController.php` | Descarga autorizada desde el disco privado |
| `app/Http/Requests/StoreTicketCommentRequest.php` | Validación del hilo y de los adjuntos |
| `app/Policies/TicketCommentPolicy.php` | Lectura de comentarios y bloqueo de notas internas |
| `app/Policies/TicketAttachmentPolicy.php` | Descarga de adjuntos según ticket y visibilidad |
| `app/Enums/TicketStatus.php` | Estados, etiquetas y colores |
| `app/Enums/TicketPriority.php` | Prioridades, etiquetas y colores |

---

## 15. Regla de oro

Si una nueva pantalla necesita crear, ver o editar un registro, **no agregues una vista aparte**: reutiliza `<x-modal>`, los estilos de tabla y el modal de eliminación o de cambio de estado. Así se mantiene la navegación rápida, el diseño uniforme y la experiencia del Help Desk.
