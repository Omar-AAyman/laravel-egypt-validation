<?php

namespace OmarAyman\EgyptValidation\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use OmarAyman\EgyptValidation\LandlineNumber;

class EgyptianLandline implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! LandlineNumber::isValid($value)) {
            $fail('egypt-validation::validation.landline')->translate();
        }
    }
}
