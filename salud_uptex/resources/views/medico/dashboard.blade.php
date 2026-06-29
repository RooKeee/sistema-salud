@extends('layouts.app')

@section('titulo', 'Dashboard Medico')
@section('subtitulo', 'Panel de atencion medica')

@section('contenido')

{{-- estadisticas rapidas --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-5 mb-8">

    <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">Atenciones hoy</p>
                <p class="text-3xl font-bold text-gray-800 mt-1">{{ $atencionesHoy }}</p>
            </div>
            <div class="bg-blue-100 text-blue-600 rounded-xl w-11 h-11 flex items-center justify-center">
                <i class="fas fa-stethoscope"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">Este mes</p>
                <p class="text-3xl font-bold text-gray-800 mt-1">{{ $atencionesMes }}</p>
            </div>
            <div class="bg-indigo-100 text-indigo-600 rounded-xl w-11 h-11 flex items-center justify-center">
                <i class="fas fa-calendar-check"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">Con receta</p>
                <p class="text-3xl font-bold text-gray-800 mt-1">{{ $conReceta }}</p>
            </div>
            <div class="bg-green-100 text-green-600 rounded-xl w-11 h-11 flex items-center justify-center">
                <i class="fas fa-file-prescription"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">Justificantes</p>
                <p class="text-3xl font-bold text-gray-800 mt-1">{{ $conJustificante }}</p>
            </div>
            <div class="bg-yellow-100 text-yellow-600 rounded-xl w-11 h-11 flex items-center justify-center">
                <i class="fas fa-file-lines"></i>
            </div>
        </div>
    </div>

</div>

{{-- accesos rapidos --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-5">

    <a href="{{ route('medico.atenciones.nueva') }}"
       class="bg-blue-600 hover:bg-blue-700 rounded-xl p-6 text-white transition-all group shadow-sm">
        <div class="flex items-center gap-4">
            <div class="bg-white bg-opacity-20 rounded-xl w-14 h-14 flex items-center justify-center">
                <i class="fas fa-plus text-xl"></i>
            </div>
            <div>
                <p class="font-bold text-lg">Nueva atencion</p>
                <p class="text-blue-200 text-sm">Registrar consulta medica</p>
            </div>
        </div>
    </a>

    <a href="{{ route('historial.index') }}"
       class="bg-white hover:border-blue-300 rounded-xl p-6 border border-gray-100 hover:shadow-md transition-all group">
        <div class="flex items-center gap-4">
            <div class="bg-blue-50 text-blue-600 rounded-xl w-14 h-14 flex items-center justify-center group-hover:bg-blue-100 transition-colors">
                <i class="fas fa-list text-xl"></i>
            </div>
            <div>
                <p class="font-semibold text-gray-800">Historial</p>
                <p class="text-sm text-gray-400">Ver historial general</p>
            </div>
        </div>
    </a>

    <a href="{{ route('planificacion.index') }}"
       class="bg-white hover:border-blue-300 rounded-xl p-6 border border-gray-100 hover:shadow-md transition-all group">
        <div class="flex items-center gap-4">
            <div class="bg-blue-50 text-blue-600 rounded-xl w-14 h-14 flex items-center justify-center group-hover:bg-blue-100 transition-colors">
                <i class="fas fa-shield-heart text-xl"></i>
            </div>
            <div>
                <p class="font-semibold text-gray-800">Citas</p>
                <p class="text-sm text-gray-400">Ver planificación familiar</p>
            </div>
        </div>
    </a>

</div>

@endsection
