<?php
namespace App\Application\XYZ\Port\Out;

use App\Domain\XYZ\Entidad\Tutoria;

interface TutoriaRepositoryPort {
    public function guardar(Tutoria $tutoria): void;
    public function eliminar(string $id): void;
    public function obtenerPorId(string $id): ?Tutoria;
    public function listar(?int $limit = null, ?int $offset = null): array;
}
