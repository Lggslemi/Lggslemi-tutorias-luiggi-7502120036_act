<?php
namespace App\Application\XYZ\Dto\Command;

class ActualizarTutoriaCommand {
    public function __construct(
        public string $id,
        public array $campos
    ){}
}
