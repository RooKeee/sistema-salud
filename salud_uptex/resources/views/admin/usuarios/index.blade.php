@extends('layouts.app')

@section('titulo', 'Usuarios')
@section('subtitulo', 'Gestion de personal del sistema')

@section('contenido')

<div class="flex items-center justify-between mb-6">
    <div></div>
    <a href="{{ route('admin.usuarios.crear') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg flex items-center gap-2 transition-colors">
        <i class="fas fa-plus"></i>
        Nuevo usuario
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
            @forelse($usuarios as $usuario)
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-bold
                            @if($usuario->rol == 'doctora') bg-blue-500
                            @elseif($usuario->rol == 'enfermera') bg-green-500
                            @else bg-purple-500 @endif">
                            {{ strtoupper(substr($usuario->nombre, 0, 1)) }}
                        </div>
                        <span class="font-medium text-gray-800">{{ $usuario->nombre }}</span>
                    </div>
                </td>
                <td class="px-6 py-4 text-gray-600">{{ $usuario->usuario }}</td>
                <td class="px-6 py-4">
                    <span class="px-2.5 py-1 rounded-full text-xs font-medium
                        @if($usuario->rol == 'doctora') bg-blue-100 text-blue-700
                        @elseif($usuario->rol == 'enfermera') bg-green-100 text-green-700
                        @else bg-purple-100 text-purple-700 @endif">
                        {{ ucfirst($usuario->rol) }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    @if($usuario->activo)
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
                        <a href="{{ route('admin.usuarios.editar', $usuario->id) }}"
                           class="text-blue-600 hover:text-blue-800 p-1.5 rounded-lg hover:bg-blue-50 transition-colors"
                           title="Editar">
                            <i class="fas fa-pen-to-square"></i>
                        </a>

                        {{-- cambiar password --}}
                        <button onclick="abrirModalPassword({{ $usuario->id }}, '{{ $usuario->nombre }}')"
                            class="text-gray-500 hover:text-gray-700 p-1.5 rounded-lg hover:bg-gray-100 transition-colors"
                            title="Cambiar contrasena">
                            <i class="fas fa-key"></i>
                        </button>

                        @if($usuario->activo)
                        <form action="{{ route('admin.usuarios.baja', $usuario->id) }}" method="POST"
                              onsubmit="return confirm('Dar de baja a {{ $usuario->nombre }}?')">
                            @csrf @method('PATCH')
                            <button type="submit"
                                class="text-red-500 hover:text-red-700 p-1.5 rounded-lg hover:bg-red-50 transition-colors"
                                title="Dar de baja">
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
                    <i class="fas fa-users text-3xl mb-2 block"></i>
                    No hay usuarios registrados
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- modal cambiar password --}}
<div id="modalPassword" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-xl p-6 w-full max-w-sm">
        <h3 class="font-bold text-gray-800 mb-1">Cambiar contrasena</h3>
        <p id="modalPasswordNombre" class="text-sm text-gray-500 mb-4"></p>
        <form id="formPassword" method="POST">
            @csrf @method('PATCH')
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nueva contrasena</label>
                <input type="password" name="password" required minlength="6"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Minimo 6 caracteres">
            </div>
            <div class="flex gap-3">
                <button type="submit"
                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg text-sm transition-colors">
                    Guardar
                </button>
                <button type="button" onclick="cerrarModalPassword()"
                    class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2.5 rounded-lg text-sm transition-colors">
                    Cancelar
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
function abrirModalPassword(id, nombre) {
    document.getElementById('modalPassword').classList.remove('hidden');
    document.getElementById('modalPasswordNombre').textContent = nombre;
    document.getElementById('formPassword').action = '/admin/usuarios/' + id + '/password';
}
function cerrarModalPassword() {
    document.getElementById('modalPassword').classList.add('hidden');
}
</script>
@endpush
