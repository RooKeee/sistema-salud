<?php
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

if (file_exists($maintenance = __DIR__.'/../salud_uptex/storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/../salud_uptex/vendor/autoload.php';

$app = require_once __DIR__.'/../salud_uptex/bootstrap/app.php';

$app->usePublicPath(__DIR__);

$app->handleRequest(Request::capture());
