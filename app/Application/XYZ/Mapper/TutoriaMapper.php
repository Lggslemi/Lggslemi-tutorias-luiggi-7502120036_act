<?php
namespace App\Application\XYZ\Mapper;

use App\Domain\XYZ\Entidad\Tutoria;

class TutoriaMapper {
    public static function fromArray(array $row): Tutoria {
        return new Tutoria(
            $row['id'] ?? null,
            $row['fecha'],
            $row['fecha_programada'] ?? null,
            $row['hora_inicio'],
            $row['hora_fin'],
            $row['docente_id'] ?? null,
            $row['estudiante_id'] ?? null,
            $row['universidad'] ?? null,
            $row['carrera'] ?? null,
            $row['asignatura'] ?? null,
            $row['tematica'] ?? null,
            $row['compromisos'] ?? null,
            (bool)($row['es_grupal'] ?? 0),
            $row['lugar'] ?? null
        );
    }

    public static function toArray(Tutoria $t): array {
        return $t->toArray();
    }
}
