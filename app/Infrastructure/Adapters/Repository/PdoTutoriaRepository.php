<?php
namespace App\Infrastructure\Adapters\Repository;

use App\Application\XYZ\Port\Out\TutoriaRepositoryPort;
use App\Domain\XYZ\Entidad\Tutoria;
use App\Application\XYZ\Mapper\TutoriaMapper;

class PdoTutoriaRepository implements TutoriaRepositoryPort {
    public function __construct(private \PDO $pdo) {}

    public function guardar(Tutoria $tutoria): void {
        
        $sqlCheck = "SELECT id FROM tutorias WHERE id = :id";
        $stmt = $this->pdo->prepare($sqlCheck);
        $stmt->execute(['id' => $tutoria->id()]);
        $exists = $stmt->fetchColumn();

        if ($exists) {
            $sql = "UPDATE tutorias SET
                fecha = :fecha,
                fecha_programada = :fecha_programada,
                hora_inicio = :hora_inicio,
                hora_fin = :hora_fin,
                docente_id = :docente_id,
                estudiante_id = :estudiante_id,
                universidad = :universidad,
                carrera = :carrera,
                asignatura = :asignatura,
                tematica = :tematica,
                compromisos = :compromisos,
                es_grupal = :es_grupal,
                lugar = :lugar,
                updated_at = NOW()
                WHERE id = :id";
        } else {
            $sql = "INSERT INTO tutorias (
                id, fecha, fecha_programada, hora_inicio, hora_fin, docente_id,
                estudiante_id, universidad, carrera, asignatura, tematica, compromisos, es_grupal, lugar, created_at, updated_at
            ) VALUES (
                :id, :fecha, :fecha_programada, :hora_inicio, :hora_fin, :docente_id,
                :estudiante_id, :universidad, :carrera, :asignatura, :tematica, :compromisos, :es_grupal, :lugar, NOW(), NOW()
            )";
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'id' => $tutoria->id(),
            'fecha' => $tutoria->fecha(),
            'fecha_programada' => $tutoria->fechaProgramada(),
            'hora_inicio' => $tutoria->horaInicio(),
            'hora_fin' => $tutoria->horaFin(),
            'docente_id' => $tutoria->docenteId(),
            'estudiante_id' => $tutoria->estudianteId(),
            'universidad' => $tutoria->universidad(),
            'carrera' => $tutoria->carrera(),
            'asignatura' => $tutoria->asignatura(),
            'tematica' => $tutoria->tematica(),
            'compromisos' => $tutoria->compromisos(),
            'es_grupal' => $tutoria->esGrupal() ? 1 : 0,
            'lugar' => $tutoria->lugar(),
        ]);
    }

    public function eliminar(string $id): void {
        $stmt = $this->pdo->prepare("DELETE FROM tutorias WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }

    public function obtenerPorId(string $id): ?Tutoria {
        $stmt = $this->pdo->prepare("SELECT * FROM tutorias WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        if (!$row) return null;
        return TutoriaMapper::fromArray($row);
    }

    public function listar(?int $limit = null, ?int $offset = null): array {
        $sql = "SELECT * FROM tutorias ORDER BY created_at DESC";
        if ($limit !== null) $sql .= " LIMIT ".(int)$limit;
        if ($offset !== null) $sql .= " OFFSET ".(int)$offset;
        $stmt = $this->pdo->query($sql);
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        return array_map(fn($r) => TutoriaMapper::fromArray($r), $rows);
    }
}
