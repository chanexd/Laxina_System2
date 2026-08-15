<?php

use App\Core\Router;
use App\Controllers\PriorityController;

require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Core/Response.php';
require_once __DIR__ . '/../app/Core/Router.php';
require_once __DIR__ . '/../app/Models/Priority.php';
require_once __DIR__ . '/../app/Controllers/PriorityController.php';

// Handle CORS so the main system (different origin/port) can call the API
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$router = new Router();

$router->get('/api/priorities', [new PriorityController(), 'index']);

$router->dispatch();
