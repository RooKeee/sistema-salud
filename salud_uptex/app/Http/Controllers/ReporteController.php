<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Atencion;
use App\Models\ConsultaNutricional;
use App\Models\PlanificacionFamiliar;
use App\Models\Usuario;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class ReporteController extends Controller
{
    public function estadisticas(Request $request)
    {
        $rol     = session('usuario_rol');
        $anio    = (int) $request->get('anio', now()->year);
        $periodo = $request->get('periodo', 'mes');

        $meses = ['Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'];

        if (in_array($rol, ['doctora', 'enfermera'])) {
            return $this->estadisticasMedicas($request, $rol, $anio, $periodo, $meses);
        }

        if ($rol === 'nutriologa') {
            return $this->estadisticasNutricion($request, $anio, $periodo, $meses);
        }

        return view('reportes.estadisticas', compact('meses', 'anio', 'periodo'));
    }

    public function exportarExcel(Request $request)
    {
        $secciones = $request->get('secciones', []);
        $periodo   = $request->get('periodo', 'mes');
        $anio      = (int) $request->get('anio', now()->year);

        [$desde, $hasta] = $this->rangoFechas($periodo, $anio, $request);
        $meses = ['Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'];

        $spreadsheet = new Spreadsheet();
        $spreadsheet->removeSheetByIndex(0);

        $colorAzul   = '1e40af';
        $colorBlanco = 'FFFFFF';

        $agregarHoja = function(string $titulo, array $encabezados, array $filas) use ($spreadsheet, $colorAzul, $colorBlanco) {
            $hoja = $spreadsheet->createSheet();
            $hoja->setTitle(mb_substr($titulo, 0, 31));
            $col = 'A';
            foreach ($encabezados as $enc) {
                $hoja->setCellValue($col . '1', $enc);
                $hoja->getStyle($col . '1')->applyFromArray([
                    'font'      => ['bold' => true, 'color' => ['rgb' => $colorBlanco]],
                    'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $colorAzul]],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);
                $hoja->getColumnDimension($col)->setAutoSize(true);
                $col++;
            }
            $fila = 2;
            foreach ($filas as $registro) {
                $col = 'A';
                foreach ($registro as $valor) {
                    $hoja->setCellValue($col . $fila, $valor);
                    $col++;
                }
                $fila++;
            }
        };

        if (in_array('atenciones_mes', $secciones)) {
            $porMes = array_fill(0, 12, 0);
            Atencion::whereYear('fecha', $anio)->selectRaw('MONTH(fecha) as mes, COUNT(*) as total')
                ->groupBy('mes')->get()
                ->each(function($r) use (&$porMes) { $porMes[$r->mes - 1] = $r->total; });
            $filas = [];
            foreach ($porMes as $i => $total) $filas[] = [$meses[$i], $total];
            $agregarHoja('Atenciones por mes', ['Mes', 'Total'], $filas);
        }

        if (in_array('distribucion_tipo', $secciones)) {
            $dist = [
                'Consulta general'       => Atencion::whereBetween('fecha', [$desde, $hasta])->where('genera_receta', false)->where('es_justificante', false)->count(),
                'Receta médica'          => Atencion::whereBetween('fecha', [$desde, $hasta])->where('genera_receta', true)->count(),
                'Justificante'           => Atencion::whereBetween('fecha', [$desde, $hasta])->where('es_justificante', true)->count(),
                'Planificación familiar' => PlanificacionFamiliar::whereBetween('fecha', [$desde, $hasta])->count(),
                'Consulta nutricional'   => ConsultaNutricional::whereBetween('fecha', [$desde, $hasta])->count(),
            ];
            $filas = [];
            foreach ($dist as $tipo => $total) $filas[] = [$tipo, $total];
            $agregarHoja('Distribución por tipo', ['Tipo', 'Total'], $filas);
        }

        if (in_array('por_usuario', $secciones)) {
            $usuarios = Usuario::whereIn('rol', ['doctora', 'enfermera'])->where('activo', true)->get();
            $filas = [];
            foreach ($usuarios as $u) {
                $filas[] = [$u->nombre, Atencion::whereBetween('fecha', [$desde, $hasta])->where('usuario_id', $u->id)->count()];
            }
            $agregarHoja('Por usuario', ['Usuario', 'Atenciones'], $filas);
        }

        if (in_array('planificacion', $secciones)) {
            $plan = PlanificacionFamiliar::whereBetween('fecha', [$desde, $hasta])
                ->selectRaw('metodo_anticonceptivo, COUNT(*) as total')
                ->groupBy('metodo_anticonceptivo')->get();
            $filas = [];
            foreach ($plan as $p) $filas[] = [$p->metodo_anticonceptivo, $p->total];
            $agregarHoja('Planificación familiar', ['Método', 'Total'], $filas);
        }

        if (in_array('nutri_mes', $secciones)) {
            $nutriMes = array_fill(0, 12, 0);
            ConsultaNutricional::whereYear('fecha', $anio)->selectRaw('MONTH(fecha) as mes, COUNT(*) as total')
                ->groupBy('mes')->get()
                ->each(function($r) use (&$nutriMes) { $nutriMes[$r->mes - 1] = $r->total; });
            $filas = [];
            foreach ($nutriMes as $i => $total) $filas[] = [$meses[$i], $total];
            $agregarHoja('Nutrición por mes', ['Mes', 'Total'], $filas);
        }

        if ($spreadsheet->getSheetCount() === 0) {
            $hoja = $spreadsheet->createSheet();
            $hoja->setTitle('Sin datos');
            $hoja->setCellValue('A1', 'No se seleccionó ninguna sección.');
        }

        $spreadsheet->setActiveSheetIndex(0);
        $nombre = 'estadisticas_' . $periodo . '_' . now()->format('Ymd') . '.xlsx';
        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(function() use ($writer) {
            $writer->save('php://output');
        }, $nombre, [
            'Content-Type'  => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    // -------------------------------------------------------
    // metodos privados
    // -------------------------------------------------------

    private function rangoFechas(string $periodo, int $anio, Request $request): array
    {
        switch ($periodo) {
            case 'mes':
                $mes = (int) $request->get('mes', now()->month);
                return [
                    Carbon::create($anio, $mes, 1)->startOfMonth(),
                    Carbon::create($anio, $mes, 1)->endOfMonth(),
                ];

            case 'bimestral':
                // bimestres: 1=ene-feb, 2=mar-abr, 3=may-jun, 4=jul-ago, 5=sep-oct, 6=nov-dic
                $bimestre    = (int) $request->get('bimestre', $this->bimestreActual());
                $mesInicio   = ($bimestre - 1) * 2 + 1;
                $mesFin      = $mesInicio + 1;
                return [
                    Carbon::create($anio, $mesInicio, 1)->startOfMonth(),
                    Carbon::create($anio, $mesFin, 1)->endOfMonth(),
                ];

            case 'cuatrimestral':
                // cuatrimestres: 1=ene-abr, 2=may-ago, 3=sep-dic
                $cuatrimestre = (int) $request->get('cuatrimestre', $this->cuatrimestreActual());
                $mesInicio    = ($cuatrimestre - 1) * 4 + 1;
                $mesFin       = $mesInicio + 3;
                return [
                    Carbon::create($anio, $mesInicio, 1)->startOfMonth(),
                    Carbon::create($anio, $mesFin, 1)->endOfMonth(),
                ];

            default:
                return [
                    Carbon::create($anio, 1, 1)->startOfDay(),
                    Carbon::create($anio, 12, 31)->endOfDay(),
                ];
        }
    }

    private function bimestreActual(): int
    {
        return (int) ceil(now()->month / 2);
    }

    private function cuatrimestreActual(): int
    {
        $mes = now()->month;
        if ($mes <= 4) return 1;
        if ($mes <= 8) return 2;
        return 3;
    }

    private function labelPeriodo(string $periodo, int $anio, Request $request): string
    {
        $mesesNombres = ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
        $bimestresNombres = ['Ene-Feb','Mar-Abr','May-Jun','Jul-Ago','Sep-Oct','Nov-Dic'];

        switch ($periodo) {
            case 'mes':
                $mes = (int) $request->get('mes', now()->month);
                return $mesesNombres[$mes - 1] . ' ' . $anio;
            case 'bimestral':
                $b = (int) $request->get('bimestre', $this->bimestreActual());
                return 'Bimestre ' . $b . ' (' . $bimestresNombres[$b - 1] . ') ' . $anio;
            case 'cuatrimestral':
                $c = (int) $request->get('cuatrimestre', $this->cuatrimestreActual());
                $nombres = ['1er cuatrimestre (Ene-Abr)', '2do cuatrimestre (May-Ago)', '3er cuatrimestre (Sep-Dic)'];
                return $nombres[$c - 1] . ' ' . $anio;
            default:
                return 'Año completo ' . $anio;
        }
    }

    private function estadisticasMedicas(Request $request, string $rol, int $anio, string $periodo, array $meses)
    {
        [$desde, $hasta] = $this->rangoFechas($periodo, $anio, $request);

        $usandoHistorico = false;
        $hayDatos        = $this->hayDatosEnVivo($desde, $hasta);

        $queryBase = Atencion::whereBetween('fecha', [$desde, $hasta]);
        if ($rol === 'enfermera') {
            $queryBase->where('usuario_id', session('usuario_id'));
        }

        if ($hayDatos) {
            $totalAtenciones = $queryBase->clone()->count();
            $conReceta       = $queryBase->clone()->where('genera_receta', true)->count();
            $justificantes   = $queryBase->clone()->where('es_justificante', true)->count();
            $subsecuentes    = $queryBase->clone()->where('es_subsecuente', true)->count();
            $consultaGeneral = $queryBase->clone()->where('genera_receta', false)->where('es_justificante', false)->count();

            $porMes = array_fill(0, 12, 0);
            Atencion::whereYear('fecha', $anio)
                ->when($rol === 'enfermera', fn($q) => $q->where('usuario_id', session('usuario_id')))
                ->selectRaw('MONTH(fecha) as mes, COUNT(*) as total')
                ->groupBy('mes')->get()
                ->each(function($r) use (&$porMes) { $porMes[$r->mes - 1] = $r->total; });

            $tiposAtencion = [
                'Consulta general'       => $queryBase->clone()->where('genera_receta', false)->where('es_justificante', false)->count(),
                'Receta médica'          => $queryBase->clone()->where('genera_receta', true)->count(),
                'Justificante'           => $queryBase->clone()->where('es_justificante', true)->count(),
                'Planificación familiar' => PlanificacionFamiliar::whereBetween('fecha', [$desde, $hasta])->count(),
                'Consulta nutricional'   => ConsultaNutricional::whereBetween('fecha', [$desde, $hasta])->count(),
            ];
        } else {
            // no hay datos en vivo, intentar con historico
            $historico = $this->obtenerHistorico($periodo, $anio, $request);
            if ($historico) {
                $usandoHistorico = true;
                $totalAtenciones = $historico['total_atenciones'] ?? 0;
                $conReceta       = 0;
                $justificantes   = 0;
                $subsecuentes    = 0;
                $consultaGeneral = $totalAtenciones;
                $porMes          = $historico['por_mes'] ?? array_fill(0, 12, 0);
                $tiposAtencion   = [
                    'Consulta general'       => $historico['total_atenciones'] ?? 0,
                    'Receta médica'          => 0,
                    'Justificante'           => 0,
                    'Planificación familiar' => $historico['planificacion'] ?? 0,
                    'Consulta nutricional'   => $historico['nutricionales'] ?? 0,
                ];
            } else {
                $totalAtenciones = 0;
                $conReceta       = 0;
                $justificantes   = 0;
                $subsecuentes    = 0;
                $consultaGeneral = 0;
                $porMes          = array_fill(0, 12, 0);
                $tiposAtencion   = [
                    'Consulta general'       => 0,
                    'Receta médica'          => 0,
                    'Justificante'           => 0,
                    'Planificación familiar' => 0,
                    'Consulta nutricional'   => 0,
                ];
            }
        }

        $labelPeriodo    = $this->labelPeriodo($periodo, $anio, $request);
        $anios           = range(now()->year, now()->year - 4);
        $mesActual       = (int) $request->get('mes', now()->month);
        $bimestreActual  = (int) $request->get('bimestre', $this->bimestreActual());
        $cuatrimActual   = (int) $request->get('cuatrimestre', $this->cuatrimestreActual());

        $datos = compact(
            'porMes', 'consultaGeneral', 'conReceta', 'justificantes',
            'subsecuentes', 'tiposAtencion', 'meses', 'anio', 'rol',
            'periodo', 'labelPeriodo', 'anios', 'totalAtenciones',
            'mesActual', 'bimestreActual', 'cuatrimActual', 'usandoHistorico'
        );

        if ($rol === 'doctora') {
            $usuarios   = Usuario::whereIn('rol', ['doctora', 'enfermera'])->where('activo', true)->get();
            $porUsuario = $usuarios->map(fn($u) => [
                'nombre' => $u->nombre,
                'total'  => Atencion::whereBetween('fecha', [$desde, $hasta])->where('usuario_id', $u->id)->count(),
            ]);

            if ($hayDatos) {
                $planMetodos = PlanificacionFamiliar::whereBetween('fecha', [$desde, $hasta])
                    ->selectRaw('metodo_anticonceptivo, COUNT(*) as total')
                    ->groupBy('metodo_anticonceptivo')->get()
                    ->pluck('total', 'metodo_anticonceptivo');

                $nutriMes = array_fill(0, 12, 0);
                ConsultaNutricional::whereYear('fecha', $anio)
                    ->selectRaw('MONTH(fecha) as mes, COUNT(*) as total')
                    ->groupBy('mes')->get()
                    ->each(function($r) use (&$nutriMes) { $nutriMes[$r->mes - 1] = $r->total; });

                $tiposNutri = [
                    'Primera vez (Orientación Nutricional)'  => ConsultaNutricional::whereBetween('fecha', [$desde, $hasta])->where('es_subsecuente', false)->count(),
                    'Subsecuente (Orientación Nutricional)'  => ConsultaNutricional::whereBetween('fecha', [$desde, $hasta])->where('es_subsecuente', true)->count(),
                    'Primera vez (Planificación familiar)'   => PlanificacionFamiliar::whereBetween('fecha', [$desde, $hasta])->where('es_subsecuente', false)->count(),
                    'Subsecuente (Planificación familiar)'   => PlanificacionFamiliar::whereBetween('fecha', [$desde, $hasta])->where('es_subsecuente', true)->count(),
                ];
                $totalNutri = ConsultaNutricional::whereBetween('fecha', [$desde, $hasta])->count();
                $totalPlan  = PlanificacionFamiliar::whereBetween('fecha', [$desde, $hasta])->count();
            } else {
                $historico   = $this->obtenerHistorico($periodo, $anio, $request);
                $planMetodos = collect($historico['plan_metodos'] ?? []);
                $nutriMes    = $historico['nutri_mes'] ?? array_fill(0, 12, 0);
                $tiposNutri  = [
                    'Primera vez (Orientación Nutricional)'  => 0,
                    'Subsecuente (Orientación Nutricional)'  => 0,
                    'Primera vez (Planificación familiar)'   => $historico['planificacion'] ?? 0,
                    'Subsecuente (Planificación familiar)'   => 0,
                ];
                $totalNutri = $historico['nutricionales'] ?? 0;
                $totalPlan  = $historico['planificacion'] ?? 0;
            }

            $datos = array_merge($datos, compact('porUsuario', 'planMetodos', 'nutriMes', 'tiposNutri', 'totalNutri', 'totalPlan'));
        }

        return view('reportes.estadisticas', $datos);
    }

    private function estadisticasNutricion(Request $request, int $anio, string $periodo, array $meses)
    {
        [$desde, $hasta] = $this->rangoFechas($periodo, $anio, $request);
        $usuarioId       = session('usuario_id');

        $porMes = array_fill(0, 12, 0);
        ConsultaNutricional::whereYear('fecha', $anio)->where('usuario_id', $usuarioId)
            ->selectRaw('MONTH(fecha) as mes, COUNT(*) as total')
            ->groupBy('mes')->get()
            ->each(function($r) use (&$porMes) { $porMes[$r->mes - 1] = $r->total; });

        $base         = ConsultaNutricional::whereBetween('fecha', [$desde, $hasta])->where('usuario_id', $usuarioId)->whereNotNull('imc');
        $imcNormal    = $base->clone()->whereBetween('imc', [18.5, 24.99])->count();
        $imcBajoPeso  = $base->clone()->where('imc', '<', 18.5)->count();
        $imcSobrepeso = $base->clone()->whereBetween('imc', [25, 29.99])->count();
        $imcObesidad  = $base->clone()->where('imc', '>=', 30)->count();

        $tiposNutri = [
            'Primera vez (Orientación Nutricional)'  => ConsultaNutricional::whereBetween('fecha', [$desde, $hasta])->where('usuario_id', $usuarioId)->where('es_subsecuente', false)->count(),
            'Subsecuente (Orientación Nutricional)'  => ConsultaNutricional::whereBetween('fecha', [$desde, $hasta])->where('usuario_id', $usuarioId)->where('es_subsecuente', true)->count(),
        ];

        $totalConsultas = ConsultaNutricional::whereBetween('fecha', [$desde, $hasta])->where('usuario_id', $usuarioId)->count();
        $consultasHoy   = ConsultaNutricional::whereDate('fecha', today())->where('usuario_id', $usuarioId)->count();
        $anios          = range(now()->year, now()->year - 4);
        $labelPeriodo   = $this->labelPeriodo($periodo, $anio, $request);
        $mesActual      = (int) $request->get('mes', now()->month);
        $bimestreActual = (int) $request->get('bimestre', $this->bimestreActual());
        $cuatrimActual  = (int) $request->get('cuatrimestre', $this->cuatrimestreActual());
        $rol            = 'nutriologa';

        return view('reportes.estadisticas', compact(
            'porMes', 'meses', 'anio', 'anios', 'periodo', 'labelPeriodo', 'rol',
            'imcNormal', 'imcBajoPeso', 'imcSobrepeso', 'imcObesidad',
            'tiposNutri', 'totalConsultas', 'consultasHoy',
            'mesActual', 'bimestreActual', 'cuatrimActual'
        ));
    }


    // busca snapshot historico si no hay datos en vivo
    private function obtenerHistorico(string $periodo, int $anio, Request $request): ?array
    {
        [$desde, $hasta] = $this->rangoFechas($periodo, $anio, $request);
        $label = $this->labelPeriodo($periodo, $anio, $request);

        $snapshot = DB::table('estadisticas_historicas')
            ->where('periodo', $label)
            ->orderByDesc('created_at')
            ->first();

        if (!$snapshot) {
            $snapshot = DB::table('estadisticas_historicas')
                ->orderByDesc('created_at')
                ->first();
        }

        if (!$snapshot) return null;

        return [
            'totalAtenciones'             => $snapshot->total_atenciones ?? 0,
            'conReceta'                   => $snapshot->con_receta ?? 0,
            'conJustificante'             => $snapshot->con_justificante ?? 0,
            'totalNutri'                  => $snapshot->total_consultas_nutricionales ?? 0,
            'totalPlan'                   => $snapshot->total_planificacion_familiar ?? 0,
        ];
    }

    private function hayDatosEnVivo(Carbon $desde, Carbon $hasta): bool
    {
        return Atencion::whereBetween('fecha', [$desde, $hasta])->exists()
            || ConsultaNutricional::whereBetween('fecha', [$desde, $hasta])->exists()
            || PlanificacionFamiliar::whereBetween('fecha', [$desde, $hasta])->exists();
    }

    public function index()
    {
        return redirect()->route('reportes.estadisticas');
    }
}
