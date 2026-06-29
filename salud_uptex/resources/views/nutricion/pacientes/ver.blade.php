@extends('layouts.app')

@section('titulo', $paciente->nombre_completo)
@section('subtitulo', 'Perfil de seguimiento nutricional')

@section('contenido')

<div class="max-w-3xl mx-auto space-y-5">

    {{-- encabezado perfil --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-start justify-between">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-user text-green-600 text-2xl"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-gray-800">{{ $paciente->nombre_completo }}</h2>
                    <p class="text-sm text-gray-500 mt-0.5">
                        {{ ucfirst($paciente->tipo_paciente) }}
                        @if($paciente->matricula_o_num) · {{ $paciente->matricula_o_num }} @endif
                    </p>
                    <p class="text-xs text-gray-400 mt-0.5">Registrado por {{ $paciente->usuario?->nombre ?? '-' }}</p>
                </div>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('nutricion.pacientes.editar', $paciente->id) }}"
                    class="bg-gray-100 hover:bg-gray-200 text-gray-600 text-xs font-semibold px-3 py-2 rounded-lg transition-colors flex items-center gap-1">
                    <i class="fas fa-pen-to-square"></i> Editar
                </a>
                <form action="{{ route('nutricion.pacientes.eliminar', $paciente->id) }}" method="POST"
                    onsubmit="return confirm('¿Eliminar el perfil de {{ $paciente->nombre_completo }}?')">
                    @csrf @method('DELETE')
                    <button type="submit"
                        class="bg-red-50 hover:bg-red-100 text-red-500 text-xs font-semibold px-3 py-2 rounded-lg transition-colors flex items-center gap-1">
                        <i class="fas fa-trash"></i> Eliminar perfil
                    </button>
                </form>
            </div>
        </div>

        <div class="mt-5 grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
            @if($paciente->objetivo_nutricional)
            <div>
                <p class="text-xs text-gray-500 mb-0.5">Objetivo nutricional</p>
                <p class="font-medium text-gray-800">{{ $paciente->objetivo_nutricional }}</p>
            </div>
            @endif
            @if($paciente->tipo_dieta)
            <div>
                <p class="text-xs text-gray-500 mb-0.5">Tipo de dieta</p>
                <p class="font-medium text-gray-800">{{ $paciente->tipo_dieta }}</p>
            </div>
            @endif
            @if($paciente->alergias)
            <div>
                <p class="text-xs text-gray-500 mb-0.5">Alergias</p>
                <p class="font-medium text-gray-800">{{ $paciente->alergias }}</p>
            </div>
            @endif
            @if($paciente->notas)
            <div class="sm:col-span-3">
                <p class="text-xs text-gray-500 mb-0.5">Notas</p>
                <p class="text-gray-700">{{ $paciente->notas }}</p>
            </div>
            @endif
        </div>
    </div>

    {{-- plan nutricional --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
            <i class="fas fa-file-pdf text-green-500"></i>
            Plan nutricional vigente
        </h3>

        @if($paciente->plan_pdf)
        <div class="flex items-center justify-between bg-green-50 border border-green-200 rounded-lg px-4 py-3">
            <div class="flex items-center gap-3">
                <i class="fas fa-file-pdf text-red-500 text-xl"></i>
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ $paciente->plan_nombre }}</p>
                    <p class="text-xs text-gray-500">Plan nutricional activo</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('nutricion.pacientes.plan', $paciente->id) }}" target="_blank"
                    class="bg-green-600 hover:bg-green-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition-colors flex items-center gap-1">
                    <i class="fas fa-eye"></i> Ver PDF
                </a>
                <a href="{{ route('nutricion.pacientes.editar', $paciente->id) }}"
                    class="bg-blue-50 hover:bg-blue-100 text-blue-600 text-xs font-semibold px-3 py-1.5 rounded-lg transition-colors flex items-center gap-1">
                    <i class="fas fa-arrow-up-from-bracket"></i> Reemplazar
                </a>
                <form action="{{ route('nutricion.pacientes.eliminar-plan', $paciente->id) }}" method="POST"
                    onsubmit="return confirm('¿Eliminar el plan nutricional?')">
                    @csrf @method('DELETE')
                    <button type="submit"
                        class="bg-red-50 hover:bg-red-100 text-red-500 text-xs font-semibold px-3 py-1.5 rounded-lg transition-colors flex items-center gap-1">
                        <i class="fas fa-trash"></i> Eliminar
                    </button>
                </form>
            </div>
        </div>
        @else
        <div class="bg-gray-50 border border-dashed border-gray-300 rounded-lg px-4 py-8 text-center">
            <i class="fas fa-file-circle-plus text-3xl text-gray-300 mb-2 block"></i>
            <p class="text-sm text-gray-400">No hay plan nutricional asignado</p>
            <a href="{{ route('nutricion.pacientes.editar', $paciente->id) }}"
                class="inline-block mt-3 bg-green-600 hover:bg-green-700 text-white text-xs font-semibold px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-cloud-arrow-up mr-1"></i> Subir plan nutricional
            </a>
        </div>
        @endif
    </div>

    {{-- citas --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-gray-800 flex items-center gap-2">
                <i class="fas fa-calendar-days text-green-500"></i>
                Citas
            </h3>
            <a href="{{ route('citas.nutricion') }}"
                class="bg-green-600 hover:bg-green-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition-colors flex items-center gap-1">
                <i class="fas fa-plus"></i> Agendar cita
            </a>
        </div>

        @if($citasProximas->count() > 0)
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-2">Próximas</p>
        <div class="space-y-2 mb-4">
            @foreach($citasProximas as $cita)
            <div class="flex items-center justify-between bg-green-50 border border-green-200 rounded-lg px-4 py-2.5">
                <div>
                    <p class="text-sm font-medium text-green-800">
                        {{ \Carbon\Carbon::parse($cita->fecha_hora)->format('d/m/Y H:i') }}
                    </p>
                    @if($cita->motivo)
                    <p class="text-xs text-green-600">{{ $cita->motivo }}</p>
                    @endif
                </div>
                <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">Próxima</span>
            </div>
            @endforeach
        </div>
        @endif

        @if($citasPasadas->count() > 0)
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-2">Anteriores</p>
        <div class="space-y-2">
            @foreach($citasPasadas->take(5) as $cita)
            <div class="flex items-center justify-between bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5">
                <div>
                    <p class="text-sm text-gray-700">
                        {{ \Carbon\Carbon::parse($cita->fecha_hora)->format('d/m/Y H:i') }}
                    </p>
                    @if($cita->motivo)
                    <p class="text-xs text-gray-500">{{ $cita->motivo }}</p>
                    @endif
                </div>
                <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full">Pasada</span>
            </div>
            @endforeach
        </div>
        @endif

        @if($citasProximas->count() === 0 && $citasPasadas->count() === 0)
        <div class="text-center py-6 text-gray-400">
            <i class="fas fa-calendar-xmark text-2xl mb-2 block"></i>
            <p class="text-sm">No hay citas registradas</p>
        </div>
        @endif
    </div>

    {{-- historial consultas --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-gray-800 flex items-center gap-2">
                <i class="fas fa-clock-rotate-left text-green-500"></i>
                Historial de consultas
                <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full">{{ $consultas->count() }}</span>
            </h3>
            <a href="{{ route('nutricion.consultas.nueva') }}"
                class="bg-green-600 hover:bg-green-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition-colors flex items-center gap-1">
                <i class="fas fa-plus"></i> Nueva consulta
            </a>
        </div>

        @forelse($consultas as $consulta)
        <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-0">
            <div>
                <p class="text-sm font-medium text-gray-800">
                    {{ \Carbon\Carbon::parse($consulta->fecha)->format('d/m/Y H:i') }}
                    @if($consulta->es_subsecuente)
                        <span class="ml-1 text-xs bg-gray-100 text-gray-500 px-1.5 py-0.5 rounded-full">Subsec.</span>
                    @endif
                </p>
                @if($consulta->motivo)
                <p class="text-xs text-gray-500 mt-0.5">{{ $consulta->motivo }}</p>
                @endif
            </div>
            <div class="flex items-center gap-2">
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
                <span class="text-xs px-2 py-0.5 rounded-full font-medium {{ $color }}">
                    IMC {{ $consulta->imc }}
                </span>
                @endif
                <a href="{{ route('nutricion.consultas.ver', $consulta->id) }}"
                    class="text-blue-600 hover:text-blue-800 p-1.5 rounded-lg hover:bg-blue-50 transition-colors">
                    <i class="fas fa-eye text-xs"></i>
                </a>
            </div>
        </div>
        @empty
        <div class="text-center py-6 text-gray-400">
            <i class="fas fa-notes-medical text-2xl mb-2 block"></i>
            <p class="text-sm">No hay consultas registradas</p>
        </div>
        @endforelse
    </div>

    <a href="{{ route('nutricion.pacientes.index') }}"
        class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2.5 px-5 rounded-lg text-sm transition-colors">
        <i class="fas fa-arrow-left"></i>
        Regresar a pacientes
    </a>

</div>

@endsection
