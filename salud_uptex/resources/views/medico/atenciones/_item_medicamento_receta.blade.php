{{-- item de medicamento en receta con selector dropdown --}}
<div class="mb-3">
    <label class="block text-xs font-medium text-gray-600 mb-1">Medicamento</label>
    @include('medico.atenciones._selector_medicamento', [
        'inputId'      => 'receta_' . $idx,
        'inputName'    => 'medicamentos[' . $idx . '][medicamento_id]',
        'placeholder'  => 'Seleccionar medicamento...',
        'medicamentos' => $medicamentos,
    ])
    <div id="campoOtro_receta_{{ $idx }}" class="hidden mt-2">
        <input type="text" name="medicamentos[{{ $idx }}][medicamento_otro]"
            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
            placeholder="Nombre del medicamento...">
    </div>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-3">
    <div>
        <label class="block text-xs font-medium text-gray-600 mb-1">Dosis prescrita</label>
        <input type="text" name="medicamentos[{{ $idx }}][dosis_prescrita]"
            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
            placeholder="Ej: 1 tableta">
    </div>
    <div>
        <label class="block text-xs font-medium text-gray-600 mb-1">Frecuencia</label>
        <input type="text" name="medicamentos[{{ $idx }}][frecuencia_dosis]"
            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
            placeholder="Ej: Cada 8 horas">
    </div>
    <div>
        <label class="block text-xs font-medium text-gray-600 mb-1">Via</label>
        <select name="medicamentos[{{ $idx }}][via_administracion]"
            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 bg-white">
            <option value="">Seleccionar...</option>
            <option>Oral</option><option>Topica</option><option>Intramuscular</option>
            <option>Intravenosa</option><option>Sublingual</option><option>Rectal</option>
            <option>Oftalmica</option><option>Nasal</option>
        </select>
    </div>
</div>
