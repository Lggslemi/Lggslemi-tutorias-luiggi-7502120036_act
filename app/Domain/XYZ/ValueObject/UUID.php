<?php
namespace App\Domain\XYZ\ValueObject;

class UUID {
    private string $value;
    public function __construct(string $value = null) {
        if ($value === null) {
            $this->value = $this->generate();
        } else {
            $this->value = $value;
        }
    }
    private function generate(): string {
        
        $data = random_bytes(16);
        $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
        $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data),4));
    }
    public function __toString(): string {
        return $this->value;
    }
    public function value(): string { return $this->value; }
}
