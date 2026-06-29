@extends('layouts.app')

@section('titulo', 'Nuevo medicamento')
@section('subtitulo', 'Agregar al catálogo')

@section('contenido')

@php
$presentaciones = [
    'Tabletas', 'Cápsulas', 'Efervescente', 'Sobres', 'Crema', 'Gel', 'Inyectable',
    'Jarabe', 'Jarabe pediátrico', 'Suspensión', 'Suspensión oral', 'Suspensión inhalada',
    'Gotas', 'Gotas oftálmicas', 'Spray nasal', 'Inhalador',
];

$presentacionesLiquidas = [
    'Jarabe', 'Jarabe pediátrico', 'Suspensión', 'Suspensión oral',
    'Suspensión inhalada', 'Gotas', 'Gotas oftálmicas', 'Spray nasal',
];
@endphp

<div class="max-w-xl mx-auto">
<form action="{{ route('medicamentos.guardar') }}" method="POST">
@csrf

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Nombre de patente <span class="text-red-500">*</span>
        </label>
        <input type="text" name="nombre" value="{{ old('nombre') }}" required
            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nombre') border-red-400 @enderror"
            placeholder="Ej: Tempra, Advil, Bactrim...">
        @error('nombre')
            <p class="text-red-500 text-xs mt-1 flex items-center gap-1">
                <i class="fas fa-circle-exclamation"></i> {{ $message }}
            </p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Genérico</label>
        <input type="text" name="generico" value="{{ old('generico') }}"
            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="Ej: Paracetamol, Ibuprofeno...">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Presentación <span class="text-red-500">*</span>
        </label>
        <select name="presentacion" id="presentacion" required
            onchange="toggleMililitros()"
            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
            <option value="">Seleccionar...</option>
            @foreach($presentaciones as $p)
            <option value="{{ $p }}" {{ old('presentacion') == $p ? 'selected' : '' }}>{{ $p }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Gramaje / Concentración</label>
        <input type="text" name="gramaje" value="{{ old('gramaje') }}"
            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="Ej: 500 mg, 100 mg/5 ml, 1%">
    </div>

    {{-- mililitros solo para presentaciones liquidas --}}
    <div id="campoMililitros" class="hidden">
        <label class="block text-sm font-medium text-gray-700 mb-1">Mililitros (ml)</label>
        <input type="number" name="mililitros" value="{{ old('mililitros') }}" min="1" step="0.1"
            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="Ej: 120, 60, 30">
        <p class="text-xs text-gray-400 mt-1">Contenido del frasco en mililitros</p>
    </div>

</div>

<div class="flex gap-3 mt-5">
    <button type="submit"
        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl text-sm transition-colors flex items-center justify-center gap-2">
        <i class="fas fa-save"></i>
        Guardar medicamento
    </button>
    <a href="{{ route('medicamentos.index') }}"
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
const presentacionesLiquidas = @json($presentacionesLiquidas);

function toggleMililitros() {
    const presentacion = document.getElementById('presentacion').value;
    const campo        = document.getElementById('campoMililitros');
    const esLiquida    = presentacionesLiquidas.includes(presentacion);
    campo.classList.toggle('hidden', !esLiquida);
    if (!esLiquida) {
        campo.querySelector('input').value = '';
    }
}

document.addEventListener('DOMContentLoaded', toggleMililitros);
</script>
@endpush
