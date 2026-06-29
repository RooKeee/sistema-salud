@extends('layouts.app')

@section('titulo', 'Editar perfil')
@section('subtitulo', 'Perfil de seguimiento nutricional')

@section('contenido')

<div class="max-w-2xl mx-auto">
<form action="{{ route('nutricion.pacientes.actualizar', $paciente->id) }}" method="POST" enctype="multipart/form-data">
@csrf @method('PUT')

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-5">
    <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
        <i class="fas fa-id-card text-green-500"></i>
        Datos del perfil
    </h2>

    <div class="space-y-4">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Nombre completo <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nombre_completo"
                    value="{{ old('nombre_completo', $paciente->nombre_completo) }}" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tipo</label>
                <select name="tipo_paciente"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 bg-white">
                    <option value="alumno" {{ old('tipo_paciente', $paciente->tipo_paciente) == 'alumno' ? 'selected' : '' }}>Alumno</option>
                    <option value="empleado" {{ old('tipo_paciente', $paciente->tipo_paciente) == 'empleado' ? 'selected' : '' }}>Empleado</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Matrícula o número de empleado</label>
            <input type="text" name="matricula_o_num"
                value="{{ old('matricula_o_num', $paciente->matricula_o_num) }}"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Objetivo nutricional</label>
            <input type="text" name="objetivo_nutricional"
                value="{{ old('objetivo_nutricional', $paciente->objetivo_nutricional) }}"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                placeholder="Ej: Bajar de peso, ganar masa muscular...">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de dieta</label>
                <input type="text" name="tipo_dieta"
                    value="{{ old('tipo_dieta', $paciente->tipo_dieta) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                    placeholder="Ej: Hipocalórica, vegana...">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Alergias</label>
                <input type="text" name="alergias"
                    value="{{ old('alergias', $paciente->alergias) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                    placeholder="Ej: Lactosa, gluten...">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Notas</label>
            <textarea name="notas" rows="3"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                placeholder="Notas adicionales...">{{ old('notas', $paciente->notas) }}</textarea>
        </div>

    </div>
</div>

{{-- plan nutricional --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-5">
    <h2 class="font-bold text-gray-800 mb-1 flex items-center gap-2">
        <i class="fas fa-file-pdf text-green-500"></i>
        Plan nutricional
    </h2>

    @if($paciente->plan_pdf)
    <div class="flex items-center justify-between bg-green-50 border border-green-200 rounded-lg px-4 py-3 mb-4">
        <div class="flex items-center gap-3">
            <i class="fas fa-file-pdf text-red-500 text-xl"></i>
            <div>
                <p class="text-sm font-medium text-gray-800">{{ $paciente->plan_nombre }}</p>
                <p class="text-xs text-gray-500">Plan actual — se reemplazará si subes uno nuevo</p>
            </div>
        </div>
        <a href="{{ route('nutricion.pacientes.plan', $paciente->id) }}" target="_blank"
            class="text-xs text-green-600 hover:text-green-800 font-medium flex items-center gap-1">
            <i class="fas fa-eye"></i> Ver
        </a>
    </div>
    @endif

    <p class="text-xs text-gray-400 mb-3">
        {{ $paciente->plan_pdf ? 'Sube un nuevo PDF para reemplazar el actual.' : 'Sube el PDF del plan nutricional. Máximo 5MB.' }}
    </p>

    <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-green-400 transition-colors cursor-pointer"
        onclick="document.getElementById('plan_pdf').click()">
        <i class="fas fa-cloud-arrow-up text-3xl text-gray-400 mb-2 block"></i>
        <p class="text-sm text-gray-500">Haz clic para seleccionar un PDF</p>
        <p id="nombreArchivo" class="text-xs text-green-600 mt-1 hidden font-medium"></p>
    </div>
    <input type="file" name="plan_pdf" id="plan_pdf" accept=".pdf" class="hidden"
        onchange="mostrarNombre(this)">
</div>

<div class="flex gap-3">
    <button type="submit"
        class="flex-1 bg-green-600 hover:bg-green-700 text-white font-semibold py-3 rounded-xl text-sm transition-colors flex items-center justify-center gap-2">
        <i class="fas fa-save"></i>
        Guardar cambios
    </button>
    <a href="{{ route('nutricion.pacientes.ver', $paciente->id) }}"
        class="flex-1 text-center bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 rounded-xl text-sm transition-colors flex items-center justify-center gap-2">
        <i class="fas fa-xmark"></i>
        Cancelar
    </a>
</div>

</form>
</div>

@endsection

@push('scripts')
<script>
function mostrarNombre(input) {
    const label = document.getElementById('nombreArchivo');
    if (input.files.length > 0) {
        label.textContent = input.files[0].name;
        label.classList.remove('hidden');
    } else {
        label.classList.add('hidden');
    }
}
</script>
@endpush
