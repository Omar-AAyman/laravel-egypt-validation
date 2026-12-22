<?php

namespace OmarAyman\EgyptValidation\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use OmarAyman\EgyptValidation\LandlineNumber;
use OmarAyman\EgyptValidation\MobileNumber;

/**
 * Accepts either an Egyptian mobile number or an Egyptian landline number.
 */
class EgyptianPhone implements ValidationRule
{
    public static function isValid(mixed $value): bool
    {
        return MobileNumber::isValid($value) || LandlineNumber::isValid($value);
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! self::isValid($value)) {
            $fail('egypt-validation::validation.phone')->translate();
        }
    }
}
