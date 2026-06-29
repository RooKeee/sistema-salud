@extends('layouts.app')

@section('titulo', 'Personal')
@section('subtitulo', 'Gestion de enfermeras y nutriologas')

@section('contenido')

<div class="flex items-center justify-between mb-6">
    <div></div>
    <a href="{{ route('personal.crear') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg flex items-center gap-2 transition-colors">
        <i class="fas fa-plus"></i>
        Agregar personal
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">Nombre</th>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">Usuario</th>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">Rol</th>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">Estado</th>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($personal as $p)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-bold
                            {{ $p->rol == 'enfermera' ? 'bg-green-500' : 'bg-purple-500' }}">
                            {{ strtoupper(substr($p->nombre, 0, 1)) }}
                        </div>
                        <span class="font-medium text-gray-800">{{ $p->nombre }}</span>
                    </div>
                </td>
                <td class="px-6 py-4 text-gray-600">{{ $p->usuario }}</td>
                <td class="px-6 py-4">
                    <span class="px-2.5 py-1 rounded-full text-xs font-medium
                        {{ $p->rol == 'enfermera' ? 'bg-green-100 text-green-700' : 'bg-purple-100 text-purple-700' }}">
                        {{ ucfirst($p->rol) }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    @if($p->activo)
                        <span class="flex items-center gap-1.5 text-green-600 text-xs font-medium">
                            <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span> Activo
                        </span>
                    @else
                        <span class="flex items-center gap-1.5 text-gray-400 text-xs font-medium">
                            <span class="w-1.5 h-1.5 bg-gray-400 rounded-full"></span> Inactivo
                        </span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-2">
                        <a href="{{ route('personal.editar', $p->id) }}"
                           class="text-blue-600 hover:text-blue-800 p-1.5 rounded-lg hover:bg-blue-50 transition-colors">
                            <i class="fas fa-pen-to-square"></i>
                        </a>
                        @if($p->activo)
                        <form action="{{ route('personal.baja', $p->id) }}" method="POST"
                              onsubmit="return confirm('Dar de baja a {{ $p->nombre }}?')">
                            @csrf @method('PATCH')
                            <button type="submit"
                                class="text-red-500 hover:text-red-700 p-1.5 rounded-lg hover:bg-red-50 transition-colors">
                                <i class="fas fa-user-xmark"></i>
                            </button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                    <i class="fas fa-user-nurse text-3xl mb-2 block"></i>
                    No hay personal registrado
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
