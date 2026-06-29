@extends('layouts.app')

@section('titulo', 'Nutrición')
@section('subtitulo', 'Panel de consultas nutricionales')

@section('contenido')

<div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-6">

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center gap-4">
        <div class="bg-green-100 rounded-xl p-3 flex-shrink-0">
            <i class="fas fa-apple-whole text-green-600 text-xl"></i>
        </div>
        <div>
            <p class="text-2xl font-bold text-gray-800">{{ $consultasMes }}</p>
            <p class="text-sm text-gray-500">Consultas este mes</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center gap-4">
        <div class="bg-blue-100 rounded-xl p-3 flex-shrink-0">
            <i class="fas fa-calendar-day text-blue-600 text-xl"></i>
        </div>
        <div>
            <p class="text-2xl font-bold text-gray-800">{{ $consultasHoy }}</p>
            <p class="text-sm text-gray-500">Consultas hoy</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center gap-4">
        <div class="bg-purple-100 rounded-xl p-3 flex-shrink-0">
            <i class="fas fa-file-pdf text-purple-600 text-xl"></i>
        </div>
        <div>
            <p class="text-2xl font-bold text-gray-800">{{ $conPlan }}</p>
            <p class="text-sm text-gray-500">Con plan nutricional</p>
        </div>
    </div>

</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <a href="{{ route('nutricion.consultas') }}"
        class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:border-green-300 hover:shadow-md transition-all flex items-center gap-4">
        <div class="bg-green-100 rounded-xl p-4">
            <i class="fas fa-list text-green-600 text-2xl"></i>
        </div>
        <div>
            <p class="font-bold text-gray-800">Consultas</p>
            <p class="text-sm text-gray-500 mt-0.5">Ver y registrar consultas nutricionales</p>
        </div>
        <i class="fas fa-chevron-right text-gray-300 ml-auto"></i>
    </a>

    <a href="{{ route('citas.nutricion') }}"
        class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:border-green-300 hover:shadow-md transition-all flex items-center gap-4">
        <div class="bg-green-100 rounded-xl p-4">
            <i class="fas fa-calendar-days text-green-600 text-2xl"></i>
        </div>
        <div>
            <p class="font-bold text-gray-800">Citas</p>
            <p class="text-sm text-gray-500 mt-0.5">Calendario de citas nutricionales</p>
        </div>
        <i class="fas fa-chevron-right text-gray-300 ml-auto"></i>
    </a>
</div>

@endsection
