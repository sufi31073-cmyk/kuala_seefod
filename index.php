<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$vendorPath = file_exists(__DIR__.'/vendor/autoload.php')
    ? __DIR__.'/vendor/autoload.php'
    : __DIR__.'/../vendor/autoload.php';

$bootstrapPath = file_exists(__DIR__.'/bootstrap/app.php')
    ? __DIR__.'/bootstrap/app.php'
    : __DIR__.'/../bootstrap/app.php';

$maintenancePath = file_exists(__DIR__.'/storage/framework/maintenance.php')
    ? __DIR__.'/storage/framework/maintenance.php'
    : __DIR__.'/../storage/framework/maintenance.php';

if (file_exists($maintenancePath)) {
    require $maintenancePath;
}

require $vendorPath;

/** @var Application $app */
$app = require_once $bootstrapPath;

$app->handleRequest(Request::capture());
