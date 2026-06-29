@extends('layouts.app')

@section('titulo', 'Editar usuario')
@section('subtitulo', $usuario->nombre)

@section('contenido')

<div class="max-w-lg">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">

        <form action="{{ route('admin.usuarios.actualizar', $usuario->id) }}" method="POST" class="space-y-5">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nombre completo</label>
                <input type="text" name="nombre" value="{{ old('nombre', $usuario->nombre) }}" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nombre') border-red-400 @enderror">
                @error('nombre') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Usuario</label>
                <input type="text" name="usuario" value="{{ old('usuario', $usuario->usuario) }}" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('usuario') border-red-400 @enderror">
                @error('usuario') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Rol</label>
                <select name="rol" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="doctora" {{ old('rol', $usuario->rol) == 'doctora' ? 'selected' : '' }}>Doctora</option>
                    <option value="enfermera" {{ old('rol', $usuario->rol) == 'enfermera' ? 'selected' : '' }}>Enfermera</option>
                    <option value="nutriologa" {{ old('rol', $usuario->rol) == 'nutriologa' ? 'selected' : '' }}>Nutriologa</option>
                </select>
            </div>

            {{-- cambiar contraseña --}}
            <div class="border-t border-gray-100 pt-5">
                <p class="text-sm font-medium text-gray-700 mb-3">Cambiar contraseña <span class="text-gray-400 font-normal">(opcional)</span></p>
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nueva contraseña</label>
                    <div class="relative">
                        <input type="password" name="password" id="field_password"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 pr-10"
                            placeholder="Dejar vacío para no cambiar">
                        <button type="button" onclick="togglePass('field_password', 'eye1')"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <i id="eye1" class="fas fa-eye text-sm"></i>
                        </button>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Confirmar nueva contraseña</label>
                    <div class="relative">
                        <input type="password" name="password_confirmation" id="field_password2"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 pr-10"
                            placeholder="Repetir nueva contraseña">
                        <button type="button" onclick="togglePass('field_password2', 'eye2')"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <i id="eye2" class="fas fa-eye text-sm"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg text-sm transition-colors">
                    Guardar cambios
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

@push('scripts')
<script>
function togglePass(fieldId, iconId) {
    const input = document.getElementById(fieldId);
    const icon  = document.getElementById(iconId);
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>
@endpush
