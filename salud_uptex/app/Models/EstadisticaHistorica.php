<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstadisticaHistorica extends Model
{
    use HasFactory;

    protected $table = 'estadisticas_historicas';

    protected $fillable = [
        'periodo',
        'total_atenciones',
        'atenciones_primera_vez',
        'atenciones_subsecuentes',
        'con_receta',
        'con_justificante',
        'total_consultas_nutricionales',
        'nutricionales_primera_vez',
        'nutricionales_subsecuentes',
        'total_planificacion_familiar',
        'planificacion_primera_vez',
        'planificacion_subsecuentes',
        'top_carreras_atenciones',
        'top_medicamentos_recetados',
        'pdf_consolidado_ruta',
    ];

    protected $casts = [
        'top_carreras_atenciones' => 'array', // json a array
        'top_medicamentos_recetados' => 'array', // json a array
    ];
}
