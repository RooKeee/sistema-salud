<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanificacionFamiliar extends Model
{
    use HasFactory;

    protected $table = 'planificacion_familiar';

    protected $fillable = [
        'paciente_type',
        'paciente_id',
        'usuario_id',
        'fecha',
        'metodo_anticonceptivo',
        'cantidad',
        'es_subsecuente',
        'observaciones',
    ];

    protected $casts = [
        'fecha' => 'datetime',
        'es_subsecuente' => 'boolean',
    ];

    // paciente (alumno o empleado)
    public function paciente()
    {
        return $this->morphTo();
    }

    // quien atendio (doctora o enfermera)
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }
}
