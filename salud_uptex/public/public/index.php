<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// 1. Ruta de mantenimiento corregida
if (file_exists($maintenance = __DIR__.'/../salud_uptex/storage/framework/maintenance.php')) {
    require $maintenance;
}

// 2. Ruta del Autoloader corregida
require __DIR__.'/../salud_uptex/vendor/autoload.php';

// 3. Ruta del Bootstrap corregida
/** @var Application $app */
$app = require_once __DIR__.'/../salud_uptex/bootstrap/app.php';

$app->handleRequest(Request::capture());
