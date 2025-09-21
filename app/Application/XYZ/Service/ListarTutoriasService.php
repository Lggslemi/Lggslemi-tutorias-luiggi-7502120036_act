<?php
namespace App\Application\XYZ\Service;

use App\Application\XYZ\Port\In\ListarTutoriasUseCase;
use App\Application\XYZ\Dto\Query\ListarTutoriasQuery;
use App\Application\XYZ\Dto\Response\TutoriaListResponse;
use App\Application\XYZ\Port\Out\TutoriaRepositoryPort;
use App\Application\XYZ\Mapper\TutoriaMapper;

class ListarTutoriasService implements ListarTutoriasUseCase {
    public function __construct(private TutoriaRepositoryPort $repo) {}
    public function ejecutar(ListarTutoriasQuery $query): TutoriaListResponse {
        $rows = $this->repo->listar($query->limit, $query->offset);
        $items = array_map(function($row){
            return $row->toArray();
        }, $rows);
        return new TutoriaListResponse($items);
    }
}
