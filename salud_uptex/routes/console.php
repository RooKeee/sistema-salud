<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// limpia los registros de actividad mayores a 1 mes todos los dias a medianoche
Schedule::command('logs:limpiar')->daily();
