<?php
namespace App\Application\XYZ\Port\In;

use App\Application\XYZ\Dto\Command\ActualizarTutoriaCommand;
use App\Application\XYZ\Dto\Response\TutoriaResponse;

interface ActualizarTutoriaUseCase {
    public function ejecutar(ActualizarTutoriaCommand $command): TutoriaResponse;
}
