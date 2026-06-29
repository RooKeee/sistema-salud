<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PacienteNutricion;
use App\Models\ConsultaNutricional;
use App\Models\Cita;
use App\Models\Alumno;
use App\Models\Empleado;
use App\Traits\Loggable;
use Illuminate\Support\Facades\Storage;

class PacienteNutricionController extends Controller
{
    use Loggable;

    public function index(Request $request)
    {
        $query = PacienteNutricion::with(['usuario'])->orderBy('nombre_completo');

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->where(function($q) use ($buscar) {
                $q->where('nombre_completo', 'like', "%$buscar%")
                  ->orWhere('matricula_o_num', 'like', "%$buscar%");
            });
        }

        $pacientes = $query->paginate(20);
        return view('nutricion.pacientes.index', compact('pacientes'));
    }

    public function crear()
    {
        return view('nutricion.pacientes.crear');
    }

    public function guardar(Request $request)
    {
        $request->validate([
            'nombre_completo'      => 'required|string|max:150',
            'tipo_paciente'        => 'required|in:alumno,empleado',
            'matricula_o_num'      => 'nullable|string|max:50',
            'objetivo_nutricional' => 'nullable|string|max:300',
            'alergias'             => 'nullable|string|max:300',
            'tipo_dieta'           => 'nullable|string|max:100',
            'notas'                => 'nullable|string|max:1000',
            'plan_pdf'             => 'nullable|file|mimes:pdf|max:5120',
        ]);

        $planPdf    = null;
        $planNombre = null;
        if ($request->hasFile('plan_pdf')) {
            $archivo    = $request->file('plan_pdf');
            $planNombre = $archivo->getClientOriginalName();
            $planPdf    = $archivo->store('planes_nutricionales', 'public');
        }

        $pacienteType = null;
        $pacienteId   = null;

        if ($request->filled('paciente_manual_nombre')) {
            if ($request->paciente_manual_tipo === 'alumno') {
                $matricula = $request->paciente_manual_matricula;
                if ($matricula && \App\Models\Alumno::where('matricula', $matricula)->exists()) {
                    return redirect()->back()
                        ->with('error', 'Ya existe un alumno con esa matrícula. Búscalo directamente en el buscador de pacientes.')
                        ->withInput();
                }
                $pacienteObj = \App\Models\Alumno::create([
                    'matricula'            => $matricula ?: 'TEMP-' . time(),
                    'nombre_completo'      => ucwords(strtolower($request->paciente_manual_nombre)),
                    'correo_institucional' => 'temporal.' . time() . '@uptex.edu.mx',
                    'carrera'              => 'Por asignar',
                    'activo'               => false,
                ]);
            } else {
                $numEmpleado = $request->paciente_manual_num_empleado;
                if ($numEmpleado && \App\Models\Empleado::where('num_empleado', $numEmpleado)->exists()) {
                    return redirect()->back()
                        ->with('error', 'Ya existe un empleado con ese número. Búscalo directamente en el buscador de pacientes.')
                        ->withInput();
                }
                $pacienteObj = \App\Models\Empleado::create([
                    'num_empleado'         => $numEmpleado ?: 'TEMP-' . time(),
                    'nombre_completo'      => ucwords(strtolower($request->paciente_manual_nombre)),
                    'correo_institucional' => 'temporal.' . time() . '@uptex.edu.mx',
                    'tipo_empleado'        => 'administrativo',
                    'area_departamento'    => 'Por asignar',
                    'activo'               => false,
                ]);
            }
            $pacienteType = get_class($pacienteObj);
            $pacienteId   = $pacienteObj->id;
        } elseif ($request->filled('paciente_id') && $request->filled('paciente_type')) {
            $pacienteType = $request->paciente_type;
            $pacienteId   = $request->paciente_id;
        }

        PacienteNutricion::create([
            'paciente_type'        => $pacienteType,
            'paciente_id'          => $pacienteId,
            'usuario_id'           => session('usuario_id'),
            'nombre_completo'      => ucwords(strtolower($request->nombre_completo)),
            'matricula_o_num'      => $request->matricula_o_num,
            'tipo_paciente'        => $request->tipo_paciente,
            'objetivo_nutricional' => $request->objetivo_nutricional,
            'alergias'             => $request->alergias,
            'tipo_dieta'           => $request->tipo_dieta,
            'notas'                => $request->notas,
            'plan_pdf'             => $planPdf,
            'plan_nombre'          => $planNombre,
        ]);

        $this->log("Creó perfil de paciente nutricional: {$request->nombre_completo}", 'Pacientes nutrición');

        return redirect()->route('nutricion.pacientes.index')
            ->with('success', 'Perfil del paciente creado correctamente.');
    }

    public function ver($id)
    {
        $paciente  = PacienteNutricion::with(['usuario'])->findOrFail($id);

        $consultas = ConsultaNutricional::with(['usuario'])
            ->where('paciente_type', PacienteNutricion::class)
            ->where('paciente_id', $id)
            ->orderBy('fecha', 'desc')
            ->get();

        $citas = Cita::where('paciente_type', PacienteNutricion::class)
            ->where('paciente_id', $id)
            ->where('tipo_cita', 'nutricional')
            ->orderBy('fecha_hora', 'desc')
            ->get();

        $citasProximas = $citas->filter(fn($c) => \Carbon\Carbon::parse($c->fecha_hora)->isFuture());
        $citasPasadas  = $citas->filter(fn($c) => \Carbon\Carbon::parse($c->fecha_hora)->isPast());

        return view('nutricion.pacientes.ver', compact('paciente', 'consultas', 'citasProximas', 'citasPasadas'));
    }

    public function editar($id)
    {
        $paciente = PacienteNutricion::findOrFail($id);
        return view('nutricion.pacientes.editar', compact('paciente'));
    }

    public function actualizar(Request $request, $id)
    {
        $paciente = PacienteNutricion::findOrFail($id);

        $request->validate([
            'nombre_completo'      => 'required|string|max:150',
            'tipo_paciente'        => 'required|in:alumno,empleado',
            'matricula_o_num'      => 'nullable|string|max:50',
            'objetivo_nutricional' => 'nullable|string|max:300',
            'alergias'             => 'nullable|string|max:300',
            'tipo_dieta'           => 'nullable|string|max:100',
            'notas'                => 'nullable|string|max:1000',
            'plan_pdf'             => 'nullable|file|mimes:pdf|max:5120',
        ]);

        $planPdf    = $paciente->plan_pdf;
        $planNombre = $paciente->plan_nombre;
        if ($request->hasFile('plan_pdf')) {
            if ($planPdf) Storage::disk('public')->delete($planPdf);
            $archivo    = $request->file('plan_pdf');
            $planNombre = $archivo->getClientOriginalName();
            $planPdf    = $archivo->store('planes_nutricionales', 'public');
        }

        $paciente->update([
            'nombre_completo'      => ucwords(strtolower($request->nombre_completo)),
            'matricula_o_num'      => $request->matricula_o_num,
            'tipo_paciente'        => $request->tipo_paciente,
            'objetivo_nutricional' => $request->objetivo_nutricional,
            'alergias'             => $request->alergias,
            'tipo_dieta'           => $request->tipo_dieta,
            'notas'                => $request->notas,
            'plan_pdf'             => $planPdf,
            'plan_nombre'          => $planNombre,
        ]);

        $this->log("Editó perfil de paciente nutricional #{$id}", 'Pacientes nutrición');

        return redirect()->route('nutricion.pacientes.ver', $id)
            ->with('success', 'Perfil actualizado correctamente.');
    }

    public function eliminarPlan($id)
    {
        $paciente = PacienteNutricion::findOrFail($id);
        if ($paciente->plan_pdf) {
            Storage::disk('public')->delete($paciente->plan_pdf);
        }
        $paciente->update(['plan_pdf' => null, 'plan_nombre' => null]);
        $this->log("Eliminó plan nutricional del paciente #{$id}", 'Pacientes nutrición');

        return redirect()->route('nutricion.pacientes.ver', $id)
            ->with('success', 'Plan nutricional eliminado.');
    }

    public function verPlan($id)
    {
        $paciente = PacienteNutricion::findOrFail($id);
        if (!$paciente->plan_pdf) {
            return redirect()->back()->with('error', 'Este paciente no tiene plan nutricional.');
        }
        $ruta = Storage::disk('public')->path($paciente->plan_pdf);
        return response()->file($ruta, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $paciente->plan_nombre . '"',
        ]);
    }

    public function eliminar($id)
    {
        $paciente = PacienteNutricion::findOrFail($id);
        if ($paciente->plan_pdf) {
            Storage::disk('public')->delete($paciente->plan_pdf);
        }
        $nombre = $paciente->nombre_completo;
        $paciente->delete();
        $this->log("Eliminó perfil de paciente nutricional: $nombre", 'Pacientes nutrición');

        return redirect()->route('nutricion.pacientes.index')
            ->with('success', 'Perfil del paciente eliminado.');
    }
}
