<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ActividadLog;

class LimpiarActividadLogs extends Command
{
    protected $signature   = 'logs:limpiar';
    protected $description = 'Elimina registros de actividad mayores a 1 mes';

    public function handle(): void
    {
        $eliminados = ActividadLog::where('created_at', '<', now()->subMonth())->delete();
        $this->info("Registros eliminados: $eliminados");
    }
}
