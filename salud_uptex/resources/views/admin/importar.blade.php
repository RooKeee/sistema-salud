@extends('layouts.app')

@section('titulo', 'Importar Excel')
@section('subtitulo', 'Cargar datos de alumnos y empleados')

@section('contenido')

{{-- contadores actuales --}}
<div class="grid grid-cols-2 gap-5 mb-6">
    <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100 flex items-center gap-4">
        <div class="bg-green-100 text-green-600 rounded-xl w-12 h-12 flex items-center justify-center">
            <i class="fas fa-graduation-cap"></i>
        </div>
        <div>
            <p class="text-sm text-gray-500">Alumnos en sistema</p>
            <p class="text-2xl font-bold text-gray-800">{{ $totalAlumnos }}</p>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100 flex items-center gap-4">
        <div class="bg-blue-100 text-blue-600 rounded-xl w-12 h-12 flex items-center justify-center">
            <i class="fas fa-briefcase"></i>
        </div>
        <div>
            <p class="text-sm text-gray-500">Empleados en sistema</p>
            <p class="text-2xl font-bold text-gray-800">{{ $totalEmpleados }}</p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    {{-- alumnos --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center gap-3 mb-5">
            <div class="bg-green-100 text-green-600 rounded-xl w-12 h-12 flex items-center justify-center">
                <i class="fas fa-graduation-cap text-lg"></i>
            </div>
            <div>
                <h2 class="font-bold text-gray-800">Alumnos</h2>
                <p class="text-xs text-gray-400">Actualizacion anual</p>
            </div>
        </div>

        <div class="bg-gray-50 rounded-lg p-4 mb-5 text-sm">
            <p class="font-medium text-gray-700 mb-2">Columnas requeridas:</p>
            <div class="space-y-1">
                @foreach(['matricula', 'nombre_completo', 'correo_institucional', 'carrera'] as $col)
                <div class="flex items-center gap-2 text-gray-600">
                    <i class="fas fa-check text-green-500 text-xs"></i>
                    <code class="bg-white px-2 py-0.5 rounded border text-xs">{{ $col }}</code>
                </div>
                @endforeach
            </div>
            <p class="text-xs text-gray-400 mt-2">Correo debe terminar en @uptex.edu.mx</p>
        </div>

        <form action="{{ route('admin.importar.alumnos') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Seleccionar archivo .xlsx</label>
                <input type="file" name="archivo" accept=".xlsx,.xls" required
                    class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100 cursor-pointer">
            </div>
            <button type="submit"
                class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2.5 rounded-lg text-sm transition-colors flex items-center justify-center gap-2">
                <i class="fas fa-upload"></i>
                Importar alumnos
            </button>
        </form>
    </div>

    {{-- empleados --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center gap-3 mb-5">
            <div class="bg-blue-100 text-blue-600 rounded-xl w-12 h-12 flex items-center justify-center">
                <i class="fas fa-briefcase text-lg"></i>
            </div>
            <div>
                <h2 class="font-bold text-gray-800">Empleados</h2>
                <p class="text-xs text-gray-400">Actualizar cuando haya cambios</p>
            </div>
        </div>

        <div class="bg-gray-50 rounded-lg p-4 mb-5 text-sm">
            <p class="font-medium text-gray-700 mb-2">Columnas requeridas:</p>
            <div class="space-y-1">
                @foreach(['num_empleado', 'nombre_completo', 'correo_institucional', 'tipo_empleado', 'area_departamento'] as $col)
                <div class="flex items-center gap-2 text-gray-600">
                    <i class="fas fa-check text-blue-500 text-xs"></i>
                    <code class="bg-white px-2 py-0.5 rounded border text-xs">{{ $col }}</code>
                    @if($col === 'tipo_empleado')
                        <span class="text-gray-400 text-xs">→ profesor / administrativo / directivo</span>
                    @endif
                </div>
                @endforeach
            </div>
            <p class="text-xs text-gray-400 mt-2">Correo debe terminar en @uptex.edu.mx</p>
        </div>

        <form action="{{ route('admin.importar.empleados') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Seleccionar archivo .xlsx</label>
                <input type="file" name="archivo" accept=".xlsx,.xls" required
                    class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
            </div>
            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg text-sm transition-colors flex items-center justify-center gap-2">
                <i class="fas fa-upload"></i>
                Importar empleados
            </button>
        </form>
    </div>

</div>

{{-- seccion bajas de alumnos --}}
<div class="mt-6 bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <div class="flex items-center gap-3 mb-5">
        <div class="bg-red-100 text-red-600 rounded-xl w-12 h-12 flex items-center justify-center">
            <i class="fas fa-user-minus text-lg"></i>
        </div>
        <div>
            <h2 class="font-bold text-gray-800">Dar de baja alumnos</h2>
            <p class="text-xs text-gray-400">Los registros médicos se conservan</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        {{-- baja individual por matricula --}}
        <div>
            <h3 class="text-sm font-medium text-gray-700 mb-3">Baja individual por matrícula</h3>
            <form action="{{ route('admin.alumnos.eliminar', 0) }}" method="POST" id="formBajaIndividual"
                onsubmit="return confirm('¿Dar de baja a este alumno? Sus registros médicos se conservarán.')">
                @csrf @method('DELETE')
                <div class="flex gap-2">
                    <input type="text" id="matriculaBaja" placeholder="Ej: 231610018"
                        class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                    <button type="button" onclick="buscarYDarBaja()"
                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                        <i class="fas fa-user-minus"></i>
                    </button>
                </div>
                <p id="resultadoBusqueda" class="text-xs text-gray-400 mt-2"></p>
            </form>
        </div>

        {{-- baja masiva por excel --}}
        <div>
            <h3 class="text-sm font-medium text-gray-700 mb-3">Baja masiva desde Excel</h3>
            <div class="bg-gray-50 rounded-lg p-3 mb-3 text-xs text-gray-500">
                El archivo debe tener una columna <code class="bg-white px-1 rounded border">matricula</code> con las matrículas a dar de baja.
            </div>
            <form action="{{ route('admin.importar.bajas') }}" method="POST" enctype="multipart/form-data"
                onsubmit="return confirm('¿Dar de baja a todos los alumnos del archivo?')">
                @csrf
                <div class="mb-3">
                    <input type="file" name="archivo" accept=".xlsx,.xls" required
                        class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100 cursor-pointer">
                </div>
                <button type="submit"
                    class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-2.5 rounded-lg text-sm transition-colors flex items-center justify-center gap-2">
                    <i class="fas fa-upload"></i>
                    Importar bajas
                </button>
            </form>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
function buscarYDarBaja() {
    const matricula = document.getElementById('matriculaBaja').value.trim();
    if (!matricula) { alert('Ingresa una matrícula.'); return; }

    fetch(`/medico/buscar-paciente?q=${encodeURIComponent(matricula)}`)
        .then(r => r.json())
        .then(data => {
            const alumno = data.find(p => p.type === 'App\Models\Alumno' && p.sub.includes(matricula));
            if (!alumno) {
                document.getElementById('resultadoBusqueda').textContent = 'No se encontró ningún alumno con esa matrícula.';
                return;
            }
            if (!confirm(`¿Dar de baja a ${alumno.label}? Sus registros médicos se conservarán.`)) return;

            const form = document.getElementById('formBajaIndividual');
            form.action = `/admin/alumnos/${alumno.id}`;
            form.onsubmit = null;
            form.submit();
        });
}
</script>
@endpush
