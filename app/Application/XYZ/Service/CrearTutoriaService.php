<?php
namespace App\Application\XYZ\Service;

use App\Application\XYZ\Port\In\CrearTutoriaUseCase;
use App\Application\XYZ\Dto\Command\CrearTutoriaCommand;
use App\Application\XYZ\Dto\Response\TutoriaResponse;
use App\Application\XYZ\Port\Out\TutoriaRepositoryPort;
use App\Application\XYZ\Mapper\TutoriaMapper;
use App\Domain\XYZ\Entidad\Tutoria;

class CrearTutoriaService implements CrearTutoriaUseCase {
    public function __construct(private TutoriaRepositoryPort $repo) {}
    public function ejecutar(CrearTutoriaCommand $command): TutoriaResponse {
        $ent = new Tutoria(
            null,
            $command->fecha,
            $command->fecha_programada,
            $command->hora_inicio,
            $command->hora_fin,
            $command->docente_id,
            $command->estudiante_id,
            $command->universidad,
            $command->carrera,
            $command->asignatura,
            $command->tematica,
            $command->compromisos,
            $command->es_grupal,
            $command->lugar
        );
        $this->repo->guardar($ent);
        return new TutoriaResponse(TutoriaMapper::toArray($ent));
    }
}
