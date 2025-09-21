<?php
namespace App\Application\XYZ\Dto\Command;

class CrearTutoriaCommand {
    public function __construct(
        public string $fecha,
        public ?string $fecha_programada,
        public string $hora_inicio,
        public string $hora_fin,
        public ?string $docente_id,
        public ?string $estudiante_id,
        public ?string $universidad,
        public ?string $carrera,
        public ?string $asignatura,
        public ?string $tematica,
        public ?string $compromisos,
        public bool $es_grupal,
        public ?string $lugar
    ){}
}
