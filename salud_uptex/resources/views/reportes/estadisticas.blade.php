@extends('layouts.app')

@section('titulo', 'Estadísticas')
@section('subtitulo', 'Resumen de actividad del sistema')

@section('contenido')

@push('estilos')
<style>
    @media print {
        aside, nav, header, .no-print,
        #modalExcel, #modalPdf, #sidebarOverlay { display: none !important; }

        /* quitar fondo gris del body */
        body { background: white !important; }

        /* mostrar contenido completo sin scroll */
        .flex.h-screen { display: block !important; height: auto !important; }
        main, #contenido, [class*="overflow"] { overflow: visible !important; height: auto !important; }

        /* cada tarjeta en su propia pagina si es necesario */
        .bg-white { break-inside: avoid; }

        /* encabezado de impresion */
        body::before {
            content: "Universidad Politécnica de Texcoco — Estadísticas del Departamento de Salud";
            display: block;
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 16px;
            color: #1e40af;
        }
    }
</style>
@endpush

@php $rol = $rol ?? session('usuario_rol'); @endphp

{{-- barra de filtros y acciones --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6 no-print">
    <div class="flex flex-wrap items-center justify-between gap-4">

        {{-- selector de periodo y sub-periodo --}}
        <form method="GET" action="{{ route('reportes.estadisticas') }}" class="flex items-center gap-3 flex-wrap" id="formFiltro">

            <div class="flex items-center gap-2">
                <label class="text-sm font-medium text-gray-700">Período:</label>
                <select name="periodo" id="selectPeriodo" onchange="actualizarSubSelector()"
                    class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                    <option value="mes"           {{ ($periodo ?? 'mes') == 'mes'           ? 'selected' : '' }}>Mensual</option>
                    <option value="bimestral"     {{ ($periodo ?? '') == 'bimestral'        ? 'selected' : '' }}>Bimestral</option>
                    <option value="cuatrimestral" {{ ($periodo ?? '') == 'cuatrimestral'    ? 'selected' : '' }}>Cuatrimestral</option>
                    <option value="anio"          {{ ($periodo ?? '') == 'anio'             ? 'selected' : '' }}>Año completo</option>
                </select>
            </div>

            {{-- sub selector mes --}}
            <div id="subMes" class="flex items-center gap-2 {{ ($periodo ?? 'mes') != 'mes' ? 'hidden' : '' }}">
                <label class="text-sm font-medium text-gray-700">Mes:</label>
                <select name="mes" onchange="this.form.submit()"
                    class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                    @foreach(['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'] as $i => $nombreMes)
                    <option value="{{ $i + 1 }}" {{ ($mesActual ?? now()->month) == $i + 1 ? 'selected' : '' }}>{{ $nombreMes }}</option>
                    @endforeach
                </select>
            </div>

            {{-- sub selector bimestre --}}
            <div id="subBimestre" class="flex items-center gap-2 {{ ($periodo ?? '') != 'bimestral' ? 'hidden' : '' }}">
                <label class="text-sm font-medium text-gray-700">Bimestre:</label>
                <select name="bimestre" onchange="this.form.submit()"
                    class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                    <option value="1" {{ ($bimestreActual ?? 1) == 1 ? 'selected' : '' }}>1° Ene-Feb</option>
                    <option value="2" {{ ($bimestreActual ?? 1) == 2 ? 'selected' : '' }}>2° Mar-Abr</option>
                    <option value="3" {{ ($bimestreActual ?? 1) == 3 ? 'selected' : '' }}>3° May-Jun</option>
                    <option value="4" {{ ($bimestreActual ?? 1) == 4 ? 'selected' : '' }}>4° Jul-Ago</option>
                    <option value="5" {{ ($bimestreActual ?? 1) == 5 ? 'selected' : '' }}>5° Sep-Oct</option>
                    <option value="6" {{ ($bimestreActual ?? 1) == 6 ? 'selected' : '' }}>6° Nov-Dic</option>
                </select>
            </div>

            {{-- sub selector cuatrimestre --}}
            <div id="subCuatrim" class="flex items-center gap-2 {{ ($periodo ?? '') != 'cuatrimestral' ? 'hidden' : '' }}">
                <label class="text-sm font-medium text-gray-700">Cuatrimestre:</label>
                <select name="cuatrimestre" onchange="this.form.submit()"
                    class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                    <option value="1" {{ ($cuatrimActual ?? 1) == 1 ? 'selected' : '' }}>1° Ene-Abr</option>
                    <option value="2" {{ ($cuatrimActual ?? 1) == 2 ? 'selected' : '' }}>2° May-Ago</option>
                    <option value="3" {{ ($cuatrimActual ?? 1) == 3 ? 'selected' : '' }}>3° Sep-Dic</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <label class="text-sm font-medium text-gray-700">Año:</label>
                <select name="anio" onchange="this.form.submit()"
                    class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                    @foreach($anios as $a)
                    <option value="{{ $a }}" {{ $anio == $a ? 'selected' : '' }}>{{ $a }}</option>
                    @endforeach
                </select>
            </div>

            <p class="text-xs text-gray-400 italic">{{ $labelPeriodo }}</p>
        </form>

        {{-- botones exportar --}}
        @if($rol === 'doctora')
        <div class="flex items-center gap-2 no-print">
            <button onclick="abrirModalPdf()"
                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2">
                <i class="fas fa-file-pdf"></i> Exportar PDF
            </button>
            <button onclick="abrirModalExcel()"
                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2">
                <i class="fas fa-file-excel"></i> Exportar Excel
            </button>
        </div>
        @endif

    </div>
</div>

{{-- aviso datos historicos --}}
@if(!empty($usandoHistorico) && $usandoHistorico)
<div class="bg-amber-50 border border-amber-200 text-amber-700 rounded-lg px-4 py-3 mb-5 flex items-center gap-2 text-sm">
    <i class="fas fa-clock-rotate-left flex-shrink-0"></i>
    <span>No hay registros en vivo para este período. Se muestran datos del último respaldo histórico guardado.</span>
</div>
@endif

{{-- ============================================================ --}}
{{-- VISTA DOCTORA --}}
{{-- ============================================================ --}}
@if($rol === 'doctora')

<div class="grid grid-cols-2 sm:grid-cols-5 gap-4 mb-6 no-print">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center gap-4">
        <div class="bg-blue-100 rounded-xl p-3"><i class="fas fa-stethoscope text-blue-600 text-xl"></i></div>
        <div>
            <p class="text-2xl font-bold text-gray-800">{{ $totalAtenciones }}</p>
            <p class="text-xs text-gray-500">Atenciones</p>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center gap-4">
        <div class="bg-green-100 rounded-xl p-3"><i class="fas fa-file-prescription text-green-600 text-xl"></i></div>
        <div>
            <p class="text-2xl font-bold text-gray-800">{{ $conReceta }}</p>
            <p class="text-xs text-gray-500">Con receta</p>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center gap-4">
        <div class="bg-yellow-100 rounded-xl p-3"><i class="fas fa-file-medical text-yellow-600 text-xl"></i></div>
        <div>
            <p class="text-2xl font-bold text-gray-800">{{ $justificantes }}</p>
            <p class="text-xs text-gray-500">Justificantes</p>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center gap-4">
        <div class="bg-pink-100 rounded-xl p-3"><i class="fas fa-shield-heart text-pink-600 text-xl"></i></div>
        <div>
            <p class="text-2xl font-bold text-gray-800">{{ $totalPlan }}</p>
            <p class="text-xs text-gray-500">Planificación</p>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center gap-4">
        <div class="bg-purple-100 rounded-xl p-3"><i class="fas fa-apple-whole text-purple-600 text-xl"></i></div>
        <div>
            <p class="text-2xl font-bold text-gray-800">{{ $totalNutri }}</p>
            <p class="text-xs text-gray-500">Consultas nutr.</p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-5">
    <div id="secMes" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-bold text-gray-800 mb-4">Atenciones médicas por mes</h3>
        <canvas id="chartMes" height="200"></canvas>
    </div>
    <div id="secTipo" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-bold text-gray-800 mb-4">Distribución por tipo</h3>
        <div class="flex items-center justify-center">
            <canvas id="chartTipo" width="280" height="280"></canvas>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-5">
    <div id="secTipos" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-bold text-gray-800 mb-4">Pacientes por tipo de atención</h3>
        <canvas id="chartTiposH" height="220"></canvas>
    </div>
    <div id="secUsuarios" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-bold text-gray-800 mb-4">Atenciones por usuario</h3>
        <canvas id="chartUsuarios" height="220"></canvas>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-5">
    <div id="secPlan" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-bold text-gray-800 mb-4">Planificación familiar por método</h3>
        <div class="flex items-center justify-center">
            <canvas id="chartPlanMetodos" width="280" height="280"></canvas>
        </div>
    </div>
    <div id="secNutriMes" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-bold text-gray-800 mb-4">Consultas nutricionales por mes</h3>
        <canvas id="chartNutriMes" height="200"></canvas>
    </div>
</div>

<div id="secTodos" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-5">
    <h3 class="font-bold text-gray-800 mb-4">Pacientes por tipo de atención (todos los servicios)</h3>
    <canvas id="chartTodosH" height="160"></canvas>
</div>

@endif

{{-- ============================================================ --}}
{{-- VISTA ENFERMERA --}}
{{-- ============================================================ --}}
@if($rol === 'enfermera')

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6 no-print">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center gap-4">
        <div class="bg-blue-100 rounded-xl p-3"><i class="fas fa-stethoscope text-blue-600 text-xl"></i></div>
        <div>
            <p class="text-2xl font-bold text-gray-800">{{ $totalAtenciones }}</p>
            <p class="text-xs text-gray-500">Mis atenciones</p>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center gap-4">
        <div class="bg-yellow-100 rounded-xl p-3"><i class="fas fa-file-medical text-yellow-600 text-xl"></i></div>
        <div>
            <p class="text-2xl font-bold text-gray-800">{{ $justificantes }}</p>
            <p class="text-xs text-gray-500">Justificantes</p>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center gap-4">
        <div class="bg-gray-100 rounded-xl p-3"><i class="fas fa-rotate text-gray-600 text-xl"></i></div>
        <div>
            <p class="text-2xl font-bold text-gray-800">{{ $subsecuentes }}</p>
            <p class="text-xs text-gray-500">Subsecuentes</p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-5">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-bold text-gray-800 mb-4">Mis atenciones por mes</h3>
        <canvas id="chartMes" height="200"></canvas>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-bold text-gray-800 mb-4">Distribución por tipo</h3>
        <div class="flex items-center justify-center">
            <canvas id="chartTipo" width="280" height="280"></canvas>
        </div>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-5">
    <h3 class="font-bold text-gray-800 mb-4">Pacientes por tipo de atención</h3>
    <canvas id="chartTiposH" height="180"></canvas>
</div>

@endif

{{-- ============================================================ --}}
{{-- VISTA NUTRIOLOGA --}}
{{-- ============================================================ --}}
@if($rol === 'nutriologa')

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6 no-print">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center gap-4">
        <div class="bg-green-100 rounded-xl p-3"><i class="fas fa-apple-whole text-green-600 text-xl"></i></div>
        <div>
            <p class="text-2xl font-bold text-gray-800">{{ $totalConsultas }}</p>
            <p class="text-xs text-gray-500">Consultas</p>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center gap-4">
        <div class="bg-blue-100 rounded-xl p-3"><i class="fas fa-calendar-day text-blue-600 text-xl"></i></div>
        <div>
            <p class="text-2xl font-bold text-gray-800">{{ $consultasHoy }}</p>
            <p class="text-xs text-gray-500">Consultas hoy</p>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center gap-4">
        <div class="bg-purple-100 rounded-xl p-3"><i class="fas fa-weight-scale text-purple-600 text-xl"></i></div>
        <div>
            <p class="text-2xl font-bold text-gray-800">{{ $imcNormal + $imcSobrepeso + $imcObesidad + $imcBajoPeso }}</p>
            <p class="text-xs text-gray-500">Con datos de IMC</p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-5">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-bold text-gray-800 mb-4">Consultas por mes</h3>
        <canvas id="chartMes" height="200"></canvas>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-bold text-gray-800 mb-4">Distribución de IMC</h3>
        <div class="flex items-center justify-center">
            <canvas id="chartImc" width="280" height="280"></canvas>
        </div>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-5">
    <h3 class="font-bold text-gray-800 mb-4">Pacientes por tipo de atención nutricional</h3>
    <canvas id="chartTiposH" height="140"></canvas>
</div>

@endif

{{-- ============================================================ --}}
{{-- MODAL EXPORTAR EXCEL --}}
{{-- ============================================================ --}}
<div id="modalPdf" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-xl p-6 max-w-md w-full mx-4">
        <div class="flex items-center justify-between mb-5">
            <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                <i class="fas fa-file-pdf text-red-600"></i> Exportar estadísticas a PDF
            </h3>
            <button onclick="cerrarModalPdf()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-xmark"></i>
            </button>
        </div>
        <p class="text-sm text-gray-500 mb-4">Selecciona las secciones que quieres incluir:</p>
        <div class="space-y-2 mb-6">
            <label class="flex items-center gap-3 p-2.5 rounded-lg border border-gray-200 hover:bg-gray-50 cursor-pointer">
                <input type="checkbox" id="pdfSecMes" checked class="w-4 h-4 text-red-600">
                <span class="text-sm text-gray-700">Atenciones médicas por mes</span>
            </label>
            <label class="flex items-center gap-3 p-2.5 rounded-lg border border-gray-200 hover:bg-gray-50 cursor-pointer">
                <input type="checkbox" id="pdfSecTipo" checked class="w-4 h-4 text-red-600">
                <span class="text-sm text-gray-700">Distribución por tipo</span>
            </label>
            <label class="flex items-center gap-3 p-2.5 rounded-lg border border-gray-200 hover:bg-gray-50 cursor-pointer">
                <input type="checkbox" id="pdfSecTipos" checked class="w-4 h-4 text-red-600">
                <span class="text-sm text-gray-700">Pacientes por tipo de atención</span>
            </label>
            <label class="flex items-center gap-3 p-2.5 rounded-lg border border-gray-200 hover:bg-gray-50 cursor-pointer">
                <input type="checkbox" id="pdfSecUsuarios" checked class="w-4 h-4 text-red-600">
                <span class="text-sm text-gray-700">Atenciones por usuario</span>
            </label>
            <label class="flex items-center gap-3 p-2.5 rounded-lg border border-gray-200 hover:bg-gray-50 cursor-pointer">
                <input type="checkbox" id="pdfSecPlan" checked class="w-4 h-4 text-red-600">
                <span class="text-sm text-gray-700">Planificación familiar por método</span>
            </label>
            <label class="flex items-center gap-3 p-2.5 rounded-lg border border-gray-200 hover:bg-gray-50 cursor-pointer">
                <input type="checkbox" id="pdfSecNutriMes" checked class="w-4 h-4 text-red-600">
                <span class="text-sm text-gray-700">Consultas nutricionales por mes</span>
            </label>
            <label class="flex items-center gap-3 p-2.5 rounded-lg border border-gray-200 hover:bg-gray-50 cursor-pointer">
                <input type="checkbox" id="pdfSecTodos" checked class="w-4 h-4 text-red-600">
                <span class="text-sm text-gray-700">Pacientes por tipo (todos los servicios)</span>
            </label>
        </div>
        <div class="flex gap-3 justify-end">
            <button type="button" onclick="cerrarModalPdf()"
                class="border border-gray-300 text-gray-600 hover:bg-gray-50 px-4 py-2 rounded-lg text-sm font-medium">
                Cancelar
            </button>
            <button type="button" onclick="imprimirSeleccion()"
                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2">
                <i class="fas fa-print"></i> Imprimir
            </button>
        </div>
    </div>
</div>

<div id="modalExcel" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-xl p-6 max-w-md w-full mx-4">
        <div class="flex items-center justify-between mb-5">
            <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                <i class="fas fa-file-excel text-green-600"></i> Exportar estadísticas a Excel
            </h3>
            <button onclick="cerrarModalExcel()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-xmark"></i>
            </button>
        </div>

        <p class="text-sm text-gray-500 mb-4">Selecciona las secciones que quieres incluir:</p>

        <form method="GET" action="{{ route('reportes.excel') }}" id="formExcel">
            <input type="hidden" name="periodo" value="{{ $periodo ?? 'mes' }}">
            <input type="hidden" name="anio" value="{{ $anio }}">

            <div class="space-y-3 mb-6">
                <label class="flex items-center gap-3 p-3 rounded-lg border border-gray-200 hover:bg-gray-50 cursor-pointer">
                    <input type="checkbox" name="secciones[]" value="atenciones_mes" checked class="w-4 h-4 text-blue-600">
                    <span class="text-sm text-gray-700">Atenciones médicas por mes</span>
                </label>
                <label class="flex items-center gap-3 p-3 rounded-lg border border-gray-200 hover:bg-gray-50 cursor-pointer">
                    <input type="checkbox" name="secciones[]" value="distribucion_tipo" checked class="w-4 h-4 text-blue-600">
                    <span class="text-sm text-gray-700">Distribución por tipo</span>
                </label>
                <label class="flex items-center gap-3 p-3 rounded-lg border border-gray-200 hover:bg-gray-50 cursor-pointer">
                    <input type="checkbox" name="secciones[]" value="por_usuario" checked class="w-4 h-4 text-blue-600">
                    <span class="text-sm text-gray-700">Atenciones por usuario</span>
                </label>
                <label class="flex items-center gap-3 p-3 rounded-lg border border-gray-200 hover:bg-gray-50 cursor-pointer">
                    <input type="checkbox" name="secciones[]" value="planificacion" checked class="w-4 h-4 text-blue-600">
                    <span class="text-sm text-gray-700">Planificación familiar por método</span>
                </label>
                <label class="flex items-center gap-3 p-3 rounded-lg border border-gray-200 hover:bg-gray-50 cursor-pointer">
                    <input type="checkbox" name="secciones[]" value="nutri_mes" checked class="w-4 h-4 text-blue-600">
                    <span class="text-sm text-gray-700">Consultas nutricionales por mes</span>
                </label>
                <label class="flex items-center gap-3 p-3 rounded-lg border border-gray-200 hover:bg-gray-50 cursor-pointer">
                    <input type="checkbox" name="secciones[]" value="tipos_atencion" checked class="w-4 h-4 text-blue-600">
                    <span class="text-sm text-gray-700">Tipos de atención (todos los servicios)</span>
                </label>
            </div>

            <div class="flex gap-3 justify-end">
                <button type="button" onclick="cerrarModalExcel()"
                    class="border border-gray-300 text-gray-600 hover:bg-gray-50 px-4 py-2 rounded-lg text-sm font-medium">
                    Cancelar
                </button>
                <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2">
                    <i class="fas fa-download"></i> Descargar Excel
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0/dist/chartjs-plugin-datalabels.min.js"></script>
<script>
const colores = {
    azul:    '#3b82f6',
    verde:   '#22c55e',
    amarillo:'#eab308',
    rojo:    '#ef4444',
    morado:  '#a855f7',
    gris:    '#6b7280',
    naranja: '#f97316',
    cyan:    '#06b6d4',
};
const paleta = Object.values(colores);

// registrar plugin datalabels globalmente
Chart.register(ChartDataLabels);

// configuracion global de datalabels para barras
Chart.defaults.set('plugins.datalabels', {
    color: '#374151',
    font: { size: 11, weight: 'bold' },
    anchor: 'end',
    align: 'end',
    offset: 2,
    formatter: (v) => v > 0 ? v : '',
});

// mostrar sub selector segun periodo
function actualizarSubSelector() {
    const p = document.getElementById('selectPeriodo').value;
    document.getElementById('subMes').classList.toggle('hidden', p !== 'mes');
    document.getElementById('subBimestre').classList.toggle('hidden', p !== 'bimestral');
    document.getElementById('subCuatrim').classList.toggle('hidden', p !== 'cuatrimestral');
    document.getElementById('formFiltro').submit();
}

// modal excel
function abrirModalExcel()  { document.getElementById('modalExcel').classList.remove('hidden'); }
function cerrarModalExcel() { document.getElementById('modalExcel').classList.add('hidden'); }

// modal pdf
function abrirModalPdf()  { document.getElementById('modalPdf').classList.remove('hidden'); }
function cerrarModalPdf() { document.getElementById('modalPdf').classList.add('hidden'); }

function imprimirSeleccion() {
    const secciones = ['secMes','secTipo','secTipos','secUsuarios','secPlan','secNutriMes','secTodos'];
    const checks    = ['pdfSecMes','pdfSecTipo','pdfSecTipos','pdfSecUsuarios','pdfSecPlan','pdfSecNutriMes','pdfSecTodos'];
    const ocultar   = [];

    checks.forEach((id, i) => {
        if (!document.getElementById(id)?.checked) {
            ocultar.push('#' + secciones[i]);
        }
    });

    let style = document.getElementById('printStyle');
    if (!style) {
        style = document.createElement('style');
        style.id = 'printStyle';
        document.head.appendChild(style);
    }

    const reglas = ocultar.length > 0
        ? '@media print { ' + ocultar.join(', ') + ' { display: none !important; } }'
        : '';

    style.textContent = reglas;

    cerrarModalPdf();
    document.getElementById('modalExcel')?.classList.add('hidden');

    setTimeout(() => {
        window.print();
        setTimeout(() => { style.textContent = ''; }, 1000);
    }, 300);
}

@if(in_array(session('usuario_rol'), ['doctora', 'enfermera']))

new Chart(document.getElementById('chartMes'), {
    type: 'bar',
    data: {
        labels: @json($meses),
        datasets: [{ label: 'Atenciones', data: @json(array_values($porMes)).map(Number), backgroundColor: colores.azul, borderRadius: 6 }]
    },
    options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
});

new Chart(document.getElementById('chartTipo'), {
    type: 'doughnut',
    data: {
        labels: ['Consulta general', 'Con receta', 'Justificante', 'Subsecuente'],
        datasets: [{ data: [{{ $consultaGeneral }}, {{ $conReceta }}, {{ $justificantes }}, {{ $subsecuentes }}], backgroundColor: [colores.azul, colores.verde, colores.amarillo, colores.morado], borderWidth: 2 }]
    },
    options: { responsive: false, plugins: {
    legend: { position: 'bottom', labels: { font: { size: 11 } } },
    datalabels: {
        anchor: 'center',
        align: 'center',
        color: '#fff',
        font: { size: 11, weight: 'bold' },
        display: (ctx) => ctx.dataset.data[ctx.dataIndex] > 0,
        formatter: (v, ctx) => {
            const total = ctx.chart.data.datasets[0].data.reduce((a,b) => a+b, 0);
            return v + '\n' + Math.round(v/total*100) + '%';
        }
    }
} }
});

new Chart(document.getElementById('chartTiposH'), {
    type: 'bar',
    data: {
        labels: @json(array_keys($tiposAtencion)),
        datasets: [{ label: 'Pacientes', data: @json(array_values($tiposAtencion)).map(Number), backgroundColor: [colores.azul, colores.naranja, colores.amarillo, colores.morado, colores.verde], borderRadius: 4 }]
    },
    options: { indexAxis: 'y', responsive: true, plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, ticks: { stepSize: 1 } } } }
});

@if(session('usuario_rol') === 'doctora')

new Chart(document.getElementById('chartUsuarios'), {
    type: 'bar',
    data: {
        labels: @json($porUsuario->pluck('nombre')),
        datasets: [{ label: 'Atenciones', data: @json($porUsuario->pluck('total')), backgroundColor: paleta.slice(0, {{ $porUsuario->count() }}), borderRadius: 6 }]
    },
    options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
});

new Chart(document.getElementById('chartPlanMetodos'), {
    type: 'doughnut',
    data: {
        labels: @json($planMetodos->keys()),
        datasets: [{ data: @json($planMetodos->values()), backgroundColor: paleta, borderWidth: 2 }]
    },
    options: { responsive: false, plugins: {
    legend: { position: 'bottom', labels: { font: { size: 11 } } },
    datalabels: {
        anchor: 'center',
        align: 'center',
        color: '#fff',
        font: { size: 11, weight: 'bold' },
        display: (ctx) => ctx.dataset.data[ctx.dataIndex] > 0,
        formatter: (v, ctx) => {
            const total = ctx.chart.data.datasets[0].data.reduce((a,b) => a+b, 0);
            return v + '\n' + Math.round(v/total*100) + '%';
        }
    }
} }
});

new Chart(document.getElementById('chartNutriMes'), {
    type: 'bar',
    data: {
        labels: @json($meses),
        datasets: [{ label: 'Consultas', data: @json(array_values($nutriMes)).map(Number), backgroundColor: colores.verde, borderRadius: 6 }]
    },
    options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
});

new Chart(document.getElementById('chartTodosH'), {
    type: 'bar',
    data: {
        labels: @json(array_keys($tiposNutri)),
        datasets: [{ label: 'Pacientes', data: @json(array_values($tiposNutri)), backgroundColor: [colores.verde, colores.cyan, colores.morado, colores.naranja], borderRadius: 4 }]
    },
    options: { indexAxis: 'y', responsive: true, plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, ticks: { stepSize: 1 } } } }
});

@endif
@endif

@if(session('usuario_rol') === 'nutriologa')

new Chart(document.getElementById('chartMes'), {
    type: 'bar',
    data: {
        labels: @json($meses),
        datasets: [{ label: 'Consultas', data: @json(array_values($porMes)), backgroundColor: colores.verde, borderRadius: 6 }]
    },
    options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
});

new Chart(document.getElementById('chartImc'), {
    type: 'doughnut',
    data: {
        labels: ['Bajo peso', 'Normal', 'Sobrepeso', 'Obesidad'],
        datasets: [{ data: [{{ $imcBajoPeso }}, {{ $imcNormal }}, {{ $imcSobrepeso }}, {{ $imcObesidad }}], backgroundColor: [colores.azul, colores.verde, colores.amarillo, colores.rojo], borderWidth: 2 }]
    },
    options: { responsive: false, plugins: {
    legend: { position: 'bottom', labels: { font: { size: 11 } } },
    datalabels: {
        anchor: 'center',
        align: 'center',
        color: '#fff',
        font: { size: 11, weight: 'bold' },
        display: (ctx) => ctx.dataset.data[ctx.dataIndex] > 0,
        formatter: (v, ctx) => {
            const total = ctx.chart.data.datasets[0].data.reduce((a,b) => a+b, 0);
            return v + '\n' + Math.round(v/total*100) + '%';
        }
    }
} }
});

new Chart(document.getElementById('chartTiposH'), {
    type: 'bar',
    data: {
        labels: @json(array_keys($tiposNutri)),
        datasets: [{ label: 'Pacientes', data: @json(array_values($tiposNutri)), backgroundColor: [colores.verde, colores.cyan], borderRadius: 4 }]
    },
    options: { indexAxis: 'y', responsive: true, plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, ticks: { stepSize: 1 } } } }
});

@endif
</script>

@endsection
