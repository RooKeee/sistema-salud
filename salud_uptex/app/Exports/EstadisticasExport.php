<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class EstadisticasExport implements WithMultipleSheets
{
    public function __construct(
        private array $datos,
        private array $secciones,
        private string $periodo,
        private int $anio
    ) {}

    public function sheets(): array
    {
        $hojas = [];
        $meses = ['Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'];

        if (isset($this->datos['atenciones_mes'])) {
            $filas = [];
            foreach ($this->datos['atenciones_mes'] as $i => $total) {
                $filas[] = [$meses[$i], $total];
            }
            $hojas[] = new HojaSimple('Atenciones por mes', ['Mes', 'Total'], $filas);
        }

        if (isset($this->datos['distribucion_tipo'])) {
            $filas = [];
            foreach ($this->datos['distribucion_tipo'] as $tipo => $total) {
                $filas[] = [$tipo, $total];
            }
            $hojas[] = new HojaSimple('Distribución por tipo', ['Tipo', 'Total'], $filas);
        }

        if (isset($this->datos['por_usuario'])) {
            $filas = [];
            foreach ($this->datos['por_usuario'] as $u) {
                $filas[] = [$u['nombre'], $u['total']];
            }
            $hojas[] = new HojaSimple('Por usuario', ['Usuario', 'Atenciones'], $filas);
        }

        if (isset($this->datos['planificacion'])) {
            $filas = [];
            foreach ($this->datos['planificacion'] as $metodo => $total) {
                $filas[] = [$metodo, $total];
            }
            $hojas[] = new HojaSimple('Planificación familiar', ['Método', 'Total'], $filas);
        }

        if (isset($this->datos['nutri_mes'])) {
            $filas = [];
            foreach ($this->datos['nutri_mes'] as $i => $total) {
                $filas[] = [$meses[$i], $total];
            }
            $hojas[] = new HojaSimple('Nutrición por mes', ['Mes', 'Total'], $filas);
        }

        if (isset($this->datos['tipos_atencion'])) {
            $filas = [];
            foreach ($this->datos['tipos_atencion'] as $tipo => $total) {
                $filas[] = [$tipo, $total];
            }
            $hojas[] = new HojaSimple('Tipos de atención', ['Tipo', 'Total'], $filas);
        }

        return $hojas;
    }
}

class HojaSimple implements FromArray, WithTitle, WithHeadings, WithStyles
{
    public function __construct(
        private string $titulo,
        private array $encabezados,
        private array $filas
    ) {}

    public function array(): array { return $this->filas; }
    public function title(): string { return $this->titulo; }
    public function headings(): array { return $this->encabezados; }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill'      => ['fillType' => 'solid', 'startColor' => ['rgb' => '1e40af']],
                'alignment' => ['horizontal' => 'center'],
            ],
        ];
    }
}
