<?php

namespace App\Reglas;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class LongitudContrasena implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Bcrypt cuenta bytes, no caracteres. La misma regla se usa al crear y cambiar la clave.
        if (is_string($value) && strlen($value) > 72) {
            $fail('validation.contrasena_bytes')->translate();
        }
    }
}
