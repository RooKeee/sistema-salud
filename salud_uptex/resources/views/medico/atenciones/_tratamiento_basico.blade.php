{{-- tratamiento basico: selector + opcion otro --}}
<div>
    <label class="block text-sm font-medium text-gray-700 mb-2">
        Tratamiento basico
        <span class="text-gray-400 font-normal text-xs ml-1">(medicamento dado sin receta)</span>
    </label>

    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200 space-y-3">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Medicamento</label>
                <select name="medicamento_basico_id" id="selectMedBasico"
                    onchange="toggleMedOtro(this)"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                    <option value="">Sin medicamento</option>
                    @foreach($medicamentos as $med)
                    <option value="{{ $med->id }}" {{ old('medicamento_basico_id') == $med->id ? 'selected' : '' }}>
                        {{ $med->nombre }}
                        @if($med->gramaje) {{ $med->gramaje }} @endif
                        @if($med->presentacion) · {{ $med->presentacion }} @endif
                    </option>
                    @endforeach
                    <option value="otro" {{ old('medicamento_basico_id') == 'otro' ? 'selected' : '' }}>
                        ✏️ Otro (escribir manualmente)
                    </option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Indicacion / dosis</label>
                <input type="text" name="tratamiento_basico"
                    value="{{ old('tratamiento_basico') }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Ej: 1 tableta cada 8 horas por 5 dias">
            </div>
        </div>

        {{-- campo visible solo si selecciona Otro --}}
        <div id="campoMedOtro" class="{{ old('medicamento_basico_id') == 'otro' ? '' : 'hidden' }}">
            <label class="block text-xs font-medium text-gray-600 mb-1">Nombre del medicamento</label>
            <input type="text" name="medicamento_basico_otro"
                value="{{ old('medicamento_basico_otro') }}"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Escribe el nombre del medicamento...">
        </div>

    </div>
</div>
