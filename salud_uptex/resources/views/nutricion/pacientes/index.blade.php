@extends('layouts.app')

@section('titulo', 'Pacientes')
@section('subtitulo', 'Perfiles de seguimiento nutricional')

@section('contenido')

<div class="flex items-center justify-between mb-6 gap-3 flex-wrap">

    <form method="GET" action="{{ route('nutricion.pacientes.index') }}" class="flex gap-2">
        <input type="text" name="buscar" value="{{ request('buscar') }}"
            placeholder="Buscar por nombre o matrícula..."
            class="border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 w-64">
        <button type="submit"
            class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm transition-colors">
            <i class="fas fa-search"></i>
        </button>
        @if(request('buscar'))
        <a href="{{ route('nutricion.pacientes.index') }}"
            class="bg-gray-100 hover:bg-gray-200 text-gray-500 px-4 py-2 rounded-lg text-sm transition-colors">
            <i class="fas fa-xmark"></i>
        </a>
        @endif
    </form>

    <a href="{{ route('nutricion.pacientes.crear') }}"
        class="bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg flex items-center gap-2 transition-colors">
        <i class="fas fa-plus"></i>
        Nuevo paciente
    </a>

</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
    @forelse($pacientes as $paciente)
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md hover:border-green-200 transition-all">
        <div class="flex items-start justify-between mb-3">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-user text-green-600"></i>
                </div>
                <div>
                    <p class="font-bold text-gray-800 text-sm">{{ $paciente->nombre_completo }}</p>
                    <p class="text-xs text-gray-500 mt-0.5">
                        {{ ucfirst($paciente->tipo_paciente) }}
                        @if($paciente->matricula_o_num) · {{ $paciente->matricula_o_num }} @endif
                    </p>
                </div>
            </div>
            @if($paciente->plan_pdf)
                <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full flex-shrink-0">
                    <i class="fas fa-file-pdf mr-1"></i>Con plan
                </span>
            @else
                <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full flex-shrink-0">Sin plan</span>
            @endif
        </div>

        @if($paciente->objetivo_nutricional)
        <p class="text-xs text-gray-500 mb-3 truncate">
            <i class="fas fa-bullseye text-green-400 mr-1"></i>
            {{ $paciente->objetivo_nutricional }}
        </p>
        @endif

        @if($paciente->tipo_dieta)
        <p class="text-xs text-gray-500 mb-3">
            <i class="fas fa-utensils text-green-400 mr-1"></i>
            {{ $paciente->tipo_dieta }}
        </p>
        @endif

        <div class="flex gap-2 mt-3 pt-3 border-t border-gray-100">
            <a href="{{ route('nutricion.pacientes.ver', $paciente->id) }}"
                class="flex-1 text-center bg-green-50 hover:bg-green-100 text-green-700 text-xs font-semibold py-2 rounded-lg transition-colors">
                <i class="fas fa-eye mr-1"></i> Ver perfil
            </a>
            <a href="{{ route('nutricion.pacientes.editar', $paciente->id) }}"
                class="bg-gray-50 hover:bg-gray-100 text-gray-600 text-xs font-semibold px-3 py-2 rounded-lg transition-colors">
                <i class="fas fa-pen-to-square"></i>
            </a>
            <form action="{{ route('nutricion.pacientes.eliminar', $paciente->id) }}" method="POST"
                onsubmit="return confirm('¿Eliminar el perfil de {{ $paciente->nombre_completo }}?')">
                @csrf @method('DELETE')
                <button type="submit"
                    class="bg-red-50 hover:bg-red-100 text-red-500 text-xs font-semibold px-3 py-2 rounded-lg transition-colors">
                    <i class="fas fa-trash"></i>
                </button>
            </form>
        </div>
    </div>
    @empty
    <div class="col-span-3 bg-white rounded-xl shadow-sm border border-gray-100 py-16 text-center text-gray-400">
        <i class="fas fa-users text-4xl mb-3 block"></i>
        <p class="font-medium">No hay pacientes registrados</p>
        <p class="text-sm mt-1">Crea el primer perfil de paciente</p>
    </div>
    @endforelse
</div>

@if($pacientes->hasPages())
<div class="mt-5">{{ $pacientes->links() }}</div>
@endif

@endsection
