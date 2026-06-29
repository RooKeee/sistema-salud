<?php

namespace App\Traits;

use App\Models\ActividadLog;

trait Loggable
{
    // registra una accion en el historial de actividades
    protected function log(string $accion, string $modulo): void
    {
        if (!session('usuario_id')) return;

        ActividadLog::create([
            'usuario_id'     => session('usuario_id'),
            'usuario_nombre' => session('usuario_nombre'),
            'usuario_rol'    => session('usuario_rol'),
            'accion'         => $accion,
            'modulo'         => $modulo,
            'created_at'     => now(),
        ]);
    }
}
