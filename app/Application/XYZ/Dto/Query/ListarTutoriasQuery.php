<?php
namespace App\Application\XYZ\Dto\Query;

class ListarTutoriasQuery {
    public function __construct(public ?int $limit = null, public ?int $offset = null) {}
}
