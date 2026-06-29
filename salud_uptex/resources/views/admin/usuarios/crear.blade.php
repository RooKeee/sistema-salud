@extends('layouts.app')

@section('titulo', 'Nuevo usuario')
@section('subtitulo', 'Agregar usuario al sistema')

@section('contenido')

<div class="max-w-lg">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">

        <form action="{{ route('admin.usuarios.guardar') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nombre completo</label>
                <input type="text" name="nombre" value="{{ old('nombre') }}" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nombre') border-red-400 @enderror"
                    placeholder="Ej: Maria Lopez Garcia">
                @error('nombre') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Usuario</label>
                <input type="text" name="usuario" value="{{ old('usuario') }}" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('usuario') border-red-400 @enderror"
                    placeholder="Ej: mlopez">
                @error('usuario') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Contrasena</label>
                <input type="password" name="password" required minlength="6"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Minimo 6 caracteres">
                @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Rol</label>
                <select name="rol" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('rol') border-red-400 @enderror">
                    <option value="">Seleccionar rol...</option>
                    <option value="doctora" {{ old('rol') == 'doctora' ? 'selected' : '' }}>Doctora</option>
                    <option value="enfermera" {{ old('rol') == 'enfermera' ? 'selected' : '' }}>Enfermera</option>
                    <option value="nutriologa" {{ old('rol') == 'nutriologa' ? 'selected' : '' }}>Nutriologa</option>
                </select>
                @error('rol') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg text-sm transition-colors">
                    Crear usuario
                </button>
                <a href="{{ route('admin.usuarios') }}"
                    class="flex-1 text-center bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2.5 rounded-lg text-sm transition-colors">
                    Cancelar
                </a>
            </div>

        </form>
    </div>
</div>

@endsection
