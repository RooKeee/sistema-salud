<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumno extends Model
{
    use HasFactory;

    protected $table = 'alumnos';

    protected $fillable = [
        'matricula',
        'nombre_completo',
        'correo_institucional',
        'carrera',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    // relaciones polimorficas (alumno puede ser paciente en varias tablas)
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
