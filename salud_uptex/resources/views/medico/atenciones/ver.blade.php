@extends('layouts.app')

@section('titulo', 'Detalle de atención')
@section('subtitulo', \Carbon\Carbon::parse($atencion->fecha)->format('d/m/Y H:i'))

@section('contenido')

@php
    $paciente = $atencion->paciente;
    $nombre   = $paciente ? $paciente->nombre_completo : 'Paciente eliminado';
    if ($atencion->genera_receta)        { $tipo = 'Receta médica';      $tipoCss = 'bg-green-100 text-green-700'; }
    elseif ($atencion->es_justificante)  { $tipo = 'Justificante médico'; $tipoCss = 'bg-yellow-100 text-yellow-700'; }
    else                                 { $tipo = 'Consulta general';   $tipoCss = 'bg-blue-100 text-blue-700'; }
@endphp

<div class="max-w-3xl space-y-5">

    {{-- encabezado paciente --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-start justify-between">
            <div>
                <h2 class="text-lg font-bold text-gray-800">{{ $nombre }}</h2>
                @if($paciente)
                    @if($paciente instanceof \App\Models\Alumno)
                        <p class="text-sm text-gray-500 mt-0.5">Alumno · {{ $paciente->matricula }} · {{ $paciente->carrera }}</p>
                    @else
                        <p class="text-sm text-gray-500 mt-0.5">Empleado · {{ $paciente->num_empleado }} · {{ $paciente->area_departamento }}</p>
                    @endif
                @endif
            </div>
            <div class="flex items-center gap-2 flex-wrap justify-end">
                @if($atencion->es_subsecuente)
                    <span class="text-xs bg-gray-100 text-gray-600 px-2.5 py-1 rounded-full">Subsecuente</span>
                @endif
                <span class="text-xs font-medium px-2.5 py-1 rounded-full {{ $tipoCss }}">{{ $tipo }}</span>
            </div>
        </div>

        <div class="mt-4 grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-gray-500">Fecha y hora</p>
                <p class="font-medium text-gray-800">{{ \Carbon\Carbon::parse($atencion->fecha)->format('d/m/Y H:i') }}</p>
            </div>
            <div>
                <p class="text-gray-500">Atendió</p>
                <p class="font-medium text-gray-800">{{ $atencion->usuario->nombre ?? '-' }}</p>
            </div>
        </div>
    </div>

    {{-- datos de la consulta --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-bold text-gray-800 mb-4">Datos de la consulta</h3>
        <div class="space-y-4 text-sm">

            <div>
                <p class="text-gray-500">Motivo</p>
                <p class="text-gray-800 mt-0.5">{{ $atencion->motivo ?: 'No registrado' }}</p>
            </div>

            {{-- tratamiento basico --}}
            <div>
                <p class="text-gray-500">Tratamiento básico</p>
                @if($atencion->medicamentoBasico)
                    <div class="mt-1 bg-blue-50 border border-blue-100 rounded-lg px-4 py-3 flex items-center gap-3">
                        <i class="fas fa-pills text-blue-500"></i>
                        <div>
                            <p class="font-medium text-blue-800">
                                {{ $atencion->medicamentoBasico->nombre }}
                                @if($atencion->medicamentoBasico->gramaje) {{ $atencion->medicamentoBasico->gramaje }} @endif
                            </p>
                            @if($atencion->tratamiento_basico)
                                <p class="text-blue-600 text-xs mt-0.5">{{ $atencion->tratamiento_basico }}</p>
                            @endif
                        </div>
                    </div>
                @elseif($atencion->tratamiento_basico)
                    <p class="text-gray-800 mt-0.5">{{ $atencion->tratamiento_basico }}</p>
                @else
                    <p class="text-gray-400 mt-0.5">No registrado</p>
                @endif
            </div>

            {{-- datos clinicos siempre visibles si tienen valor --}}
            @if($atencion->peso || $atencion->talla || $atencion->ta || $atencion->fc || $atencion->temperatura || $atencion->sato2)
            <div>
                <p class="text-gray-500 mb-2">Datos clínicos</p>
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="grid grid-cols-3 md:grid-cols-6 gap-3 text-sm">
                        @foreach([
                            ['Peso', $atencion->peso, 'kg'],
                            ['Talla', $atencion->talla, 'cm'],
                            ['TA', $atencion->ta, ''],
                            ['FC', $atencion->fc, 'lpm'],
                            ['Temp', $atencion->temperatura, '°C'],
                            ['SatO2', $atencion->sato2, '%'],
                        ] as [$label, $val, $unit])
                        @if($val)
                        <div class="text-center">
                            <p class="text-xs text-gray-500">{{ $label }}</p>
                            <p class="font-bold text-gray-800 mt-0.5">{{ $val }}<span class="text-xs font-normal text-gray-400"> {{ $unit }}</span></p>
                        </div>
                        @endif
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            @if($atencion->observaciones)
            <div>
                <p class="text-gray-500">Observaciones</p>
                <p class="text-gray-800 mt-0.5">{{ $atencion->observaciones }}</p>
            </div>
            @endif

        </div>
    </div>

    {{-- datos receta --}}
    @if($atencion->genera_receta)
    <div class="bg-white rounded-xl shadow-sm border border-green-200 p-6">
        <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fas fa-file-prescription text-green-500"></i>
            Datos de la receta
        </h3>

        <div class="grid grid-cols-3 gap-4 text-sm mb-5">
            <div>
                <p class="text-gray-500">Diagnóstico</p>
                <p class="font-medium text-gray-800 mt-0.5">{{ $atencion->diagnostico }}</p>
            </div>
            <div>
                <p class="text-gray-500">Edad</p>
                <p class="font-medium text-gray-800 mt-0.5">{{ $atencion->edad }} años</p>
            </div>
            <div>
                <p class="text-gray-500">Sexo</p>
                <p class="font-medium text-gray-800 mt-0.5">{{ $atencion->sexo === 'M' ? 'Masculino' : 'Femenino' }}</p>
            </div>
        </div>

        @if($atencion->medicamentos->count() > 0)
        <div class="mb-4">
            <p class="text-sm font-medium text-gray-700 mb-3">Medicamentos prescritos</p>
            <div class="space-y-2">
                @foreach($atencion->medicamentos as $rm)
                <div class="flex items-start gap-3 bg-gray-50 rounded-lg px-4 py-3 text-sm">
                    <span class="w-5 h-5 bg-green-100 text-green-700 rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0 mt-0.5">{{ $rm->orden }}</span>
                    <div>
                        <p class="font-medium text-gray-800">{{ $rm->medicamento->nombre }} {{ $rm->medicamento->gramaje }}</p>
                        <p class="text-gray-500 text-xs mt-0.5">{{ $rm->dosis_prescrita }} · {{ $rm->frecuencia_dosis }} · {{ $rm->via_administracion }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        @if($atencion->indicaciones_generales)
        <div>
            <p class="text-sm font-medium text-gray-700 mb-1">Indicaciones generales</p>
            <p class="text-sm text-gray-600 bg-gray-50 rounded-lg px-4 py-3">{{ $atencion->indicaciones_generales }}</p>
        </div>
        @endif
    </div>
    @endif

    {{-- botones --}}
    <div class="flex gap-3">
        <a href="{{ route('medico.atenciones') }}"
            class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2.5 px-5 rounded-lg text-sm transition-colors flex items-center gap-2">
            <i class="fas fa-arrow-left"></i>
            Regresar
        </a>
        @if(session('usuario_rol') == 'doctora')
        <a href="{{ route('medico.atenciones.editar', $atencion->id) }}"
            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-5 rounded-lg text-sm transition-colors flex items-center gap-2">
            <i class="fas fa-pen-to-square"></i>
            Editar
        </a>
        @if($atencion->genera_receta)
        <a href="{{ route('medico.receta.pdf', $atencion->id) }}"
            target="_blank"
            class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2.5 px-5 rounded-lg text-sm transition-colors flex items-center gap-2">
            <i class="fas fa-print"></i>
            Imprimir receta
        </a>
        @endif
        @endif
    </div>

</div>
@endsection
