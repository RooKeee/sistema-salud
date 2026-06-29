@extends('layouts.app')

@section('titulo', 'Citas nutricionales')
@section('subtitulo', 'Calendario de consultas nutricionales')

@section('contenido')

<div class="flex flex-col lg:flex-row gap-5">

    <div class="flex-1 bg-white rounded-xl shadow-sm border border-gray-100 p-4 lg:p-6">
        <div class="flex flex-wrap items-center gap-4 mb-5 text-xs">
            <div class="flex items-center gap-1.5">
                <span class="w-3 h-3 rounded-full bg-green-500"></span>
                <span class="text-gray-600">Cita nutricional</span>
            </div>
            <div class="flex items-center gap-1.5">
                <span class="w-3 h-3 rounded-full bg-green-800"></span>
                <span class="text-gray-600">Cita nutricional (subsecuente)</span>
            </div>
        </div>
        <div id="calendarioNutricion"></div>
    </div>

    <div class="w-full lg:w-80 space-y-4">

        <button onclick="abrirModal()"
            class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 rounded-xl text-sm transition-colors flex items-center justify-center gap-2">
            <i class="fas fa-plus"></i>
            Nueva cita nutricional
        </button>

        <div id="detalleCita" class="hidden bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="font-bold text-gray-800 mb-3 flex items-center justify-between">
                Detalle de cita
                <button onclick="cerrarDetalle()" class="text-gray-400 hover:text-gray-600 text-xs">
                    <i class="fas fa-xmark"></i>
                </button>
            </h3>
            <div id="detalleCitaContenido" class="space-y-2 text-sm"></div>
            <div id="detalleCitaBotones" class="mt-4"></div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="font-bold text-gray-800 mb-3 text-sm">Proximas citas</h3>
            <div id="proximasCitas" class="space-y-2 text-sm text-gray-400 max-h-72 overflow-y-auto pr-1">
                <p>Cargando...</p>
            </div>
        </div>

    </div>
</div>

<div id="modalNuevaCita" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md">
        <div class="p-6">
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-bold text-gray-800">Nueva cita nutricional</h3>
                <button onclick="cerrarModal()" class="text-gray-400 hover:text-gray-600"><i class="fas fa-xmark"></i></button>
            </div>
            <form action="{{ route('citas.nutricional.guardar') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Paciente</label>
                    <div class="relative">
                        <input type="text" id="buscadorPacienteNut" placeholder="Buscar por nombre o matricula..."
                            autocomplete="off"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                        <div id="resultadosPacienteNut"
                            class="hidden absolute z-10 w-full bg-white border border-gray-200 rounded-lg shadow-lg mt-1 max-h-40 overflow-y-auto"></div>
                    </div>
                    <div id="pacienteNutSeleccionado" class="hidden mt-2 bg-green-50 border border-green-200 rounded-lg px-3 py-2 flex items-center justify-between">
                        <p id="pacienteNutNombre" class="text-sm font-medium text-green-800"></p>
                        <button type="button" onclick="limpiarPacienteNut()" class="text-green-400 hover:text-green-600 text-xs"><i class="fas fa-xmark"></i></button>
                    </div>
                    <input type="hidden" name="paciente_id" id="nutPacienteId">
                    <input type="hidden" name="paciente_type" id="nutPacienteType">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Fecha y hora</label>
                    <input type="datetime-local" name="fecha_hora" id="nutFechaHora" required
                        min="{{ now()->format('Y-m-d\TH:i') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Motivo</label>
                    <input type="text" name="motivo"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                        placeholder="Motivo de la consulta...">
                </div>
                <label class="flex items-center gap-2 text-sm text-gray-600 cursor-pointer">
                    <input type="checkbox" name="es_subsecuente" value="1" class="w-4 h-4 text-green-600 rounded">
                    Es subsecuente
                </label>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-green-600 hover:bg-green-700 text-white font-semibold py-2.5 rounded-lg text-sm transition-colors">Agendar cita</button>
                    <button type="button" onclick="cerrarModal()" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2.5 rounded-lg text-sm transition-colors">Cancelar</button>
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
.fc-daygrid-day:not(.fc-day-past):hover { background-color: #f0fdf4 !important; cursor: pointer; transition: background-color 0.15s; }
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

    const calendar = new FullCalendar.Calendar(document.getElementById('calendarioNutricion'), {
        initialView: 'dayGridMonth', locale: 'es', height: 'auto',
        headerToolbar: { left: 'prev,next today', center: 'title', right: 'dayGridMonth,timeGridWeek,listWeek' },
        buttonText: { today: 'Hoy', month: 'Mes', week: 'Semana', list: 'Lista' },
        validRange: { start: hoyStr },
        events: '/nutricion/citas/eventos',
        eventDidMount: function(info) {
            const props = info.event.extendedProps;
            const hora  = new Date(info.event.start).toLocaleTimeString('es-MX', {hour:'2-digit', minute:'2-digit'});
            tippy(info.el, {
                content: `<div style="min-width:160px;">
                    <p style="font-weight:600; margin-bottom:4px;">${props.nombreCompleto ?? info.event.title}</p>
                    <p style="color:#6b7280; margin-bottom:2px;">Consulta nutricional</p>
                    <p style="color:#6b7280; margin-bottom:2px;">${hora} hrs</p>
                    ${props.motivo ? `<p style="color:#6b7280;">${props.motivo}</p>` : ''}
                    ${props.subsecuente ? '<p style="color:#9ca3af; font-style:italic;">Subsecuente</p>' : ''}
                </div>`,
                allowHTML: true, placement: 'top', trigger: 'mouseenter', hideOnClick: true, theme: 'light', delay: [200, 0],
            });
        },
        eventClick: function(info) {
            const e     = info.event;
            const props = e.extendedProps;
            const fecha = new Date(e.start).toLocaleString('es-MX', { weekday:'long', year:'numeric', month:'long', day:'numeric', hour:'2-digit', minute:'2-digit' });
            document.getElementById('detalleCitaContenido').innerHTML = `
                <div class="space-y-2">
                    <div><span class="text-gray-500">Paciente:</span> <span class="font-medium">${props.nombreCompleto ?? e.title}</span></div>
                    <div><span class="text-gray-500">Fecha:</span> <span class="font-medium">${fecha}</span></div>
                    ${props.motivo ? `<div><span class="text-gray-500">Motivo:</span> <span>${props.motivo}</span></div>` : ''}
                    ${props.subsecuente ? `<div><span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full">Subsecuente</span></div>` : ''}
                </div>`;
            const rol = '{{ session("usuario_rol") }}';
            let botones = '';
            if (['nutriologa', 'doctora'].includes(rol)) {
                botones = `<form action="/nutricion/citas/${e.id}" method="POST" onsubmit="return confirm('Eliminar esta cita?')">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="w-full bg-red-50 hover:bg-red-100 text-red-500 text-xs font-semibold py-2 rounded-lg transition-colors">
                        <i class="fas fa-trash mr-1"></i> Eliminar cita
                    </button>
                </form>`;
            }
            document.getElementById('detalleCitaBotones').innerHTML = botones;
            citaDetalleActual = e.id;
            document.getElementById('detalleCita').classList.remove('hidden');
        },
        dateClick: function(info) {
            const hoy = new Date(); hoy.setHours(0,0,0,0);
            if (new Date(info.date) < hoy) return;
            document.getElementById('nutFechaHora').value = info.dateStr + 'T08:00';
            abrirModal();
        },
    });

    calendar.render();
    cargarProximas();
});

let timeoutNut;
const inputNut  = document.getElementById('buscadorPacienteNut');
const resultNut = document.getElementById('resultadosPacienteNut');

inputNut.addEventListener('input', function() {
    clearTimeout(timeoutNut);
    const q = this.value.trim();
    if (q.length < 2) { resultNut.classList.add('hidden'); return; }
    timeoutNut = setTimeout(() => {
        fetch(`/medico/buscar-paciente?q=${encodeURIComponent(q)}`)
            .then(r => r.json())
            .then(data => {
                resultNut.innerHTML = '';
                data.forEach(p => {
                    const div = document.createElement('div');
                    div.className = 'px-3 py-2 hover:bg-green-50 cursor-pointer border-b border-gray-100 last:border-0 transition-colors';
                    div.innerHTML = `<p class="text-sm font-medium text-gray-800">${p.label}</p><p class="text-xs text-gray-400">${p.sub}</p>`;
                    div.onclick = () => {
                        document.getElementById('nutPacienteId').value   = p.id;
                        document.getElementById('nutPacienteType').value = p.type;
                        document.getElementById('pacienteNutNombre').textContent = p.label;
                        document.getElementById('pacienteNutSeleccionado').classList.remove('hidden');
                        inputNut.value = ''; resultNut.classList.add('hidden');
                    };
                    resultNut.appendChild(div);
                });
                resultNut.classList.toggle('hidden', data.length === 0);
            });
    }, 300);
});

function limpiarPacienteNut() {
    document.getElementById('nutPacienteId').value   = '';
    document.getElementById('nutPacienteType').value = '';
    document.getElementById('pacienteNutSeleccionado').classList.add('hidden');
}

function abrirModal()   { document.getElementById('modalNuevaCita').classList.remove('hidden'); }
function cerrarModal()  { document.getElementById('modalNuevaCita').classList.add('hidden'); }
function cerrarDetalle(){ document.getElementById('detalleCita').classList.add('hidden'); citaDetalleActual = null; }

function toggleDetalleNut(id, titulo, start, motivo, sub) {
    const detalle = document.getElementById('detalleCita');
    if (!detalle.classList.contains('hidden') && citaDetalleActual == id) { cerrarDetalle(); return; }
    const fecha = new Date(start).toLocaleString('es-MX', { weekday:'long', year:'numeric', month:'long', day:'numeric', hour:'2-digit', minute:'2-digit' });
    document.getElementById('detalleCitaContenido').innerHTML = `
        <div class="space-y-2">
            <div><span class="text-gray-500">Paciente:</span> <span class="font-medium">${titulo}</span></div>
            <div><span class="text-gray-500">Fecha:</span> <span class="font-medium">${fecha}</span></div>
            ${motivo ? `<div><span class="text-gray-500">Motivo:</span> <span>${motivo}</span></div>` : ''}
            ${sub ? `<div><span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full">Subsecuente</span></div>` : ''}
        </div>`;
    const rol = '{{ session("usuario_rol") }}';
    let botones = '';
    if (['nutriologa', 'doctora'].includes(rol)) {
        botones = `<form action="/nutricion/citas/${id}" method="POST" onsubmit="return confirm('Eliminar esta cita?')">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <input type="hidden" name="_method" value="DELETE">
            <button type="submit" class="w-full bg-red-50 hover:bg-red-100 text-red-500 text-xs font-semibold py-2 rounded-lg transition-colors">
                <i class="fas fa-trash mr-1"></i> Eliminar cita
            </button>
        </form>`;
    }
    document.getElementById('detalleCitaBotones').innerHTML = botones;
    citaDetalleActual = id;
    detalle.classList.remove('hidden');
    detalle.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

function cargarProximas() {
    fetch('/nutricion/citas/eventos')
        .then(r => r.json())
        .then(data => {
            const ahora    = new Date();
            const proximas = data.filter(c => new Date(c.start) > ahora)
                .sort((a, b) => new Date(a.start) - new Date(b.start)).slice(0, 10);
            const c = document.getElementById('proximasCitas');
            if (proximas.length === 0) { c.innerHTML = '<p class="text-gray-400 text-xs">No hay citas proximas</p>'; return; }
            c.innerHTML = proximas.map(cita => {
                const fecha  = new Date(cita.start).toLocaleDateString('es-MX', {day:'2-digit', month:'short'});
                const hora   = new Date(cita.start).toLocaleTimeString('es-MX', {hour:'2-digit', minute:'2-digit'});
                const motivo = (cita.extendedProps?.motivo ?? '').replace(/'/g, "\\'");
                const sub    = cita.extendedProps?.subsecuente ?? false;
                const nombre = (cita.extendedProps?.nombreCompleto ?? cita.title).replace(/'/g, "\\'");
                return `<div class="p-3 rounded-lg border border-gray-100 hover:bg-gray-50 transition-colors">
                    <div class="flex items-start gap-2 mb-2">
                        <div class="w-2 h-2 rounded-full flex-shrink-0 mt-1.5 bg-green-500"></div>
                        <div class="min-w-0">
                            <p class="text-xs font-medium text-gray-800 truncate">${nombre}</p>
                            <p class="text-xs text-gray-400">${fecha} · ${hora}</p>
                            ${sub ? '<span class="text-xs bg-gray-100 text-gray-500 px-1.5 py-0.5 rounded-full">Subsecuente</span>' : ''}
                        </div>
                    </div>
                    <button onclick="toggleDetalleNut(${cita.id}, '${nombre}', '${cita.start}', '${motivo}', ${sub})"
                        class="w-full text-xs bg-gray-50 hover:bg-gray-100 text-gray-600 font-medium py-1.5 rounded-lg transition-colors flex items-center justify-center gap-1">
                        <i class="fas fa-eye"></i> Ver detalle
                    </button>
                </div>`;
            }).join('');
        });
}

document.addEventListener('click', function(e) {
    if (!inputNut.contains(e.target) && !resultNut.contains(e.target)) resultNut.classList.add('hidden');
});
</script>
@endpush
