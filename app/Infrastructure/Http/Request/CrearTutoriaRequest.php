<?php
namespace App\Infrastructure\Http\Request;

class CrearTutoriaRequest {
    public static function fromGlobals(): array {
        $input = json_decode(file_get_contents('php://input'), true) ?? [];
        
        $required = ['fecha','hora_inicio','hora_fin'];
        foreach ($required as $r) {
            if (empty($input[$r])) {
                throw new \InvalidArgumentException("Falta campo requerido: {$r}");
            }
        }
        return $input;
    }
}
