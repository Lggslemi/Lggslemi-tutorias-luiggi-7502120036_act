<?php
namespace App\Application\XYZ\Service;

use App\Application\XYZ\Port\In\EliminarTutoriaUseCase;
use App\Application\XYZ\Dto\Command\EliminarTutoriaCommand;
use App\Application\XYZ\Port\Out\TutoriaRepositoryPort;

class EliminarTutoriaService implements EliminarTutoriaUseCase {
    public function __construct(private TutoriaRepositoryPort $repo) {}
    public function ejecutar(EliminarTutoriaCommand $command): void {
        $this->repo->eliminar($command->id);
    }
}
