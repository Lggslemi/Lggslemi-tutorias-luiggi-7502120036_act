<?php
namespace App\Application\XYZ\Service;

use App\Application\XYZ\Port\In\ObtenerTutoriaPorIdUseCase;
use App\Application\XYZ\Dto\Query\ObtenerTutoriaPorIdQuery;
use App\Application\XYZ\Dto\Response\TutoriaResponse;
use App\Application\XYZ\Port\Out\TutoriaRepositoryPort;
use App\Application\XYZ\Mapper\TutoriaMapper;
use App\Domain\XYZ\Exception\TutoriaNoEncontradaException;

class ObtenerTutoriaPorIdService implements ObtenerTutoriaPorIdUseCase {
    public function __construct(private TutoriaRepositoryPort $repo) {}
    public function ejecutar(ObtenerTutoriaPorIdQuery $query): TutoriaResponse {
        $ent = $this->repo->obtenerPorId($query->id);
        if ($ent === null) throw new TutoriaNoEncontradaException($query->id);
        return new TutoriaResponse(TutoriaMapper::toArray($ent));
    }
}
