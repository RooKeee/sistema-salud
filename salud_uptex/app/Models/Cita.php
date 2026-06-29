<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    use HasFactory;

    protected $table = 'citas';

    protected $fillable = [
        'paciente_type',
        'paciente_id',
        'usuario_id',
        'fecha_hora',
        'tipo_cita',
        'es_subsecuente',
        'motivo',
        'recordatorio_hoy_enviado',
        'fecha_envio_recordatorio',
    ];

    protected $casts = [
        'fecha_hora' => 'datetime',
        'es_subsecuente' => 'boolean',
        'recordatorio_hoy_enviado' => 'boolean',
        'fecha_envio_recordatorio' => 'datetime',
    ];

    // paciente (alumno o empleado)
    public function paciente()
    {
        return $this->morphTo();
    }

    // quien agendo la cita
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }
}
