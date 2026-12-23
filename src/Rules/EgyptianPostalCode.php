<?php

namespace OmarAyman\EgyptValidation\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use OmarAyman\EgyptValidation\Support\Digits;

/**
 * Egyptian postal code: seven digits in the current national system, or five
 * digits in the older one that many addresses still use.
 *
 * @see https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/egyEn.pdf
 */
class EgyptianPostalCode implements ValidationRule
{
    public static function isValid(mixed $value): bool
    {
        return (bool) preg_match('/^\d{5}(?:\d{2})?$/', Digits::clean($value));
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! self::isValid($value)) {
            $fail('egypt-validation::validation.postal_code')->translate();
        }
    }
}
