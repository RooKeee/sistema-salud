<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Atencion extends Model
{
    use HasFactory;

    protected $table = 'atenciones';

    protected $fillable = [
        'paciente_type',
        'paciente_id',
        'usuario_id',
        'fecha',
        'motivo',
        'tratamiento_basico',
        'medicamento_basico_id',
        'observaciones',
        'es_subsecuente',
        'es_justificante',
        'genera_receta',
        'diagnostico',
        'edad',
        'sexo',
        'peso',
        'talla',
        'fc',
        'ta',
        'temperatura',
        'sato2',
        'indicaciones_generales',
    ];

    protected $casts = [
        'fecha'           => 'datetime',
        'es_subsecuente'  => 'boolean',
        'es_justificante' => 'boolean',
        'genera_receta'   => 'boolean',
        'peso'            => 'decimal:2',
        'talla'           => 'decimal:2',
        'temperatura'     => 'decimal:1',
    ];

    // relacion con paciente (alumno o empleado)
    public function paciente()
    {
        return $this->morphTo();
    }

    // quien atendio
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    // medicamentos de la receta
    public function recetaMedicamentos()
    {
        return $this->hasMany(RecetaMedicamento::class, 'atencion_id')->orderBy('orden');
    }

    // alias para compatibilidad con el controlador
    public function medicamentos()
    {
        return $this->hasMany(RecetaMedicamento::class, 'atencion_id')->orderBy('orden');
    }

    // medicamento dado en tratamiento basico (sin receta)
    public function medicamentoBasico()
    {
        return $this->belongsTo(Medicamento::class, 'medicamento_basico_id');
    }
}