<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ConsultaNutricional;
use App\Models\PacienteNutricion;
use App\Models\Alumno;
use App\Models\Empleado;
use App\Traits\Loggable;
use Illuminate\Support\Facades\Storage;

class NutricionController extends Controller
{
    use Loggable;

    public function dashboard()
    {
        $hoy          = now();
        $consultasMes = ConsultaNutricional::whereMonth('fecha', $hoy->month)->whereYear('fecha', $hoy->year)->count();
        $consultasHoy = ConsultaNutricional::whereDate('fecha', today())->count();
        $conPlan      = \App\Models\PacienteNutricion::whereNotNull('plan_pdf')->count();

        return view('nutricion.dashboard', compact('consultasMes', 'consultasHoy', 'conPlan'));
    }

    public function consultas(Request $request)
    {
        $query = ConsultaNutricional::with(['usuario', 'paciente'])->orderBy('fecha', 'desc');

        if ($request->filled('fecha_desde')) {
            $query->whereDate('fecha', '>=', $request->fecha_desde);
        }
        if ($request->filled('fecha_hasta')) {
            $query->whereDate('fecha', '<=', $request->fecha_hasta);
        }

        $todas = $query->get();

        if ($request->filled('buscar')) {
            $buscar = $this->sinAcentos(strtolower(trim($request->buscar)));
            $todas = $todas->filter(function($c) use ($buscar) {
                $p      = $c->paciente;
                $nombre = $this->sinAcentos(strtolower($p->nombre_completo ?? ''));
                $mat    = strtolower($p->matricula ?? '');
                $emp    = strtolower($p->num_empleado ?? '');
                return str_contains($nombre, $buscar) || str_contains($mat, $buscar) || str_contains($emp, $buscar);
            })->values();
        }

        $pagina = $request->get('page', 1);
        $por    = 20;
        $consultas = new \Illuminate\Pagination\LengthAwarePaginator(
            $todas->forPage($pagina, $por),
            $todas->count(),
            $por,
            $pagina,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('nutricion.consultas.index', compact('consultas'));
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

    public function nueva()
    {
        return view('nutricion.consultas.nueva');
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
                if ($matricula && \App\Models\Alumno::where('matricula', $matricula)->exists()) {
                    return redirect()->back()
                        ->with('error', 'Ya existe un alumno con esa matrícula. Búscalo directamente en el buscador de pacientes.')
                        ->withInput();
                }
                $paciente = \App\Models\Alumno::create([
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
                $paciente = \App\Models\Empleado::create([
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
            'paciente_id'   => 'required|integer',
            'paciente_type' => 'required|string',
            'peso'          => 'required|numeric|min:1|max:300',
            'talla'         => 'required|numeric|min:50|max:250',
            'motivo'        => 'nullable|string|max:500',
            'observaciones' => 'nullable|string|max:1000',
            'grasa_corporal'=> 'nullable|numeric',
            'musculo'       => 'nullable|numeric',
        ]);

        $peso  = $request->peso;
        $talla = $request->talla / 100;
        $imc   = round($peso / ($talla * $talla), 2);

        $consulta = ConsultaNutricional::create([
            'paciente_type'         => $request->paciente_type,
            'paciente_id'           => $request->paciente_id,
            'usuario_id'            => session('usuario_id'),
            'fecha'                 => now(),
            'motivo'                => $request->motivo,
            'es_subsecuente'        => $request->boolean('es_subsecuente'),
            'peso'                  => $peso,
            'talla'                 => $request->talla,
            'imc'                   => $imc,
            'grasa_corporal'        => $request->grasa_corporal,
            'musculo'               => $request->musculo,
            'composicion_corporal'  => $request->composicion_corporal,
            'observaciones'         => $request->observaciones,
        ]);

        $this->log('Registró consulta nutricional', 'Nutrición');

        return redirect()->route('nutricion.consultas.ver', $consulta->id)
            ->with('success', 'Consulta registrada correctamente.');
    }

    public function ver($id)
    {
        $consulta = ConsultaNutricional::with(['usuario', 'paciente'])->findOrFail($id);
        return view('nutricion.consultas.ver', compact('consulta'));
    }

    public function editar($id)
    {
        $consulta = ConsultaNutricional::findOrFail($id);
        return view('nutricion.consultas.editar', compact('consulta'));
    }

    public function actualizar(Request $request, $id)
    {
        $consulta = ConsultaNutricional::findOrFail($id);

        $request->validate([
            'peso'          => 'required|numeric|min:1|max:300',
            'talla'         => 'required|numeric|min:50|max:250',
            'motivo'        => 'nullable|string|max:500',
            'observaciones' => 'nullable|string|max:1000',
            'grasa_corporal'=> 'nullable|numeric',
            'musculo'       => 'nullable|numeric',
        ]);

        $peso  = $request->peso;
        $talla = $request->talla / 100;
        $imc   = round($peso / ($talla * $talla), 2);

        $consulta->update([
            'motivo'               => $request->motivo,
            'es_subsecuente'       => $request->boolean('es_subsecuente'),
            'peso'                 => $peso,
            'talla'                => $request->talla,
            'imc'                  => $imc,
            'grasa_corporal'       => $request->grasa_corporal,
            'musculo'              => $request->musculo,
            'composicion_corporal' => $request->composicion_corporal,
            'observaciones'        => $request->observaciones,
        ]);

        $this->log("Editó consulta nutricional #$id", 'Nutrición');

        return redirect()->route('nutricion.consultas.ver', $consulta->id)
            ->with('success', 'Consulta actualizada correctamente.');
    }

    public function eliminar($id)
    {
        ConsultaNutricional::findOrFail($id)->delete();
        $this->log("Eliminó consulta nutricional #$id", 'Nutrición');

        return redirect()->route('nutricion.consultas')
            ->with('success', 'Consulta eliminada correctamente.');
    }

    public function verPlan($id)
    {
        $consulta = ConsultaNutricional::findOrFail($id);
        if (!$consulta->plan_nutricional_pdf) {
            return redirect()->back()->with('error', 'No hay plan nutricional.');
        }
        $ruta = Storage::disk('public')->path($consulta->plan_nutricional_pdf);
        return response()->file($ruta, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $consulta->plan_nutricional_nombre . '"',
        ]);
    }

    public function eliminarPlan($id)
    {
        $consulta = ConsultaNutricional::findOrFail($id);
        if ($consulta->plan_nutricional_pdf) {
            Storage::disk('public')->delete($consulta->plan_nutricional_pdf);
        }
        $consulta->update(['plan_nutricional_pdf' => null, 'plan_nutricional_nombre' => null]);
        $this->log("Eliminó plan nutricional de consulta #$id", 'Nutrición');

        return redirect()->route('nutricion.consultas.ver', $id)
            ->with('success', 'Plan nutricional eliminado.');
    }
}