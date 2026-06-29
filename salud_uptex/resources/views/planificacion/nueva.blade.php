@extends('layouts.app')

@section('titulo', 'Nuevo registro')
@section('subtitulo', 'Planificacion familiar')

@section('contenido')

<div class="max-w-2xl mx-auto">
<form action="{{ route('planificacion.guardar') }}" method="POST">
@csrf

{{-- buscar paciente --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-5">
    <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
        <i class="fas fa-user-search text-purple-500"></i>
        Paciente
    </h2>

    <div class="relative">
        <input type="text" id="buscadorPaciente"
            placeholder="Escribe matricula, numero de empleado o nombre..."
            autocomplete="off"
            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
        <div id="resultadosPaciente"
            class="hidden absolute z-10 w-full bg-white border border-gray-200 rounded-lg shadow-lg mt-1 max-h-52 overflow-y-auto">
        </div>
    </div>

    <div id="pacienteSeleccionado" class="hidden mt-3 bg-purple-50 border border-purple-200 rounded-lg px-4 py-3 flex items-center justify-between">
        <div>
            <p id="pacienteNombre" class="font-semibold text-purple-800 text-sm"></p>
            <p id="pacienteSub" class="text-purple-600 text-xs mt-0.5"></p>
        </div>
        <button type="button" onclick="limpiarPaciente()" class="text-purple-400 hover:text-purple-600">
            <i class="fas fa-xmark"></i>
        </button>
    </div>

    <input type="hidden" name="paciente_id" id="paciente_id">
    <input type="hidden" name="paciente_type" id="paciente_type">

    {{-- opcion paciente no encontrado --}}
    <div class="mt-3">
        <button type="button" onclick="togglePacienteManual()"
            class="text-xs text-gray-400 hover:text-purple-600 underline transition-colors">
            <i class="fas fa-user-plus mr-1"></i>
            El paciente no aparece en la lista
        </button>
    </div>

    <div id="pacienteManual" class="hidden mt-3 bg-gray-50 border border-gray-200 rounded-lg p-4 space-y-3">
        <p class="text-xs font-medium text-gray-500">Se creará un registro temporal. Cuando el admin suba el Excel se actualizará automáticamente.</p>
        <div class="grid grid-cols-2 gap-3">
            <div class="col-span-2">
                <input type="text" name="paciente_manual_nombre" placeholder="Nombre completo *"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>
            <div>
                <select name="paciente_manual_tipo" onchange="toggleCamposManual(this.value)"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 bg-white">
                    <option value="">Tipo *</option>
                    <option value="alumno">Alumno</option>
                    <option value="empleado">Empleado</option>
                </select>
            </div>
            <div id="campoMatricula">
                <input type="text" name="paciente_manual_matricula" placeholder="Matrícula (opcional)"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>
            <div id="campoNumEmpleado" class="hidden">
                <input type="text" name="paciente_manual_num_empleado" placeholder="Num. empleado (opcional)"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>
        </div>
    </div>
</div>

{{-- datos del registro --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-5">
    <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
        <i class="fas fa-shield-heart text-purple-500"></i>
        Datos del registro
    </h2>

    <div class="space-y-4">

        {{-- metodo anticonceptivo sin DIU ni Implante --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
                Metodo anticonceptivo <span class="text-red-500">*</span>
            </label>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                @foreach(['Inyeccion', 'Pildoras', 'Condones', 'Parche', 'Otro'] as $metodo)
                <label class="flex items-center gap-2 p-3 border border-gray-200 rounded-lg cursor-pointer hover:border-purple-300 hover:bg-purple-50 transition-all text-sm">
                    <input type="radio" name="metodo_anticonceptivo" value="{{ $metodo }}"
                        {{ old('metodo_anticonceptivo') == $metodo ? 'checked' : '' }}
                        onchange="toggleMetodoOtro('{{ $metodo }}')"
                        class="text-purple-600 flex-shrink-0">
                    {{ $metodo }}
                </label>
                @endforeach
            </div>
            @error('metodo_anticonceptivo')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror

            {{-- campo texto si selecciona Otro --}}
            <div id="campoMetodoOtro" class="{{ old('metodo_anticonceptivo') == 'Otro' ? '' : 'hidden' }} mt-3">
                <input type="text" name="metodo_otro" value="{{ old('metodo_otro') }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500"
                    placeholder="Escribe el metodo anticonceptivo...">
            </div>
        </div>

        {{-- cantidad --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Cantidad entregada</label>
            <input type="number" name="cantidad" value="{{ old('cantidad') }}" min="1"
                class="w-full sm:w-32 border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500"
                placeholder="Ej: 3">
        </div>

        {{-- subsecuente --}}
        <label class="flex items-center gap-3 p-4 rounded-lg border border-gray-200 hover:border-purple-300 hover:bg-purple-50 cursor-pointer transition-all w-fit">
            <input type="checkbox" name="es_subsecuente" value="1"
                {{ old('es_subsecuente') ? 'checked' : '' }}
                class="w-4 h-4 text-purple-600 rounded">
            <div>
                <p class="font-medium text-gray-800 text-sm">Es subsecuente</p>
                <p class="text-gray-400 text-xs mt-0.5">Visita de seguimiento</p>
            </div>
        </label>

        {{-- observaciones --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Observaciones</label>
            <textarea name="observaciones" rows="3"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500"
                placeholder="Observaciones adicionales...">{{ old('observaciones') }}</textarea>
        </div>

    </div>
</div>

{{-- botones --}}
<div class="flex gap-3">
    <button type="submit"
        class="flex-1 bg-purple-600 hover:bg-purple-700 text-white font-semibold py-3 rounded-xl text-sm transition-colors flex items-center justify-center gap-2">
        <i class="fas fa-save"></i>
        Guardar registro
    </button>
    <a href="{{ route('planificacion.index') }}"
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
// muestra campo de texto si selecciona Otro
function toggleMetodoOtro(valor) {
    const campo = document.getElementById('campoMetodoOtro');
    campo.classList.toggle('hidden', valor !== 'Otro');
}

let timeoutPaciente;
const inputPaciente = document.getElementById('buscadorPaciente');
const resultadosPac = document.getElementById('resultadosPaciente');
const pacienteDiv   = document.getElementById('pacienteSeleccionado');

inputPaciente.addEventListener('input', function() {
    clearTimeout(timeoutPaciente);
    const q = this.value.trim();
    if (q.length < 2) { resultadosPac.classList.add('hidden'); return; }
    timeoutPaciente = setTimeout(() => {
        fetch(`/medico/buscar-paciente?q=${encodeURIComponent(q)}`)
            .then(r => r.json())
            .then(data => {
                resultadosPac.innerHTML = '';
                if (data.length === 0) {
                    resultadosPac.innerHTML = '<div class="px-4 py-3 text-sm text-gray-400">No se encontraron resultados</div>';
                } else {
                    data.forEach(p => {
                        const div = document.createElement('div');
                        div.className = 'px-4 py-3 hover:bg-purple-50 cursor-pointer border-b border-gray-100 last:border-0 transition-colors';
                        div.innerHTML = `<p class="text-sm font-medium text-gray-800">${p.label}</p>
                                         <p class="text-xs text-gray-400 mt-0.5">${p.sub}</p>`;
                        div.onclick = () => {
                            document.getElementById('paciente_id').value   = p.id;
                            document.getElementById('paciente_type').value = p.type;
                            document.getElementById('pacienteNombre').textContent = p.label;
                            document.getElementById('pacienteSub').textContent    = p.sub;
                            pacienteDiv.classList.remove('hidden');
                            inputPaciente.value = '';
                            resultadosPac.classList.add('hidden');
                        };
                        resultadosPac.appendChild(div);
                    });
                }
                resultadosPac.classList.remove('hidden');
            });
    }, 300);
});

function togglePacienteManual() {
    document.getElementById('pacienteManual').classList.toggle('hidden');
}

function toggleCamposManual(tipo) {
    document.getElementById('campoMatricula').classList.toggle('hidden', tipo !== 'alumno');
    document.getElementById('campoNumEmpleado').classList.toggle('hidden', tipo !== 'empleado');
}

function limpiarPaciente() {
    document.getElementById('paciente_id').value   = '';
    document.getElementById('paciente_type').value = '';
    pacienteDiv.classList.add('hidden');
}

document.addEventListener('click', function(e) {
    if (!inputPaciente.contains(e.target) && !resultadosPac.contains(e.target)) {
        resultadosPac.classList.add('hidden');
    }
});
</script>
@endpush
