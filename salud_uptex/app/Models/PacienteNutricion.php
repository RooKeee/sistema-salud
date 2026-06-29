<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PacienteNutricion extends Model
{
    protected $table = 'pacientes_nutricion';

    protected $fillable = [
        'paciente_type',
        'paciente_id',
        'usuario_id',
        'nombre_completo',
        'matricula_o_num',
        'tipo_paciente',
        'objetivo_nutricional',
        'alergias',
        'tipo_dieta',
        'notas',
        'plan_pdf',
        'plan_nombre',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function pacienteVinculado()
    {
        return $this->morphTo('paciente');
    }

    public function consultas()
    {
        return $this->hasMany(ConsultaNutricional::class, 'paciente_id')
            ->where('paciente_type', self::class)
            ->orderBy('fecha', 'desc');
    }

    public function citas()
    {
        return $this->hasMany(Cita::class, 'paciente_id')
            ->where('paciente_type', self::class)
            ->where('tipo_cita', 'nutricional')
            ->orderBy('fecha_hora', 'desc');
    }
}
