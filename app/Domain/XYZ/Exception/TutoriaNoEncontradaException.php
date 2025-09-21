<?php
namespace App\Domain\XYZ\Exception;

use Exception;

class TutoriaNoEncontradaException extends Exception {
    public function __construct($id) {
        parent::__construct("Tutoria con id {$id} no encontrada");
    }
}
