@extends('layouts.app')

@section('titulo', 'Detalle de consulta')
@section('subtitulo', 'Consulta nutricional')

@section('contenido')

@php $paciente = $consulta->paciente; @endphp

<div class="max-w-3xl mx-auto space-y-5">

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-start justify-between">
            <div>
                <h2 class="text-lg font-bold text-gray-800">
                    {{ $paciente?->nombre_completo ?? 'Paciente eliminado' }}
                </h2>
                @if($paciente)
                    @if($paciente instanceof \App\Models\Alumno)
                        <p class="text-sm text-gray-500 mt-0.5">Alumno · {{ $paciente->matricula }} · {{ $paciente->carrera }}</p>
                    @else
                        <p class="text-sm text-gray-500 mt-0.5">Empleado · {{ $paciente->num_empleado }} · {{ $paciente->area_departamento }}</p>
                    @endif
                @endif
            </div>
            @if($consulta->es_subsecuente)
                <span class="text-xs bg-gray-100 text-gray-600 px-2.5 py-1 rounded-full">Subsecuente</span>
            @endif
        </div>
        <div class="mt-4 grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-gray-500">Fecha</p>
                <p class="font-medium text-gray-800">{{ \Carbon\Carbon::parse($consulta->fecha)->format('d/m/Y H:i') }}</p>
            </div>
            <div>
                <p class="text-gray-500">Atendió</p>
                <p class="font-medium text-gray-800">{{ $consulta->usuario?->nombre ?? '-' }}</p>
            </div>
            @if($consulta->motivo)
            <div class="col-span-2">
                <p class="text-gray-500">Motivo</p>
                <p class="font-medium text-gray-800">{{ $consulta->motivo }}</p>
            </div>
            @endif
            @if($consulta->observaciones)
            <div class="col-span-2">
                <p class="text-gray-500">Observaciones</p>
                <p class="text-gray-800">{{ $consulta->observaciones }}</p>
            </div>
            @endif
        </div>
    </div>

    @if($consulta->peso || $consulta->talla || $consulta->grasa_corporal || $consulta->musculo)
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fas fa-weight-scale text-green-500"></i>
            Composición corporal
        </h3>

        @if($consulta->imc)
        @php
            $imcColor = match(true) {
                $consulta->imc < 18.5 => 'bg-blue-50 border-blue-200 text-blue-700',
                $consulta->imc < 25.0 => 'bg-green-50 border-green-200 text-green-700',
                $consulta->imc < 30.0 => 'bg-yellow-50 border-yellow-200 text-yellow-700',
                $consulta->imc < 35.0 => 'bg-orange-50 border-orange-200 text-orange-700',
                default               => 'bg-red-50 border-red-200 text-red-700',
            };
        @endphp
        <div class="border rounded-xl p-4 mb-4 {{ $imcColor }} flex items-center justify-between">
            <div>
                <p class="text-xs font-medium opacity-70">Índice de Masa Corporal (IMC)</p>
                <p class="text-3xl font-bold mt-0.5">{{ $consulta->imc }}</p>
            </div>
            <div class="text-right">
                <p class="text-lg font-bold">{{ $consulta->categoriaImc() }}</p>
                <p class="text-xs opacity-70 mt-0.5">
                    {{ $consulta->peso ? $consulta->peso . ' kg' : '' }}
                    {{ $consulta->peso && $consulta->talla ? ' · ' : '' }}
                    {{ $consulta->talla ? $consulta->talla . ' cm' : '' }}
                </p>
            </div>
        </div>
        @endif

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
            @foreach([
                ['Peso','peso','kg'],
                ['Talla','talla','cm'],
                ['Grasa corporal','grasa_corporal','%'],
                ['Músculo','musculo','%'],
            ] as [$label, $campo, $unidad])
            @if($consulta->$campo)
            <div class="bg-gray-50 rounded-lg p-3">
                <p class="text-xs text-gray-500">{{ $label }}</p>
                <p class="font-bold text-gray-800 mt-0.5">{{ $consulta->$campo }} {{ $unidad }}</p>
            </div>
            @endif
            @endforeach
        </div>
    </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
            <i class="fas fa-file-pdf text-green-500"></i>
            Plan nutricional
        </h3>

        @if($consulta->plan_nutricional_pdf)
        <div class="flex items-center justify-between bg-green-50 border border-green-200 rounded-lg px-4 py-3">
            <div class="flex items-center gap-3">
                <i class="fas fa-file-pdf text-red-500 text-xl"></i>
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ $consulta->plan_nutricional_nombre }}</p>
                    <p class="text-xs text-gray-500">Plan nutricional adjunto</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('nutricion.consultas.plan', $consulta->id) }}" target="_blank"
                    class="bg-green-600 hover:bg-green-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition-colors flex items-center gap-1">
                    <i class="fas fa-eye"></i> Ver PDF
                </a>
                @if(in_array(session('usuario_rol'), ['doctora','nutriologa']))
                <form action="{{ route('nutricion.consultas.eliminar-plan', $consulta->id) }}" method="POST"
                    onsubmit="return confirm('¿Eliminar el plan nutricional?')">
                    @csrf @method('DELETE')
                    <button type="submit"
                        class="bg-red-50 hover:bg-red-100 text-red-500 text-xs font-semibold px-3 py-1.5 rounded-lg transition-colors flex items-center gap-1">
                        <i class="fas fa-trash"></i> Eliminar
                    </button>
                </form>
                @endif
            </div>
        </div>
        @else
        <div class="bg-gray-50 border border-dashed border-gray-300 rounded-lg px-4 py-6 text-center">
            <i class="fas fa-file-circle-plus text-3xl text-gray-300 mb-2 block"></i>
            <p class="text-sm text-gray-400">No hay plan nutricional adjunto</p>
            <a href="{{ route('nutricion.consultas.editar', $consulta->id) }}"
                class="inline-block mt-3 text-xs text-green-600 hover:text-green-800 font-medium">
                Subir plan nutricional
            </a>
        </div>
        @endif
    </div>

    <div class="flex gap-3">
        <a href="{{ route('nutricion.consultas') }}"
            class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2.5 px-5 rounded-lg text-sm transition-colors flex items-center gap-2">
            <i class="fas fa-arrow-left"></i>
            Regresar
        </a>
        <a href="{{ route('nutricion.consultas.editar', $consulta->id) }}"
            class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2.5 px-5 rounded-lg text-sm transition-colors flex items-center gap-2">
            <i class="fas fa-pen-to-square"></i>
            Editar
        </a>
        @if(in_array(session('usuario_rol'), ['doctora','nutriologa']))
        <form action="{{ route('nutricion.consultas.eliminar', $consulta->id) }}" method="POST"
            onsubmit="return confirm('¿Eliminar esta consulta?')">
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
