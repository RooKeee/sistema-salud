@extends('layouts.app')

@section('titulo', 'Detalle de registro')
@section('subtitulo', 'Planificacion familiar')

@section('contenido')

@php $paciente = $registro->paciente; @endphp

<div class="max-w-2xl mx-auto space-y-5">

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-start justify-between">
            <div>
                <h2 class="text-lg font-bold text-gray-800">
                    {{ $paciente ? $paciente->nombre_completo : 'Paciente eliminado' }}
                </h2>
                @if($paciente)
                    @if($paciente instanceof \App\Models\Alumno)
                        <p class="text-sm text-gray-500 mt-0.5">Alumno · {{ $paciente->matricula }} · {{ $paciente->carrera }}</p>
                    @else
                        <p class="text-sm text-gray-500 mt-0.5">Empleado · {{ $paciente->num_empleado }} · {{ $paciente->area_departamento }}</p>
                    @endif
                @endif
            </div>
            @if($registro->es_subsecuente)
                <span class="text-xs bg-gray-100 text-gray-600 px-2.5 py-1 rounded-full">Subsecuente</span>
            @endif
        </div>

        <div class="mt-4 grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-gray-500">Fecha</p>
                <p class="font-medium text-gray-800">{{ \Carbon\Carbon::parse($registro->fecha)->format('d/m/Y H:i') }}</p>
            </div>
            <div>
                <p class="text-gray-500">Atendio</p>
                <p class="font-medium text-gray-800">{{ $registro->usuario->nombre ?? '-' }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-bold text-gray-800 mb-4">Datos del registro</h3>
        <div class="space-y-4 text-sm">
            <div>
                <p class="text-gray-500">Metodo anticonceptivo</p>
                <span class="inline-block mt-1 px-3 py-1.5 bg-purple-100 text-purple-700 rounded-full text-sm font-medium">
                    {{ $registro->metodo_anticonceptivo }}
                </span>
            </div>
            @if($registro->cantidad)
            <div>
                <p class="text-gray-500">Cantidad entregada</p>
                <p class="font-medium text-gray-800 mt-0.5">{{ $registro->cantidad }}</p>
            </div>
            @endif
            @if($registro->observaciones)
            <div>
                <p class="text-gray-500">Observaciones</p>
                <p class="text-gray-800 mt-0.5">{{ $registro->observaciones }}</p>
            </div>
            @endif
        </div>
    </div>

    <div class="flex gap-3">
        <a href="{{ route('planificacion.index') }}"
            class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2.5 px-5 rounded-lg text-sm transition-colors flex items-center gap-2">
            <i class="fas fa-arrow-left"></i>
            Regresar
        </a>
        @if(session('usuario_rol') == 'doctora')
        <form action="{{ route('planificacion.eliminar', $registro->id) }}" method="POST"
            onsubmit="return confirm('Eliminar este registro?')">
            @csrf @method('DELETE')
            <button type="submit"
                class="bg-red-50 hover:bg-red-100 text-red-500 font-semibold py-2.5 px-5 rounded-lg text-sm transition-colors flex items-center gap-2">
                <i class="fas fa-trash"></i>
                Eliminar
            </button>
        </form>
        @endif
    </div>

</div>

@endsection
