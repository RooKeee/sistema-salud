@extends('layouts.app')

@section('titulo', 'Editar registro')
@section('subtitulo', 'Planificacion familiar')

@section('contenido')

@php $paciente = $registro->paciente; @endphp

<div class="max-w-2xl mx-auto">
<form action="{{ route('planificacion.actualizar', $registro->id) }}" method="POST">
@csrf @method('PUT')

{{-- paciente solo lectura --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-5">
    <h2 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
        <i class="fas fa-user text-purple-500"></i>
        Paciente
    </h2>
    <div class="bg-purple-50 border border-purple-200 rounded-lg px-4 py-3">
        <p class="font-semibold text-purple-800 text-sm">
            {{ $paciente ? $paciente->nombre_completo : 'Paciente eliminado' }}
        </p>
        @if($paciente)
        <p class="text-purple-600 text-xs mt-0.5">
            @if($paciente instanceof \App\Models\Alumno)
                Alumno · {{ $paciente->matricula }}
            @else
                Empleado · {{ $paciente->num_empleado }}
            @endif
        </p>
        @endif
    </div>
</div>

{{-- datos del registro --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-5">
    <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
        <i class="fas fa-shield-heart text-purple-500"></i>
        Datos del registro
    </h2>

    <div class="space-y-4">

        {{-- metodo anticonceptivo --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
                Metodo anticonceptivo <span class="text-red-500">*</span>
            </label>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                @foreach(['Inyeccion', 'Pildoras', 'Condones', 'Parche', 'Otro'] as $metodo)
                @php
                    $esOtro    = !in_array($registro->metodo_anticonceptivo, ['Inyeccion','Pildoras','Condones','Parche']);
                    $seleccion = old('metodo_anticonceptivo', $esOtro ? 'Otro' : $registro->metodo_anticonceptivo);
                @endphp
                <label class="flex items-center gap-2 p-3 border border-gray-200 rounded-lg cursor-pointer hover:border-purple-300 hover:bg-purple-50 transition-all text-sm">
                    <input type="radio" name="metodo_anticonceptivo" value="{{ $metodo }}"
                        {{ $seleccion == $metodo ? 'checked' : '' }}
                        onchange="toggleMetodoOtro('{{ $metodo }}')"
                        class="text-purple-600 flex-shrink-0">
                    {{ $metodo }}
                </label>
                @endforeach
            </div>

            {{-- campo texto si es Otro --}}
            <div id="campoMetodoOtro" class="{{ $esOtro ? '' : 'hidden' }} mt-3">
                <input type="text" name="metodo_otro"
                    value="{{ old('metodo_otro', $esOtro ? $registro->metodo_anticonceptivo : '') }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500"
                    placeholder="Escribe el metodo anticonceptivo...">
            </div>
        </div>

        {{-- cantidad --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Cantidad entregada</label>
            <input type="number" name="cantidad"
                value="{{ old('cantidad', $registro->cantidad) }}" min="1"
                class="w-full sm:w-32 border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500"
                placeholder="Ej: 3">
        </div>

        {{-- subsecuente --}}
        <label class="flex items-center gap-3 p-4 rounded-lg border border-gray-200 hover:border-purple-300 hover:bg-purple-50 cursor-pointer transition-all w-fit">
            <input type="checkbox" name="es_subsecuente" value="1"
                {{ old('es_subsecuente', $registro->es_subsecuente) ? 'checked' : '' }}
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
                placeholder="Observaciones adicionales...">{{ old('observaciones', $registro->observaciones) }}</textarea>
        </div>

    </div>
</div>

{{-- botones --}}
<div class="flex gap-3">
    <button type="submit"
        class="flex-1 bg-purple-600 hover:bg-purple-700 text-white font-semibold py-3 rounded-xl text-sm transition-colors flex items-center justify-center gap-2">
        <i class="fas fa-save"></i>
        Guardar cambios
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
function toggleMetodoOtro(valor) {
    document.getElementById('campoMetodoOtro').classList.toggle('hidden', valor !== 'Otro');
}
</script>
@endpush
