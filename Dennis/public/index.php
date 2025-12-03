<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and create the application instance...
$app = require_once __DIR__.'/../bootstrap/app.php';

// Get the HTTP kernel instance...
$kernel = $app->make(Kernel::class);

// Handle the incoming request...
$response = $kernel->handle(
    $request = Request::capture()
);

// Send the response back to the browser...
$response->send();

// Terminate the kernel and finish the request...
$kernel->terminate($request, $response);

