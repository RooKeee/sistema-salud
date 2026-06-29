@extends('layouts.app')

@section('titulo', 'Planificacion familiar')
@section('subtitulo', 'Registro de metodos anticonceptivos')

@section('contenido')

<div class="flex items-center justify-between mb-6 gap-3 flex-wrap">

    <form method="GET" action="{{ route('planificacion.index') }}" class="flex gap-2">
        <input type="text" name="buscar" value="{{ request('buscar') }}"
            placeholder="Buscar por paciente o metodo..."
            class="border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 w-64">
        <button type="submit"
            class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm transition-colors">
            <i class="fas fa-search"></i>
        </button>
        @if(request('buscar'))
        <a href="{{ route('planificacion.index') }}"
            class="bg-gray-100 hover:bg-gray-200 text-gray-500 px-4 py-2 rounded-lg text-sm transition-colors">
            <i class="fas fa-xmark"></i>
        </a>
        @endif
    </form>

    <div class="flex gap-2">
        <a href="{{ route('citas.planificacion') }}"
            class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold px-4 py-2.5 rounded-lg flex items-center gap-2 transition-colors">
            <i class="fas fa-calendar-days"></i>
            Calendario
        </a>
        <a href="{{ route('planificacion.nueva') }}"
            class="bg-purple-600 hover:bg-purple-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg flex items-center gap-2 transition-colors">
            <i class="fas fa-plus"></i>
            Nuevo registro
        </a>
    </div>

</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">Fecha</th>
                <th class="text-left px-6 py-3 text-gray-500 font-medium hidden sm:table-cell">Atendio</th>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">Paciente</th>
                <th class="text-left px-6 py-3 text-gray-500 font-medium hidden md:table-cell">Metodo</th>
                <th class="text-left px-6 py-3 text-gray-500 font-medium hidden md:table-cell">Cantidad</th>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($registros as $registro)
            @php $paciente = $registro->paciente; @endphp
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-6 py-4 text-gray-600 whitespace-nowrap">
                    {{ \Carbon\Carbon::parse($registro->fecha)->format('d/m/Y H:i') }}
                    @if($registro->es_subsecuente)
                        <span class="ml-1 text-xs bg-gray-100 text-gray-500 px-1.5 py-0.5 rounded-full">Subsec.</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-gray-600 hidden sm:table-cell">
                    {{ $registro->usuario->nombre ?? '-' }}
                </td>
                <td class="px-6 py-4 font-medium text-gray-800">
                    {{ $paciente ? $paciente->nombre_completo : 'Paciente eliminado' }}
                </td>
                <td class="px-6 py-4 hidden md:table-cell">
                    <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-700">
                        {{ $registro->metodo_anticonceptivo }}
                    </span>
                </td>
                <td class="px-6 py-4 text-gray-600 hidden md:table-cell">
                    {{ $registro->cantidad ?? '-' }}
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-2">
                        <a href="{{ route('planificacion.ver', $registro->id) }}"
                            class="text-blue-600 hover:text-blue-800 p-1.5 rounded-lg hover:bg-blue-50 transition-colors"
                            title="Ver detalle">
                            <i class="fas fa-eye"></i>
                        </a>
                        @if(session('usuario_rol') == 'doctora')
                        <a href="{{ route('planificacion.editar', $registro->id) }}"
                            class="text-gray-500 hover:text-gray-700 p-1.5 rounded-lg hover:bg-gray-100 transition-colors"
                            title="Editar">
                            <i class="fas fa-pen-to-square"></i>
                        </a>
                        <form action="{{ route('planificacion.eliminar', $registro->id) }}" method="POST"
                            onsubmit="return confirm('Eliminar este registro?')">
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
                    <i class="fas fa-shield-heart text-3xl mb-2 block"></i>
                    No hay registros de planificacion familiar
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($registros->hasPages())
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $registros->links() }}
    </div>
    @endif
</div>

@endsection
