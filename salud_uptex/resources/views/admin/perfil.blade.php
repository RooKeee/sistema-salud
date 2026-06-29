@extends('layouts.app')

@section('titulo', 'Mi perfil')
@section('subtitulo', 'Editar mis datos y contrasena')

@section('contenido')

<div class="max-w-lg">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">

        <form action="{{ route('admin.perfil.actualizar') }}" method="POST" class="space-y-5">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nombre completo</label>
                <input type="text" name="nombre" value="{{ old('nombre', $usuario->nombre) }}" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Usuario</label>
                <input type="text" value="{{ $usuario->usuario }}" disabled
                    class="w-full border border-gray-200 bg-gray-50 rounded-lg px-4 py-2.5 text-sm text-gray-400 cursor-not-allowed">
                <p class="text-xs text-gray-400 mt-1">El usuario no se puede cambiar</p>
            </div>

            <div class="border-t border-gray-100 pt-5">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Nueva contrasena
                    <span class="text-gray-400 font-normal">(dejar vacio para no cambiar)</span>
                </label>
                <input type="password" name="password" minlength="6"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Minimo 6 caracteres">
            </div>

            <div class="pt-2">
                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg text-sm transition-colors">
                    Guardar cambios
                </button>
            </div>

        </form>
    </div>
</div>

@endsection
