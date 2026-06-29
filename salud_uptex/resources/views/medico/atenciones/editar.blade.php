@extends('layouts.app')

@section('titulo', 'Editar atención')
@section('subtitulo', 'Modificar registro de consulta')

@section('contenido')

@php $paciente = $atencion->paciente; @endphp

<div class="max-w-3xl">
<form action="{{ route('medico.atenciones.actualizar', $atencion->id) }}" method="POST">
@csrf @method('PUT')

{{-- paciente solo lectura --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-5">
    <h2 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
        <i class="fas fa-user text-blue-500"></i>
        Paciente
    </h2>
    <div class="bg-blue-50 border border-blue-200 rounded-lg px-4 py-3">
        <p class="font-semibold text-blue-800 text-sm">{{ $paciente ? $paciente->nombre_completo : 'Paciente eliminado' }}</p>
        @if($paciente)
        <p class="text-blue-600 text-xs mt-0.5">
            @if($paciente instanceof \App\Models\Alumno)
                Alumno · {{ $paciente->matricula }} · {{ $paciente->carrera }}
            @else
                Empleado · {{ $paciente->num_empleado }} · {{ $paciente->area_departamento }}
            @endif
        </p>
        @endif
    </div>
</div>

{{-- tipo de atencion --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-5">
    <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
        <i class="fas fa-list-check text-blue-500"></i>
        Tipo de atención
    </h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <label class="flex items-start gap-3 p-4 rounded-lg border border-gray-200 hover:border-yellow-300 hover:bg-yellow-50 cursor-pointer transition-all">
            <input type="checkbox" name="es_justificante" value="1"
                {{ $atencion->es_justificante ? 'checked' : '' }}
                class="mt-0.5 w-4 h-4 text-yellow-600 rounded">
            <div>
                <p class="font-medium text-gray-800 text-sm">Justificante médico</p>
                <p class="text-gray-400 text-xs mt-0.5">Máx. 3 por parcial</p>
            </div>
        </label>
        @if(session('usuario_rol') == 'doctora')
        <label class="flex items-start gap-3 p-4 rounded-lg border border-gray-200 hover:border-green-300 hover:bg-green-50 cursor-pointer transition-all">
            <input type="checkbox" name="genera_receta" id="genera_receta" value="1"
                {{ $atencion->genera_receta ? 'checked' : '' }}
                onchange="toggleReceta()"
                class="mt-0.5 w-4 h-4 text-green-600 rounded">
            <div>
                <p class="font-medium text-gray-800 text-sm">Generar receta</p>
                <p class="text-gray-400 text-xs mt-0.5">Expande campos clínicos</p>
            </div>
        </label>
        @endif
    </div>
</div>

{{-- datos de la consulta --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-5">
    <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
        <i class="fas fa-notes-medical text-blue-500"></i>
        Datos de la consulta
    </h2>
    <div class="space-y-4">

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Motivo de consulta</label>
            <textarea name="motivo" rows="2"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('motivo', $atencion->motivo) }}</textarea>
        </div>

        {{-- selector de medicamento basico --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
                Tratamiento básico
                <span class="text-gray-400 font-normal text-xs ml-1">(medicamento sin receta)</span>
            </label>
            <div class="bg-gray-50 rounded-lg p-4 border border-gray-200 space-y-3">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Medicamento</label>
                    @include('medico.atenciones._selector_medicamento', [
                        'inputId'        => 'medBasico',
                        'inputName'      => 'medicamento_basico_id',
                        'placeholder'    => 'Seleccionar medicamento...',
                        'medicamentos'   => $medicamentos,
                        'selectedId'     => old('medicamento_basico_id', $atencion->medicamento_basico_id),
                        'selectedLabel'  => $atencion->medicamentoBasico
                            ? $atencion->medicamentoBasico->nombre . ($atencion->medicamentoBasico->gramaje ? ' ' . $atencion->medicamentoBasico->gramaje : '')
                            : null,
                    ])
                </div>
                <div id="campoOtroMedBasico" class="{{ old('medicamento_basico_id', $atencion->medicamento_basico_id) === 'otro' ? '' : 'hidden' }}">
                    <label class="block text-xs font-medium text-gray-600 mb-1">Nombre del medicamento</label>
                    <input type="text" name="medicamento_basico_otro" id="medicamento_basico_otro"
                        value="{{ old('medicamento_basico_otro') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Escribe el nombre...">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Indicación / dosis</label>
                    <input type="text" name="tratamiento_basico" id="tratamiento_basico"
                        value="{{ old('tratamiento_basico', $atencion->tratamiento_basico) }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Ej: 1 tableta cada 8 horas por 5 días">
                </div>
            </div>
        </div>

        {{-- datos clinicos siempre visibles --}}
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
                    <input type="text" name="{{ $name }}" value="{{ old($name, $atencion->$name) }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="{{ $ph }}">
                </div>
                @endforeach
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Observaciones</label>
            <textarea name="observaciones" rows="2"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('observaciones', $atencion->observaciones) }}</textarea>
        </div>

    </div>
</div>

{{-- seccion receta solo doctora --}}
@if(session('usuario_rol') == 'doctora')
<div id="seccionReceta" class="{{ $atencion->genera_receta ? '' : 'hidden' }}">
    <div class="bg-white rounded-xl shadow-sm border border-green-200 p-6 mb-5">
        <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fas fa-file-prescription text-green-500"></i>
            Datos de la receta
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Diagnóstico <span class="text-red-500">*</span></label>
                <input type="text" name="diagnostico" value="{{ old('diagnostico', $atencion->diagnostico) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Edad <span class="text-red-500">*</span></label>
                <input type="number" name="edad" value="{{ old('edad', $atencion->edad) }}" min="1" max="120"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Sexo <span class="text-red-500">*</span></label>
                <select name="sexo" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 bg-white">
                    <option value="">Seleccionar...</option>
                    <option value="M" {{ old('sexo', $atencion->sexo) == 'M' ? 'selected' : '' }}>Masculino</option>
                    <option value="F" {{ old('sexo', $atencion->sexo) == 'F' ? 'selected' : '' }}>Femenino</option>
                </select>
            </div>
        </div>
    </div>

    {{-- medicamentos de la receta --}}
    <div class="bg-white rounded-xl shadow-sm border border-green-200 p-6 mb-5">
        <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fas fa-pills text-green-500"></i>
            Medicamentos de la receta
        </h2>

        <div id="listaMedicamentos" class="space-y-3">
            @foreach($atencion->medicamentos as $idx => $rm)
            <div class="medicamento-item bg-gray-50 rounded-lg p-4 border border-gray-200">
                <div class="flex justify-end mb-2">
                    <button type="button" onclick="this.closest('.medicamento-item').remove()"
                        class="text-red-400 hover:text-red-600 text-xs flex items-center gap-1 transition-colors">
                        <i class="fas fa-trash"></i> Quitar
                    </button>
                </div>
                <div class="mb-3">
                    <label class="block text-xs font-medium text-gray-600 mb-1">Medicamento</label>
                    <select name="medicamentos[{{ $idx }}][medicamento_id]"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 bg-white">
                        <option value="">Seleccionar...</option>
                        @foreach($medicamentos as $med)
                        <option value="{{ $med->id }}" {{ $rm->medicamento_id == $med->id ? 'selected' : '' }}>
                            {{ $med->nombre }} {{ $med->gramaje }}
                        </option>
                        @endforeach
                        <option value="otro" {{ !$rm->medicamento_id ? 'selected' : '' }}>Otro</option>
                    </select>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Dosis prescrita</label>
                        <input type="text" name="medicamentos[{{ $idx }}][dosis_prescrita]"
                            value="{{ $rm->dosis_prescrita }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Frecuencia</label>
                        <input type="text" name="medicamentos[{{ $idx }}][frecuencia_dosis]"
                            value="{{ $rm->frecuencia_dosis }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                            placeholder="Ej: Cada 8 horas">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Vía</label>
                        <select name="medicamentos[{{ $idx }}][via_administracion]"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 bg-white">
                            <option value="">Seleccionar...</option>
                            @foreach(['Oral','Tópica','Intramuscular','Intravenosa','Sublingual','Rectal','Oftálmica','Nasal'] as $via)
                            <option {{ $rm->via_administracion == $via ? 'selected' : '' }}>{{ $via }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <button type="button" onclick="agregarMedicamento()"
            class="mt-3 flex items-center gap-2 text-sm text-green-600 hover:text-green-800 font-medium transition-colors">
            <i class="fas fa-plus-circle"></i>
            Agregar otro medicamento
        </button>

        <div class="mt-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Indicaciones generales</label>
            <textarea name="indicaciones_generales" rows="3"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">{{ old('indicaciones_generales', $atencion->indicaciones_generales) }}</textarea>
        </div>
    </div>
</div>
@endif

{{-- botones --}}
<div class="flex gap-3">
    <button type="submit"
        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl text-sm transition-colors flex items-center justify-center gap-2">
        <i class="fas fa-save"></i>
        Guardar cambios
    </button>
    <a href="{{ route('medico.atenciones.ver', $atencion->id) }}"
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
let contadorMed = {{ $atencion->medicamentos->count() }};

function toggleReceta() {
    const checked = document.getElementById('genera_receta').checked;
    document.getElementById('seccionReceta').classList.toggle('hidden', !checked);
}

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

function agregarMedicamento() {
    const lista    = document.getElementById('listaMedicamentos');
    const idx      = contadorMed++;
    const opciones = medicamentosData.map(m =>
        `<option value="${m.id}">${m.nombre} ${m.gramaje ?? ''}</option>`
    ).join('');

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
            <select name="medicamentos[${idx}][medicamento_id]"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 bg-white">
                <option value="">Seleccionar...</option>${opciones}
                <option value="otro">Otro</option>
            </select>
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
