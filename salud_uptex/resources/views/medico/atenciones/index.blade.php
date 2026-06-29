@extends('layouts.app')

@section('titulo', 'Historial de atenciones')
@section('subtitulo', 'Registro de consultas medicas')

@section('contenido')

<div class="flex items-center justify-between mb-6">
    {{-- buscador --}}
    <form method="GET" action="{{ route('medico.atenciones') }}" class="flex gap-2">
        <input type="text" name="buscar" value="{{ request('buscar') }}"
            placeholder="Buscar por paciente o motivo..."
            class="border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 w-72">
        <select name="tipo" onchange="this.form.submit()"
            class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
            <option value="">Todos los tipos</option>
            <option value="consulta"     {{ request('tipo') == 'consulta'     ? 'selected' : '' }}>Consulta general</option>
            <option value="receta"       {{ request('tipo') == 'receta'       ? 'selected' : '' }}>Receta médica</option>
            <option value="justificante" {{ request('tipo') == 'justificante' ? 'selected' : '' }}>Justificante</option>
        </select>
        <button type="submit"
            class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm transition-colors">
            <i class="fas fa-search"></i>
        </button>
        @if(request('buscar') || request('tipo'))
            <a href="{{ route('medico.atenciones') }}"
               class="bg-gray-100 hover:bg-gray-200 text-gray-500 px-4 py-2 rounded-lg text-sm transition-colors">
                <i class="fas fa-xmark"></i>
            </a>
        @endif
    </form>

    <a href="{{ route('medico.atenciones.nueva') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg flex items-center gap-2 transition-colors">
        <i class="fas fa-plus"></i>
        Nueva atencion
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">Fecha</th>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">Atendio</th>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">Paciente</th>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">Motivo</th>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">Tipo</th>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($atenciones as $atencion)
            @php
                $paciente = $atencion->paciente;
                $nombre   = $paciente ? $paciente->nombre_completo : 'Paciente eliminado';

                // determinar tipo
                if ($atencion->genera_receta) {
                    $tipo      = 'Receta medica';
                    $tipoCss   = 'bg-green-100 text-green-700';
                } elseif ($atencion->es_justificante) {
                    $tipo      = 'Justificante';
                    $tipoCss   = 'bg-yellow-100 text-yellow-700';
                } else {
                    $tipo      = 'Consulta general';
                    $tipoCss   = 'bg-blue-100 text-blue-700';
                }

                $motivo = $atencion->motivo ?: ($atencion->es_justificante ? 'Justificante' : 'Sin motivo registrado');
            @endphp
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-6 py-4 text-gray-600 whitespace-nowrap">
                    {{ \Carbon\Carbon::parse($atencion->fecha)->format('d/m/Y H:i') }}
                    @if($atencion->es_subsecuente)
                        <span class="ml-1 text-xs bg-gray-100 text-gray-500 px-1.5 py-0.5 rounded">Subsec.</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-gray-600">{{ $atencion->usuario->nombre ?? '-' }}</td>
                <td class="px-6 py-4 font-medium text-gray-800">{{ $nombre }}</td>
                <td class="px-6 py-4 text-gray-600 max-w-xs truncate">{{ $motivo }}</td>
                <td class="px-6 py-4">
                    <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $tipoCss }}">
                        {{ $tipo }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-2">
                        <a href="{{ route('medico.atenciones.ver', $atencion->id) }}"
                           class="text-blue-600 hover:text-blue-800 p-1.5 rounded-lg hover:bg-blue-50 transition-colors"
                           title="Ver detalle">
                            <i class="fas fa-eye"></i>
                        </a>
                        @if(session('usuario_rol') == 'doctora')
                        <a href="{{ route('medico.atenciones.editar', $atencion->id) }}"
                           class="text-gray-500 hover:text-gray-700 p-1.5 rounded-lg hover:bg-gray-100 transition-colors"
                           title="Editar">
                            <i class="fas fa-pen-to-square"></i>
                        </a>
                        <form action="{{ route('medico.atenciones.eliminar', $atencion->id) }}" method="POST"
                              onsubmit="return confirm('Eliminar esta atencion?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                class="text-red-500 hover:text-red-700 p-1.5 rounded-lg hover:bg-red-50 transition-colors"
                                title="Eliminar">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                    <i class="fas fa-stethoscope text-3xl mb-2 block"></i>
                    No hay atenciones registradas
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($atenciones->hasPages())
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $atenciones->links() }}
    </div>
    @endif
</div>

@endsection
