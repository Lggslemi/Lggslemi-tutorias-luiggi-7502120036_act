<?php
namespace App\Infrastructure\Http\Controller;

use App\Infrastructure\Adapters\Database\PdoConnection;
use App\Infrastructure\Adapters\Repository\PdoTutoriaRepository;
use App\Application\XYZ\Service\CrearTutoriaService;
use App\Application\XYZ\Service\EliminarTutoriaService;
use App\Application\XYZ\Service\ObtenerTutoriaPorIdService;
use App\Application\XYZ\Service\ListarTutoriasService;
use App\Application\XYZ\Service\ActualizarTutoriaService;
use App\Application\XYZ\Dto\Command\CrearTutoriaCommand;
use App\Application\XYZ\Dto\Command\EliminarTutoriaCommand;
use App\Application\XYZ\Dto\Command\ActualizarTutoriaCommand;
use App\Application\XYZ\Dto\Query\ObtenerTutoriaPorIdQuery;
use App\Application\XYZ\Dto\Query\ListarTutoriasQuery;
use App\Infrastructure\Http\Request\CrearTutoriaRequest;
use App\Infrastructure\Http\Request\ActualizarTutoriaRequest;

class TutoriaController {
    private $pdo;
    private $repo;
    public function __construct(array $dbConfig) {
        $this->pdo = PdoConnection::get($dbConfig);
        $this->repo = new PdoTutoriaRepository($this->pdo);
    }

    public function crear(): void {
        try {
            $data = CrearTutoriaRequest::fromGlobals();
            $command = new CrearTutoriaCommand(
                $data['fecha'],
                $data['fecha_programada'] ?? null,
                $data['hora_inicio'],
                $data['hora_fin'],
                $data['docente_id'] ?? null,
                $data['estudiante_id'] ?? null,
                $data['universidad'] ?? null,
                $data['carrera'] ?? null,
                $data['asignatura'] ?? null,
                $data['tematica'] ?? null,
                $data['compromisos'] ?? null,
                isset($data['es_grupal']) ? (bool)$data['es_grupal'] : false,
                $data['lugar'] ?? null
            );
            $service = new CrearTutoriaService($this->repo);
            $resp = $service->ejecutar($command);
            http_response_code(201);
            header('Content-Type: application/json');
            echo json_encode(['data' => $resp->data]);
        } catch (\Throwable $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function obtenerPorId(string $id): void {
        try {
            $service = new ObtenerTutoriaPorIdService($this->repo);
            $resp = $service->ejecutar(new ObtenerTutoriaPorIdQuery($id));
            header('Content-Type: application/json');
            echo json_encode(['data' => $resp->data]);
        } catch (\Throwable $e) {
            http_response_code(404);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function listar(): void {
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : null;
        $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : null;
        $service = new ListarTutoriasService($this->repo);
        $resp = $service->ejecutar(new ListarTutoriasQuery($limit, $offset));
        header('Content-Type: application/json');
        echo json_encode(['items' => $resp->items]);
    }

    public function eliminar(string $id): void {
        try {
            $service = new EliminarTutoriaService($this->repo);
            $service->ejecutar(new EliminarTutoriaCommand($id));
            http_response_code(204);
        } catch (\Throwable $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function actualizar(string $id): void {
        try {
            $data = ActualizarTutoriaRequest::fromGlobals();
            $command = new ActualizarTutoriaCommand($id, $data);
            $service = new ActualizarTutoriaService($this->repo);
            $resp = $service->ejecutar($command);
            header('Content-Type: application/json');
            echo json_encode(['data' => $resp->data]);
        } catch (\Throwable $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
}
