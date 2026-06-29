<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsultaNutricional extends Model
{
    protected $table = 'consultas_nutricionales';

    protected $fillable = [
        'paciente_type',
        'paciente_id',
        'usuario_id',
        'fecha',
        'motivo',
        'peso',
        'talla',
        'imc',
        'grasa_corporal',
        'musculo',
        'plan_nutricional_pdf',
        'plan_nutricional_nombre',
        'observaciones',
        'es_subsecuente',
    ];

    protected $casts = [
        'fecha'          => 'datetime',
        'es_subsecuente' => 'boolean',
        'peso'           => 'decimal:2',
        'talla'          => 'decimal:2',
        'imc'            => 'decimal:2',
        'grasa_corporal' => 'decimal:2',
        'musculo'        => 'decimal:2',
    ];

    public function paciente()
    {
        return $this->morphTo();
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function categoriaImc(): string
    {
        if (!$this->imc) return '-';
        return match(true) {
            $this->imc < 18.5 => 'Bajo peso',
            $this->imc < 25.0 => 'Normal',
            $this->imc < 30.0 => 'Sobrepeso',
            $this->imc < 35.0 => 'Obesidad I',
            $this->imc < 40.0 => 'Obesidad II',
            default           => 'Obesidad III',
        };
    }
}
