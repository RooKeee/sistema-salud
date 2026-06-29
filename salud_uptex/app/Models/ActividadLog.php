<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActividadLog extends Model
{
    public $timestamps = false;

    protected $table = 'actividad_logs';

    protected $fillable = [
        'usuario_id',
        'usuario_nombre',
        'usuario_rol',
        'accion',
        'modulo',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    // registrar una actividad desde cualquier parte del sistema
    public static function registrar(string $accion, string $modulo): void
    {
        if (!session('usuario_id')) return;

        static::create([
            'usuario_id'     => session('usuario_id'),
            'usuario_nombre' => session('usuario_nombre'),
            'usuario_rol'    => session('usuario_rol'),
            'accion'         => $accion,
            'modulo'         => $modulo,
            'created_at'     => now(),
        ]);
    }
}
