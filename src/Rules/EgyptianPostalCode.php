<?php

namespace OmarAyman\EgyptValidation\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use OmarAyman\EgyptValidation\Support\Digits;

/**
 * Egyptian postal code: five digits.
 */
class EgyptianPostalCode implements ValidationRule
{
    public static function isValid(mixed $value): bool
    {
        return (bool) preg_match('/^\d{5}$/', Digits::clean($value));
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! self::isValid($value)) {
            $fail('egypt-validation::validation.postal_code')->translate();
        }
    }
}
