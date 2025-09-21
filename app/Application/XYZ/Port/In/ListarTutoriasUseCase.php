<?php
namespace App\Application\XYZ\Port\In;

use App\Application\XYZ\Dto\Query\ListarTutoriasQuery;
use App\Application\XYZ\Dto\Response\TutoriaListResponse;

interface ListarTutoriasUseCase {
    public function ejecutar(ListarTutoriasQuery $query): TutoriaListResponse;
}
