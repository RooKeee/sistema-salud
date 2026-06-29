@extends('layouts.app')

@section('titulo', 'Editar consulta')
@section('subtitulo', 'Consulta nutricional')

@section('contenido')

@php $paciente = $consulta->paciente; @endphp

<div class="max-w-3xl mx-auto">
<form action="{{ route('nutricion.consultas.actualizar', $consulta->id) }}" method="POST" enctype="multipart/form-data">
@csrf @method('PUT')

{{-- paciente solo lectura --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-5">
    <h2 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
        <i class="fas fa-user text-green-500"></i>
        Paciente
    </h2>
    <div class="bg-green-50 border border-green-200 rounded-lg px-4 py-3">
        <p class="font-semibold text-green-800 text-sm">{{ $paciente?->nombre_completo ?? 'Eliminado' }}</p>
        @if($paciente)
        <p class="text-green-600 text-xs mt-0.5">
            @if($paciente instanceof \App\Models\Alumno)
                Alumno · {{ $paciente->matricula }}
            @else
                Empleado · {{ $paciente->num_empleado }}
            @endif
        </p>
        @endif
    </div>
</div>

{{-- tipo --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-5">
    <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
        <i class="fas fa-list-check text-green-500"></i>
        Tipo de atención
    </h2>
    <label class="flex items-start gap-3 p-4 rounded-lg border border-gray-200 hover:border-green-300 hover:bg-green-50 cursor-pointer transition-all w-fit">
        <input type="checkbox" name="es_subsecuente" value="1"
            {{ old('es_subsecuente', $consulta->es_subsecuente) ? 'checked' : '' }}
            class="mt-0.5 w-4 h-4 text-green-600 rounded flex-shrink-0">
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
                placeholder="Describe el motivo de la consulta...">{{ old('motivo', $consulta->motivo) }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Observaciones</label>
            <textarea name="observaciones" rows="2"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                placeholder="Observaciones adicionales...">{{ old('observaciones', $consulta->observaciones) }}</textarea>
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
            <input type="number" name="peso" id="peso"
                value="{{ old('peso', $consulta->peso) }}"
                step="0.1" min="1" max="300" oninput="calcularImc()"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                placeholder="Ej: 65.5">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Talla (cm)</label>
            <input type="number" name="talla" id="talla"
                value="{{ old('talla', $consulta->talla) }}"
                step="0.1" min="50" max="250" oninput="calcularImc()"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                placeholder="Ej: 165">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">IMC</label>
            <div class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm bg-gray-50 flex items-center justify-between">
                <span id="imcValor" class="text-gray-500">{{ $consulta->imc ?? '-' }}</span>
                @if($consulta->imc)
                <span id="imcCategoria" class="text-xs px-2 py-0.5 rounded-full
                    @if($consulta->imc < 18.5) bg-blue-100 text-blue-700
                    @elseif($consulta->imc < 25) bg-green-100 text-green-700
                    @elseif($consulta->imc < 30) bg-yellow-100 text-yellow-700
                    @elseif($consulta->imc < 35) bg-orange-100 text-orange-700
                    @else bg-red-100 text-red-700 @endif">
                    {{ $consulta->categoriaImc() }}
                </span>
                @else
                <span id="imcCategoria" class="text-xs px-2 py-0.5 rounded-full"></span>
                @endif
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Grasa corporal (%)</label>
            <input type="number" name="grasa_corporal"
                value="{{ old('grasa_corporal', $consulta->grasa_corporal) }}"
                step="0.1" min="0" max="100"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                placeholder="Ej: 22.5">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Músculo (%)</label>
            <input type="number" name="musculo"
                value="{{ old('musculo', $consulta->musculo) }}"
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
        Guardar cambios
    </button>
    <a href="{{ route('nutricion.consultas.ver', $consulta->id) }}"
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

document.addEventListener('DOMContentLoaded', calcularImc);
</script>
@endpush
