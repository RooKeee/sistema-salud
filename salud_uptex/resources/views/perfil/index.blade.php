@extends('layouts.app')

@section('titulo', 'Mi perfil')
@section('subtitulo', 'Configuración de mi cuenta')

@section('contenido')
<div class="max-w-2xl mx-auto">

    {{-- cambiar usuario --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-5">
        <h2 class="font-bold text-gray-800 mb-1 flex items-center gap-2">
            <i class="fas fa-user text-blue-500"></i> Nombre de usuario
        </h2>
        <p class="text-sm text-gray-400 mb-5">Este es el usuario con el que inicias sesión en el sistema.</p>

        <form method="POST" action="{{ route('perfil.actualizar') }}">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Usuario actual</label>
                <input type="text" name="usuario" value="{{ old('usuario', $usuario->usuario) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500
                    @error('usuario') border-red-400 @enderror">
                @error('usuario')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg text-sm font-medium">
                Guardar cambio
            </button>
        </form>
    </div>

    {{-- cambiar contraseña --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h2 class="font-bold text-gray-800 mb-1 flex items-center gap-2">
            <i class="fas fa-lock text-blue-500"></i> Cambiar contraseña
        </h2>
        <p class="text-sm text-gray-400 mb-5">Ingresa tu contraseña actual para poder cambiarla.</p>

        <form method="POST" action="{{ route('perfil.password') }}">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Contraseña actual</label>
                <div class="relative">
                    <input type="password" name="password_actual" id="field_password_actual"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 pr-10 @error('password_actual') border-red-400 @enderror"
                        placeholder="••••••••">
                    <button type="button" onclick="togglePassword('field_password_actual', this)"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                        <i class="fas fa-eye text-sm"></i>
                    </button>
                </div>
                @error('password_actual')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nueva contraseña</label>
                <div class="relative">
                    <input type="password" name="password_nuevo" id="field_password_nuevo"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 pr-10 @error('password_nuevo') border-red-400 @enderror"
                        placeholder="••••••••">
                    <button type="button" onclick="togglePassword('field_password_nuevo', this)"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                        <i class="fas fa-eye text-sm"></i>
                    </button>
                </div>
                @error('password_nuevo')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-1">Confirmar nueva contraseña</label>
                <div class="relative">
                    <input type="password" name="password_nuevo_confirmation" id="field_password_confirm"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 pr-10"
                        placeholder="••••••••">
                    <button type="button" onclick="togglePassword('field_password_confirm', this)"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                        <i class="fas fa-eye text-sm"></i>
                    </button>
                </div>
            </div>
            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg text-sm font-medium">
                Cambiar contraseña
            </button>
        </form>
    </div>

</div>
@endsection

@push('scripts')
<script>
function togglePassword(id, btn) {
    const input = document.getElementById(id);
    const icon  = btn.querySelector('i');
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
