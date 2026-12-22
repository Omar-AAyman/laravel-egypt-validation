<?php

namespace OmarAyman\EgyptValidation\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use OmarAyman\EgyptValidation\Iban;

class EgyptianIban implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! Iban::isValid($value)) {
            $fail('egypt-validation::validation.iban')->translate();
        }
    }
}
