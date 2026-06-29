@extends('layouts.app')

@section('titulo', 'Catálogo de medicamentos')
@section('subtitulo', 'Medicamentos disponibles para recetas')

@section('contenido')

{{-- contadores --}}
<div class="grid grid-cols-2 gap-5 mb-6">
    <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100 flex items-center gap-4">
        <div class="bg-green-100 text-green-600 rounded-xl w-11 h-11 flex items-center justify-center">
            <i class="fas fa-pills"></i>
        </div>
        <div>
            <p class="text-xs text-gray-500">Medicamentos activos</p>
            <p class="text-2xl font-bold text-gray-800">{{ $totalActivos }}</p>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100 flex items-center gap-4">
        <div class="bg-gray-100 text-gray-500 rounded-xl w-11 h-11 flex items-center justify-center">
            <i class="fas fa-ban"></i>
        </div>
        <div>
            <p class="text-xs text-gray-500">Dados de baja</p>
            <p class="text-2xl font-bold text-gray-800">{{ $totalInactivos }}</p>
        </div>
    </div>
</div>

{{-- barra de acciones --}}
<div class="flex items-center justify-between mb-5 gap-3 flex-wrap">

    <div class="flex items-center gap-3">
        <form method="GET" action="{{ route('medicamentos.index') }}" class="flex gap-2">
            <input type="hidden" name="estado" value="{{ request('estado', 'activos') }}">
            <input type="text" name="buscar" value="{{ request('buscar') }}"
                placeholder="Buscar medicamento..."
                class="border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 w-56">
            <button type="submit"
                class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm transition-colors">
                <i class="fas fa-search"></i>
            </button>
            @if(request('buscar'))
            <a href="{{ route('medicamentos.index') }}"
               class="bg-gray-100 hover:bg-gray-200 text-gray-500 px-4 py-2 rounded-lg text-sm transition-colors">
                <i class="fas fa-xmark"></i>
            </a>
            @endif
        </form>

        <div class="flex rounded-lg border border-gray-200 overflow-hidden text-sm">
            <a href="{{ route('medicamentos.index', ['estado' => 'activos', 'buscar' => request('buscar')]) }}"
               class="px-4 py-2 {{ request('estado', 'activos') === 'activos' ? 'bg-blue-600 text-white' : 'bg-white text-gray-600 hover:bg-gray-50' }} transition-colors">
                Activos
            </a>
            <a href="{{ route('medicamentos.index', ['estado' => 'todos', 'buscar' => request('buscar')]) }}"
               class="px-4 py-2 {{ request('estado') === 'todos' ? 'bg-blue-600 text-white' : 'bg-white text-gray-600 hover:bg-gray-50' }} transition-colors border-l border-gray-200">
                Todos
            </a>
        </div>
    </div>

    @if(session('usuario_rol') == 'doctora')
    <a href="{{ route('medicamentos.crear') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg flex items-center gap-2 transition-colors">
        <i class="fas fa-plus"></i>
        Nuevo medicamento
    </a>
    @endif

</div>

{{-- tabla --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">Nombre</th>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">Genérico</th>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">Gramaje</th>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">Presentación</th>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">Estado</th>
                @if(session('usuario_rol') == 'doctora')
                <th class="text-left px-6 py-3 text-gray-500 font-medium">Acciones</th>
                @endif
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($medicamentos as $med)
            <tr class="hover:bg-gray-50 transition-colors {{ !$med->activo ? 'opacity-50' : '' }}">
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-pills text-xs"></i>
                        </div>
                        <span class="font-medium text-gray-800">{{ $med->nombre }}</span>
                    </div>
                </td>
                <td class="px-6 py-4 text-gray-600">{{ $med->generico ?: '-' }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $med->gramaje ?: '-' }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $med->presentacion ?: '-' }}</td>
                <td class="px-6 py-4">
                    @if($med->activo)
                        <span class="flex items-center gap-1.5 text-green-600 text-xs font-medium">
                            <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span> Activo
                        </span>
                    @else
                        <span class="flex items-center gap-1.5 text-gray-400 text-xs font-medium">
                            <span class="w-1.5 h-1.5 bg-gray-400 rounded-full"></span> Inactivo
                        </span>
                    @endif
                </td>
                @if(session('usuario_rol') == 'doctora')
                <td class="px-6 py-4">
                    <div class="flex items-center gap-2">
                        <a href="{{ route('medicamentos.editar', $med->id) }}"
                           class="text-blue-600 hover:text-blue-800 p-1.5 rounded-lg hover:bg-blue-50 transition-colors"
                           title="Editar">
                            <i class="fas fa-pen-to-square"></i>
                        </a>
                        <form action="{{ route('medicamentos.baja', $med->id) }}" method="POST"
                              onsubmit="return confirm('{{ $med->activo ? 'Dar de baja' : 'Reactivar' }} este medicamento?')">
                            @csrf @method('PATCH')
                            <button type="submit"
                                class="{{ $med->activo ? 'text-red-500 hover:text-red-700 hover:bg-red-50' : 'text-green-500 hover:text-green-700 hover:bg-green-50' }} p-1.5 rounded-lg transition-colors"
                                title="{{ $med->activo ? 'Dar de baja' : 'Reactivar' }}">
                                <i class="fas {{ $med->activo ? 'fa-ban' : 'fa-check-circle' }}"></i>
                            </button>
                        </form>
                    </div>
                </td>
                @endif
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                    <i class="fas fa-pills text-3xl mb-2 block"></i>
                    No hay medicamentos registrados
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
