<?php

namespace OmarAyman\EgyptValidation\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use OmarAyman\EgyptValidation\Support\Digits;

/**
 * Egyptian tax registration number (رقم التسجيل الضريبي): nine digits,
 * often written as 123-456-789.
 */
class EgyptianTaxNumber implements ValidationRule
{
    public static function isValid(mixed $value): bool
    {
        return (bool) preg_match('/^\d{9}$/', Digits::clean($value));
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! self::isValid($value)) {
            $fail('egypt-validation::validation.tax_number')->translate();
        }
    }
}
