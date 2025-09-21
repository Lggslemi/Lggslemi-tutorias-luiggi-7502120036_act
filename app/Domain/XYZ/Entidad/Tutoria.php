<?php
namespace App\Domain\XYZ\Entidad;

use App\Domain\XYZ\ValueObject\UUID;

class Tutoria {
    private string $id;
    private string $fecha; // YYYY-MM-DD
    private ?string $fecha_programada;
    private string $hora_inicio; // HH:MM:SS
    private string $hora_fin;
    private ?string $docente_id;
    private ?string $estudiante_id;
    private ?string $universidad;
    private ?string $carrera;
    private ?string $asignatura;
    private ?string $tematica;
    private ?string $compromisos;
    private bool $es_grupal;
    private ?string $lugar;

    public function __construct(
        ?string $id,
        string $fecha,
        ?string $fecha_programada,
        string $hora_inicio,
        string $hora_fin,
        ?string $docente_id,
        ?string $estudiante_id,
        ?string $universidad,
        ?string $carrera,
        ?string $asignatura,
        ?string $tematica,
        ?string $compromisos,
        bool $es_grupal,
        ?string $lugar
    ) {
        $this->id = $id ?? (new UUID())->value();
        $this->fecha = $fecha;
        $this->fecha_programada = $fecha_programada;
        $this->hora_inicio = $hora_inicio;
        $this->hora_fin = $hora_fin;
        $this->docente_id = $docente_id;
        $this->estudiante_id = $estudiante_id;
        $this->universidad = $universidad;
        $this->carrera = $carrera;
        $this->asignatura = $asignatura;
        $this->tematica = $tematica;
        $this->compromisos = $compromisos;
        $this->es_grupal = $es_grupal;
        $this->lugar = $lugar;
    }

    // -------
    public function id(): string { return $this->id; }
    public function fecha(): string { return $this->fecha; }
    public function fechaProgramada(): ?string { return $this->fecha_programada; }
    public function horaInicio(): string { return $this->hora_inicio; }
    public function horaFin(): string { return $this->hora_fin; }
    public function docenteId(): ?string { return $this->docente_id; }
    public function estudianteId(): ?string { return $this->estudiante_id; }
    public function universidad(): ?string { return $this->universidad; }
    public function carrera(): ?string { return $this->carrera; }
    public function asignatura(): ?string { return $this->asignatura; }
    public function tematica(): ?string { return $this->tematica; }
    public function compromisos(): ?string { return $this->compromisos; }
    public function esGrupal(): bool { return $this->es_grupal; }
    public function lugar(): ?string { return $this->lugar; }

    // ---------------------
    public function actualizarCampos(array $data): void {
        if (isset($data['fecha'])) $this->fecha = $data['fecha'];
        if (array_key_exists('fecha_programada', $data)) $this->fecha_programada = $data['fecha_programada'];
        if (isset($data['hora_inicio'])) $this->hora_inicio = $data['hora_inicio'];
        if (isset($data['hora_fin'])) $this->hora_fin = $data['hora_fin'];
        if (array_key_exists('docente_id', $data)) $this->docente_id = $data['docente_id'];
        if (array_key_exists('estudiante_id', $data)) $this->estudiante_id = $data['estudiante_id'];
        if (array_key_exists('universidad', $data)) $this->universidad = $data['universidad'];
        if (array_key_exists('carrera', $data)) $this->carrera = $data['carrera'];
        if (array_key_exists('asignatura', $data)) $this->asignatura = $data['asignatura'];
        if (array_key_exists('tematica', $data)) $this->tematica = $data['tematica'];
        if (array_key_exists('compromisos', $data)) $this->compromisos = $data['compromisos'];
        if (array_key_exists('es_grupal', $data)) $this->es_grupal = (bool)$data['es_grupal'];
        if (array_key_exists('lugar', $data)) $this->lugar = $data['lugar'];
    }

    public function toArray(): array {
        return [
            'id' => $this->id,
            'fecha' => $this->fecha,
            'fecha_programada' => $this->fecha_programada,
            'hora_inicio' => $this->hora_inicio,
            'hora_fin' => $this->hora_fin,
            'docente_id' => $this->docente_id,
            'estudiante_id' => $this->estudiante_id,
            'universidad' => $this->universidad,
            'carrera' => $this->carrera,
            'asignatura' => $this->asignatura,
            'tematica' => $this->tematica,
            'compromisos' => $this->compromisos,
            'es_grupal' => $this->es_grupal,
            'lugar' => $this->lugar,
        ];
    }
}
