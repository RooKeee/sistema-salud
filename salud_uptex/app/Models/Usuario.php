<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    use HasFactory;

    protected $table = 'usuarios';

    protected $fillable = [
        'nombre',
        'usuario',
        'password',
        'rol',
        'activo',
        'created_by',
        'updated_by',
    ];

    protected $hidden = [
        'password', // no mostrar password en json
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    // relaciones
    public function atenciones()
    {
        return $this->hasMany(Atencion::class, 'usuario_id');
    }

    public function citas()
    {
        return $this->hasMany(Cita::class, 'usuario_id');
    }

    public function consultasNutricionales()
    {
        return $this->hasMany(ConsultaNutricional::class, 'nutriologa_id');
    }

    public function planificacionesFamiliares()
    {
        return $this->hasMany(PlanificacionFamiliar::class, 'usuario_id');
    }

    // quien creo este usuario
    public function creador()
    {
        return $this->belongsTo(Usuario::class, 'created_by');
    }

    // quien actualizo este usuario
    public function actualizador()
    {
        return $this->belongsTo(Usuario::class, 'updated_by');
    }
}
