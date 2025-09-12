<?php
declare(strict_types=1);

namespace Harshmall\Backend;
use Harshmall\Backend\Core\Router;
use Harshmall\Backend\Controllers\AuthController;
use Harshmall\Backend\Controllers\CourseController;
require_once __DIR__ . '/middleware/cors.php';

/**
 * Defines all application routes and maps them to controllers.
 */

$router = new Router();

// Course routes
$router->get('/courses', [CourseController::class, 'getAll']);
$router->post('/courses', [CourseController::class, 'create']);
$router->put('/courses/{id}', [CourseController::class, 'update']);
$router->delete('/courses/{id}', [CourseController::class, 'delete']);

// Auth routes
$router->post('/login', [AuthController::class, 'login']);
$router->post('/register', [AuthController::class, 'register']);
$router->post('/logout', [AuthController::class, 'logout']);
$router->get('/check', [AuthController::class, 'checkAuth']);

