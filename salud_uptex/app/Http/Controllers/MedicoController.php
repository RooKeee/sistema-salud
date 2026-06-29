<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Atencion;
use App\Models\Alumno;
use App\Models\Empleado;
use App\Models\Medicamento;
use App\Models\RecetaMedicamento;
use App\Traits\Loggable;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class MedicoController extends Controller
{
    use Loggable;

    public function dashboard()
    {
        $hoy             = Carbon::today();
        $atencionesMes   = Atencion::whereMonth('fecha', $hoy->month)->whereYear('fecha', $hoy->year)->count();
        $atencionesHoy   = Atencion::whereDate('fecha', $hoy)->count();
        $conReceta       = Atencion::whereMonth('fecha', $hoy->month)->whereYear('fecha', $hoy->year)->where('genera_receta', true)->count();
        $conJustificante = Atencion::whereMonth('fecha', $hoy->month)->whereYear('fecha', $hoy->year)->where('es_justificante', true)->count();

        return view('medico.dashboard', compact('atencionesMes', 'atencionesHoy', 'conReceta', 'conJustificante'));
    }

    public function buscarPaciente(Request $request)
    {
        $query = trim($request->get('q', ''));

        if (strlen($query) < 2) return response()->json([]);

        $alumnos = Alumno::where(function($q) use ($query) {
                $q->where('matricula', 'like', "%$query%")
                  ->orWhere('nombre_completo', 'like', "%$query%");
            })
            ->limit(8)->get()
            ->map(fn($a) => [
                'id'    => $a->id,
                'type'  => 'App\\Models\\Alumno',
                'label' => $a->nombre_completo,
                'sub'   => 'Alumno · ' . $a->matricula . ' · ' . $a->carrera,
            ]);

        $empleados = Empleado::where(function($q) use ($query) {
                $q->where('num_empleado', 'like', "%$query%")
                  ->orWhere('nombre_completo', 'like', "%$query%");
            })
            ->limit(8)->get()
            ->map(fn($e) => [
                'id'    => $e->id,
                'type'  => 'App\\Models\\Empleado',
                'label' => $e->nombre_completo,
                'sub'   => 'Empleado · ' . $e->num_empleado . ' · ' . $e->area_departamento,
            ]);

        return response()->json($alumnos->merge($empleados)->values());
    }

    public function index(Request $request)
    {
        $query = Atencion::with(['usuario', 'paciente'])->orderBy('fecha', 'desc')->orderBy('id', 'desc');

        // obtener todos y filtrar en php para evitar bug polimórfico
        $todas = $query->get();

        if ($request->filled('buscar')) {
            $buscar = $this->sinAcentos(strtolower(trim($request->buscar)));
            $todas = $todas->filter(function($a) use ($buscar) {
                $p      = $a->paciente;
                $nombre = $this->sinAcentos(strtolower($p->nombre_completo ?? ''));
                $mat    = strtolower($p->matricula ?? '');
                $emp    = strtolower($p->num_empleado ?? '');
                $motivo = $this->sinAcentos(strtolower($a->motivo ?? ''));
                return str_contains($nombre, $buscar) || str_contains($mat, $buscar)
                    || str_contains($emp, $buscar) || str_contains($motivo, $buscar);
            })->values();
        }

        if ($request->filled('tipo')) {
            $tipo = $request->tipo;
            $todas = $todas->filter(function($a) use ($tipo) {
                if ($tipo === 'receta')      return $a->genera_receta;
                if ($tipo === 'justificante') return $a->es_justificante;
                if ($tipo === 'consulta')    return !$a->genera_receta && !$a->es_justificante;
                return true;
            })->values();
        }

        // convertir a paginator manual
        $pagina   = $request->get('page', 1);
        $porPagina = 20;
        $atenciones = new \Illuminate\Pagination\LengthAwarePaginator(
            $todas->forPage($pagina, $porPagina),
            $todas->count(),
            $porPagina,
            $pagina,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('medico.atenciones.index', compact('atenciones'));
    }

    public function nueva()
    {
        $medicamentos = Medicamento::where('activo', true)->orderBy('nombre')->get();
        return view('medico.atenciones.nueva', compact('medicamentos'));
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

            $pacienteId   = $paciente->id;
            $pacienteType = get_class($paciente);
        } else {
            $request->validate([
                'paciente_id'   => 'required|integer',
                'paciente_type' => 'required|string',
            ], [
                'paciente_id.required' => 'Debes seleccionar un paciente.',
            ]);

            $pacienteId   = $request->paciente_id;
            $pacienteType = $request->paciente_type;
        }

        $rules = [
            'motivo'        => 'nullable|string|max:500',
            'observaciones' => 'nullable|string|max:1000',
        ];

        if ($request->boolean('genera_receta')) {
            $rules['diagnostico'] = 'required|string|max:500';
            $rules['edad']        = 'required|integer|min:1|max:120';
            $rules['sexo']        = 'required|in:M,F';
        }

        $request->validate($rules);

        if ($request->boolean('es_justificante')) {
            $limite = $this->verificarLimiteJustificantes($pacienteType, $pacienteId);
            if (!$limite['puede']) {
                return redirect()->back()
                    ->with('error', "El paciente ya tiene 3 justificantes en este parcial ({$limite['parcial']}).")
                    ->withInput();
            }
        }

        $medicamentoBasicoId = null;
        $tratamientoBasico   = $request->tratamiento_basico;

        if ($request->medicamento_basico_id === 'otro') {
            $nombreOtro        = trim($request->medicamento_basico_otro ?? '');
            $tratamientoBasico = $nombreOtro
                ? $nombreOtro . ($tratamientoBasico ? ' - ' . $tratamientoBasico : '')
                : $tratamientoBasico;
        } elseif ($request->filled('medicamento_basico_id')) {
            $medicamentoBasicoId = $request->medicamento_basico_id;
        }

        $atencion = Atencion::create([
            'paciente_type'          => $pacienteType,
            'paciente_id'            => $pacienteId,
            'usuario_id'             => session('usuario_id'),
            'fecha'                  => now(),
            'motivo'                 => $request->motivo,
            'tratamiento_basico'     => $tratamientoBasico,
            'medicamento_basico_id'  => $medicamentoBasicoId,
            'observaciones'          => $request->observaciones,
            'es_subsecuente'         => $request->boolean('es_subsecuente'),
            'es_justificante'        => $request->boolean('es_justificante'),
            'genera_receta'          => $request->boolean('genera_receta'),
            'diagnostico'            => $request->genera_receta ? $request->diagnostico : null,
            'edad'                   => $request->genera_receta ? $request->edad : null,
            'sexo'                   => $request->genera_receta ? $request->sexo : null,
            'peso'                   => $request->peso,
            'talla'                  => $request->talla,
            'fc'                     => $request->fc,
            'ta'                     => $request->ta,
            'temperatura'            => $request->temperatura,
            'sato2'                  => $request->sato2,
            'indicaciones_generales' => $request->indicaciones_generales,
        ]);

        if ($request->boolean('genera_receta') && $request->filled('medicamentos')) {
            foreach ($request->medicamentos as $orden => $med) {
                if (empty($med['medicamento_id']) && empty($med['medicamento_otro'])) continue;
                $medId = (!empty($med['medicamento_id']) && $med['medicamento_id'] !== 'otro') ? $med['medicamento_id'] : null;
                if (!$medId && empty($med['medicamento_otro'])) continue;
                RecetaMedicamento::create([
                    'atencion_id'        => $atencion->id,
                    'medicamento_id'     => $medId,
                    'orden'              => $orden + 1,
                    'dosis_prescrita'    => $med['dosis_prescrita'] ?? null,
                    'frecuencia_dosis'   => $med['frecuencia_dosis'] ?? null,
                    'via_administracion' => $med['via_administracion'] ?? null,
                ]);
            }
        }

        $tipo = $request->boolean('genera_receta') ? 'con receta' : ($request->boolean('es_justificante') ? 'justificante' : 'consulta general');
        $this->log("Registró atención médica ($tipo)", 'Atenciones médicas');

        return redirect()->route('medico.atenciones.ver', $atencion->id)
            ->with('success', 'Atencion registrada correctamente.');
    }

    public function ver($id)
    {
        $atencion = Atencion::with(['usuario', 'medicamentos.medicamento', 'medicamentoBasico'])->findOrFail($id);
        return view('medico.atenciones.ver', compact('atencion'));
    }

    public function editar($id)
    {
        $atencion     = Atencion::with('medicamentos.medicamento')->findOrFail($id);
        $medicamentos = Medicamento::where('activo', true)->orderBy('nombre')->get();
        return view('medico.atenciones.editar', compact('atencion', 'medicamentos'));
    }

    public function actualizar(Request $request, $id)
    {
        $atencion = Atencion::findOrFail($id);

        $rules = [
            'motivo'        => 'nullable|string|max:500',
            'observaciones' => 'nullable|string|max:1000',
        ];

        if ($request->boolean('genera_receta')) {
            $rules['diagnostico'] = 'required|string|max:500';
            $rules['edad']        = 'required|integer|min:1|max:120';
            $rules['sexo']        = 'required|in:M,F';
        }

        $request->validate($rules);

        $medicamentoBasicoId = null;
        $tratamientoBasico   = $request->tratamiento_basico;

        if ($request->medicamento_basico_id === 'otro') {
            $nombreOtro        = trim($request->medicamento_basico_otro ?? '');
            $tratamientoBasico = $nombreOtro
                ? $nombreOtro . ($tratamientoBasico ? ' - ' . $tratamientoBasico : '')
                : $tratamientoBasico;
        } elseif ($request->filled('medicamento_basico_id')) {
            $medicamentoBasicoId = $request->medicamento_basico_id;
        }

        $atencion->update([
            'motivo'                 => $request->motivo,
            'tratamiento_basico'     => $tratamientoBasico,
            'medicamento_basico_id'  => $medicamentoBasicoId,
            'observaciones'          => $request->observaciones,
            'es_subsecuente'         => $request->boolean('es_subsecuente'),
            'es_justificante'        => $request->boolean('es_justificante'),
            'genera_receta'          => $request->boolean('genera_receta'),
            'diagnostico'            => $request->genera_receta ? $request->diagnostico : null,
            'edad'                   => $request->genera_receta ? $request->edad : null,
            'sexo'                   => $request->genera_receta ? $request->sexo : null,
            'peso'                   => $request->peso,
            'talla'                  => $request->talla,
            'fc'                     => $request->fc,
            'ta'                     => $request->ta,
            'temperatura'            => $request->temperatura,
            'sato2'                  => $request->sato2,
            'indicaciones_generales' => $request->indicaciones_generales,
        ]);

        $atencion->medicamentos()->delete();
        if ($request->boolean('genera_receta') && $request->filled('medicamentos')) {
            foreach ($request->medicamentos as $orden => $med) {
                $medId = (!empty($med['medicamento_id']) && $med['medicamento_id'] !== 'otro') ? $med['medicamento_id'] : null;
                if (!$medId && empty($med['medicamento_otro'])) continue;
                RecetaMedicamento::create([
                    'atencion_id'        => $atencion->id,
                    'medicamento_id'     => $medId,
                    'orden'              => $orden + 1,
                    'dosis_prescrita'    => $med['dosis_prescrita'] ?? null,
                    'frecuencia_dosis'   => $med['frecuencia_dosis'] ?? null,
                    'via_administracion' => $med['via_administracion'] ?? null,
                ]);
            }
        }

        $this->log("Editó atención médica #$id", 'Atenciones médicas');

        return redirect()->route('medico.atenciones.ver', $atencion->id)
            ->with('success', 'Atencion actualizada correctamente.');
    }

    public function eliminar($id)
    {
        $atencion = Atencion::findOrFail($id);
        $atencion->medicamentos()->delete();
        $atencion->delete();

        $this->log("Eliminó atención médica #$id", 'Atenciones médicas');

        return redirect()->route('medico.atenciones')
            ->with('success', 'Atencion eliminada correctamente.');
    }

    public function generarRecetaPdf($id)
    {
        $atencion = Atencion::with(['medicamentos.medicamento', 'medicamentoBasico'])->findOrFail($id);

        if (!$atencion->genera_receta) {
            return redirect()->back()->with('error', 'Esta atencion no tiene receta medica.');
        }

        $paciente     = $atencion->paciente;
        $medicamentos = $atencion->medicamentos()->with('medicamento')->orderBy('orden')->get();

        $pdf = Pdf::loadView('medico.pdf.receta', compact('atencion', 'paciente', 'medicamentos'))
            ->setPaper('letter', 'portrait')
            ->setOptions([
                'defaultFont'             => 'Arial',
                'isRemoteEnabled'         => false,
                'isHtml5ParserEnabled'    => true,
                'isFontSubsettingEnabled' => true,
            ]);

        $this->log("Generó receta PDF para atención #$id", 'Recetas PDF');

        $nombreArchivo = 'receta_' . ($paciente->matricula ?? $paciente->num_empleado ?? $id) . '_' . now()->format('Ymd') . '.pdf';

        return $pdf->stream($nombreArchivo);
    }

    private function sinAcentos(string $texto): string
    {
        return strtr($texto, [
            'á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u',
            'à'=>'a','è'=>'e','ì'=>'i','ò'=>'o','ù'=>'u',
            'ä'=>'a','ë'=>'e','ï'=>'i','ö'=>'o','ü'=>'u',
            'ñ'=>'n','ç'=>'c',
        ]);
    }

    private function verificarLimiteJustificantes($type, $id)
    {
        $mes   = now()->month;
        $anio  = now()->year;

        $parciales = [
            1 => [1, 2], 2 => [3, 4],  3 => [5, 6],
            4 => [7, 8], 5 => [9, 10], 6 => [11, 12],
        ];

        $parcialActual = null;
        $mesesParcial  = [];

        foreach ($parciales as $num => $meses) {
            if (in_array($mes, $meses)) {
                $parcialActual = $num;
                $mesesParcial  = $meses;
                break;
            }
        }

        $count = Atencion::where('paciente_type', $type)
            ->where('paciente_id', $id)
            ->where('es_justificante', true)
            ->whereYear('fecha', $anio)
            ->whereIn(DB::raw('MONTH(fecha)'), $mesesParcial)
            ->count();

        return [
            'puede'   => $count < 3,
            'actual'  => $count,
            'parcial' => "Parcial $parcialActual",
        ];
    }
}
