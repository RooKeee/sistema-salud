{{-- item de medicamento para receta, idx es el indice del array --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-3">
    <div class="md:col-span-3">
        <label class="block text-xs font-medium text-gray-600 mb-1">Buscar medicamento</label>
        <div class="relative">
            <input type="text" id="buscadorMed_{{ $idx }}"
                placeholder="Escribe para buscar..."
                autocomplete="off"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 bg-white">
            <div id="resultadosMed_{{ $idx }}"
                class="hidden absolute z-10 w-full bg-white border border-gray-200 rounded-lg shadow-lg mt-1 max-h-48 overflow-y-auto">
            </div>
        </div>
        <div id="medSeleccionado_{{ $idx }}" class="hidden mt-2 bg-green-50 border border-green-200 rounded-lg px-3 py-2 flex items-center justify-between">
            <p id="medNombre_{{ $idx }}" class="text-sm font-medium text-green-800"></p>
            <button type="button" onclick="limpiarMed({{ $idx }})" class="text-green-400 hover:text-green-600 text-xs">
                <i class="fas fa-xmark"></i>
            </button>
        </div>
        <input type="hidden" name="medicamentos[{{ $idx }}][medicamento_id]" id="medId_{{ $idx }}">

        <label class="flex items-center gap-2 text-xs text-gray-500 mt-2 cursor-pointer">
            <input type="checkbox" id="chkOtroMed_{{ $idx }}" onchange="toggleOtroMed({{ $idx }})" class="w-3.5 h-3.5 rounded">
            No esta en el catalogo, escribirlo manualmente
        </label>
        <input type="text" id="otroMed_{{ $idx }}" name="medicamentos[{{ $idx }}][medicamento_otro]"
            class="hidden mt-2 w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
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
