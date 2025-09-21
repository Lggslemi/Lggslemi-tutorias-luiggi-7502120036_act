<?php
namespace App\Application\XYZ\Service;

use App\Application\XYZ\Port\In\ActualizarTutoriaUseCase;
use App\Application\XYZ\Dto\Command\ActualizarTutoriaCommand;
use App\Application\XYZ\Dto\Response\TutoriaResponse;
use App\Application\XYZ\Port\Out\TutoriaRepositoryPort;
use App\Domain\XYZ\Exception\TutoriaNoEncontradaException;

class ActualizarTutoriaService implements ActualizarTutoriaUseCase {
    public function __construct(private TutoriaRepositoryPort $repo) {}
    public function ejecutar(ActualizarTutoriaCommand $command): TutoriaResponse {
        $ent = $this->repo->obtenerPorId($command->id);
        if ($ent === null) throw new TutoriaNoEncontradaException($command->id);
        $ent->actualizarCampos($command->campos);
        $this->repo->guardar($ent);
        return new TutoriaResponse($ent->toArray());
    }
}
