<?php

/*
 * Front controller for running the app from /test/ on XAMPP (Apache document root = htdocs).
 * Same as public/index.php, but lives in the project root so Laravel sees /test as its base URL.
 * Real files (css, js, favicon) are served from public/ by .htaccess.
 */

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

if (file_exists($maintenance = __DIR__.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->usePublicPath(__DIR__.'/public');

$app->handleRequest(Request::capture());
