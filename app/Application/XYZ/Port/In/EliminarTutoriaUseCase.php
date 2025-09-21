<?php
namespace App\Application\XYZ\Port\In;

use App\Application\XYZ\Dto\Command\EliminarTutoriaCommand;

interface EliminarTutoriaUseCase {
    public function ejecutar(EliminarTutoriaCommand $command): void;
}
