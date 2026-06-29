@extends('layouts.app')

@section('titulo', 'Consultas nutricionales')
@section('subtitulo', 'Registro de consultas')

@section('contenido')

<div class="flex items-center justify-between mb-6 gap-3 flex-wrap">

    <form method="GET" action="{{ route('nutricion.consultas') }}" class="flex gap-2 flex-wrap">
        <input type="text" name="buscar" value="{{ request('buscar') }}"
            placeholder="Buscar por paciente..."
            class="border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 w-56">
        <input type="date" name="fecha_desde" value="{{ request('fecha_desde') }}"
            class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
        <input type="date" name="fecha_hasta" value="{{ request('fecha_hasta') }}"
            class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
        <button type="submit"
            class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm transition-colors">
            <i class="fas fa-search"></i>
        </button>
        @if(request()->hasAny(['buscar','fecha_desde','fecha_hasta']))
        <a href="{{ route('nutricion.consultas') }}"
            class="bg-gray-100 hover:bg-gray-200 text-gray-500 px-4 py-2 rounded-lg text-sm transition-colors">
            <i class="fas fa-xmark"></i>
        </a>
        @endif
    </form>

    <a href="{{ route('nutricion.consultas.nueva') }}"
        class="bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg flex items-center gap-2 transition-colors">
        <i class="fas fa-plus"></i>
        Nueva consulta
    </a>

</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">Fecha</th>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">Paciente</th>
                <th class="text-left px-6 py-3 text-gray-500 font-medium hidden md:table-cell">IMC</th>
                <th class="text-left px-6 py-3 text-gray-500 font-medium hidden md:table-cell">Peso</th>
                <th class="text-left px-6 py-3 text-gray-500 font-medium hidden lg:table-cell">Atendió</th>
                <th class="text-left px-6 py-3 text-gray-500 font-medium hidden sm:table-cell">Plan</th>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($consultas as $consulta)
            @php $paciente = $consulta->paciente; @endphp
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-6 py-4 text-gray-600 whitespace-nowrap text-xs">
                    {{ \Carbon\Carbon::parse($consulta->fecha)->format('d/m/Y H:i') }}
                    @if($consulta->es_subsecuente)
                        <span class="ml-1 text-xs bg-gray-100 text-gray-500 px-1.5 py-0.5 rounded-full">Subsec.</span>
                    @endif
                </td>
                <td class="px-6 py-4 font-medium text-gray-800">
                    {{ $paciente?->nombre_completo ?? 'Eliminado' }}
                </td>
                <td class="px-6 py-4 hidden md:table-cell">
                    @if($consulta->imc)
                        @php
                            $color = match(true) {
                                $consulta->imc < 18.5 => 'bg-blue-100 text-blue-700',
                                $consulta->imc < 25.0 => 'bg-green-100 text-green-700',
                                $consulta->imc < 30.0 => 'bg-yellow-100 text-yellow-700',
                                $consulta->imc < 35.0 => 'bg-orange-100 text-orange-700',
                                default               => 'bg-red-100 text-red-700',
                            };
                        @endphp
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $color }}">
                            {{ $consulta->imc }}
                        </span>
                    @else
                        <span class="text-gray-400">-</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-gray-600 hidden md:table-cell">
                    {{ $consulta->peso ? $consulta->peso . ' kg' : '-' }}
                </td>
                <td class="px-6 py-4 text-gray-600 hidden lg:table-cell">
                    {{ $consulta->usuario?->nombre ?? '-' }}
                </td>
                <td class="px-6 py-4 hidden sm:table-cell">
                    @if($consulta->plan_nutricional_pdf)
                        <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">
                            <i class="fas fa-file-pdf mr-1"></i>Sí
                        </span>
                    @else
                        <span class="text-xs text-gray-400">No</span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-2">
                        <a href="{{ route('nutricion.consultas.ver', $consulta->id) }}"
                            class="text-blue-600 hover:text-blue-800 p-1.5 rounded-lg hover:bg-blue-50 transition-colors" title="Ver">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('nutricion.consultas.editar', $consulta->id) }}"
                            class="text-gray-500 hover:text-gray-700 p-1.5 rounded-lg hover:bg-gray-100 transition-colors" title="Editar">
                            <i class="fas fa-pen-to-square"></i>
                        </a>
                        @if(in_array(session('usuario_rol'), ['doctora','nutriologa']))
                        <form action="{{ route('nutricion.consultas.eliminar', $consulta->id) }}" method="POST"
                            onsubmit="return confirm('¿Eliminar esta consulta?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                class="text-red-500 hover:text-red-700 p-1.5 rounded-lg hover:bg-red-50 transition-colors" title="Eliminar">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-6 py-12 text-center text-gray-400">
                    <i class="fas fa-apple-whole text-3xl mb-2 block"></i>
                    No hay consultas registradas
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($consultas->hasPages())
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $consultas->links() }}
    </div>
    @endif
</div>

@endsection
