@extends('layouts.app')

@section('titulo', 'Historial general')

@section('contenido')
<div class="max-w-7xl mx-auto">

    {{-- encabezado --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Historial general</h1>
            <p class="text-sm text-gray-500 mt-1">Todos los registros y citas del sistema</p>
        </div>
    </div>

    {{-- mensaje de exito --}}
{{-- filtros --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-6">
        <form method="GET" action="{{ route('historial.index') }}" id="formFiltros">
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Buscar paciente</label>
                    <input type="text" name="paciente" value="{{ request('paciente') }}"
                        placeholder="Nombre o matrícula..."
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Tipo de registro</label>
                    <select name="tipo" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Todos</option>
                        <option value="consulta" {{ request('tipo') == 'consulta' ? 'selected' : '' }}>Consulta general</option>
                        <option value="nutricional" {{ request('tipo') == 'nutricional' ? 'selected' : '' }}>Consulta nutricional</option>
                        <option value="planificacion" {{ request('tipo') == 'planificacion' ? 'selected' : '' }}>Planificación familiar</option>
                        <option value="receta" {{ request('tipo') == 'receta' ? 'selected' : '' }}>Receta médica</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Atendió</label>
                    <select name="atendio" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Todos</option>
                        <option value="doctora" {{ request('atendio') == 'doctora' ? 'selected' : '' }}>Doctora</option>
                        <option value="enfermera" {{ request('atendio') == 'enfermera' ? 'selected' : '' }}>Enfermera</option>
                        <option value="nutriologa" {{ request('atendio') == 'nutriologa' ? 'selected' : '' }}>Nutrióloga</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Desde</label>
                    <input type="date" name="desde" value="{{ request('desde') }}"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Hasta</label>
                    <input type="date" name="hasta" value="{{ request('hasta') }}"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
            <div class="flex justify-end gap-2 mt-4">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2">
                    <i class="fas fa-filter"></i> Filtrar
                </button>
                <a href="{{ route('historial.index') }}" class="border border-gray-300 text-gray-600 hover:bg-gray-50 px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2">
                    <i class="fas fa-xmark"></i> Limpiar
                </a>
            </div>
        </form>
    </div>

    {{-- acciones pdf y borrar --}}
    <div class="flex items-center gap-3 mb-4">

        {{-- menu generar pdf --}}
        <div class="relative" id="menuPdf">
            <button onclick="toggleMenu('dropPdf')"
                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2">
                <i class="fas fa-file-pdf"></i>
                Generar PDF
                <i class="fas fa-chevron-down text-xs"></i>
            </button>
            <div id="dropPdf" class="hidden absolute left-0 mt-1 w-52 bg-white border border-gray-200 rounded-lg shadow-lg z-20">
                @php
                    $filtrosPdf = array_filter(request()->only(['paciente','tipo','atendio','desde','hasta']));
                @endphp
                <a href="{{ route('historial.pdf', 'general') . ($filtrosPdf ? '?' . http_build_query($filtrosPdf) : '') }}"
                    class="flex items-center gap-2 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 rounded-t-lg">
                    <i class="fas fa-list text-gray-400 w-4"></i> General (todos)
                </a>
                <a href="{{ route('historial.pdf', 'mensual') . ($filtrosPdf ? '?' . http_build_query($filtrosPdf) : '') }}"
                    class="flex items-center gap-2 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50">
                    <i class="fas fa-calendar-day text-blue-400 w-4"></i> Mensual
                </a>
                <a href="{{ route('historial.pdf', 'bimestral') . ($filtrosPdf ? '?' . http_build_query($filtrosPdf) : '') }}"
                    class="flex items-center gap-2 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50">
                    <i class="fas fa-calendar-week text-blue-400 w-4"></i> Bimestral
                </a>
                <a href="{{ route('historial.pdf', 'cuatrimestral') . ($filtrosPdf ? '?' . http_build_query($filtrosPdf) : '') }}"
                    class="flex items-center gap-2 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 rounded-b-lg">
                    <i class="fas fa-calendar text-blue-400 w-4"></i> Cuatrimestral
                </a>
            </div>
        </div>

        {{-- menu borrar solo doctora --}}
        @if(session('usuario_rol') == 'doctora')
        <div class="relative" id="menuBorrar">
            <button onclick="toggleMenu('dropBorrar')"
                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2">
                <i class="fas fa-trash"></i>
                Borrar registros
                <i class="fas fa-chevron-down text-xs"></i>
            </button>
            <div id="dropBorrar" class="hidden absolute left-0 mt-1 w-56 bg-white border border-gray-200 rounded-lg shadow-lg z-20">
                <button onclick="confirmarBorrado('mensual', 'del mes actual')"
                    class="w-full flex items-center gap-2 px-4 py-2.5 text-sm text-gray-700 hover:bg-red-50 rounded-t-lg text-left">
                    <i class="fas fa-calendar-day text-red-400 w-4"></i> Borrar mes actual
                </button>
                <button onclick="confirmarBorrado('bimestral', 'de los últimos 2 meses')"
                    class="w-full flex items-center gap-2 px-4 py-2.5 text-sm text-gray-700 hover:bg-red-50 text-left">
                    <i class="fas fa-calendar-week text-red-400 w-4"></i> Borrar bimestral
                </button>
                <button onclick="confirmarBorrado('cuatrimestral', 'de los últimos 4 meses')"
                    class="w-full flex items-center gap-2 px-4 py-2.5 text-sm text-gray-700 hover:bg-red-50 text-left">
                    <i class="fas fa-calendar text-red-400 w-4"></i> Borrar cuatrimestral
                </button>
                <hr class="my-1 border-gray-100">
                <button onclick="confirmarBorrado('todos', 'todos los registros')"
                    class="w-full flex items-center gap-2 px-4 py-2.5 text-sm text-red-600 font-semibold hover:bg-red-50 rounded-b-lg text-left">
                    <i class="fas fa-trash-can w-4"></i> Borrar todos
                </button>
            </div>
        </div>
        @endif

    </div>

    {{-- tabla de registros --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">

        {{-- tabs --}}
        <div class="border-b border-gray-100 px-5 pt-4">
            <div class="flex gap-4">
                <button onclick="mostrarTab('registros')" id="tabRegistros"
                    class="tab-btn pb-3 text-sm font-medium border-b-2 border-blue-600 text-blue-600 flex items-center gap-2">
                    <i class="fas fa-list-ul"></i>
                    Registros
                    <span class="bg-blue-100 text-blue-700 text-xs px-2 py-0.5 rounded-full">{{ $registros->count() }}</span>
                </button>
                <button onclick="mostrarTab('citas')" id="tabCitas"
                    class="tab-btn pb-3 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700 flex items-center gap-2">
                    <i class="fas fa-calendar-check"></i>
                    Citas
                    <span class="bg-gray-100 text-gray-600 text-xs px-2 py-0.5 rounded-full">{{ $citas->count() }}</span>
                </button>
            </div>
        </div>

        {{-- contenido tab registros --}}
        <div id="panelRegistros" class="p-5">
            @if($registros->isEmpty())
                <div class="text-center py-12 text-gray-400">
                    <i class="fas fa-inbox text-4xl mb-3"></i>
                    <p class="text-sm">No hay registros que mostrar</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-100">
                                <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wide pb-3">Fecha</th>
                                <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wide pb-3">Tipo</th>
                                <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wide pb-3">Matrícula</th>
                                <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wide pb-3">Paciente</th>
                                <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wide pb-3">Atendió</th>
                                <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wide pb-3">Detalle</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($registros as $r)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="py-3 text-gray-600 whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($r['fecha'])->format('d/m/Y H:i') }}
                                </td>
                                <td class="py-3">
                                    @php
                                        $colores = [
                                            'Consulta general'     => 'bg-blue-100 text-blue-700',
                                            'Consulta nutricional' => 'bg-green-100 text-green-700',
                                            'Planificación familiar'=> 'bg-purple-100 text-purple-700',
                                            'Receta médica'        => 'bg-orange-100 text-orange-700',
                                        ];
                                        $color = $colores[$r['tipo']] ?? 'bg-gray-100 text-gray-600';
                                    @endphp
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-medium {{ $color }}">
                                        {{ $r['tipo'] }}
                                    </span>
                                </td>
                                <td class="py-3 text-gray-600">{{ $r['matricula'] }}</td>
                                <td class="py-3 font-medium text-gray-800">{{ $r['paciente'] }}</td>
                                <td class="py-3 text-gray-600">{{ ucfirst($r['atendio']) }}</td>
                                <td class="py-3 text-gray-500 max-w-xs truncate">{{ $r['detalle'] }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- contenido tab citas --}}
        <div id="panelCitas" class="p-5 hidden">
            <div class="text-center py-12 text-gray-400">
                <i class="fas fa-calendar text-4xl mb-3"></i>
                <p class="text-sm">No hay citas registradas</p>
            </div>
        </div>

    </div>
</div>

{{-- modal confirmacion borrado --}}
<div id="modalBorrar" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-xl p-6 max-w-md w-full mx-4">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                <i class="fas fa-triangle-exclamation text-red-600"></i>
            </div>
            <div>
                <h3 class="font-semibold text-gray-800">Confirmar eliminación</h3>
                <p class="text-sm text-gray-500" id="textoModal">¿Estás seguro?</p>
            </div>
        </div>
        <p class="text-sm text-red-600 bg-red-50 rounded-lg px-3 py-2 mb-5">
            Esta acción no se puede deshacer.
        </p>
        <div class="flex gap-3 justify-end">
            <button onclick="cerrarModal()"
                class="border border-gray-300 text-gray-600 hover:bg-gray-50 px-4 py-2 rounded-lg text-sm font-medium">
                Cancelar
            </button>
            <form id="formBorrar" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                    Sí, eliminar
                </button>
            </form>
        </div>
    </div>
</div>

@endsection

@push('estilos')
<style>
    .tab-btn { transition: color 0.15s, border-color 0.15s; }
</style>
@endpush

@push('scripts')
<script>
    // tabs
    function mostrarTab(tab) {
        document.getElementById('panelRegistros').classList.toggle('hidden', tab !== 'registros');
        document.getElementById('panelCitas').classList.toggle('hidden', tab !== 'citas');
        document.getElementById('tabRegistros').className = tab === 'registros'
            ? 'tab-btn pb-3 text-sm font-medium border-b-2 border-blue-600 text-blue-600 flex items-center gap-2'
            : 'tab-btn pb-3 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700 flex items-center gap-2';
        document.getElementById('tabCitas').className = tab === 'citas'
            ? 'tab-btn pb-3 text-sm font-medium border-b-2 border-blue-600 text-blue-600 flex items-center gap-2'
            : 'tab-btn pb-3 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700 flex items-center gap-2';
    }

    // menus desplegables
    function toggleMenu(id) {
        const menus = ['dropPdf', 'dropBorrar'];
        menus.forEach(m => {
            if (m !== id) document.getElementById(m)?.classList.add('hidden');
        });
        document.getElementById(id)?.classList.toggle('hidden');
    }

    // cerrar menus al hacer click fuera
    document.addEventListener('click', function(e) {
        if (!e.target.closest('#menuPdf') && !e.target.closest('#menuBorrar')) {
            document.getElementById('dropPdf')?.classList.add('hidden');
            document.getElementById('dropBorrar')?.classList.add('hidden');
        }
    });

    // confirmacion borrado
    function confirmarBorrado(periodo, descripcion) {
        document.getElementById('dropBorrar')?.classList.add('hidden');
        document.getElementById('textoModal').textContent =
            'Se eliminarán los registros ' + descripcion + '. ¿Continuar?';
        document.getElementById('formBorrar').action = '{{ url("historial/borrar") }}/' + periodo;
        document.getElementById('modalBorrar').classList.remove('hidden');
    }

    function cerrarModal() {
        document.getElementById('modalBorrar').classList.add('hidden');
    }
</script>
@endpush
