<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Atencion;
use App\Models\ConsultaNutricional;
use App\Models\PlanificacionFamiliar;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class HistorialGeneralController extends Controller
{
    // lista principal con filtros
    public function index(Request $request)
    {
        $rol = session('usuario_rol');

        $registros = $this->obtenerRegistros($request);
        $citas     = $this->obtenerCitas($request);

        return view('historial.index', compact('registros', 'citas', 'rol'));
    }

    // genera pdf segun periodo y filtros activos
    public function generarPdf(Request $request, string $periodo)
    {
        $registros = $this->obtenerRegistrosPorPeriodo($periodo, $request);
        $titulo    = $this->tituloPeriodo($periodo);
        $fecha     = Carbon::now()->format('d/m/Y H:i');

        $filtrosActivos = [];
        if ($request->filled('tipo'))    $filtrosActivos[] = 'Tipo: ' . $this->labelTipo($request->tipo);
        if ($request->filled('atendio')) $filtrosActivos[] = 'Atendió: ' . ucfirst($request->atendio);
        if ($request->filled('desde'))   $filtrosActivos[] = 'Desde: ' . Carbon::parse($request->desde)->format('d/m/Y');
        if ($request->filled('hasta'))   $filtrosActivos[] = 'Hasta: ' . Carbon::parse($request->hasta)->format('d/m/Y');
        $filtrosTexto = implode(' | ', $filtrosActivos);

        $pdf = Pdf::loadView('historial.pdf', compact('registros', 'titulo', 'fecha', 'filtrosTexto'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('historial_' . $periodo . '_' . Carbon::now()->format('Ymd') . '.pdf');
    }

    // elimina registros segun periodo (solo doctora)
    public function borrar(Request $request, string $periodo)
    {
        if (session('usuario_rol') !== 'doctora') {
            abort(403);
        }

        $desde = $this->fechaDesde($periodo);

        // guardar snapshot antes de borrar
        $this->guardarSnapshot($periodo, $desde);

        if ($desde === null) {
            Atencion::query()->delete();
            ConsultaNutricional::query()->delete();
            PlanificacionFamiliar::query()->delete();
        } else {
            Atencion::where('fecha', '>=', $desde)->delete();
            ConsultaNutricional::where('fecha', '>=', $desde)->delete();
            PlanificacionFamiliar::where('fecha', '>=', $desde)->delete();
        }

        return redirect()->route('historial.index')
            ->with('success', 'Registros eliminados. Estadísticas históricas conservadas.');
    }

    // guarda un snapshot de estadisticas antes de borrar
    private function guardarSnapshot(string $periodo, ?Carbon $desde): void
    {
        $hasta = Carbon::now()->endOfDay();
        $anio  = Carbon::now()->year;

        if ($desde === null) {
            $mesInicio = 1;
            $mesFin    = 12;
        } else {
            $mesInicio = $desde->month;
            $mesFin    = $hasta->month;
        }

        $rango = $desde ? [$desde, $hasta] : [Carbon::create($anio, 1, 1), Carbon::create($anio, 12, 31)];

        $porMes = array_fill(0, 12, 0);
        Atencion::whereYear('fecha', $anio)
            ->selectRaw('MONTH(fecha) as mes, COUNT(*) as total')
            ->groupBy('mes')->get()
            ->each(function($r) use (&$porMes) { $porMes[$r->mes - 1] = $r->total; });

        $nutriMes = array_fill(0, 12, 0);
        ConsultaNutricional::whereYear('fecha', $anio)
            ->selectRaw('MONTH(fecha) as mes, COUNT(*) as total')
            ->groupBy('mes')->get()
            ->each(function($r) use (&$nutriMes) { $nutriMes[$r->mes - 1] = $r->total; });

        $datos = [
            'total_atenciones' => Atencion::whereBetween('fecha', $rango)->count(),
            'con_receta'       => Atencion::whereBetween('fecha', $rango)->where('genera_receta', true)->count(),
            'justificantes'    => Atencion::whereBetween('fecha', $rango)->where('es_justificante', true)->count(),
            'planificacion'    => PlanificacionFamiliar::whereBetween('fecha', $rango)->count(),
            'nutricionales'    => ConsultaNutricional::whereBetween('fecha', $rango)->count(),
            'por_mes'          => $porMes,
            'nutri_mes'        => $nutriMes,
            'plan_metodos'     => PlanificacionFamiliar::whereBetween('fecha', $rango)
                ->selectRaw('metodo_anticonceptivo, COUNT(*) as total')
                ->groupBy('metodo_anticonceptivo')->get()
                ->pluck('total', 'metodo_anticonceptivo')->toArray(),
        ];

        DB::table('estadisticas_historicas')->insert([
            'anio'        => $anio,
            'periodo'     => $periodo,
            'mes_inicio'  => $mesInicio,
            'mes_fin'     => $mesFin,
            'datos'       => json_encode($datos),
            'borrado_por' => session('usuario_nombre'),
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);
    }

    // -------------------------------------------------------
    // metodos privados
    // -------------------------------------------------------

    private function obtenerRegistros(Request $request)
    {
        $tipo    = $request->get('tipo', '');
        $termino = $request->filled('paciente') ? trim($request->paciente) : null;

        $incluirAtenciones    = in_array($tipo, ['', 'consulta', 'receta']);
        $incluirNutricional   = in_array($tipo, ['', 'nutricional']);
        $incluirPlanificacion = in_array($tipo, ['', 'planificacion']);

        $atenciones = collect();
        if ($incluirAtenciones) {
            $atenciones = Atencion::with(['paciente', 'usuario'])
                ->when($tipo === 'receta',   fn($q) => $q->where('genera_receta', true))
                ->when($tipo === 'consulta', fn($q) => $q->where('genera_receta', false))
                ->when($request->filled('atendio'), fn($q) => $q->whereHas('usuario', fn($u) => $u->where('rol', $request->atendio)))
                ->when($request->filled('desde'), fn($q) => $q->whereDate('fecha', '>=', $request->desde))
                ->when($request->filled('hasta'), fn($q) => $q->whereDate('fecha', '<=', $request->hasta))
                ->get()
                ->when($termino, fn($col) => $col->filter(function($a) use ($termino) {
                    $p = $a->paciente;
                    if (!$p) return false;
                    $t      = $this->sinAcentos(strtolower(trim($termino)));
                    $nombre = $this->sinAcentos(strtolower($p->nombre_completo ?? ''));
                    $mat    = strtolower($p->matricula ?? '');
                    $emp    = strtolower($p->num_empleado ?? '');
                    return str_contains($nombre, $t) || str_contains($mat, $t) || str_contains($emp, $t);
                }))
                ->map(fn($a) => [
                    'fecha'     => $a->fecha ?? $a->created_at,
                    'tipo'      => $a->genera_receta ? 'Receta médica' : 'Consulta general',
                    'paciente'  => optional($a->paciente)->nombre_completo ?? '-',
                    'matricula' => optional($a->paciente)->matricula ?? optional($a->paciente)->num_empleado ?? '-',
                    'atendio'   => optional($a->usuario)->rol ? ucfirst(optional($a->usuario)->rol) : '-',
                    'detalle'   => $a->motivo ?? '-',
                ]);
        }

        $nutricionales = collect();
        if ($incluirNutricional) {
            $nutricionales = ConsultaNutricional::with(['paciente', 'usuario'])
                ->when($request->filled('atendio'), fn($q) => $q->whereHas('usuario', fn($u) => $u->where('rol', $request->atendio)))
                ->when($request->filled('desde'), fn($q) => $q->whereDate('fecha', '>=', $request->desde))
                ->when($request->filled('hasta'), fn($q) => $q->whereDate('fecha', '<=', $request->hasta))
                ->get()
                ->when($termino, fn($col) => $col->filter(function($c) use ($termino) {
                    $p = $c->paciente;
                    if (!$p) return false;
                    $nombre = strtolower(optional($p)->nombre_completo ?? '');
                    $id     = strtolower(optional($p)->matricula ?? optional($p)->num_empleado ?? '');
                    $t      = strtolower($termino);
                    return str_contains($nombre, $t) || str_contains($id, $t);
                }))
                ->map(fn($c) => [
                    'fecha'     => $c->fecha ?? $c->created_at,
                    'tipo'      => 'Consulta nutricional',
                    'paciente'  => optional($c->paciente)->nombre_completo ?? '-',
                    'matricula' => optional($c->paciente)->matricula ?? optional($c->paciente)->num_empleado ?? '-',
                    'atendio'   => optional($c->usuario)->rol ? ucfirst(optional($c->usuario)->rol) : '-',
                    'detalle'   => $c->motivo ?? '-',
                ]);
        }

        $planificaciones = collect();
        if ($incluirPlanificacion) {
            $planificaciones = PlanificacionFamiliar::with(['paciente', 'usuario'])
                ->when($request->filled('atendio'), fn($q) => $q->whereHas('usuario', fn($u) => $u->where('rol', $request->atendio)))
                ->when($request->filled('desde'), fn($q) => $q->whereDate('fecha', '>=', $request->desde))
                ->when($request->filled('hasta'), fn($q) => $q->whereDate('fecha', '<=', $request->hasta))
                ->get()
                ->when($termino, fn($col) => $col->filter(function($p) use ($termino) {
                    $pac = $p->paciente;
                    if (!$pac) return false;
                    $nombre = strtolower(optional($pac)->nombre_completo ?? '');
                    $id     = strtolower(optional($pac)->matricula ?? optional($pac)->num_empleado ?? '');
                    $t      = strtolower($termino);
                    return str_contains($nombre, $t) || str_contains($id, $t);
                }))
                ->map(fn($p) => [
                    'fecha'     => $p->fecha ?? $p->created_at,
                    'tipo'      => 'Planificación familiar',
                    'paciente'  => optional($p->paciente)->nombre_completo ?? '-',
                    'matricula' => optional($p->paciente)->matricula ?? optional($p->paciente)->num_empleado ?? '-',
                    'atendio'   => optional($p->usuario)->rol ? ucfirst(optional($p->usuario)->rol) : '-',
                    'detalle'   => $p->metodo_anticonceptivo ?? '-',
                ]);
        }

        return $atenciones->concat($nutricionales)->concat($planificaciones)
            ->sortByDesc('fecha')->values();
    }

    private function obtenerCitas(Request $request)
    {
        return collect();
    }

    private function obtenerRegistrosPorPeriodo(string $periodo, Request $request)
    {
        $desde = $this->fechaDesde($periodo);
        $tipo  = $request->get('tipo', '');

        $incluirAtenciones    = in_array($tipo, ['', 'consulta', 'receta']);
        $incluirNutricional   = in_array($tipo, ['', 'nutricional']);
        $incluirPlanificacion = in_array($tipo, ['', 'planificacion']);

        $atenciones = collect();
        if ($incluirAtenciones) {
            $atenciones = Atencion::with(['paciente', 'usuario'])
                ->when($desde, fn($q) => $q->where('fecha', '>=', $desde))
                ->when($tipo === 'receta',   fn($q) => $q->where('genera_receta', true))
                ->when($tipo === 'consulta', fn($q) => $q->where('genera_receta', false))
                ->when($request->filled('atendio'), fn($q) => $q->whereHas('usuario', fn($u) => $u->where('rol', $request->atendio)))
                ->when($request->filled('desde'),   fn($q) => $q->whereDate('fecha', '>=', $request->desde))
                ->when($request->filled('hasta'),   fn($q) => $q->whereDate('fecha', '<=', $request->hasta))
                ->get()
                ->map(fn($a) => [
                    'fecha'     => Carbon::parse($a->fecha ?? $a->created_at)->format('d/m/Y H:i'),
                    'tipo'      => $a->genera_receta ? 'Receta médica' : 'Consulta general',
                    'matricula' => optional($a->paciente)->matricula ?? optional($a->paciente)->num_empleado ?? '-',
                    'paciente'  => optional($a->paciente)->nombre_completo ?? '-',
                    'atendio'   => optional($a->usuario)->rol ? ucfirst(optional($a->usuario)->rol) : '-',
                    'detalle'   => $a->motivo ?? '-',
                ]);
        }

        $nutricionales = collect();
        if ($incluirNutricional) {
            $nutricionales = ConsultaNutricional::with(['paciente', 'usuario'])
                ->when($desde, fn($q) => $q->where('fecha', '>=', $desde))
                ->when($request->filled('atendio'), fn($q) => $q->whereHas('usuario', fn($u) => $u->where('rol', $request->atendio)))
                ->when($request->filled('desde'),   fn($q) => $q->whereDate('fecha', '>=', $request->desde))
                ->when($request->filled('hasta'),   fn($q) => $q->whereDate('fecha', '<=', $request->hasta))
                ->get()
                ->map(fn($c) => [
                    'fecha'     => Carbon::parse($c->fecha ?? $c->created_at)->format('d/m/Y H:i'),
                    'tipo'      => 'Consulta nutricional',
                    'matricula' => optional($c->paciente)->matricula ?? optional($c->paciente)->num_empleado ?? '-',
                    'paciente'  => optional($c->paciente)->nombre_completo ?? '-',
                    'atendio'   => optional($c->usuario)->rol ? ucfirst(optional($c->usuario)->rol) : '-',
                    'detalle'   => $c->motivo ?? '-',
                ]);
        }

        $planificaciones = collect();
        if ($incluirPlanificacion) {
            $planificaciones = PlanificacionFamiliar::with(['paciente', 'usuario'])
                ->when($desde, fn($q) => $q->where('fecha', '>=', $desde))
                ->when($request->filled('atendio'), fn($q) => $q->whereHas('usuario', fn($u) => $u->where('rol', $request->atendio)))
                ->when($request->filled('desde'),   fn($q) => $q->whereDate('fecha', '>=', $request->desde))
                ->when($request->filled('hasta'),   fn($q) => $q->whereDate('fecha', '<=', $request->hasta))
                ->get()
                ->map(fn($p) => [
                    'fecha'     => Carbon::parse($p->fecha ?? $p->created_at)->format('d/m/Y H:i'),
                    'tipo'      => 'Planificación familiar',
                    'matricula' => optional($p->paciente)->matricula ?? optional($p->paciente)->num_empleado ?? '-',
                    'paciente'  => optional($p->paciente)->nombre_completo ?? '-',
                    'atendio'   => optional($p->usuario)->rol ? ucfirst(optional($p->usuario)->rol) : '-',
                    'detalle'   => $p->metodo_anticonceptivo ?? '-',
                ]);
        }

        return $atenciones->concat($nutricionales)->concat($planificaciones)
            ->sortByDesc('fecha')->values();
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

    private function fechaDesde(string $periodo): ?Carbon
    {
        return match ($periodo) {
            'mensual'       => Carbon::now()->startOfMonth(),
            'bimestral'     => Carbon::now()->subMonths(2)->startOfDay(),
            'cuatrimestral' => Carbon::now()->subMonths(4)->startOfDay(),
            default         => null,
        };
    }

    private function tituloPeriodo(string $periodo): string
    {
        return match ($periodo) {
            'mensual'       => 'Mensual — ' . Carbon::now()->translatedFormat('F Y'),
            'bimestral'     => 'Bimestral — últimos 2 meses',
            'cuatrimestral' => 'Cuatrimestral — últimos 4 meses',
            default         => 'General — todos los registros',
        };
    }

    private function labelTipo(string $tipo): string
    {
        return match ($tipo) {
            'consulta'      => 'Consulta general',
            'nutricional'   => 'Consulta nutricional',
            'planificacion' => 'Planificación familiar',
            'receta'        => 'Receta médica',
            default         => 'Todos',
        };
    }
}
