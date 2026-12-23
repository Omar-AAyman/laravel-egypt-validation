<?php

namespace OmarAyman\EgyptValidation\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use OmarAyman\EgyptValidation\LicencePlate;

class EgyptianLicencePlate implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! LicencePlate::isValid($value)) {
            $fail('egypt-validation::validation.licence_plate')->translate();
        }
    }
}
