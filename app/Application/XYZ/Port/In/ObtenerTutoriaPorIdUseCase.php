<?php
namespace App\Application\XYZ\Port\In;

use App\Application\XYZ\Dto\Query\ObtenerTutoriaPorIdQuery;
use App\Application\XYZ\Dto\Response\TutoriaResponse;

interface ObtenerTutoriaPorIdUseCase {
    public function ejecutar(ObtenerTutoriaPorIdQuery $query): TutoriaResponse;
}
