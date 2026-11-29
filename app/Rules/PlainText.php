<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/** Text fields do not accept HTML. Output encoding remains necessary. */
class PlainText implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!is_string($value)) {
            return; // The field's string rule reports the type error.
        }

        $decoded = $value;
        for ($i = 0; $i < 3; $i++) {
            $decoded = html_entity_decode($decoded, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }

        if (preg_match('/[<>\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', $decoded)) {
            $fail('Este campo solo admite texto simple, sin etiquetas HTML ni scripts.');
        }
    }
}
