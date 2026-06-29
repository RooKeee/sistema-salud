@extends('layouts.app')

@section('titulo', 'Citas médicas')
@section('subtitulo', 'Calendario de citas y planificación familiar')

@section('contenido')

<div class="flex flex-col lg:flex-row gap-5">

    <div class="flex-1 bg-white rounded-xl shadow-sm border border-gray-100 p-4 lg:p-6">

        <div class="flex flex-wrap items-center gap-4 mb-5 text-xs">
            {{-- leyenda citas medicas oculta temporalmente --}}
            {{-- <div class="flex items-center gap-1.5">
                <span class="w-3 h-3 rounded-full bg-blue-500"></span>
                <span class="text-gray-600">Cita medica</span>
            </div>
            <div class="flex items-center gap-1.5">
                <span class="w-3 h-3 rounded-full bg-blue-800"></span>
                <span class="text-gray-600">Cita medica (subsecuente)</span>
            </div> --}}
            <div class="flex items-center gap-1.5">
                <span class="w-3 h-3 rounded-full bg-purple-500"></span>
                <span class="text-gray-600">Planificación familiar</span>
            </div>
            <div class="flex items-center gap-1.5">
                <span class="w-3 h-3 rounded-full bg-green-500"></span>
                <span class="text-gray-600">Nutricional</span>
            </div>
        </div>

        <div id="calendario"></div>
    </div>

    <div class="w-full lg:w-80 space-y-4">

        <button onclick="abrirModalNuevaCita()"
            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl text-sm transition-colors flex items-center justify-center gap-2">
            <i class="fas fa-plus"></i>
            Nueva cita
        </button>

        <div id="detalleCita" class="hidden bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="font-bold text-gray-800 mb-3 flex items-center justify-between">
                Detalle de cita
                <button onclick="cerrarDetalle()" class="text-gray-400 hover:text-gray-600 text-xs">
                    <i class="fas fa-xmark"></i>
                </button>
            </h3>
            <div class="space-y-2 text-sm" id="detalleCitaContenido"></div>
            <div id="detalleCitaBotones" class="mt-4 flex gap-2"></div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="font-bold text-gray-800 mb-3 text-sm">Próximas citas</h3>
            <div id="proximasCitas" class="space-y-2 text-sm text-gray-400 max-h-72 overflow-y-auto pr-1">
                <p>Cargando...</p>
            </div>
        </div>

    </div>
</div>

<div id="modalNuevaCita" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md max-h-screen overflow-y-auto">
        <div class="p-6">
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-bold text-gray-800">Nueva cita</h3>
                <button onclick="cerrarModalNuevaCita()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-xmark"></i>
                </button>
            </div>
            <form action="{{ route('citas.guardar') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Paciente</label>
                    <div class="relative">
                        <input type="text" id="buscadorPacienteCita"
                            placeholder="Buscar por nombre o matrícula..."
                            autocomplete="off"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <div id="resultadosPacienteCita"
                            class="hidden absolute z-10 w-full bg-white border border-gray-200 rounded-lg shadow-lg mt-1 max-h-40 overflow-y-auto">
                        </div>
                    </div>
                    <div id="pacienteCitaSeleccionado" class="hidden mt-2 bg-blue-50 border border-blue-200 rounded-lg px-3 py-2 flex items-center justify-between">
                        <p id="pacienteCitaNombre" class="text-sm font-medium text-blue-800"></p>
                        <button type="button" onclick="limpiarPacienteCita()" class="text-blue-400 hover:text-blue-600 text-xs">
                            <i class="fas fa-xmark"></i>
                        </button>
                    </div>
                    <input type="hidden" name="paciente_id" id="citaPacienteId">
                    <input type="hidden" name="paciente_type" id="citaPacienteType">
                </div>

                @if(session('usuario_rol') == 'doctora')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de cita</label>
                    <div class="grid grid-cols-1 gap-2">
                        <label class="flex items-center gap-2 p-3 border border-gray-200 rounded-lg cursor-pointer hover:border-purple-300 hover:bg-purple-50 transition-all">
                            <input type="radio" name="tipo_cita" value="planificacion_familiar" checked class="text-purple-600">
                            <span class="text-sm">Planificación familiar</span>
                        </label>
                    </div>
                </div>
                @else
                <input type="hidden" name="tipo_cita" value="planificacion_familiar">
                @endif

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Fecha y hora</label>
                    <input type="datetime-local" name="fecha_hora" id="citaFechaHora" required
                        min="{{ now()->format('Y-m-d\TH:i') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Motivo</label>
                    <input type="text" name="motivo"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Motivo de la cita...">
                </div>
                <label class="flex items-center gap-2 text-sm text-gray-600 cursor-pointer">
                    <input type="checkbox" name="es_subsecuente" value="1" class="w-4 h-4 text-blue-600 rounded">
                    Es subsecuente
                </label>
                <div class="flex gap-3 pt-2">
                    <button type="submit"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg text-sm transition-colors">
                        Agendar cita
                    </button>
                    <button type="button" onclick="cerrarModalNuevaCita()"
                        class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2.5 rounded-lg text-sm transition-colors">
                        Cancelar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="modalEditarCita" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md">
        <div class="p-6">
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-bold text-gray-800">Editar cita</h3>
                <button onclick="cerrarModalEditarCita()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-xmark"></i>
                </button>
            </div>
            <form id="formEditarCita" method="POST" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Fecha y hora</label>
                    <input type="datetime-local" name="fecha_hora" id="editFechaHora" required
                        min="{{ now()->format('Y-m-d\TH:i') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Motivo</label>
                    <input type="text" name="motivo" id="editMotivo"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <label class="flex items-center gap-2 text-sm text-gray-600 cursor-pointer">
                    <input type="checkbox" name="es_subsecuente" id="editSubsecuente" value="1" class="w-4 h-4 text-blue-600 rounded">
                    Es subsecuente
                </label>
                <div class="flex gap-3 pt-2">
                    <button type="submit"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg text-sm transition-colors">
                        Guardar cambios
                    </button>
                    <button type="button" onclick="cerrarModalEditarCita()"
                        class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2.5 rounded-lg text-sm transition-colors">
                        Cancelar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('estilos')
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tippy.js@6/dist/tippy.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tippy.js@6/dist/themes/light.css">
<style>
.fc-daygrid-day:not(.fc-day-past):hover { background-color: #eff6ff !important; cursor: pointer; transition: background-color 0.15s; }
.fc-day-past { background-color: #f9fafb !important; cursor: default !important; pointer-events: none !important; }
.fc-day-past .fc-daygrid-day-number { color: #d1d5db !important; }
.fc-day-past .fc-event { opacity: 0.35 !important; pointer-events: none !important; }
.fc-day-today { background-color: #fefce8 !important; }
.tippy-box[data-theme~='light'] { font-size: 12px; }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/tippy.js@6/dist/tippy.umd.min.js"></script>
<script>
let citaDetalleActual = null;

document.addEventListener('DOMContentLoaded', function() {
    const hoyStr = new Date().toISOString().split('T')[0];

    const calendar = new FullCalendar.Calendar(document.getElementById('calendario'), {
        initialView:  'dayGridMonth',
        locale:       'es',
        height:       'auto',
        headerToolbar: { left: 'prev,next today', center: 'title', right: 'dayGridMonth,timeGridWeek,listWeek' },
        buttonText:   { today: 'Hoy', month: 'Mes', week: 'Semana', list: 'Lista' },
        validRange:   { start: hoyStr },
        events:       '/medico/citas/eventos',
        eventDidMount: function(info) {
            const props = info.event.extendedProps;
            const hora  = new Date(info.event.start).toLocaleTimeString('es-MX', {hour:'2-digit', minute:'2-digit'});
            const tipoLabel = { 'medica': 'Cita médica', 'planificacion_familiar': 'Planificación familiar', 'nutricional': 'Nutricional' };
            tippy(info.el, {
                content: `<div style="min-width:160px;">
                    <p style="font-weight:600; margin-bottom:4px;">${props.nombreCompleto ?? info.event.title}</p>
                    <p style="color:#6b7280; margin-bottom:2px;">${tipoLabel[props.tipo] ?? props.tipo}</p>
                    <p style="color:#6b7280; margin-bottom:2px;">${hora} hrs</p>
                    ${props.motivo ? `<p style="color:#6b7280;">${props.motivo}</p>` : ''}
                    ${props.subsecuente ? '<p style="color:#9ca3af; font-style:italic;">Subsecuente</p>' : ''}
                </div>`,
                allowHTML: true, placement: 'top', trigger: 'mouseenter', hideOnClick: true, theme: 'light', delay: [200, 0],
            });
        },
        eventClick: function(info) { mostrarDetalle(info.event); },
        dateClick: function(info) {
            const hoy = new Date(); hoy.setHours(0,0,0,0);
            if (new Date(info.date) < hoy) return;
            document.getElementById('citaFechaHora').value = info.dateStr + 'T08:00';
            abrirModalNuevaCita();
        },
    });

    calendar.render();
    cargarProximas();
});

let timeoutCita;
const inputCita      = document.getElementById('buscadorPacienteCita');
const resultadosCita = document.getElementById('resultadosPacienteCita');

inputCita.addEventListener('input', function() {
    clearTimeout(timeoutCita);
    const q = this.value.trim();
    if (q.length < 2) { resultadosCita.classList.add('hidden'); return; }
    timeoutCita = setTimeout(() => {
        fetch(`/medico/buscar-paciente?q=${encodeURIComponent(q)}`)
            .then(r => r.json())
            .then(data => {
                resultadosCita.innerHTML = '';
                if (data.length === 0) {
                    resultadosCita.innerHTML = '<div class="px-3 py-2 text-xs text-gray-400">No se encontraron resultados</div>';
                } else {
                    data.forEach(p => {
                        const div = document.createElement('div');
                        div.className = 'px-3 py-2 hover:bg-blue-50 cursor-pointer border-b border-gray-100 last:border-0 transition-colors';
                        div.innerHTML = `<p class="text-sm font-medium text-gray-800">${p.label}</p><p class="text-xs text-gray-400">${p.sub}</p>`;
                        div.onclick = () => {
                            document.getElementById('citaPacienteId').value   = p.id;
                            document.getElementById('citaPacienteType').value = p.type;
                            document.getElementById('pacienteCitaNombre').textContent = p.label;
                            document.getElementById('pacienteCitaSeleccionado').classList.remove('hidden');
                            inputCita.value = ''; resultadosCita.classList.add('hidden');
                        };
                        resultadosCita.appendChild(div);
                    });
                }
                resultadosCita.classList.remove('hidden');
            });
    }, 300);
});

function limpiarPacienteCita() {
    document.getElementById('citaPacienteId').value   = '';
    document.getElementById('citaPacienteType').value = '';
    document.getElementById('pacienteCitaSeleccionado').classList.add('hidden');
}

document.addEventListener('click', function(e) {
    if (!inputCita.contains(e.target) && !resultadosCita.contains(e.target)) resultadosCita.classList.add('hidden');
});

function abrirModalNuevaCita()  { document.getElementById('modalNuevaCita').classList.remove('hidden'); }
function cerrarModalNuevaCita() { document.getElementById('modalNuevaCita').classList.add('hidden'); }
function cerrarModalEditarCita(){ document.getElementById('modalEditarCita').classList.add('hidden'); }
function cerrarDetalle()        { document.getElementById('detalleCita').classList.add('hidden'); citaDetalleActual = null; }

function mostrarDetalle(event) {
    const props = event.extendedProps;
    const fecha = new Date(event.start).toLocaleString('es-MX', { weekday:'long', year:'numeric', month:'long', day:'numeric', hour:'2-digit', minute:'2-digit' });
    const tipoLabel = { 'medica': 'Cita médica', 'planificacion_familiar': 'Planificación familiar', 'nutricional': 'Nutricional' };
    document.getElementById('detalleCitaContenido').innerHTML = `
        <div class="space-y-2">
            <div><span class="text-gray-500">Paciente:</span> <span class="font-medium">${props.nombreCompleto ?? event.title}</span></div>
            <div><span class="text-gray-500">Tipo:</span> <span class="font-medium">${tipoLabel[props.tipo] ?? props.tipo}</span></div>
            <div><span class="text-gray-500">Fecha:</span> <span class="font-medium">${fecha}</span></div>
            ${props.motivo ? `<div><span class="text-gray-500">Motivo:</span> <span>${props.motivo}</span></div>` : ''}
            ${props.subsecuente ? `<div><span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full">Subsecuente</span></div>` : ''}
            <div><span class="text-gray-500">Atendió:</span> <span>${props.atendio}</span></div>
        </div>`;
    const rol = '{{ session("usuario_rol") }}';
    let botones = '';
    if (['doctora', 'enfermera'].includes(rol)) {
        botones = `
            <button onclick="abrirEditar(${event.id}, '${event.start.toISOString()}', '${props.motivo ?? ''}', ${props.subsecuente})"
                class="flex-1 bg-blue-50 hover:bg-blue-100 text-blue-600 text-xs font-semibold py-2 rounded-lg transition-colors">
                <i class="fas fa-pen-to-square mr-1"></i> Editar
            </button>
            <form action="/medico/citas/${event.id}" method="POST" class="flex-1" onsubmit="return confirm('¿Eliminar esta cita?')">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <input type="hidden" name="_method" value="DELETE">
                <button type="submit" class="w-full bg-red-50 hover:bg-red-100 text-red-500 text-xs font-semibold py-2 rounded-lg transition-colors">
                    <i class="fas fa-trash mr-1"></i> Eliminar
                </button>
            </form>`;
    }
    document.getElementById('detalleCitaBotones').innerHTML = `<div class="flex gap-2 w-full">${botones}</div>`;
    citaDetalleActual = event.id;
    document.getElementById('detalleCita').classList.remove('hidden');
}

function abrirEditar(id, fechaHora, motivo, subsecuente) {
    document.getElementById('formEditarCita').action = `/medico/citas/${id}`;
    const fecha = new Date(fechaHora);
    const pad   = n => String(n).padStart(2, '0');
    document.getElementById('editFechaHora').value     = `${fecha.getFullYear()}-${pad(fecha.getMonth()+1)}-${pad(fecha.getDate())}T${pad(fecha.getHours())}:${pad(fecha.getMinutes())}`;
    document.getElementById('editMotivo').value         = motivo;
    document.getElementById('editSubsecuente').checked = subsecuente;
    cerrarDetalle();
    document.getElementById('modalEditarCita').classList.remove('hidden');
}

function toggleDetalle(id, titulo, start, motivo, sub, tipo, atendio) {
    const detalle = document.getElementById('detalleCita');
    if (!detalle.classList.contains('hidden') && citaDetalleActual == id) { cerrarDetalle(); return; }
    const fecha = new Date(start).toLocaleString('es-MX', { weekday:'long', year:'numeric', month:'long', day:'numeric', hour:'2-digit', minute:'2-digit' });
    const tipoLabel = { 'medica': 'Cita médica', 'planificacion_familiar': 'Planificación familiar', 'nutricional': 'Nutricional' };
    document.getElementById('detalleCitaContenido').innerHTML = `
        <div class="space-y-2">
            <div><span class="text-gray-500">Paciente:</span> <span class="font-medium">${titulo}</span></div>
            <div><span class="text-gray-500">Tipo:</span> <span class="font-medium">${tipoLabel[tipo] ?? tipo}</span></div>
            <div><span class="text-gray-500">Fecha:</span> <span class="font-medium">${fecha}</span></div>
            ${motivo ? `<div><span class="text-gray-500">Motivo:</span> <span>${motivo}</span></div>` : ''}
            ${sub ? `<div><span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full">Subsecuente</span></div>` : ''}
            <div><span class="text-gray-500">Atendió:</span> <span>${atendio}</span></div>
        </div>`;
    const rol = '{{ session("usuario_rol") }}';
    let botones = '';
    if (['doctora', 'enfermera'].includes(rol)) {
        botones = `
            <button onclick="abrirEditar(${id}, '${start}', '${motivo}', ${sub})"
                class="flex-1 bg-blue-50 hover:bg-blue-100 text-blue-600 text-xs font-semibold py-2 rounded-lg transition-colors">
                <i class="fas fa-pen-to-square mr-1"></i> Editar
            </button>
            <form action="/medico/citas/${id}" method="POST" class="flex-1" onsubmit="return confirm('¿Eliminar esta cita?')">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <input type="hidden" name="_method" value="DELETE">
                <button type="submit" class="w-full bg-red-50 hover:bg-red-100 text-red-500 text-xs font-semibold py-2 rounded-lg transition-colors">
                    <i class="fas fa-trash mr-1"></i> Eliminar
                </button>
            </form>`;
    }
    document.getElementById('detalleCitaBotones').innerHTML = `<div class="flex gap-2 w-full">${botones}</div>`;
    citaDetalleActual = id;
    detalle.classList.remove('hidden');
    detalle.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

function cargarProximas() {
    fetch('/medico/citas/eventos')
        .then(r => r.json())
        .then(data => {
            const ahora    = new Date();
            const proximas = data
                .filter(c => new Date(c.start) > ahora && c.extendedProps?.tipo !== 'medica')
                .sort((a, b) => new Date(a.start) - new Date(b.start))
                .slice(0, 10);
            const contenedor = document.getElementById('proximasCitas');
            if (proximas.length === 0) { contenedor.innerHTML = '<p class="text-gray-400 text-xs">No hay citas próximas</p>'; return; }
            contenedor.innerHTML = proximas.map(c => {
                const fecha   = new Date(c.start).toLocaleDateString('es-MX', {day:'2-digit', month:'short'});
                const hora    = new Date(c.start).toLocaleTimeString('es-MX', {hour:'2-digit', minute:'2-digit'});
                const motivo  = (c.extendedProps?.motivo ?? '').replace(/'/g, "\\'");
                const sub     = c.extendedProps?.subsecuente ?? false;
                const tipo    = c.extendedProps?.tipo ?? '';
                const atendio = c.extendedProps?.atendio ?? '';
                const nombre  = (c.extendedProps?.nombreCompleto ?? c.title).replace(/'/g, "\\'");
                return `<div class="p-3 rounded-lg border border-gray-100 hover:bg-gray-50 transition-colors">
                    <div class="flex items-start gap-2 mb-2">
                        <div class="w-2 h-2 rounded-full flex-shrink-0 mt-1.5" style="background:${c.backgroundColor}"></div>
                        <div class="min-w-0">
                            <p class="text-xs font-medium text-gray-800 truncate">${nombre}</p>
                            <p class="text-xs text-gray-400">${fecha} · ${hora}</p>
                            ${sub ? '<span class="text-xs bg-gray-100 text-gray-500 px-1.5 py-0.5 rounded-full">Subsecuente</span>' : ''}
                        </div>
                    </div>
                    <button onclick="toggleDetalle(${c.id}, '${nombre}', '${c.start}', '${motivo}', ${sub}, '${tipo}', '${atendio}')"
                        class="w-full text-xs bg-gray-50 hover:bg-gray-100 text-gray-600 font-medium py-1.5 rounded-lg transition-colors flex items-center justify-center gap-1">
                        <i class="fas fa-eye"></i> Ver detalle
                    </button>
                </div>`;
            }).join('');
        });
}
</script>
@endpush
