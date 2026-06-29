{{--
    selector de medicamento tipo dropdown con busqueda interna
    parametros:
    - inputId: identificador unico del selector
    - inputName: nombre del campo hidden para el formulario
    - placeholder: texto del boton cuando no hay seleccion
    - medicamentos: coleccion de medicamentos activos
--}}

<div class="relative">
    <input type="hidden" name="{{ $inputName }}" id="hiddenMedId_{{ $inputId }}">

    {{-- boton que abre el dropdown --}}
    <button type="button" id="btnSelector_{{ $inputId }}"
        onclick="abrirSelector('{{ $inputId }}')"
        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm text-left flex items-center justify-between bg-white hover:border-blue-400 transition-colors text-gray-400">
        <span id="displayMed_{{ $inputId }}">{{ $placeholder }}</span>
        <i class="fas fa-chevron-down text-xs"></i>
    </button>

    {{-- dropdown con busqueda interna y lista completa --}}
    <div id="dropdown_{{ $inputId }}" class="hidden absolute z-20 w-full bg-white border border-gray-200 rounded-lg shadow-lg mt-1">

        {{-- campo de busqueda dentro del dropdown --}}
        <div class="p-2 border-b border-gray-100 sticky top-0 bg-white">
            <input type="text" id="busquedaInterna_{{ $inputId }}"
                placeholder="Buscar en la lista..."
                oninput="filtrarMeds('{{ $inputId }}', this.value)"
                class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-blue-400">
        </div>

        {{-- lista de medicamentos --}}
        <div id="listaMeds_{{ $inputId }}" class="max-h-52 overflow-y-auto">

            @foreach($medicamentos as $med)
            @php
                $label = $med->nombre . ($med->gramaje ? ' ' . $med->gramaje : '') . ($med->presentacion ? ' · ' . $med->presentacion : '');
                $labelCorto = $med->nombre . ($med->gramaje ? ' ' . $med->gramaje : '');
            @endphp
            <div class="med-item px-4 py-2.5 hover:bg-blue-50 cursor-pointer text-sm text-gray-700 border-b border-gray-50 last:border-0 transition-colors"
                data-label="{{ $label }}"
                onclick="seleccionarMedDropdown('{{ $inputId }}', {{ $med->id }}, '{{ $labelCorto }}')">
                <span class="font-medium">{{ $med->nombre }}</span>
                @if($med->gramaje)
                    <span class="text-gray-500"> {{ $med->gramaje }}</span>
                @endif
                @if($med->presentacion)
                    <span class="text-gray-400 text-xs"> · {{ $med->presentacion }}</span>
                @endif
            </div>
            @endforeach

            {{-- opcion otro siempre al final --}}
            <div class="med-item px-4 py-2.5 hover:bg-yellow-50 cursor-pointer text-sm font-medium text-yellow-700 border-t border-gray-200 transition-colors sticky bottom-0 bg-white"
                data-label="otro"
                onclick="seleccionarMedDropdown('{{ $inputId }}', 'otro', 'Otro')">
                Otro
            </div>

        </div>
    </div>
</div>
