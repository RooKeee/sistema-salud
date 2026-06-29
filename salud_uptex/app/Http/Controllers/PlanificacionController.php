<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PlanificacionFamiliar;
use App\Models\Alumno;
use App\Models\Empleado;
use App\Traits\Loggable;

class PlanificacionController extends Controller
{
    use Loggable;

    public function index(Request $request)
    {
        $query = PlanificacionFamiliar::with(['usuario', 'paciente'])->orderBy('fecha', 'desc');

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->where(function($q) use ($buscar) {
                $q->whereHasMorph('paciente', [Alumno::class, Empleado::class], fn($p) => $p->where('nombre_completo', 'like', "%$buscar%"))
                  ->orWhere('metodo_anticonceptivo', 'like', "%$buscar%");
            });
        }

        $registros = $query->paginate(20);
        return view('planificacion.index', compact('registros'));
    }

    public function nueva()
    {
        return view('planificacion.nueva');
    }

    public function guardar(Request $request)
    {
        $pacienteManual = $request->filled('paciente_manual_nombre');

        if ($pacienteManual) {
            $request->validate([
                'paciente_manual_nombre' => 'required|string|max:150',
                'paciente_manual_tipo'   => 'required|in:alumno,empleado',
            ]);

            if ($request->paciente_manual_tipo === 'alumno') {
                $matricula = $request->paciente_manual_matricula;
                if ($matricula && Alumno::where('matricula', $matricula)->exists()) {
                    return redirect()->back()
                        ->with('error', 'Ya existe un alumno con esa matrícula. Búscalo directamente en el buscador de pacientes.')
                        ->withInput();
                }
                $paciente = Alumno::create([
                    'matricula'            => $matricula ?: 'TEMP-' . time(),
                    'nombre_completo'      => ucwords(strtolower($request->paciente_manual_nombre)),
                    'correo_institucional' => 'temporal.' . time() . '@uptex.edu.mx',
                    'carrera'              => 'Por asignar',
                    'activo'               => false,
                ]);
            } else {
                $numEmpleado = $request->paciente_manual_num_empleado;
                if ($numEmpleado && Empleado::where('num_empleado', $numEmpleado)->exists()) {
                    return redirect()->back()
                        ->with('error', 'Ya existe un empleado con ese número. Búscalo directamente en el buscador de pacientes.')
                        ->withInput();
                }
                $paciente = Empleado::create([
                    'num_empleado'         => $numEmpleado ?: 'TEMP-' . time(),
                    'nombre_completo'      => ucwords(strtolower($request->paciente_manual_nombre)),
                    'correo_institucional' => 'temporal.' . time() . '@uptex.edu.mx',
                    'tipo_empleado'        => 'administrativo',
                    'area_departamento'    => 'Por asignar',
                    'activo'               => false,
                ]);
            }

            $request->merge([
                'paciente_id'   => $paciente->id,
                'paciente_type' => get_class($paciente),
            ]);
        }

        $request->validate([
            'paciente_id'           => 'required|integer',
            'paciente_type'         => 'required|string',
            'metodo_anticonceptivo' => 'required|string',
            'cantidad'              => 'nullable|integer|min:1',
            'observaciones'         => 'nullable|string|max:1000',
        ]);

        $registro = PlanificacionFamiliar::create([
            'paciente_type'         => $request->paciente_type,
            'paciente_id'           => $request->paciente_id,
            'usuario_id'            => session('usuario_id'),
            'fecha'                 => now(),
            'metodo_anticonceptivo' => $request->metodo_anticonceptivo,
            'cantidad'              => $request->cantidad,
            'es_subsecuente'        => $request->boolean('es_subsecuente'),
            'observaciones'         => $request->observaciones,
        ]);

        $this->log("Registró planificación familiar ({$request->metodo_anticonceptivo})", 'Planificación familiar');

        return redirect()->route('planificacion.ver', $registro->id)
            ->with('success', 'Registro guardado correctamente.');
    }

    public function ver($id)
    {
        $registro = PlanificacionFamiliar::with(['usuario', 'paciente'])->findOrFail($id);
        return view('planificacion.ver', compact('registro'));
    }

    public function editar($id)
    {
        $registro = PlanificacionFamiliar::findOrFail($id);
        return view('planificacion.editar', compact('registro'));
    }

    public function actualizar(Request $request, $id)
    {
        $registro = PlanificacionFamiliar::findOrFail($id);

        $request->validate([
            'metodo_anticonceptivo' => 'required|string',
            'cantidad'              => 'nullable|integer|min:1',
            'observaciones'         => 'nullable|string|max:1000',
        ]);

        $registro->update([
            'metodo_anticonceptivo' => $request->metodo_anticonceptivo,
            'cantidad'              => $request->cantidad,
            'es_subsecuente'        => $request->boolean('es_subsecuente'),
            'observaciones'         => $request->observaciones,
        ]);

        $this->log("Editó planificación familiar #$id", 'Planificación familiar');

        return redirect()->route('planificacion.ver', $registro->id)
            ->with('success', 'Registro actualizado correctamente.');
    }

    public function eliminar($id)
    {
        PlanificacionFamiliar::findOrFail($id)->delete();
        $this->log("Eliminó planificación familiar #$id", 'Planificación familiar');

        return redirect()->route('planificacion.index')
            ->with('success', 'Registro eliminado correctamente.');
    }
}
