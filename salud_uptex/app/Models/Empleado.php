<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
    use HasFactory;

    protected $table = 'empleados';

    protected $fillable = [
        'num_empleado',
        'nombre_completo',
        'correo_institucional',
        'tipo_empleado',
        'area_departamento',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    // relaciones polimorficas (empleado puede ser paciente)
    public function atenciones()
    {
        return $this->morphMany(Atencion::class, 'paciente');
    }

    public function citas()
    {
        return $this->morphMany(Cita::class, 'paciente');
    }

    public function consultasNutricionales()
    {
        return $this->morphMany(ConsultaNutricional::class, 'paciente');
    }

    public function planificacionesFamiliares()
    {
        return $this->morphMany(PlanificacionFamiliar::class, 'paciente');
    }
}
