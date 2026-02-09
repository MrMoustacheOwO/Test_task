<?php

header('Content-Type: application/json');

require_once __DIR__ . '/../config/db.php';

require_once __DIR__ . '/../src/Entity/Task.php';
require_once __DIR__ . '/../src/Validation/TaskValidator.php';
require_once __DIR__ . '/../src/Repository/TaskRepository.php';
require_once __DIR__ . '/../src/Controller/TaskController.php';

$repository = new TaskRepository($pdo);
$controller = new TaskController($repository);

$method = $_SERVER['REQUEST_METHOD'];
$path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$parts = explode('/', $path);

if ($parts[0] !== 'tasks') {
    http_response_code(404);
    echo json_encode(['error' => 'Not found']);
    exit;
}

$id = $parts[1] ?? null;

switch ($method) {
    case 'GET':
        $id ? $controller->show((int)$id) : $controller->index();
        break;

    case 'POST':
        $controller->store();
        break;

    case 'PUT':
        $controller->update((int)$id);
        break;

    case 'DELETE':
        $controller->delete((int)$id);
        break;

    default:
        http_response_code(405);
}
