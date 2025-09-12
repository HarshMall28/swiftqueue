<?php

declare(strict_types=1);

/**
 * Application entry point.
 * Boots the backend by loading Composer autoloader, middleware, routes, 
 * and dispatching incoming HTTP requests.
 */

header("Content-Type: application/json"); // Always return JSON
require __DIR__ . '/../vendor/autoload.php';

require_once __DIR__ . '/../src/middleware/cors.php';  
require_once __DIR__ . '/../src/core/Router.php';
require_once __DIR__ . '/../src/routes.php';

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
