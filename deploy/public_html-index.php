<?php

/*
 * index.php for Hostinger shared hosting when the document root cannot be changed
 * to /public. Layout on the server:
 *
 *   /home/USER/aibt-app/        <- the whole Laravel project (app, vendor, .env ...)
 *   /home/USER/public_html/     <- contents of the project's public/ folder + this file as index.php
 *
 * Adjust $appPath if you used a different folder name.
 */

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$appPath = dirname(__DIR__).'/aibt-app';

if (file_exists($maintenance = $appPath.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $appPath.'/vendor/autoload.php';

/** @var \Illuminate\Foundation\Application $app */
$app = require_once $appPath.'/bootstrap/app.php';

$app->usePublicPath(__DIR__);

$app->handleRequest(Request::capture());
