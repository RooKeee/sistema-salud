@extends('layouts.app')

@section('titulo', 'Nueva atención')
@section('subtitulo', 'Registrar consulta médica')

@section('contenido')

<div class="max-w-3xl mx-auto">
<form action="{{ route('medico.atenciones.guardar') }}" method="POST" id="formAtencion">
@csrf

{{-- paciente --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 lg:p-6 mb-5">
    <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
        <i class="fas fa-user-search text-blue-500"></i>
        Paciente
    </h2>

    <div class="relative">
        <input type="text" id="buscadorPaciente"
            placeholder="Escribe matrícula, núm. empleado o nombre..."
            autocomplete="off"
            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
        <div id="resultadosPaciente"
            class="hidden absolute z-20 w-full bg-white border border-gray-200 rounded-lg shadow-lg mt-1 max-h-52 overflow-y-auto">
        </div>
    </div>

    <div id="pacienteSeleccionado" class="hidden mt-3 bg-blue-50 border border-blue-200 rounded-lg px-4 py-3 flex items-center justify-between">
        <div>
            <p id="pacienteNombre" class="font-semibold text-blue-800 text-sm"></p>
            <p id="pacienteSub" class="text-blue-600 text-xs mt-0.5"></p>
        </div>
        <button type="button" onclick="limpiarPaciente()" class="text-blue-400 hover:text-blue-600 flex-shrink-0 ml-2">
            <i class="fas fa-xmark"></i>
        </button>
    </div>

    <input type="hidden" name="paciente_id" id="paciente_id">
    <input type="hidden" name="paciente_type" id="paciente_type">

    <div class="mt-3">
        <label class="flex items-center gap-2 text-sm text-gray-600 cursor-pointer select-none">
            <input type="checkbox" id="chkPacienteManual" onchange="togglePacienteManual()"
                class="w-4 h-4 text-blue-600 rounded">
            El paciente no está registrado en el sistema
        </label>
    </div>

    <div id="seccionPacienteManual" class="hidden mt-4 bg-yellow-50 border border-yellow-200 rounded-lg p-4 space-y-3">
        <p class="text-xs font-medium text-yellow-700">
            <i class="fas fa-circle-info mr-1"></i>
            Se creará un registro temporal. Cuando el admin suba el Excel se actualizará automáticamente.
        </p>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Nombre completo <span class="text-red-500">*</span></label>
                <input type="text" name="paciente_manual_nombre" id="paciente_manual_nombre"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400"
                    placeholder="Nombre completo del paciente">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Tipo <span class="text-red-500">*</span></label>
                <select name="paciente_manual_tipo" id="paciente_manual_tipo"
                    onchange="toggleCampoId()"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400 bg-white">
                    <option value="">Seleccionar...</option>
                    <option value="alumno">Alumno</option>
                    <option value="empleado">Empleado</option>
                </select>
            </div>
        </div>
        <div id="campoMatricula" class="hidden">
            <label class="block text-xs font-medium text-gray-700 mb-1">Matrícula (opcional)</label>
            <input type="text" name="paciente_manual_matricula"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400"
                placeholder="Ej: 2024001">
        </div>
        <div id="campoNumEmpleado" class="hidden">
            <label class="block text-xs font-medium text-gray-700 mb-1">Núm. empleado (opcional)</label>
            <input type="text" name="paciente_manual_num_empleado"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400"
                placeholder="Ej: E099">
        </div>
    </div>
</div>

{{-- tipo de atencion --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 lg:p-6 mb-5">
    <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
        <i class="fas fa-list-check text-blue-500"></i>
        Tipo de atención
    </h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <label class="flex items-start gap-3 p-3 lg:p-4 rounded-lg border border-gray-200 hover:border-yellow-300 hover:bg-yellow-50 cursor-pointer transition-all">
            <input type="checkbox" name="es_justificante" value="1" class="mt-0.5 w-4 h-4 text-yellow-600 rounded flex-shrink-0">
            <div>
                <p class="font-medium text-gray-800 text-sm">Justificante médico</p>
                <p class="text-gray-400 text-xs mt-0.5 hidden sm:block">Máx. 3 por parcial</p>
            </div>
        </label>
        @if(session('usuario_rol') == 'doctora')
        <label class="flex items-start gap-3 p-3 lg:p-4 rounded-lg border border-gray-200 hover:border-green-300 hover:bg-green-50 cursor-pointer transition-all">
            <input type="checkbox" name="genera_receta" id="genera_receta" value="1"
                onchange="toggleReceta()" class="mt-0.5 w-4 h-4 text-green-600 rounded flex-shrink-0">
            <div>
                <p class="font-medium text-gray-800 text-sm">Generar receta</p>
                <p class="text-gray-400 text-xs mt-0.5 hidden sm:block">Expande campos clínicos</p>
            </div>
        </label>
        @endif
    </div>
</div>

{{-- datos de la consulta --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 lg:p-6 mb-5">
    <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
        <i class="fas fa-notes-medical text-blue-500"></i>
        Datos de la consulta
    </h2>
    <div class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Motivo de consulta</label>
            <textarea name="motivo" id="motivo" rows="2"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Describe el motivo de la consulta...">{{ old('motivo') }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
                Tratamiento básico
                <span class="text-gray-400 font-normal text-xs ml-1">(medicamento sin receta)</span>
            </label>
            <div class="bg-gray-50 rounded-lg p-4 border border-gray-200 space-y-3">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Medicamento</label>
                    @include('medico.atenciones._selector_medicamento', [
                        'inputId'      => 'medBasico',
                        'inputName'    => 'medicamento_basico_id',
                        'placeholder'  => 'Seleccionar medicamento...',
                        'medicamentos' => $medicamentos,
                    ])
                </div>
                <div id="campoOtroMedBasico" class="hidden">
                    <label class="block text-xs font-medium text-gray-600 mb-1">Nombre del medicamento</label>
                    <input type="text" name="medicamento_basico_otro" id="medicamento_basico_otro"
                        value="{{ old('medicamento_basico_otro') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Escribe el nombre...">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Indicación / dosis</label>
                    <input type="text" name="tratamiento_basico" id="tratamiento_basico"
                        value="{{ old('tratamiento_basico') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Ej: 1 tableta cada 8 horas por 5 días">
                </div>
            </div>
        </div>

        {{-- datos clinicos opcionales siempre visibles --}}
        <div>
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-3">Datos clínicos opcionales</p>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                @foreach([
                    ['peso','Peso (kg)','65.5'],['talla','Talla (cm)','170'],
                    ['ta','TA','120/80'],['fc','FC','72'],
                    ['temperatura','Temp °C','36.5'],['sato2','SatO2 %','98'],
                ] as [$name, $label, $ph])
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">{{ $label }}</label>
                    <input type="text" name="{{ $name }}" id="campo_{{ $name }}" value="{{ old($name) }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="{{ $ph }}">
                </div>
                @endforeach
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Observaciones</label>
            <textarea name="observaciones" rows="2"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Observaciones adicionales...">{{ old('observaciones') }}</textarea>
        </div>
    </div>
</div>

{{-- seccion receta solo doctora --}}
@if(session('usuario_rol') == 'doctora')
<div id="seccionReceta" class="hidden">
    <div class="bg-white rounded-xl shadow-sm border border-green-200 p-4 lg:p-6 mb-5">
        <h2 class="font-bold text-gray-800 mb-1 flex items-center gap-2">
            <i class="fas fa-file-prescription text-green-500"></i>
            Datos de la receta
            <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-normal">Obligatorios</span>
        </h2>
        <p class="text-xs text-gray-400 mb-4">Los campos se prellenan con los datos de la consulta. Puedes editarlos.</p>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Diagnóstico <span class="text-red-500">*</span></label>
                <input type="text" name="diagnostico" id="diagnostico" value="{{ old('diagnostico') }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                    placeholder="Diagnóstico clínico">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Edad <span class="text-red-500">*</span></label>
                <input type="number" name="edad" id="edad" value="{{ old('edad') }}" min="1" max="120"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                    placeholder="Años">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Sexo <span class="text-red-500">*</span></label>
                <select name="sexo" id="sexo"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 bg-white">
                    <option value="">Seleccionar...</option>
                    <option value="M" {{ old('sexo') == 'M' ? 'selected' : '' }}>Masculino</option>
                    <option value="F" {{ old('sexo') == 'F' ? 'selected' : '' }}>Femenino</option>
                </select>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-green-200 p-4 lg:p-6 mb-5">
        <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fas fa-pills text-green-500"></i>
            Medicamentos de la receta
        </h2>
        <div id="listaMedicamentos" class="space-y-3">
            <div class="medicamento-item bg-gray-50 rounded-lg p-4 border border-gray-200">
                @include('medico.atenciones._item_medicamento_receta', ['idx' => 0, 'medicamentos' => $medicamentos])
            </div>
        </div>
        <button type="button" onclick="agregarMedicamento()"
            class="mt-3 flex items-center gap-2 text-sm text-green-600 hover:text-green-800 font-medium transition-colors">
            <i class="fas fa-plus-circle"></i>
            Agregar otro medicamento
        </button>
        <div class="mt-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Indicaciones generales</label>
            <textarea name="indicaciones_generales" id="indicaciones_generales" rows="3"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                placeholder="Reposo, dieta, cuidados especiales...">{{ old('indicaciones_generales') }}</textarea>
        </div>
    </div>
</div>
@endif

{{-- botones --}}
<div class="flex gap-3">
    <button type="submit"
        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl text-sm transition-colors flex items-center justify-center gap-2">
        <i class="fas fa-save"></i>
        Guardar atención
    </button>
    <a href="{{ route('medico.atenciones') }}"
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
const medicamentosData = @json($medicamentos);

let timeoutPaciente;
const inputPaciente = document.getElementById('buscadorPaciente');
const resultadosPac = document.getElementById('resultadosPaciente');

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
                        div.className = 'px-4 py-3 hover:bg-blue-50 cursor-pointer border-b border-gray-100 last:border-0 transition-colors';
                        div.innerHTML = `<p class="text-sm font-medium text-gray-800">${p.label}</p>
                                         <p class="text-xs text-gray-400 mt-0.5">${p.sub}</p>`;
                        div.onclick = () => seleccionarPaciente(p);
                        resultadosPac.appendChild(div);
                    });
                }
                resultadosPac.classList.remove('hidden');
            });
    }, 300);
});

function seleccionarPaciente(p) {
    document.getElementById('paciente_id').value   = p.id;
    document.getElementById('paciente_type').value = p.type;
    document.getElementById('pacienteNombre').textContent = p.label;
    document.getElementById('pacienteSub').textContent    = p.sub;
    document.getElementById('pacienteSeleccionado').classList.remove('hidden');
    inputPaciente.value = '';
    resultadosPac.classList.add('hidden');
}

function limpiarPaciente() {
    document.getElementById('paciente_id').value   = '';
    document.getElementById('paciente_type').value = '';
    document.getElementById('pacienteSeleccionado').classList.add('hidden');
}

function togglePacienteManual() {
    const checked = document.getElementById('chkPacienteManual').checked;
    document.getElementById('seccionPacienteManual').classList.toggle('hidden', !checked);
    if (checked) {
        limpiarPaciente();
        inputPaciente.disabled = true;
        inputPaciente.classList.add('opacity-40', 'cursor-not-allowed');
    } else {
        inputPaciente.disabled = false;
        inputPaciente.classList.remove('opacity-40', 'cursor-not-allowed');
    }
}

function toggleCampoId() {
    const tipo = document.getElementById('paciente_manual_tipo').value;
    document.getElementById('campoMatricula').classList.toggle('hidden', tipo !== 'alumno');
    document.getElementById('campoNumEmpleado').classList.toggle('hidden', tipo !== 'empleado');
}

document.addEventListener('click', function(e) {
    if (!inputPaciente.contains(e.target) && !resultadosPac.contains(e.target)) {
        resultadosPac.classList.add('hidden');
    }
});

function abrirSelector(id) {
    const dropdown = document.getElementById('dropdown_' + id);
    const busqueda = document.getElementById('busquedaInterna_' + id);
    dropdown.classList.remove('hidden');
    busqueda.value = '';
    filtrarMeds(id, '');
    setTimeout(() => busqueda.focus(), 50);
}

function filtrarMeds(id, q) {
    const lista  = document.getElementById('listaMeds_' + id);
    const items  = lista.querySelectorAll('.med-item');
    const qLower = q.toLowerCase();
    items.forEach(item => {
        const texto = item.dataset.label.toLowerCase();
        item.classList.toggle('hidden', q !== '' && !texto.startsWith(qLower));
    });
}

function seleccionarMedDropdown(id, medId, label) {
    document.getElementById('hiddenMedId_' + id).value      = medId;
    document.getElementById('displayMed_' + id).textContent = label;
    const btn = document.getElementById('btnSelector_' + id);
    btn.classList.add('border-green-300', 'text-gray-800');
    btn.classList.remove('text-gray-400');
    document.getElementById('dropdown_' + id).classList.add('hidden');
    if (id === 'medBasico') {
        document.getElementById('campoOtroMedBasico').classList.toggle('hidden', medId !== 'otro');
    } else if (document.getElementById('campoOtro_' + id)) {
        document.getElementById('campoOtro_' + id).classList.toggle('hidden', medId !== 'otro');
    }
}

document.addEventListener('click', function(e) {
    document.querySelectorAll('[id^="dropdown_"]').forEach(dropdown => {
        const id  = dropdown.id.replace('dropdown_', '');
        const btn = document.getElementById('btnSelector_' + id);
        if (btn && !btn.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.classList.add('hidden');
        }
    });
});

function toggleReceta() {
    const checked = document.getElementById('genera_receta').checked;
    document.getElementById('seccionReceta').classList.toggle('hidden', !checked);

    if (checked) {
        const motivo      = document.getElementById('motivo').value.trim();
        const diagnostico = document.getElementById('diagnostico');
        if (diagnostico && !diagnostico.value && motivo) {
            diagnostico.value = motivo;
        }

        const medBasicoId    = document.getElementById('hiddenMedId_medBasico')?.value;
        const medBasicoLabel = document.getElementById('displayMed_medBasico')?.textContent?.trim();
        const dosisBasica    = document.getElementById('tratamiento_basico')?.value?.trim();

        if (medBasicoId && medBasicoId !== 'otro' && medBasicoLabel && medBasicoLabel !== 'Seleccionar medicamento...') {
            const hiddenReceta  = document.getElementById('hiddenMedId_receta_0');
            const displayReceta = document.getElementById('displayMed_receta_0');
            if (hiddenReceta && displayReceta) {
                hiddenReceta.value        = medBasicoId;
                displayReceta.textContent = medBasicoLabel;
                const btnReceta = document.getElementById('btnSelector_receta_0');
                if (btnReceta) {
                    btnReceta.classList.add('border-green-300', 'text-gray-800');
                    btnReceta.classList.remove('text-gray-400');
                }
            }
        }

        if (dosisBasica) {
            const dosisInput = document.querySelector('input[name="medicamentos[0][dosis_prescrita]"]');
            if (dosisInput && !dosisInput.value) dosisInput.value = dosisBasica;
        }
    }
}

document.getElementById('formAtencion').addEventListener('submit', function(e) {
    const generaReceta = document.getElementById('genera_receta');
    if (!generaReceta || !generaReceta.checked) return;

    const items = document.querySelectorAll('.medicamento-item');
    for (let i = 0; i < items.length; i++) {
        const item      = items[i];
        const medId     = item.querySelector('[id^="hiddenMedId_receta_"]')?.value || '';
        const dosis     = item.querySelector('[name$="[dosis_prescrita]"]')?.value.trim() || '';
        const frecuencia = item.querySelector('[name$="[frecuencia_dosis]"]')?.value.trim() || '';
        const via       = item.querySelector('[name$="[via_administracion]"]')?.value || '';

        const tieneCampos = dosis !== '' || frecuencia !== '' || via !== '';
        const tieneMed    = medId !== '' && medId !== 'otro';
        const tieneOtro   = item.querySelector('[id^="campoOtro_receta_"]')?.classList.contains('hidden') === false
                            && item.querySelector('[name$="[medicamento_otro]"]')?.value.trim() !== '';

        if (tieneCampos && !tieneMed && !tieneOtro) {
            e.preventDefault();
            alert('hay un medicamento sin seleccionar en la receta, selecciona el medicamento o elimina ese bloque.');
            return;
        }
    }
});



function agregarMedicamento() {
    const lista = document.getElementById('listaMedicamentos');
    const idx   = contadorMed++;
    const opcionesHtml = medicamentosData.map(m => {
        const label = m.nombre + (m.gramaje ? ' ' + m.gramaje : '');
        return `<div class="med-item px-4 py-2.5 hover:bg-green-50 cursor-pointer text-sm text-gray-700 border-b border-gray-50 last:border-0 transition-colors"
            data-label="${label.toLowerCase()}"
            onclick="seleccionarMedDropdown('receta_${idx}', ${m.id}, '${label}')">
            <span class="font-medium">${m.nombre}</span>${m.gramaje ? ' <span class="text-gray-500">' + m.gramaje + '</span>' : ''}${m.presentacion ? ' <span class="text-gray-400 text-xs">· ' + m.presentacion + '</span>' : ''}
        </div>`;
    }).join('');

    const div = document.createElement('div');
    div.className = 'medicamento-item bg-gray-50 rounded-lg p-4 border border-gray-200';
    div.innerHTML = `
        <div class="flex justify-end mb-2">
            <button type="button" onclick="this.closest('.medicamento-item').remove()"
                class="text-red-400 hover:text-red-600 text-xs flex items-center gap-1 transition-colors">
                <i class="fas fa-trash"></i> Quitar
            </button>
        </div>
        <div class="mb-3">
            <label class="block text-xs font-medium text-gray-600 mb-1">Medicamento</label>
            <div class="relative">
                <input type="hidden" name="medicamentos[${idx}][medicamento_id]" id="hiddenMedId_receta_${idx}">
                <button type="button" id="btnSelector_receta_${idx}"
                    onclick="abrirSelector('receta_${idx}')"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm text-left flex items-center justify-between bg-white hover:border-green-400 transition-colors text-gray-400">
                    <span id="displayMed_receta_${idx}">Seleccionar medicamento...</span>
                    <i class="fas fa-chevron-down text-xs flex-shrink-0"></i>
                </button>
                <div id="dropdown_receta_${idx}" class="hidden absolute z-20 w-full bg-white border border-gray-200 rounded-lg shadow-lg mt-1">
                    <div class="p-2 border-b border-gray-100 sticky top-0 bg-white">
                        <input type="text" id="busquedaInterna_receta_${idx}"
                            placeholder="Buscar en la lista..."
                            oninput="filtrarMeds('receta_${idx}', this.value)"
                            class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-green-400">
                    </div>
                    <div id="listaMeds_receta_${idx}" class="max-h-48 overflow-y-auto">
                        ${opcionesHtml}
                        <div class="med-item px-4 py-2.5 hover:bg-yellow-50 cursor-pointer text-sm font-medium text-yellow-700 border-t border-gray-200 sticky bottom-0 bg-white transition-colors"
                            data-label="otro"
                            onclick="seleccionarMedDropdown('receta_${idx}', 'otro', 'Otro')">
                            Otro
                        </div>
                    </div>
                </div>
            </div>
            <div id="campoOtro_receta_${idx}" class="hidden mt-2">
                <input type="text" name="medicamentos[${idx}][medicamento_otro]"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                    placeholder="Nombre del medicamento...">
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Dosis prescrita</label>
                <input type="text" name="medicamentos[${idx}][dosis_prescrita]"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                    placeholder="Ej: 1 tableta">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Frecuencia</label>
                <input type="text" name="medicamentos[${idx}][frecuencia_dosis]"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                    placeholder="Ej: Cada 8 horas">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Vía</label>
                <select name="medicamentos[${idx}][via_administracion]"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 bg-white">
                    <option value="">Seleccionar...</option>
                    <option>Oral</option><option>Tópica</option><option>Intramuscular</option>
                    <option>Intravenosa</option><option>Sublingual</option><option>Rectal</option>
                    <option>Oftálmica</option><option>Nasal</option>
                </select>
            </div>
        </div>`;
    lista.appendChild(div);
}
</script>
@endpush
