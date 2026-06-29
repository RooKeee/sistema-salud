@extends('layouts.app')

@section('titulo', 'Dashboard Admin')
@section('subtitulo', 'Panel de administracion del sistema')

@section('contenido')

<div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-8">

    <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Total personal</p>
                <p class="text-3xl font-bold text-gray-800 mt-1">{{ $totalUsuarios }}</p>
            </div>
            <div class="bg-blue-100 text-blue-600 rounded-xl w-12 h-12 flex items-center justify-center">
                <i class="fas fa-users"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Doctoras</p>
                <p class="text-3xl font-bold text-blue-600 mt-1">{{ $doctoras }}</p>
            </div>
            <div class="bg-blue-100 text-blue-600 rounded-xl w-12 h-12 flex items-center justify-center">
                <i class="fas fa-user-doctor"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Enfermeras</p>
                <p class="text-3xl font-bold text-green-600 mt-1">{{ $enfermeras }}</p>
            </div>
            <div class="bg-green-100 text-green-600 rounded-xl w-12 h-12 flex items-center justify-center">
                <i class="fas fa-user-nurse"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Nutriologas</p>
                <p class="text-3xl font-bold text-purple-600 mt-1">{{ $nutriologas }}</p>
            </div>
            <div class="bg-purple-100 text-purple-600 rounded-xl w-12 h-12 flex items-center justify-center">
                <i class="fas fa-apple-whole"></i>
            </div>
        </div>
    </div>

</div>

{{-- accesos rapidos --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-5">

    <a href="{{ route('admin.usuarios') }}"
       class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:border-blue-300 hover:shadow-md transition-all group">
        <div class="flex items-center gap-4">
            <div class="bg-blue-50 text-blue-600 rounded-xl w-14 h-14 flex items-center justify-center group-hover:bg-blue-100 transition-colors">
                <i class="fas fa-users text-xl"></i>
            </div>
            <div>
                <p class="font-semibold text-gray-800">Gestionar usuarios</p>
                <p class="text-sm text-gray-400">Crear, editar o dar de baja</p>
            </div>
        </div>
    </a>

    <a href="{{ route('admin.importar') }}"
       class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:border-green-300 hover:shadow-md transition-all group">
        <div class="flex items-center gap-4">
            <div class="bg-green-50 text-green-600 rounded-xl w-14 h-14 flex items-center justify-center group-hover:bg-green-100 transition-colors">
                <i class="fas fa-file-excel text-xl"></i>
            </div>
            <div>
                <p class="font-semibold text-gray-800">Importar Excel</p>
                <p class="text-sm text-gray-400">Alumnos y empleados</p>
            </div>
        </div>
    </a>

    <a href="{{ route('admin.logs') }}"
       class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:border-gray-300 hover:shadow-md transition-all group">
        <div class="flex items-center gap-4">
            <div class="bg-gray-50 text-gray-600 rounded-xl w-14 h-14 flex items-center justify-center group-hover:bg-gray-100 transition-colors">
                <i class="fas fa-scroll text-xl"></i>
            </div>
            <div>
                <p class="font-semibold text-gray-800">Historial del sistema</p>
                <p class="text-sm text-gray-400">Ver actividad reciente</p>
            </div>
        </div>
    </a>

</div>

@endsection
