<?php


require __DIR__ . '/../vendor/autoload.php'; 

if (!file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require __DIR__ . '/../vendor/autoload.php'; 
}

use App\Infrastructure\Http\Controller\TutoriaController;

$dbConfig = require __DIR__ . '/../config/db.php';
$controller = new TutoriaController($dbConfig);

$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'];
$path = parse_url($uri, PHP_URL_PATH);

//----------

if ($path === '/api/tutorias' && $method === 'GET') {
    $controller->listar();
    exit;
}
if ($path === '/api/tutorias' && $method === 'POST') {
    $controller->crear();
    exit;
}
$matches = [];
if (preg_match('#^/api/tutorias/([0-9a-fA-F\-]+)$#', $path, $matches)) {
    $id = $matches[1];
    if ($method === 'GET') {
        $controller->obtenerPorId($id);
        exit;
    } elseif ($method === 'PUT' || $method === 'PATCH') {
        $controller->actualizar($id);
        exit;
    } elseif ($method === 'DELETE') {
        $controller->eliminar($id);
        exit;
    }
}

http_response_code(404);
echo json_encode(['error' => 'Ruta no encontrada']);
