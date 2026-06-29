@extends('layouts.app')

@section('titulo', 'Nuevo paciente')
@section('subtitulo', 'Crear perfil de seguimiento nutricional')

@section('contenido')

<div class="max-w-2xl mx-auto">
<form action="{{ route('nutricion.pacientes.guardar') }}" method="POST" enctype="multipart/form-data">
@csrf

{{-- buscar en el sistema --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-5">
    <h2 class="font-bold text-gray-800 mb-1 flex items-center gap-2">
        <i class="fas fa-user-search text-green-500"></i>
        Buscar paciente en el sistema
    </h2>
    <p class="text-xs text-gray-400 mb-4">Si el paciente ya está registrado búscalo aquí y sus datos se llenarán automáticamente. Si no está, llena el formulario manualmente.</p>

    <div class="relative">
        <input type="text" id="buscadorSistema"
            placeholder="Escribe nombre o matrícula..."
            autocomplete="off"
            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
        <div id="resultadosSistema"
            class="hidden absolute z-20 w-full bg-white border border-gray-200 rounded-lg shadow-lg mt-1 max-h-52 overflow-y-auto">
        </div>
    </div>

    <div id="pacienteVinculado" class="hidden mt-3 bg-green-50 border border-green-200 rounded-lg px-4 py-3 flex items-center justify-between">
        <div>
            <p id="vinculadoNombre" class="font-semibold text-green-800 text-sm"></p>
            <p id="vinculadoSub" class="text-green-600 text-xs mt-0.5"></p>
        </div>
        <button type="button" onclick="limpiarVinculo()" class="text-green-400 hover:text-green-600">
            <i class="fas fa-xmark"></i>
        </button>
    </div>

    <input type="hidden" name="paciente_id" id="paciente_id">
    <input type="hidden" name="paciente_type" id="paciente_type">
</div>

{{-- datos del perfil --}}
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
                <input type="text" name="nombre_completo" id="nombre_completo"
                    value="{{ old('nombre_completo') }}" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                    placeholder="Nombre completo del paciente">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tipo</label>
                <select name="tipo_paciente" id="tipo_paciente"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 bg-white">
                    <option value="alumno" {{ old('tipo_paciente') == 'alumno' ? 'selected' : '' }}>Alumno</option>
                    <option value="empleado" {{ old('tipo_paciente') == 'empleado' ? 'selected' : '' }}>Empleado</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Matrícula o número de empleado</label>
            <input type="text" name="matricula_o_num" id="matricula_o_num"
                value="{{ old('matricula_o_num') }}"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                placeholder="Ej: 2024001 o E099">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Objetivo nutricional</label>
            <input type="text" name="objetivo_nutricional"
                value="{{ old('objetivo_nutricional') }}"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                placeholder="Ej: Bajar de peso, ganar masa muscular, dieta balanceada...">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de dieta</label>
                <input type="text" name="tipo_dieta"
                    value="{{ old('tipo_dieta') }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                    placeholder="Ej: Hipocalórica, vegana, diabética...">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Alergias</label>
                <input type="text" name="alergias"
                    value="{{ old('alergias') }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                    placeholder="Ej: Lactosa, gluten, mariscos...">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Notas</label>
            <textarea name="notas" rows="3"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                placeholder="Notas adicionales sobre el paciente...">{{ old('notas') }}</textarea>
        </div>

    </div>
</div>

{{-- plan nutricional --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-5">
    <h2 class="font-bold text-gray-800 mb-1 flex items-center gap-2">
        <i class="fas fa-file-pdf text-green-500"></i>
        Plan nutricional inicial
        <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full font-normal">Opcional</span>
    </h2>
    <p class="text-xs text-gray-400 mb-4">Puedes subirlo ahora o después desde el perfil del paciente. Máximo 5MB.</p>

    <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-green-400 transition-colors cursor-pointer"
        onclick="document.getElementById('plan_pdf').click()">
        <i class="fas fa-cloud-arrow-up text-3xl text-gray-400 mb-2 block"></i>
        <p class="text-sm text-gray-500">Haz clic para seleccionar un PDF</p>
        <p id="nombreArchivo" class="text-xs text-green-600 mt-1 hidden font-medium"></p>
    </div>
    <input type="file" name="plan_pdf" id="plan_pdf" accept=".pdf" class="hidden"
        onchange="mostrarNombre(this)">
</div>

{{-- botones --}}
<div class="flex gap-3">
    <button type="submit"
        class="flex-1 bg-green-600 hover:bg-green-700 text-white font-semibold py-3 rounded-xl text-sm transition-colors flex items-center justify-center gap-2">
        <i class="fas fa-save"></i>
        Crear perfil
    </button>
    <a href="{{ route('nutricion.pacientes.index') }}"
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
let timeout;
const inputSistema  = document.getElementById('buscadorSistema');
const resultados    = document.getElementById('resultadosSistema');

inputSistema.addEventListener('input', function() {
    clearTimeout(timeout);
    const q = this.value.trim();
    if (q.length < 2) { resultados.classList.add('hidden'); return; }
    timeout = setTimeout(() => {
        fetch(`/medico/buscar-paciente?q=${encodeURIComponent(q)}`)
            .then(r => r.json())
            .then(data => {
                resultados.innerHTML = '';
                if (data.length === 0) {
                    resultados.innerHTML = '<div class="px-4 py-3 text-sm text-gray-400">No se encontraron resultados</div>';
                } else {
                    data.forEach(p => {
                        const div = document.createElement('div');
                        div.className = 'px-4 py-3 hover:bg-green-50 cursor-pointer border-b border-gray-100 last:border-0 transition-colors';
                        div.innerHTML = `<p class="text-sm font-medium text-gray-800">${p.label}</p>
                                         <p class="text-xs text-gray-400 mt-0.5">${p.sub}</p>`;
                        div.onclick = () => {
                            document.getElementById('paciente_id').value    = p.id;
                            document.getElementById('paciente_type').value  = p.type;
                            document.getElementById('nombre_completo').value = p.label;
                            document.getElementById('matricula_o_num').value = p.sub.split('·')[1]?.trim() ?? '';
                            document.getElementById('tipo_paciente').value  = p.type.includes('Alumno') ? 'alumno' : 'empleado';
                            document.getElementById('vinculadoNombre').textContent = p.label;
                            document.getElementById('vinculadoSub').textContent    = p.sub;
                            document.getElementById('pacienteVinculado').classList.remove('hidden');
                            inputSistema.value = '';
                            resultados.classList.add('hidden');
                        };
                        resultados.appendChild(div);
                    });
                }
                resultados.classList.remove('hidden');
            });
    }, 300);
});

function limpiarVinculo() {
    document.getElementById('paciente_id').value   = '';
    document.getElementById('paciente_type').value = '';
    document.getElementById('pacienteVinculado').classList.add('hidden');
}

document.addEventListener('click', function(e) {
    if (!inputSistema.contains(e.target) && !resultados.contains(e.target)) {
        resultados.classList.add('hidden');
    }
});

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
