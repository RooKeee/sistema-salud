@extends('layouts.app')

@section('titulo', 'Historial de actividades')
@section('subtitulo', 'Registro de acciones del sistema')

@section('contenido')

{{-- filtros --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-5">
    <form method="GET" action="{{ route('admin.logs') }}" class="flex flex-wrap gap-3 items-end">

        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Usuario</label>
            <select name="usuario_id"
                class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                <option value="">Todos</option>
                @foreach($usuarios as $u)
                <option value="{{ $u->id }}" {{ request('usuario_id') == $u->id ? 'selected' : '' }}>
                    {{ $u->nombre }}
                </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Módulo</label>
            <select name="modulo"
                class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                <option value="">Todos</option>
                @foreach($modulos as $m)
                <option value="{{ $m }}" {{ request('modulo') == $m ? 'selected' : '' }}>{{ $m }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Desde</label>
            <input type="date" name="fecha_desde" value="{{ request('fecha_desde') }}"
                class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Hasta</label>
            <input type="date" name="fecha_hasta" value="{{ request('fecha_hasta') }}"
                class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <button type="submit"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
            <i class="fas fa-search mr-1"></i> Filtrar
        </button>

        @if(request()->anyFilled(['usuario_id', 'modulo', 'fecha_desde', 'fecha_hasta']))
        <a href="{{ route('admin.logs') }}"
            class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
            <i class="fas fa-xmark mr-1"></i> Limpiar
        </a>
        @endif

    </form>
</div>

{{-- tabla --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">Fecha y hora</th>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">Usuario</th>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">Rol</th>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">Módulo</th>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">Acción</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($logs as $log)
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-6 py-3 text-gray-500 text-xs whitespace-nowrap">
                    {{ \Carbon\Carbon::parse($log->created_at)->format('d/m/Y H:i:s') }}
                </td>
                <td class="px-6 py-3 font-medium text-gray-800">{{ $log->usuario_nombre }}</td>
                <td class="px-6 py-3">
                    <span class="text-xs px-2 py-0.5 rounded-full font-medium
                        @if($log->usuario_rol == 'administrador') bg-gray-100 text-gray-600
                        @elseif($log->usuario_rol == 'doctora') bg-blue-100 text-blue-700
                        @elseif($log->usuario_rol == 'enfermera') bg-green-100 text-green-700
                        @elseif($log->usuario_rol == 'nutriologa') bg-purple-100 text-purple-700
                        @endif">
                        {{ ucfirst($log->usuario_rol) }}
                    </span>
                </td>
                <td class="px-6 py-3 text-gray-600">{{ $log->modulo }}</td>
                <td class="px-6 py-3 text-gray-800">{{ $log->accion }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                    <i class="fas fa-scroll text-3xl mb-2 block"></i>
                    No hay registros de actividad
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($logs->hasPages())
<div class="mt-5">{{ $logs->links() }}</div>
@endif

@endsection
