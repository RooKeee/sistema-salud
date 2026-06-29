@extends('layouts.app')

@section('titulo', 'Nueva consulta')
@section('subtitulo', 'Consulta nutricional')

@section('contenido')

<div class="max-w-3xl mx-auto">
<form action="{{ route('nutricion.consultas.guardar') }}" method="POST" enctype="multipart/form-data">
@csrf

{{-- paciente --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-5">
    <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
        <i class="fas fa-user-search text-green-500"></i>
        Paciente
    </h2>

    <div class="relative">
        <input type="text" id="buscadorPaciente"
            placeholder="Escribe matrícula, número de empleado o nombre..."
            autocomplete="off"
            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
        <div id="resultadosPaciente"
            class="hidden absolute z-20 w-full bg-white border border-gray-200 rounded-lg shadow-lg mt-1 max-h-52 overflow-y-auto">
        </div>
    </div>

    <div id="pacienteSeleccionado" class="hidden mt-3 bg-green-50 border border-green-200 rounded-lg px-4 py-3 flex items-center justify-between">
        <div>
            <p id="pacienteNombre" class="font-semibold text-green-800 text-sm"></p>
            <p id="pacienteSub" class="text-green-600 text-xs mt-0.5"></p>
        </div>
        <button type="button" onclick="limpiarPaciente()" class="text-green-400 hover:text-green-600">
            <i class="fas fa-xmark"></i>
        </button>
    </div>

    <input type="hidden" name="paciente_id" id="paciente_id">
    <input type="hidden" name="paciente_type" id="paciente_type">

    {{-- opcion paciente no encontrado --}}
    <div class="mt-3">
        <button type="button" onclick="togglePacienteManual()"
            class="text-xs text-gray-400 hover:text-green-600 underline transition-colors">
            <i class="fas fa-user-plus mr-1"></i>
            El paciente no aparece en la lista
        </button>
    </div>

    <div id="pacienteManual" class="hidden mt-3 bg-gray-50 border border-gray-200 rounded-lg p-4 space-y-3">
        <p class="text-xs font-medium text-gray-600">Registrar paciente manualmente</p>
        <div class="grid grid-cols-2 gap-3">
            <div class="col-span-2">
                <input type="text" name="paciente_manual_nombre" placeholder="Nombre completo"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
            </div>
            <div>
                <select name="paciente_manual_tipo" onchange="toggleCamposManual(this.value)"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 bg-white">
                    <option value="">Tipo...</option>
                    <option value="alumno">Alumno</option>
                    <option value="empleado">Empleado</option>
                </select>
            </div>
            <div id="campoMatricula">
                <input type="text" name="paciente_manual_matricula" placeholder="Matrícula (opcional)"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
            </div>
            <div id="campoNumEmpleado" class="hidden">
                <input type="text" name="paciente_manual_num_empleado" placeholder="Num. empleado (opcional)"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
            </div>
        </div>
    </div>
</div>

{{-- tipo --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-5">
    <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
        <i class="fas fa-list-check text-green-500"></i>
        Tipo de atención
    </h2>
    <label class="flex items-start gap-3 p-4 rounded-lg border border-gray-200 hover:border-green-300 hover:bg-green-50 cursor-pointer transition-all w-fit">
        <input type="checkbox" name="es_subsecuente" value="1" class="mt-0.5 w-4 h-4 text-green-600 rounded flex-shrink-0">
        <div>
            <p class="font-medium text-gray-800 text-sm">Es subsecuente</p>
            <p class="text-gray-400 text-xs mt-0.5">Visita de seguimiento</p>
        </div>
    </label>
</div>

{{-- datos consulta --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-5">
    <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
        <i class="fas fa-notes-medical text-green-500"></i>
        Datos de la consulta
    </h2>
    <div class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Motivo de consulta</label>
            <textarea name="motivo" rows="2"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                placeholder="Describe el motivo de la consulta...">{{ old('motivo') }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Observaciones</label>
            <textarea name="observaciones" rows="2"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                placeholder="Observaciones adicionales...">{{ old('observaciones') }}</textarea>
        </div>
    </div>
</div>

{{-- composicion corporal --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-5">
    <h2 class="font-bold text-gray-800 mb-1 flex items-center gap-2">
        <i class="fas fa-weight-scale text-green-500"></i>
        Composición corporal
        <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full font-normal">Opcional</span>
    </h2>
    <p class="text-xs text-gray-400 mb-4">El IMC se calcula automáticamente al ingresar peso y talla.</p>

    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Peso (kg)</label>
            <input type="number" name="peso" id="peso" value="{{ old('peso') }}"
                step="0.1" min="1" max="300" oninput="calcularImc()"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                placeholder="Ej: 65.5">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Talla (cm)</label>
            <input type="number" name="talla" id="talla" value="{{ old('talla') }}"
                step="0.1" min="50" max="250" oninput="calcularImc()"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                placeholder="Ej: 165">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">IMC</label>
            <div class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm bg-gray-50 flex items-center justify-between">
                <span id="imcValor" class="text-gray-500">-</span>
                <span id="imcCategoria" class="text-xs px-2 py-0.5 rounded-full"></span>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Grasa corporal (%)</label>
            <input type="number" name="grasa_corporal" value="{{ old('grasa_corporal') }}"
                step="0.1" min="0" max="100"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                placeholder="Ej: 22.5">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Músculo (%)</label>
            <input type="number" name="musculo" value="{{ old('musculo') }}"
                step="0.1" min="0" max="100"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                placeholder="Ej: 38.0">
        </div>

    </div>
</div>


{{-- botones --}}
<div class="flex gap-3">
    <button type="submit"
        class="flex-1 bg-green-600 hover:bg-green-700 text-white font-semibold py-3 rounded-xl text-sm transition-colors flex items-center justify-center gap-2">
        <i class="fas fa-save"></i>
        Guardar consulta
    </button>
    <a href="{{ route('nutricion.consultas') }}"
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
const inputPaciente = document.getElementById('buscadorPaciente');
const resultados    = document.getElementById('resultadosPaciente');

inputPaciente.addEventListener('input', function() {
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
                            document.getElementById('paciente_id').value   = p.id;
                            document.getElementById('paciente_type').value = p.type;
                            document.getElementById('pacienteNombre').textContent = p.label;
                            document.getElementById('pacienteSub').textContent    = p.sub;
                            document.getElementById('pacienteSeleccionado').classList.remove('hidden');
                            inputPaciente.value = '';
                            resultados.classList.add('hidden');
                        };
                        resultados.appendChild(div);
                    });
                }
                resultados.classList.remove('hidden');
            });
    }, 300);
});

function limpiarPaciente() {
    document.getElementById('paciente_id').value   = '';
    document.getElementById('paciente_type').value = '';
    document.getElementById('pacienteSeleccionado').classList.add('hidden');
}

document.addEventListener('click', function(e) {
    if (!inputPaciente.contains(e.target) && !resultados.contains(e.target)) {
        resultados.classList.add('hidden');
    }
});

function togglePacienteManual() {
    const div = document.getElementById('pacienteManual');
    div.classList.toggle('hidden');
}

function toggleCamposManual(tipo) {
    document.getElementById('campoMatricula').classList.toggle('hidden', tipo !== 'alumno');
    document.getElementById('campoNumEmpleado').classList.toggle('hidden', tipo !== 'empleado');
}

function calcularImc() {
    const peso  = parseFloat(document.getElementById('peso').value);
    const talla = parseFloat(document.getElementById('talla').value);

    if (!peso || !talla || talla < 50) {
        document.getElementById('imcValor').textContent    = '-';
        document.getElementById('imcCategoria').textContent = '';
        document.getElementById('imcCategoria').className  = 'text-xs px-2 py-0.5 rounded-full';
        return;
    }

    const tallaMts = talla / 100;
    const imc      = (peso / (tallaMts * tallaMts)).toFixed(2);

    let categoria, colorClass;
    if      (imc < 18.5) { categoria = 'Bajo peso';   colorClass = 'bg-blue-100 text-blue-700'; }
    else if (imc < 25.0) { categoria = 'Normal';       colorClass = 'bg-green-100 text-green-700'; }
    else if (imc < 30.0) { categoria = 'Sobrepeso';    colorClass = 'bg-yellow-100 text-yellow-700'; }
    else if (imc < 35.0) { categoria = 'Obesidad I';   colorClass = 'bg-orange-100 text-orange-700'; }
    else if (imc < 40.0) { categoria = 'Obesidad II';  colorClass = 'bg-red-100 text-red-700'; }
    else                  { categoria = 'Obesidad III'; colorClass = 'bg-red-200 text-red-800'; }

    document.getElementById('imcValor').textContent     = imc;
    document.getElementById('imcCategoria').textContent = categoria;
    document.getElementById('imcCategoria').className   = `text-xs px-2 py-0.5 rounded-full ${colorClass}`;
}

</script>
@endpush
