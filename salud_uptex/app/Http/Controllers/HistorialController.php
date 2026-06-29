<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Atencion;
use App\Models\ConsultaNutricional;
use App\Models\PlanificacionFamiliar;
use App\Models\Cita;
use App\Models\Alumno;
use App\Models\Empleado;
use App\Models\Usuario;

class HistorialController extends Controller
{
    public function index(Request $request)
    {
        $rol = session('usuario_rol');

        $atenciones      = collect();
        $nutricionales   = collect();
        $planificaciones = collect();

        if (in_array($rol, ['doctora', 'enfermera'])) {
            $queryAt = Atencion::with(['usuario', 'paciente'])->orderBy('fecha', 'desc');
            if ($request->filled('usuario_id'))  $queryAt->where('usuario_id', $request->usuario_id);
            if ($request->filled('buscar'))      $queryAt->whereHasMorph('paciente', [Alumno::class, Empleado::class], fn($q) => $q->where('nombre_completo', 'like', '%' . $request->buscar . '%'));
            if ($request->filled('fecha_desde')) $queryAt->whereDate('fecha', '>=', $request->fecha_desde);
            if ($request->filled('fecha_hasta')) $queryAt->whereDate('fecha', '<=', $request->fecha_hasta);

            $atenciones = $queryAt->get()->map(fn($a) => [
                'id'           => $a->id,
                'tipo'         => $a->genera_receta ? 'Receta medica' : ($a->es_justificante ? 'Justificante' : 'Consulta general'),
                'tipo_key'     => 'atencion',
                'fecha'        => $a->fecha,
                'paciente'     => $a->paciente?->nombre_completo ?? 'Eliminado',
                'atendio'      => $a->usuario?->nombre ?? '-',
                'detalle'      => $a->motivo ?: '-',
                'rol'          => $a->usuario?->rol ?? '-',
                'url_ver'      => route('medico.atenciones.ver', $a->id),
                'url_editar'   => $rol === 'doctora' ? route('medico.atenciones.editar', $a->id) : null,
                'url_eliminar' => $rol === 'doctora' ? route('medico.atenciones.eliminar', $a->id) : null,
            ]);

            $queryPlan = PlanificacionFamiliar::with(['usuario', 'paciente'])->orderBy('fecha', 'desc');
            if ($request->filled('usuario_id'))  $queryPlan->where('usuario_id', $request->usuario_id);
            if ($request->filled('buscar'))      $queryPlan->whereHasMorph('paciente', [Alumno::class, Empleado::class], fn($q) => $q->where('nombre_completo', 'like', '%' . $request->buscar . '%'));
            if ($request->filled('fecha_desde')) $queryPlan->whereDate('fecha', '>=', $request->fecha_desde);
            if ($request->filled('fecha_hasta')) $queryPlan->whereDate('fecha', '<=', $request->fecha_hasta);

            $planificaciones = $queryPlan->get()->map(fn($p) => [
                'id'           => $p->id,
                'tipo'         => 'Planificacion familiar',
                'tipo_key'     => 'planificacion',
                'fecha'        => $p->fecha,
                'paciente'     => $p->paciente?->nombre_completo ?? 'Eliminado',
                'atendio'      => $p->usuario?->nombre ?? '-',
                'detalle'      => $p->metodo_anticonceptivo,
                'rol'          => $p->usuario?->rol ?? '-',
                'url_ver'      => route('planificacion.ver', $p->id),
                'url_editar'   => $rol === 'doctora' ? route('planificacion.editar', $p->id) : null,
                'url_eliminar' => $rol === 'doctora' ? route('planificacion.eliminar', $p->id) : null,
            ]);
        }

        if (in_array($rol, ['doctora', 'nutriologa'])) {
            $queryNut = ConsultaNutricional::with(['usuario', 'paciente'])->orderBy('fecha', 'desc');
            if ($request->filled('usuario_id'))  $queryNut->where('usuario_id', $request->usuario_id);
            if ($request->filled('buscar'))      $queryNut->whereHasMorph('paciente', [Alumno::class, Empleado::class], fn($q) => $q->where('nombre_completo', 'like', '%' . $request->buscar . '%'));
            if ($request->filled('fecha_desde')) $queryNut->whereDate('fecha', '>=', $request->fecha_desde);
            if ($request->filled('fecha_hasta')) $queryNut->whereDate('fecha', '<=', $request->fecha_hasta);

            $nutricionales = $queryNut->get()->map(fn($n) => [
                'id'           => $n->id,
                'tipo'         => 'Consulta nutricional',
                'tipo_key'     => 'nutricional',
                'fecha'        => $n->fecha,
                'paciente'     => $n->paciente?->nombre_completo ?? 'Eliminado',
                'atendio'      => $n->usuario?->nombre ?? '-',
                'detalle'      => $n->motivo ?: '-',
                'rol'          => 'nutriologa',
                'url_ver'      => route('nutricion.consultas.ver', $n->id),
                'url_editar'   => $rol === 'doctora' ? route('nutricion.consultas.editar', $n->id) : null,
                'url_eliminar' => $rol === 'doctora' ? route('nutricion.consultas.eliminar', $n->id) : null,
            ]);
        }

        $tipoFiltro = $request->get('tipo', 'todos');
        $registros  = collect();

        if ($tipoFiltro === 'todos' || $tipoFiltro === 'atencion')      $registros = $registros->concat($atenciones);
        if ($tipoFiltro === 'todos' || $tipoFiltro === 'nutricional')   $registros = $registros->concat($nutricionales);
        if ($tipoFiltro === 'todos' || $tipoFiltro === 'planificacion') $registros = $registros->concat($planificaciones);

        $registros = $registros->sortByDesc('fecha')->values();

        $queryCitas = Cita::with(['paciente', 'usuario'])->orderBy('fecha_hora', 'desc');

        if ($rol === 'enfermera') {
            $queryCitas->whereIn('tipo_cita', ['medica', 'planificacion_familiar']);
        } elseif ($rol === 'nutriologa') {
            $queryCitas->where('tipo_cita', 'nutricional');
        }

        if ($request->filled('buscar'))      $queryCitas->whereHasMorph('paciente', [Alumno::class, Empleado::class], fn($q) => $q->where('nombre_completo', 'like', '%' . $request->buscar . '%'));
        if ($request->filled('fecha_desde')) $queryCitas->whereDate('fecha_hora', '>=', $request->fecha_desde);
        if ($request->filled('fecha_hasta')) $queryCitas->whereDate('fecha_hora', '<=', $request->fecha_hasta);
        if ($request->filled('tipo_cita'))   $queryCitas->where('tipo_cita', $request->tipo_cita);

        $citas = $queryCitas->get()->map(fn($c) => [
            'id'          => $c->id,
            'tipo'        => match($c->tipo_cita) {
                'medica'                 => 'Cita medica',
                'planificacion_familiar' => 'Planificacion familiar',
                'nutricional'            => 'Cita nutricional',
                default                  => $c->tipo_cita,
            },
            'tipo_key'    => $c->tipo_cita,
            'fecha'       => $c->fecha_hora,
            'paciente'    => $c->paciente?->nombre_completo ?? 'Eliminado',
            'atendio'     => $c->usuario?->nombre ?? '-',
            'detalle'     => $c->motivo ?: '-',
            'subsecuente' => $c->es_subsecuente,
        ]);

        $usuarios = Usuario::where('activo', true)->where('rol', '!=', 'administrador')->orderBy('nombre')->get();

        return view('historial.index', compact('registros', 'citas', 'usuarios'));
    }
}
