<?php
namespace App\Application\XYZ\Port\In;

use App\Application\XYZ\Dto\Command\CrearTutoriaCommand;
use App\Application\XYZ\Dto\Response\TutoriaResponse;

interface CrearTutoriaUseCase {
    public function ejecutar(CrearTutoriaCommand $command): TutoriaResponse;
}
