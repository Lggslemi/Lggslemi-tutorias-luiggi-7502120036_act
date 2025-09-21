<?php
namespace App\Infrastructure\Http\Request;

class ActualizarTutoriaRequest {
    public static function fromGlobals(): array {
        $input = json_decode(file_get_contents('php://input'), true) ?? [];
        return $input;
    }
}
